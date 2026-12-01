<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/** Grupo de trabajo de un taller: lo crea un representante y sus compañeros entran con un código corto (p. ej. LA123). */
class CourseGroup extends Model
{
    protected $fillable = ['course_id', 'code', 'leader_name', 'members'];

    protected $casts = ['members' => 'array'];

    /** La tabla se crea sola si falta (en producción las migraciones no corren solas). */
    public static function ensureTable(): bool
    {
        try {
            if (! Schema::hasTable('course_groups')) {
                Schema::create('course_groups', function ($t) {
                    $t->id();
                    $t->unsignedBigInteger('course_id')->index();
                    $t->string('code', 10);
                    $t->string('leader_name');
                    $t->json('members')->nullable();
                    $t->timestamps();
                    $t->unique(['course_id', 'code']);
                });
            }

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    /** Formato simple: dos letras y tres números (sin I ni O para no confundirlas con 1 y 0). */
    public static function newCode(int $courseId): string
    {
        $letters = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        for ($i = 0; $i < 30; $i++) {
            $code = $letters[random_int(0, 23)].$letters[random_int(0, 23)].random_int(100, 999);
            if (! static::where('course_id', $courseId)->where('code', $code)->exists()) {
                return $code;
            }
        }

        return $letters[random_int(0, 23)].$letters[random_int(0, 23)].random_int(100, 999).$letters[random_int(0, 23)];
    }

    public static function normalize(?string $code): string
    {
        return Str::upper(preg_replace('/[^A-Za-z0-9]/', '', (string) $code));
    }

    public static function findByCode(int $courseId, ?string $code): ?self
    {
        $code = static::normalize($code);
        if ($code === '' || ! static::ensureTable()) {
            return null;
        }

        return static::where('course_id', $courseId)->where('code', $code)->first();
    }
}
