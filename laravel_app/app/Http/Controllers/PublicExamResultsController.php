<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\AcademicExamAdminController;
use App\Models\AcademicCourse;
use App\Models\AcademicExamAttempt;
use App\Support\AcademicExams;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Support\SimpleXlsx;

/**
 * Páginas abiertas (sin sesión) en /respuestas: resumen por curso con la relación de alumnos que rindieron el examen,
 * y el detalle de cada intento para revisar respuestas y calificar las abiertas. No muestra las respuestas correctas
 * ni los criterios de corrección, para no filtrar la clave. No se indexa.
 */
class PublicExamResultsController extends AcademicExamAdminController
{
    private function noIndex($response)
    {
        return $response->header('X-Robots-Tag', 'noindex, nofollow, noarchive')->header('Cache-Control', 'no-store');
    }

    public function index(Request $request)
    {
        AcademicExamAttempt::ensureTable();
        $courses = AcademicCourse::with('university')->whereIn('slug', array_keys(AcademicExams::COURSES))->orderBy('name')->get();
        $groups = [];
        foreach ($courses as $c) {
            $done = AcademicExamAttempt::where('academic_course_id', $c->id)->where('status', 'enviado')->orderBy('student_name')->get();
            $max = AcademicExams::openMax(AcademicExams::bank($c->slug));
            $groups[] = [
                'course' => $c,
                'done' => $done,
                'running' => AcademicExamAttempt::where('academic_course_id', $c->id)->where('status', 'en_curso')->count(),
                'pending' => $done->filter(fn ($a) => count($a->open_scores ?? []) < count(AcademicExams::bank($c->slug)['open']))->count(),
                'max' => $max,
            ];
        }

        return $this->noIndex(response()->view('respuestas', ['groups' => $groups]));
    }

    public function alumno(AcademicExamAttempt $attempt)
    {
        $attempt->load('course.university');
        $bank = AcademicExams::bank($attempt->course->slug);
        $readable = $attempt->layout ? AcademicExams::readable($bank, $attempt->layout, $attempt->answers ?? []) : null;

        return $this->noIndex(response()->view('respuestas-alumno', [
            'a' => $attempt, 'readable' => $readable, 'rep' => $this->reportData($attempt), 'openMax' => AcademicExams::OPEN_MAX,
            'grade' => $attempt->finalGrade(AcademicExams::openMax($bank)), 'nextUrl' => $this->nextPending($attempt) ? '1' : null,
        ]));
    }

    /** Datos del informe de un alumno: resumen autocalificado, claves y respuestas escritas. */
    public function reportData(AcademicExamAttempt $a): array
    {
        $a->loadMissing('course.university');
        $bank = AcademicExams::bank($a->course->slug);
        $lima = fn ($d) => $d ? $d->copy()->setTimezone('America/Lima')->format('d/m/Y H:i:s') : '—';
        $r = $a->layout ? AcademicExams::readable($bank, $a->layout, $a->answers ?? []) : ['mc' => [], 'cloze' => [], 'open' => []];
        $cloze = [];
        foreach ($r['cloze'] as $q) {
            $cloze[] = ['t' => preg_replace('/\{(\d)\}/', '[$1]', $q['t']), 'parts' => $q['parts']];
        }
        $clozeSpaces = array_sum(array_map(fn ($q) => count($q['parts']), $cloze));
        $clozeOk = array_sum(array_map(fn ($q) => count(array_filter($q['parts'], fn ($p) => $p['ok'])), $cloze));
        $wrong = count(array_filter($r['mc'], fn ($m) => $m['given'] !== null && ! $m['ok']))
            + count(array_filter($cloze, fn ($q) => count(array_filter($q['parts'], fn ($p) => $p['given'] !== null && ! $p['ok'])) > 0));
        $grade = $a->finalGrade(AcademicExams::openMax($bank));
        $num = fn ($v) => $v === null ? '—' : rtrim(rtrim(number_format((float) $v, 2), '0'), '.');
        $open = [];
        foreach ($r['open'] as $i => $q) {
            $open[] = ['q' => $q['q'], 'given' => $q['given'], 'score' => $a->open_scores['op'.$i] ?? null];
        }
        // Las claves de las abiertas usan el índice del banco; readable() las entrega en el mismo orden del banco.
        $idx = array_keys($bank['open']);
        foreach ($open as $k => $o) {
            $open[$k]['score'] = $a->open_scores['op'.$idx[$k]] ?? null;
        }

        return [
            'feedback' => (string) $a->feedback, 'timeline' => $a->timeline(), 'a' => $a, 'course' => $a->course, 'status' => $a->status, 'start' => $lima($a->started_at), 'end' => $lima($a->submitted_at),
            'mc' => $r['mc'], 'cloze' => $cloze, 'open' => $open, 'mcOk' => count(array_filter($r['mc'], fn ($m) => $m['ok'])), 'mcN' => count($r['mc']),
            'wrong' => $wrong, 'penalty' => AcademicExams::PENALTY, 'clOk' => $clozeOk, 'clN' => $clozeSpaces, 'auto' => $num($a->auto_score), 'autoMax' => $num($a->auto_max), 'grade' => $grade === null ? null : $num($grade),
            'duration' => $a->durationLabel(), 'inc' => count(array_filter($a->timeline(), fn ($e) => $e['incident'])), 'num' => $num,
        ];
    }

