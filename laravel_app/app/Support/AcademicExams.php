<?php

namespace App\Support;

use App\Models\AcademicExamAttempt;

/**
 * Examen final supervisado de los cursos del Espacio Académico: banco de preguntas (database/content/examenes),
 * diseño aleatorio por alumno, calificación automática y datos que se envían al navegador (sin respuestas correctas).
 */
class AcademicExams
{
    public const MINUTES = 90;

    /** Puntaje máximo de cada pregunta abierta (5 abiertas = 10 puntos). */
    public const OPEN_MAX = 2.0;

    /** Puntos por pregunta de cada parte; el examen suma 20: 5 + 2,5 + 2,5 automáticos y 10 por las abiertas. */
    public const POINTS = ['mc' => 0.5, 'tf' => 0.25, 'cloze' => 0.5];

    /** Slugs de curso con examen final -> archivo del banco. */
    public const COURSES = [
        'derecho-mercantil-ii' => 'derecho-mercantil-ii',
        'derecho-informatico' => 'derecho-informatico',
    ];

    /** Cursos donde la tarjeta del examen reemplaza a la casilla de entregas (Procesal Administrativo no tiene examen y conserva su casilla). */
    public const REPLACES_DELIVERY = ['derecho-mercantil-ii', 'derecho-informatico'];

    public static function has(string $courseSlug): bool
    {
        return isset(self::COURSES[$courseSlug]);
    }

    public static function bank(string $courseSlug): array
    {
        $file = database_path('content/examenes/'.self::COURSES[$courseSlug].'.php');

        return require $file;
    }

    public static function counts(array $bank): array
    {
        return ['mc' => count($bank['mc']), 'tf' => count($bank['tf']), 'cloze' => count($bank['cloze']), 'open' => count($bank['open'])];
    }

    /** Diseño aleatorio del alumno: orden de preguntas por parte y orden de las opciones. */
    public static function makeLayout(array $bank): array
    {
        $layout = ['order' => [], 'perm' => []];
        foreach (['mc', 'tf', 'cloze', 'open'] as $sec) {
            $idx = range(0, count($bank[$sec]) - 1);
            shuffle($idx);
            $layout['order'][$sec] = $idx;
        }
        foreach ($bank['mc'] as $i => $q) {
            $p = range(0, count($q['o']) - 1);
            shuffle($p);
            $layout['perm']['mc'.$i] = $p;
        }
        foreach ($bank['cloze'] as $i => $q) {
            foreach ($q['b'] as $b => $blank) {
                $p = range(0, count($blank['o']) - 1);
                shuffle($p);
                $layout['perm']['cl'.$i.'_'.$b] = $p;
            }
        }

        return $layout;
    }

    /** Lo que ve el navegador: textos en el orden del alumno, sin indicar cuál es la correcta. */
    public static function clientPayload(array $bank, array $layout): array
    {
        $mc = [];
        foreach ($layout['order']['mc'] as $i) {
            $q = $bank['mc'][$i];
            $mc[] = ['id' => 'mc'.$i, 'q' => $q['q'], 'o' => array_map(fn ($p) => $q['o'][$p], $layout['perm']['mc'.$i])];
        }
        $tf = [];
        foreach ($layout['order']['tf'] as $i) {
            $tf[] = ['id' => 'tf'.$i, 'q' => $bank['tf'][$i]['q']];
        }
        $cloze = [];
        foreach ($layout['order']['cloze'] as $i) {
            $q = $bank['cloze'][$i];
            $blanks = [];
            foreach ($q['b'] as $b => $blank) {
                $blanks[] = array_map(fn ($p) => $blank['o'][$p], $layout['perm']['cl'.$i.'_'.$b]);
            }
            $cloze[] = ['id' => 'cl'.$i, 't' => $q['t'], 'b' => $blanks];
        }
        $open = [];
        foreach ($layout['order']['open'] as $i) {
            $open[] = ['id' => 'op'.$i, 'q' => $bank['open'][$i]['q']];
        }

        return compact('mc', 'tf', 'cloze', 'open');
    }

