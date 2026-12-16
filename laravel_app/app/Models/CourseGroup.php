<?php

namespace App\Models;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Grupo de trabajo de un taller: lo crea un representante y sus compañeros entran con un código corto (p. ej. LA123).
 * Se guarda en la caché persistente de la aplicación (tabla cache), sin tablas propias ni archivos: funciona igual en Hostinger y en Vercel.
 */
class CourseGroup
{
    public int $course_id;

    public string $code;

    public string $leader_name;

    public array $members = [];

    private static function key(int $courseId): string
    {
        return 'course_groups_'.$courseId;
    }

    /** Lee y modifica los grupos del curso con un candado, para que dos inscripciones a la vez no se pisen. */
    private static function mutate(int $courseId, callable $fn)
    {
        $lock = Cache::lock('lock_'.static::key($courseId), 10);
        $lock->block(8);
        try {
            $data = Cache::get(static::key($courseId), []);
            $data = is_array($data) ? $data : [];
            $result = $fn($data);
            Cache::forever(static::key($courseId), $data);

            return $result;
        } finally {
            optional($lock)->release();
        }
    }

    private static function read(int $courseId): array
    {
        $data = Cache::get(static::key($courseId), []);

        return is_array($data) ? $data : [];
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
