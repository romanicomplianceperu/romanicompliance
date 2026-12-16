<?php

namespace App\Support;

use App\Models\Article;
use App\Models\Course;
use App\Models\User;

/**
 * Archivos que viajan dentro del repositorio (database/content, public_html/images) o que se generan al vuelo
 * (portadas de curso y fotos de equipo genéricas). Se sirven desde /storage/... cuando el disco de la plataforma
 * es de solo lectura (Vercel), así nada depende de archivos subidos a mano.
 */
class BundledFiles
{
    /** Ruta local de un archivo incluido, o null si la ruta pública pedida no corresponde a uno. */
    public static function path(string $publicPath): ?string
    {
        $publicPath = ltrim($publicPath, '/');
        $map = [
            'courses/covers/lavado-activos-arequipa.svg' => database_path('content/arequipa/portada-arequipa.svg'),
            'team/denis-romani.png' => base_path('../public_html/images/denis-romani.webp'),
            'team/omar-oliden.png' => base_path('../public_html/images/omar.png'),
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

    /** ¿Hay una imagen (incluida o generada) para esta ruta de foto de equipo? */
    public static function hasTeamPhoto(?string $path): bool
    {
        return $path && str_starts_with($path, 'team/');
    }

    /** Respuesta HTTP para /storage/{path}: archivo incluido, foto del equipo o portada generada. */
    public static function response(string $publicPath)
    {
        $publicPath = ltrim($publicPath, '/');
        $headers = ['Cache-Control' => 'public, max-age=3600'];

        if ($file = static::path($publicPath)) {
            return response()->file($file, $headers);
        }

        // Archivos que el seeder académico guarda desde database/seeders/data/*.b64 (logos y documentos del curso).
        $b64 = [
            'universities/unp.png' => ['unp-logo.png.b64', 'image/png'],
            'universities/uprit.png' => ['uprit-logo.png.b64', 'image/png'],
            'universities/utp.jpg' => ['utp-logo.jpg.b64', 'image/jpeg'],
            'academico/caso-semana-1-derecho-mercantil-ii.pdf' => ['caso-semana-1.pdf.b64', 'application/pdf'],
            'academico/rd-314-2026-jus-dgtaipd-dpdp.pdf' => ['rd-314-2026-jus-dgtaipd-dpdp.pdf.b64', 'application/pdf'],
        ];
        if (isset($b64[$publicPath])) {
            $f = database_path('seeders/data/'.$b64[$publicPath][0]);
            if (is_file($f)) {
                return response(base64_decode((string) file_get_contents($f)), 200, $headers + ['Content-Type' => $b64[$publicPath][1]]);
            }
        }

        if ($publicPath === 'team/federico-chunga-fiestas.jpg') {
            $b64 = database_path('seeders/data/federico-chunga-fiestas.jpg.b64');
            if (is_file($b64)) {
                return response(base64_decode((string) file_get_contents($b64)), 200, $headers + ['Content-Type' => 'image/jpeg']);
            }
        }

        if (str_starts_with($publicPath, 'team/')) {
            $name = User::where('photo', $publicPath)->value('name') ?: pathinfo($publicPath, PATHINFO_FILENAME);

            return response(static::avatarSvg($name), 200, $headers + ['Content-Type' => 'image/svg+xml']);
        }

        if (str_starts_with($publicPath, 'courses/covers/')) {
            $title = Course::where('cover_image', $publicPath)->value('title') ?: ucfirst(str_replace('-', ' ', pathinfo($publicPath, PATHINFO_FILENAME)));

            return response(static::coverSvg($title, $publicPath), 200, $headers + ['Content-Type' => 'image/svg+xml']);
        }

        if (str_starts_with($publicPath, 'articles/covers/')) {
            $title = Article::where('cover_image', $publicPath)->value('title') ?: 'Romani Compliance';

            return response(static::coverSvg($title, $publicPath), 200, $headers + ['Content-Type' => 'image/svg+xml']);
        }

        return null;
    }

    private static function hue(string $seed): int
    {
        return (abs(crc32($seed)) % 60) + 205; // azules y violetas, a juego con el sitio
    }

    private static function esc(string $s): string
    {
        return htmlspecialchars($s, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }

    /** Foto genérica: círculo de color con las iniciales. */
    public static function avatarSvg(string $name): string
    {
        $words = preg_split('/\s+/u', trim($name)) ?: [];
        $initials = mb_strtoupper(mb_substr($words[0] ?? '?', 0, 1).(count($words) > 1 ? mb_substr($words[count($words) - 1], 0, 1) : ''));
        $h = static::hue($name);

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" role="img" aria-label="'.static::esc($name).'">'
            .'<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="hsl('.$h.',70%,38%)"/><stop offset="1" stop-color="hsl('.($h + 25).',75%,22%)"/></linearGradient></defs>'
            .'<rect width="400" height="400" fill="url(#g)"/>'
            .'<circle cx="200" cy="158" r="62" fill="rgba(255,255,255,.22)"/>'
            .'<path d="M72 400c8-92 62-132 128-132s120 40 128 132z" fill="rgba(255,255,255,.22)"/>'
            .'<text x="200" y="228" text-anchor="middle" font-family="Manrope,Arial,sans-serif" font-size="92" font-weight="800" fill="#fff" opacity=".95">'.static::esc($initials).'</text></svg>';
    }

    /** Portada genérica de curso o artículo: degradado azul con el título. */
    public static function coverSvg(string $title, string $seed): string
    {
        $h = static::hue($seed);
        $lines = [];
        $line = '';
        foreach (preg_split('/\s+/u', trim($title)) ?: [] as $w) {
            if (mb_strlen($line.' '.$w) > 26 && $line !== '') {
                $lines[] = $line;
                $line = $w;
            } else {
                $line = trim($line.' '.$w);
            }
        }
        $lines[] = $line;
        $lines = array_slice($lines, 0, 4);
        $tspans = '';
        foreach ($lines as $i => $l) {
            $tspans .= '<tspan x="70" dy="'.($i === 0 ? 0 : 58).'">'.static::esc($l).'</tspan>';
        }
        $y = 320 - (count($lines) - 1) * 29;

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 675" role="img" aria-label="'.static::esc($title).'">'
            .'<defs><linearGradient id="bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="hsl('.$h.',72%,16%)"/><stop offset="1" stop-color="hsl('.($h + 20).',70%,34%)"/></linearGradient>'
            .'<radialGradient id="gl" cx="85%" cy="10%" r="60%"><stop offset="0" stop-color="#7FA3FF" stop-opacity=".45"/><stop offset="1" stop-color="#7FA3FF" stop-opacity="0"/></radialGradient></defs>'
            .'<rect width="1200" height="675" fill="url(#bg)"/><rect width="1200" height="675" fill="url(#gl)"/>'
            .'<path d="M0 560c240-70 420 40 640-10s380-120 560-60v185H0z" fill="rgba(255,255,255,.06)"/>'
            .'<text x="70" y="96" font-family="Manrope,Arial,sans-serif" font-size="26" font-weight="700" letter-spacing="3" fill="#9DB5EB">ROMANI COMPLIANCE</text>'
            .'<text x="70" y="'.$y.'" font-family="Manrope,Arial,sans-serif" font-size="50" font-weight="800" fill="#fff">'.$tspans.'</text></svg>';
    }
}
