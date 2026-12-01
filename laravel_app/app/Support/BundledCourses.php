<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Cursos incluidos en el código que se publican solos la primera vez que se visita el sitio
 * tras un despliegue (sin correr comandos en el servidor). Cada seeder es idempotente: solo
 * crea lo que falta y copia los archivos que no estén, así no pisa lo editado desde el panel.
 * Para sumar contenido nuevo a un curso ya publicado: ampliar su seeder y cambiar VERSION.
 */
class BundledCourses
{
    private const VERSION = 'v7';

    private const SEEDERS = [
        \Database\Seeders\ArequipaLavadoActivosCourseSeeder::class,
    ];

    public static function ensure(): void
    {
        $key = 'bundled_courses_'.self::VERSION;
        try {
            if (Cache::get($key)) {
                return;
            }
        } catch (\Throwable $e) {
            // Si la caché falla, se sigue: el seeder es idempotente.
        }
        try {
            if (! Schema::hasTable('courses') || ! Schema::hasTable('lessons') || ! Schema::hasTable('exams')) {
                return;
            }
            foreach (self::SEEDERS as $class) {
                app($class)->run();
            }
            rescue(fn () => Cache::forever($key, true), null, false);
        } catch (\Throwable $e) {
            Log::warning('No se pudo publicar un curso incluido: '.$e->getMessage());
            rescue(fn () => Cache::put($key, true, now()->addMinutes(10)), null, false);
        }
    }
}
