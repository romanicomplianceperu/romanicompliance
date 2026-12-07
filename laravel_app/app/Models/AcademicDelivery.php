<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

/** Archivo que un alumno deja en la «casilla de entregas» de un curso (sin tarea ni cuenta de por medio). */
class AcademicDelivery extends Model
{
    public const MAX_KB = 40960;

    public const EXTENSIONS = ['pdf', 'ppt', 'pptx', 'pps', 'ppsx', 'odp', 'doc', 'docx', 'xls', 'xlsx', 'zip', 'rar', 'jpg', 'jpeg', 'png'];

    protected $fillable = ['academic_course_id', 'student_name', 'comments', 'file_path', 'file_name', 'file_size'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(AcademicCourse::class, 'academic_course_id');
    }

    /** La tabla se crea sola si falta (en producción las migraciones no corren solas). */
    public static function ensureTable(): bool
    {
        try {
            if (! Schema::hasTable('academic_deliveries')) {
                Schema::create('academic_deliveries', function ($t) {
                    $t->id();
                    $t->unsignedBigInteger('academic_course_id')->index();
                    $t->string('student_name');
                    $t->text('comments')->nullable();
                    $t->string('file_path');
                    $t->string('file_name');
                    $t->unsignedBigInteger('file_size')->default(0);
                    $t->timestamps();
                });
            }

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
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
