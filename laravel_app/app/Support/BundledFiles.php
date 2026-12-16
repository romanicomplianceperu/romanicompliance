<?php

namespace App\Support;

/**
 * Archivos que viajan dentro del repositorio (database/content): portada y materiales del curso de Arequipa.
 * Se sirven directamente desde allí, así funcionan aunque el disco de la plataforma sea de solo lectura (Vercel).
 */
class BundledFiles
{
    /** Ruta local de un archivo incluido, o null si la ruta pública pedida no corresponde a uno. */
    public static function path(string $publicPath): ?string
    {
        $publicPath = ltrim($publicPath, '/');
        $map = [
            'courses/covers/lavado-activos-arequipa.svg' => database_path('content/arequipa/portada-arequipa.svg'),
        ];
        if (isset($map[$publicPath])) {
            return is_file($map[$publicPath]) ? $map[$publicPath] : null;
        }
        if (str_starts_with($publicPath, 'lessons/files/arequipa/')) {
            $file = database_path('content/arequipa/'.basename($publicPath));

            return is_file($file) ? $file : null;
        }

        return null;
    }
}
