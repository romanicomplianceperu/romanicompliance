<?php

namespace App\Support;

use App\Models\AcademicExamAttempt;

/**
 * Examen final supervisado de los cursos del Espacio Académico: banco de preguntas (database/content/examenes),
 * diseño aleatorio por alumno, calificación automática y datos que se envían al navegador (sin respuestas correctas).
 */
class AcademicExams
{
    public const MINUTES = 45;

    /** Puntaje máximo de cada pregunta abierta (5 abiertas = 12,5 puntos). */
    public const OPEN_MAX = 2.5;

    /** Puntos por pregunta; el examen suma 20: 5 marcar x 1 + 5 selección con listas desplegables x 0,5 + 5 abiertas x 2,5. */
    public const POINTS = ['mc' => 1.0, 'tf' => 0.0, 'cloze' => 0.5];

    /** Descuento por cada pregunta respondida de forma incorrecta (marcar y listas desplegables). Las no respondidas no descuentan. */
    public const PENALTY = 0.25;

    /** Horario (hora de Lima) en que se puede iniciar el examen de cada curso. Con EXAM_DATE (Y-m-d) solo ese día; sin fecha, todos los días en ese horario. */
    public const SCHEDULE = [
        'derecho-mercantil-ii' => ['start' => '07:30', 'end' => '09:00'],
        'derecho-informatico' => ['start' => '10:30', 'end' => '12:00'],
    ];

    /** Preguntas de marcar del banco que se usan (5 por curso; también 5 con listas desplegables y 5 abiertas). */
    private const PICK = [
        'derecho-mercantil-ii' => ['mc' => [0, 1, 3, 5, 7]],
        'derecho-informatico' => ['mc' => [0, 1, 3, 5, 8]],
    ];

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

        $bank = require $file;
        $pick = self::PICK[$courseSlug] ?? null;
        if ($pick) {
            $bank['mc'] = array_intersect_key($bank['mc'], array_flip($pick['mc']));
        }
        $bank['tf'] = [];
        $bank['cloze'] = array_slice($bank['cloze'], 0, 5, true);

        return $bank;
    }

    /** Modo por defecto mientras no se guarde otro en el panel: horario | abierto | cerrado. TEMPORAL: abierto para pruebas. */
    public const DEFAULT_MODE = 'abierto';

    /** Configuración guardada desde el panel (modo, horas y fecha opcional) mezclada con los valores por defecto. */
    public static function settings(string $courseSlug): array
    {
        $def = self::SCHEDULE[$courseSlug] + ['mode' => self::DEFAULT_MODE, 'date' => ''];
        try {
            $all = \Illuminate\Support\Facades\Cache::get('exam_schedule_v1', []);
        } catch (\Throwable $e) {
            $all = [];
        }
        $mine = is_array($all[$courseSlug] ?? null) ? $all[$courseSlug] : [];

        return array_merge($def, array_filter($mine, fn ($v) => $v !== null));
    }

    public static function saveSettings(string $courseSlug, array $data): void
    {
        $all = \Illuminate\Support\Facades\Cache::get('exam_schedule_v1', []);
        $all[$courseSlug] = $data;
        \Illuminate\Support\Facades\Cache::forever('exam_schedule_v1', $all);
    }

    /** Estado de la ventana horaria: open / before / after, con horas de inicio y fin. */
    public static function window(string $courseSlug): array
    {
        $tz = 'America/Lima';
        $cfg = self::settings($courseSlug);
        $now = now($tz);
        $date = $cfg['date'] ?: $now->format('Y-m-d');
        $start = \Illuminate\Support\Carbon::parse($date.' '.$cfg['start'], $tz);
        $end = \Illuminate\Support\Carbon::parse($date.' '.$cfg['end'], $tz);
        $mode = $cfg['mode'];
        $state = $now->lt($start) ? 'before' : ($now->gte($end) ? 'after' : 'open');
        if ($mode === 'abierto') {
            $state = 'open';
        } elseif ($mode === 'cerrado') {
            $state = 'after';
        }
        $label = $mode === 'abierto' ? 'sin restricción de horario (habilitado por el docente)'
            : ($mode === 'cerrado' ? 'cerrado por el docente' : $start->format('H:i').' a '.$end->format('H:i').' (hora de Lima)'.($cfg['date'] ? ', '.$start->format('d/m/Y') : ''));

        return ['state' => $state, 'open' => $state === 'open', 'mode' => $mode, 'start' => $start, 'end' => $end, 'label' => $label, 'cfg' => $cfg];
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
            $idx = array_keys($bank[$sec]);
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
        $wrong = 0;
        foreach ($bank['mc'] as $i => $q) {
            $max += self::POINTS['mc'];
            $pos = $answers['mc'.$i] ?? null;
            if (is_numeric($pos) && isset($layout['perm']['mc'.$i][(int) $pos]) && $layout['perm']['mc'.$i][(int) $pos] === $q['c']) {
                $score += self::POINTS['mc'];
            } elseif (is_numeric($pos)) {
                $wrong++;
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
            $bad = false;
            foreach ($q['b'] as $b => $blank) {
                $pos = is_array($given) ? ($given[$b] ?? null) : null;
                if (is_numeric($pos) && isset($layout['perm']['cl'.$i.'_'.$b][(int) $pos]) && $layout['perm']['cl'.$i.'_'.$b][(int) $pos] === $blank['c']) {
                    $ok++;
                } elseif (is_numeric($pos)) {
                    $bad = true;
                }
            }
            $wrong += $bad ? 1 : 0;
            $score += self::POINTS['cloze'] * $ok / count($q['b']);
        }

        return [round($score - $wrong * self::PENALTY, 2), $max];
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
