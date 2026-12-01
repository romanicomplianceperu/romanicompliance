<?php

namespace App\Models;

use Illuminate\Support\Str;

/**
 * Grupo de trabajo de un taller: lo crea un representante y sus compañeros entran con un código corto (p. ej. LA123).
 * Se guarda en un archivo por curso (storage/framework/course-groups/{id}.json), sin depender de tablas ni migraciones.
 */
class CourseGroup
{
    public int $course_id;

    public string $code;

    public string $leader_name;

    public array $members = [];

    private static function path(int $courseId): string
    {
        return storage_path('framework/course-groups/'.$courseId.'.json');
    }

    /** Lee y modifica el archivo con bloqueo para que dos inscripciones a la vez no se pisen. */
    private static function mutate(int $courseId, callable $fn)
    {
        $path = static::path($courseId);
        if (! is_dir(dirname($path))) {
            @mkdir(dirname($path), 0775, true);
        }
        $h = fopen($path, 'c+');
        if (! $h) {
            throw new \RuntimeException('No se pudo abrir el archivo de grupos.');
        }
        try {
            flock($h, LOCK_EX);
            $raw = stream_get_contents($h);
            $data = $raw ? (json_decode($raw, true) ?: []) : [];
            $result = $fn($data);
            ftruncate($h, 0);
            rewind($h);
            fwrite($h, json_encode($data, JSON_UNESCAPED_UNICODE));
            fflush($h);

            return $result;
        } finally {
            flock($h, LOCK_UN);
            fclose($h);
        }
    }

    private static function read(int $courseId): array
    {
        $path = static::path($courseId);

        return is_file($path) ? (json_decode((string) file_get_contents($path), true) ?: []) : [];
    }

    private static function hydrate(int $courseId, string $code, array $row): self
    {
        $g = new self;
        $g->course_id = $courseId;
        $g->code = $code;
        $g->leader_name = (string) ($row['leader'] ?? '');
        $g->members = $row['members'] ?? [];

        return $g;
    }

    public static function ensureTable(): bool
    {
        return true;
    }

    /** Formato simple: dos letras y tres números (sin I ni O para no confundirlas con 1 y 0). */
    private static function generate(array $existing): string
    {
        $letters = 'ABCDEFGHJKLMNPQRSTUVWXYZ';
        for ($i = 0; $i < 50; $i++) {
            $code = $letters[random_int(0, 23)].$letters[random_int(0, 23)].random_int(100, 999);
            if (! isset($existing[$code])) {
                return $code;
            }
        }

        return $letters[random_int(0, 23)].$letters[random_int(0, 23)].random_int(100, 999).$letters[random_int(0, 23)];
    }

    public static function create(array $attrs): self
    {
        $courseId = (int) $attrs['course_id'];
        $code = static::mutate($courseId, function (array &$data) use ($attrs) {
            $code = static::generate($data);
            $data[$code] = ['leader' => $attrs['leader_name'], 'members' => $attrs['members'], 'created' => now()->toIso8601String()];

            return $code;
        });

        return static::hydrate($courseId, $code, ['leader' => $attrs['leader_name'], 'members' => $attrs['members']]);
    }

    public function update(array $attrs): void
    {
        $code = $this->code;
        static::mutate($this->course_id, function (array &$data) use ($code, $attrs) {
            if (isset($data[$code]) && isset($attrs['members'])) {
                $data[$code]['members'] = $attrs['members'];
            }
        });
        if (isset($attrs['members'])) {
            $this->members = $attrs['members'];
        }
    }

    public static function normalize(?string $code): string
    {
        return Str::upper(preg_replace('/[^A-Za-z0-9]/', '', (string) $code));
    }

    public static function findByCode(int $courseId, ?string $code): ?self
    {
        $code = static::normalize($code);
        if ($code === '') {
            return null;
        }
        $row = static::read($courseId)[$code] ?? null;

        return $row ? static::hydrate($courseId, $code, $row) : null;
    }
}
