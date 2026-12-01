<?php

namespace App\Support;

use App\Models\Course;

/**
 * Ediciones del programa de actividades con jueces y fiscales (Embajada de EE. UU. · INL).
 * Cada edición tiene su curso, su examen rápido (/examen-rapido-{edición}) y su encuesta
 * anónima (/encuesta-{edición}). Para sumar otra edición basta agregar una entrada aquí
 * y su slug en Course::ACTIVITY_PROGRAM_SLUGS.
 */
class ActivityPrograms
{
    /** Cargos que se ofrecen al registrarse y en la encuesta, en este orden. */
    public const POSITIONS = ['Juez', 'Fiscal', 'Asistente en función fiscal', 'Defensor público', 'Otro'];

    /** Trazos de los íconos (línea fina, 24×24) de cada cargo. */
    public static function positionIcon(string $label): string
    {
        return match ($label) {
            'Juez' => '<path d="M12 4v16M7 20h10M5 7h14"/><path d="M5 7l-2.5 6a3 3 0 005 0L5 7zM19 7l-2.5 6a3 3 0 005 0L19 7z"/>',
            'Fiscal' => '<path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8z"/><path d="M14 3v5h5"/><circle cx="11" cy="14" r="2.5"/><path d="M13 16l2 2"/>',
            'Asistente en función fiscal' => '<rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9 4h6v3H9zM9.5 14l2 2 3.5-4"/>',
            'Defensor público' => '<path d="M12 3l7.5 3v5.5c0 4.6-3.2 8.2-7.5 9.5-4.3-1.3-7.5-4.9-7.5-9.5V6L12 3z"/><path d="M9 12l2.2 2.2L15.5 10"/>',
            default => '<circle cx="12" cy="8" r="3.5"/><path d="M5 20c.8-3.6 3.4-5.5 7-5.5s6.2 1.9 7 5.5"/>',
        };
    }

    public static function all(): array
    {
        return [
            'arequipa' => [
                'edition' => 'arequipa',
                'label' => 'Arequipa',
                'course' => 'cuestiones-problematicas-lavado-activos-arequipa',
                // Código que se pide al inscribirse, para que no entre cualquiera.
                'access_code' => 'AREQUIPA2026',
                'title' => 'Cuestiones problemáticas del delito de lavado de activos',
                'sessions' => [
                    ['n' => 1, 'short' => '1 dic', 'date' => '1 de diciembre de 2026', 'mode' => 'Virtual', 'title' => 'Marco sustantivo, sistema de prevención y activos virtuales'],
                    ['n' => 2, 'short' => '3 dic', 'date' => '3 de diciembre de 2026', 'mode' => 'Presencial', 'title' => 'Prueba, inteligencia financiera y congelamiento de fondos'],
                    ['n' => 3, 'short' => '4 dic', 'date' => '4 de diciembre de 2026', 'mode' => 'Presencial', 'title' => 'Recuperación de activos y taller integrador'],
                ],
            ],
            'huanuco' => [
                'edition' => 'huanuco',
                'label' => 'Huánuco',
                'course' => 'cuestiones-problematicas-lavado-activos',
                'title' => 'Cuestiones problemáticas del delito de lavado de activos',
                'sessions' => [],
            ],
        ];
    }

    public static function find(string $edition): ?array
    {
        return static::all()[$edition] ?? null;
    }

    /** Compara un código escrito por la persona con el del curso (sin importar mayúsculas ni espacios). */
    public static function codeMatches(Course $course, ?string $typed): bool
    {
        $code = static::forCourse($course)['access_code'] ?? null;
        if ($code === null) {
            return true;
        }
        $norm = fn ($v) => strtoupper(preg_replace('/\s+/', '', (string) $v));

        return $norm($typed) !== '' && hash_equals($norm($code), $norm($typed));
    }

    public static function forCourse(Course $course): ?array
    {
        foreach (static::all() as $p) {
            if ($p['course'] === $course->slug) {
                return $p;
            }
        }

        return null;
    }
}