    public function download(AcademicExamAttempt $attempt, string $format)
    {
        abort_unless(in_array($format, ['word', 'pdf', 'excel'], true), 404);
        $d = $this->reportData($attempt);
        $name = 'RESPUESTAS_'.Str::upper(Str::slug($attempt->student_name, '_')).'_'.Str::upper(Str::slug($attempt->course->name, '_'));

        if ($format === 'pdf') {
            return Pdf::loadView('respuestas-export', $d + ['mode' => 'pdf'])->setPaper('a4', 'portrait')->download($name.'.pdf');
        }
        if ($format === 'word') {
            $html = view('respuestas-export', $d + ['mode' => 'word'])->render();

            return response($html, 200, ['Content-Type' => 'application/msword; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="'.$name.'.doc"']);
        }
        $rows = [['Sección', 'N.º', 'Pregunta', 'Respuesta del alumno', 'Respuesta correcta', 'Resultado / puntaje']];
        foreach ($d['mc'] as $i => $m) {
            $rows[] = ['Opción múltiple', $i + 1, $m['q'], $m['given'] ?? '(sin responder)', $m['correct'], $m['ok'] ? 'Correcta' : 'Incorrecta'];
        }
        foreach ($d['cloze'] as $i => $q) {
            foreach ($q['parts'] as $k => $p) {
                $rows[] = ['Listas desplegables', ($i + 1).'.'.($k + 1), $q['t'], $p['given'] ?? '(sin responder)', $p['correct'], $p['ok'] ? 'Correcta' : 'Incorrecta'];
            }
        }
        foreach ($d['open'] as $i => $o) {
            $rows[] = ['Pregunta abierta', $i + 1, $o['q'], $o['given'] !== '' ? $o['given'] : '(sin responder)', '', $o['score'] === null ? 'Sin calificar' : $o['score']];
        }
        $rows[] = [];
        $rows[] = ['Alumno', '', $attempt->student_name.' · '.$attempt->student_ref.' · '.$attempt->device()['label']];
        $rows[] = ['Resumen', '', 'Opción múltiple: '.$d['mcOk'].'/'.$d['mcN'].' · Espacios desplegables: '.$d['clOk'].'/'.$d['clN'].' · Automático: '.$d['auto'].'/'.$d['autoMax'].' · Nota final: '.($d['grade'] ?? 'pendiente').'/20'];
        $bin = SimpleXlsx::build('Respuestas', $rows, [18, 8, 60, 50, 50, 18]);

        return response($bin, 200, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'Content-Disposition' => 'attachment; filename="'.$name.'.xlsx"']);
    }

    protected function detailUrl(AcademicExamAttempt $a): string
    {
        return route('respuestas.alumno', $a);
    }

    public function excelPublic(Request $request)
    {
        return $this->excel($request);
    }

    public function gradePublic(Request $request, AcademicExamAttempt $attempt)
    {
        return $this->grade($request, $attempt);
    }
}
