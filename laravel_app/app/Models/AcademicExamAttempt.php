<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

/** Intento de examen final supervisado de un curso del Espacio Académico. */
class AcademicExamAttempt extends Model
{
    public const INFRACTION_EXEMPT = ['ingreso', 'regla', 'reglas_aceptadas', 'retraso', 'aviso_tiempo', 'envio', 'envio_tardio', 'tiempo_agotado', 'guardado_tardio', 'inicio', 'reingreso', 'visible', 'foco', 'pantalla_completa', 'guardado'];

    protected $fillable = [
        'academic_course_id', 'token', 'student_name', 'student_ref', 'ref_type', 'ref_key', 'status',
        'started_at', 'expires_at', 'submitted_at', 'layout', 'answers', 'auto_score', 'auto_max',
        'open_scores', 'feedback', 'events', 'infractions', 'user_agent',
    ];

    protected $casts = [
        'started_at' => 'datetime', 'expires_at' => 'datetime', 'submitted_at' => 'datetime',
        'layout' => 'array', 'answers' => 'array', 'open_scores' => 'array', 'events' => 'array',
        'auto_score' => 'float', 'auto_max' => 'float', 'infractions' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(AcademicCourse::class, 'academic_course_id');
    }

    /** La tabla se crea sola si falta (en producción las migraciones no corren solas). */
    public static function ensureTable(): bool
    {
        try {
            if (! Schema::hasTable('academic_exam_attempts')) {
                Schema::create('academic_exam_attempts', function ($t) {
                    $t->id();
                    $t->unsignedBigInteger('academic_course_id')->index();
                    $t->string('token', 64)->unique();
                    $t->string('student_name');
                    $t->string('student_ref');
                    $t->string('ref_type', 12)->default('codigo');
                    $t->string('ref_key')->index();
                    $t->string('status', 16)->default('pendiente');
                    $t->timestamp('started_at')->nullable();
                    $t->timestamp('expires_at')->nullable();
                    $t->timestamp('submitted_at')->nullable();
                    $t->longText('layout')->nullable();
                    $t->longText('answers')->nullable();
                    $t->decimal('auto_score', 6, 2)->nullable();
                    $t->decimal('auto_max', 6, 2)->nullable();
                    $t->text('open_scores')->nullable();
                    $t->text('feedback')->nullable();
                    $t->longText('events')->nullable();
                    $t->unsignedInteger('infractions')->default(0);
                    $t->text('user_agent')->nullable();
                    $t->timestamps();
                });
            }

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    public function isExpired(): bool
    {
        return $this->expires_at && now()->greaterThan($this->expires_at);
    }

    /** Nota vigesimal (0 a 20): automáticas + abiertas calificadas, sobre el máximo total del examen. */
    public function finalGrade(float $openMax): ?float
    {
        if ($this->status !== 'enviado') {
            return null;
        }
        $open = array_sum(array_map('floatval', $this->open_scores ?? []));
        $max = (float) $this->auto_max + $openMax;

        return $max > 0 ? round(max(0, min(20, (((float) $this->auto_score) + $open) / $max * 20)), 2) : null;
    }

    public function durationLabel(): string
    {
        if (! $this->started_at || ! $this->submitted_at) {
            return '—';
        }
        $s = $this->started_at->diffInSeconds($this->submitted_at);

        return intdiv($s, 60).' min '.($s % 60).' s';
    }
}
