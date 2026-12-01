<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

/** Respuesta anónima a la encuesta de satisfacción de un taller. No guarda usuario ni IP. */
class CourseSurvey extends Model
{
    /** Calificación general (la primera estrella que se toca), guardada en ratings['general']. */
    public const OVERALL = 'general';

    /** Criterios valorados de 1 a 5. */
    public const RATINGS = [
        'contenidos' => 'Contenidos del taller',
        'metodologia' => 'Metodología y casos prácticos',
        'aplicabilidad' => 'Aplicabilidad en su trabajo',
        'docente' => 'Claridad y dominio del docente',
        'materiales' => 'Materiales y guías de apoyo',
        'organizacion' => 'Organización y tiempos',
    ];

    /** Emoji de cada criterio, en el orden de RATINGS. */
    public const RATING_EMOJI = [
        'contenidos' => '📚', 'metodologia' => '🧩', 'aplicabilidad' => '🛠️',
        'docente' => '🎓', 'materiales' => '📄', 'organizacion' => '🗓️',
    ];

    protected $fillable = ['course_id', 'role', 'ratings', 'recommend', 'most_useful', 'to_improve', 'future_topics'];

    protected $casts = ['ratings' => 'array', 'recommend' => 'boolean'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Crea la tabla si todavía no existe: en producción las migraciones no se corren solas
     * tras cada despliegue y la encuesta no debe fallar por eso.
     */
    public static function ensureTable(): bool
    {
        try {
            if (Schema::hasTable('course_surveys')) {
                return true;
            }
            Schema::create('course_surveys', function ($t) {
                $t->id();
                $t->unsignedBigInteger('course_id')->index();
                $t->string('role', 60)->nullable();
                $t->json('ratings')->nullable();
                $t->boolean('recommend')->nullable();
                $t->text('most_useful')->nullable();
                $t->text('to_improve')->nullable();
                $t->text('future_topics')->nullable();
                $t->timestamps();
            });

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
