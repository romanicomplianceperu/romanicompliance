<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

/** Archivo que un alumno deja en la «casilla de entregas» de un curso (sin tarea ni cuenta de por medio). */
class AcademicDelivery extends Model
{
    /** Máximo en KB. En Vercel cada petición admite solo ~4,5 MB; se configura con DELIVERY_MAX_MB. */
    public static function maxKb(): int
    {
        return (int) round((float) env('DELIVERY_MAX_MB', 40) * 1024);
    }

    public static function maxMb(): int
    {
        return (int) round(static::maxKb() / 1024);
    }

    public const EXTENSIONS = ['pdf', 'ppt', 'pptx', 'pps', 'ppsx', 'odp', 'doc', 'docx', 'xls', 'xlsx', 'zip', 'rar', 'jpg', 'jpeg', 'png'];

    protected $fillable = ['academic_course_id', 'student_name', 'surnames', 'names', 'comments', 'file_path', 'file_name', 'file_size', 'grade', 'feedback', 'graded_at'];

    protected $casts = ['grade' => 'float', 'graded_at' => 'datetime'];

    public const MAX_GRADE = 20;

    private const PARTICLES = ['de', 'del', 'la', 'las', 'los', 'y', 'san', 'santa', 'van', 'von', 'da', 'di', 'el'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(AcademicCourse::class, 'academic_course_id');
    }

    public static ?string $lastError = null;

    /** Comprueba una columna con un SELECT: Schema::hasColumn usa funciones de SQLite que el runtime de Vercel no tiene. */
    private static function columnExists(string $col): bool
    {
        try {
            \Illuminate\Support\Facades\DB::table('academic_deliveries')->select($col)->limit(1)->get();

            return true;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /** La tabla (y sus columnas nuevas) se crean solas si faltan: en producción las migraciones no corren solas. */
    public static function ensureTable(): bool
    {
        try {
            if (! Schema::hasTable('academic_deliveries')) {
                Schema::create('academic_deliveries', function ($t) {
                    $t->id();
                    $t->unsignedBigInteger('academic_course_id')->index();
                    $t->string('student_name');
                    $t->string('surnames')->nullable();
                    $t->string('names')->nullable();
                    $t->text('comments')->nullable();
                    $t->string('file_path');
                    $t->string('file_name');
                    $t->unsignedBigInteger('file_size')->default(0);
                    $t->decimal('grade', 5, 2)->nullable();
                    $t->text('feedback')->nullable();
                    $t->timestamp('graded_at')->nullable();
                    $t->timestamps();
                });

                return true;
            }
            $missing = array_filter(['surnames' => 'string', 'names' => 'string', 'grade' => 'decimal', 'feedback' => 'text', 'graded_at' => 'timestamp'], fn ($type, $col) => ! static::columnExists($col), ARRAY_FILTER_USE_BOTH);
            if ($missing) {
                Schema::table('academic_deliveries', function ($t) use ($missing) {
                    foreach ($missing as $col => $type) {
                        match ($type) {
                            'decimal' => $t->decimal($col, 5, 2)->nullable(),
                            'text' => $t->text($col)->nullable(),
                            'timestamp' => $t->timestamp($col)->nullable(),
                            default => $t->string($col)->nullable(),
                        };
                    }
                });
            }
            static::whereNull('surnames')->get()->each(function (self $d) {
                [$d->surnames, $d->names] = static::splitName($d->student_name);
                $d->save();
            });

            return true;
        } catch (\Throwable $e) {
            static::$lastError = class_basename($e).': '.$e->getMessage();
            report($e);

            return false;
        }
    }

    /**
     * Separa «Juan Carlos Pérez García» en [apellidos, nombres]. Se asume el orden peruano habitual:
     * nombres primero y dos apellidos al final (con partículas como «de la»). Si el alumno escribió una coma
     * («Pérez García, Juan»), se respeta ese orden. El administrador puede corregirlo después.
     *
     * @return array{0:string,1:string}
     */
    public static function splitName(string $raw): array
    {
        $raw = trim(preg_replace('/\s+/u', ' ', $raw));
        if (str_contains($raw, ',')) {
            [$sur, $nom] = array_map('trim', explode(',', $raw, 2));

            return [mb_strtoupper($sur), mb_strtoupper($nom)];
        }
        $t = explode(' ', $raw);
        $n = count($t);
        if ($n === 1) {
            return [mb_strtoupper($raw), ''];
        }
        if ($n === 2) {
            return [mb_strtoupper($t[1]), mb_strtoupper($t[0])];
        }
        $start = $n - 2;
        while ($start > 1 && in_array(mb_strtolower($t[$start - 1]), self::PARTICLES, true)) {
            $start--;
        }

        return [mb_strtoupper(implode(' ', array_slice($t, $start))), mb_strtoupper(implode(' ', array_slice($t, 0, $start)))];
    }

    /** «APELLIDOS, NOMBRES» para listas y reportes. */
    public function displayName(): string
    {
        $sur = $this->surnames ?: null;
        if ($sur === null) {
            [$sur, $nom] = static::splitName($this->student_name);
        } else {
            $nom = $this->names;
        }

        return trim($sur.($nom ? ', '.$nom : ''));
    }

    public function gradeLabel(): string
    {
        return $this->grade === null ? '' : rtrim(rtrim(number_format($this->grade, 2, '.', ''), '0'), '.');
    }

    public function sizeLabel(): string
    {
        $b = (int) $this->file_size;

        return $b >= 1048576 ? number_format($b / 1048576, 1).' MB' : max(1, (int) round($b / 1024)).' KB';
    }

    public function extension(): string
    {
        return strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));
    }
}