    /** @return array{0: float, 1: float} [puntaje automático, máximo automático] */
    public static function grade(array $bank, array $layout, array $answers): array
    {
        $score = 0.0;
        $max = 0.0;
        foreach ($bank['mc'] as $i => $q) {
            $max += self::POINTS['mc'];
            $pos = $answers['mc'.$i] ?? null;
            if (is_numeric($pos) && isset($layout['perm']['mc'.$i][(int) $pos]) && $layout['perm']['mc'.$i][(int) $pos] === $q['c']) {
                $score += self::POINTS['mc'];
            }
        }
        foreach ($bank['tf'] as $i => $q) {
            $max += self::POINTS['tf'];
            $a = $answers['tf'.$i] ?? null;
            if (is_bool($a) && $a === $q['a']) {
                $score += self::POINTS['tf'];
            }
        }
        foreach ($bank['cloze'] as $i => $q) {
            $max += self::POINTS['cloze'];
            $given = $answers['cl'.$i] ?? [];
            $ok = 0;
            foreach ($q['b'] as $b => $blank) {
                $pos = is_array($given) ? ($given[$b] ?? null) : null;
                if (is_numeric($pos) && isset($layout['perm']['cl'.$i.'_'.$b][(int) $pos]) && $layout['perm']['cl'.$i.'_'.$b][(int) $pos] === $blank['c']) {
                    $ok++;
                }
            }
            $score += self::POINTS['cloze'] * $ok / count($q['b']);
        }

        return [round($score, 2), $max];
    }

    /** Sugerencia automática (0 a OPEN_MAX) para una respuesta abierta, según cuánto cubre los conceptos clave del criterio. Es solo una ayuda: el docente decide. */
    public static function suggest(string $hint, string $answer): float
    {
        $norm = fn (string $t) => preg_replace('/[^a-z0-9 ]+/', ' ', strtolower(\Illuminate\Support\Str::ascii($t)));
        $answer = $norm($answer);
        if (mb_strlen(trim($answer)) < 40) {
            return 0.0;
        }
        $stems = [];
        foreach (preg_split('/\s+/', $norm($hint)) as $w) {
            if (strlen($w) >= 5 || ctype_digit($w) && strlen($w) >= 2) {
                $stems[substr($w, 0, 6)] = true;
            }
        }
        if (! $stems) {
            return 0.0;
        }
        $hits = 0;
        foreach (array_keys($stems) as $st) {
            if (str_contains(' '.$answer, ' '.$st)) {
                $hits++;
            }
        }
        $ratio = $hits / count($stems);
        $words = str_word_count($answer);
        $score = $ratio >= .55 ? self::OPEN_MAX : ($ratio >= .4 ? self::OPEN_MAX * .75 : ($ratio >= .25 ? self::OPEN_MAX * .5 : ($ratio >= .1 ? self::OPEN_MAX * .25 : 0)));
        if ($words < 25) {
            $score = min($score, self::OPEN_MAX * .5);
        }

        return round($score * 4) / 4;
    }

    public static function openMax(array $bank): float
    {
        return count($bank['open']) * self::OPEN_MAX;
    }

    /** Respuestas del alumno legibles (texto elegido) para el panel del docente. */
    public static function readable(array $bank, array $layout, array $answers): array
    {
        $out = ['mc' => [], 'tf' => [], 'cloze' => [], 'open' => []];
        foreach ($bank['mc'] as $i => $q) {
            $pos = $answers['mc'.$i] ?? null;
            $orig = is_numeric($pos) ? ($layout['perm']['mc'.$i][(int) $pos] ?? null) : null;
            $out['mc'][] = ['q' => $q['q'], 'given' => $orig === null ? null : $q['o'][$orig], 'correct' => $q['o'][$q['c']], 'ok' => $orig === $q['c']];
        }
        foreach ($bank['tf'] as $i => $q) {
            $a = $answers['tf'.$i] ?? null;
            $out['tf'][] = ['q' => $q['q'], 'given' => is_bool($a) ? ($a ? 'Verdadero' : 'Falso') : null, 'correct' => $q['a'] ? 'Verdadero' : 'Falso', 'ok' => is_bool($a) && $a === $q['a']];
        }
        foreach ($bank['cloze'] as $i => $q) {
            $given = $answers['cl'.$i] ?? [];
            $parts = [];
            foreach ($q['b'] as $b => $blank) {
                $pos = is_array($given) ? ($given[$b] ?? null) : null;
                $orig = is_numeric($pos) ? ($layout['perm']['cl'.$i.'_'.$b][(int) $pos] ?? null) : null;
                $parts[] = ['given' => $orig === null ? null : $blank['o'][$orig], 'correct' => $blank['o'][$blank['c']], 'ok' => $orig === $blank['c']];
            }
            $out['cloze'][] = ['t' => $q['t'], 'parts' => $parts];
        }
        foreach ($bank['open'] as $i => $q) {
            $out['open'][] = ['q' => $q['q'], 'hint' => $q['hint'] ?? '', 'given' => (string) ($answers['op'.$i] ?? '')];
        }

        return $out;
    }

    public static function identity(string $raw): array
    {
        $raw = trim($raw);
        if (str_contains($raw, '@')) {
            return ['email', mb_strtolower($raw)];
        }

        return ['codigo', mb_strtoupper(preg_replace('/\s+/', '', $raw))];
    }
}
