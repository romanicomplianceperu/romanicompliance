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
    public static function all(): array
    {
        return [
            'arequipa' => [
                'edition' => 'arequipa',
                'label' => 'Arequipa',
                'course' => 'cuestiones-problematicas-lavado-activos-arequipa',
                'title' => 'Cuestiones problemáticas del delito de lavado de activos',
                'sessions' => [
                    ['n' => 1, 'date' => '1 de diciembre de 2026', 'mode' => 'Virtual', 'title' => 'Marco sustantivo, sistema de prevención y activos virtuales'],
                    ['n' => 2, 'date' => '3 de diciembre de 2026', 'mode' => 'Presencial', 'title' => 'Prueba, inteligencia financiera y congelamiento de fondos'],
                    ['n' => 3, 'date' => '4 de diciembre de 2026', 'mode' => 'Presencial', 'title' => 'Recuperación de activos y taller integrador'],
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
