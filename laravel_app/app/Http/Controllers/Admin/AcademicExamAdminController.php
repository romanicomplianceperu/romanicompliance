<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicCourse;
use App\Models\AcademicExamAttempt;
use App\Support\AcademicExams;
use App\Support\SimpleXlsx;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AcademicExamAdminController extends Controller
{
    protected function openMax(AcademicExamAttempt $a): float
    {
        return AcademicExams::openMax(AcademicExams::bank($a->course->slug));
    }

    protected function query(Request $r)
    {
        AcademicExamAttempt::ensureTable();
        $courseId = (int) $r->query('course');
        $q = trim((string) $r->query('q'));

        return AcademicExamAttempt::with('course.university')
            ->whereHas('course', fn ($c) => $c->whereIn('slug', array_keys(AcademicExams::COURSES)))
            ->when($courseId, fn ($b) => $b->where('academic_course_id', $courseId))
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w->where('student_name', 'like', "%$q%")->orWhere('student_ref', 'like', "%$q%")))
            ->orderByRaw("case status when 'enviado' then 0 when 'en_curso' then 1 else 2 end")
            ->orderBy('student_name');
    }

    public function index(Request $request)
    {
        $attempts = $this->query($request)->paginate(60)->withQueryString();
        $courses = AcademicCourse::whereIn('slug', array_keys(AcademicExams::COURSES))->orderBy('name')->get();

        return view('admin.academico.examenes', [
            'attempts' => $attempts, 'courses' => $courses, 'courseId' => (int) $request->query('course'), 'q' => trim((string) $request->query('q')),
            'windows' => $courses->mapWithKeys(fn ($c) => [$c->slug => AcademicExams::window($c->slug)]),
        ]);
    }

    public function schedule(Request $request, string $slug)
    {
        abort_unless(AcademicExams::has($slug), 404);
        $d = $request->validate([
            'mode' => ['required', 'in:horario,abierto,cerrado'],
            'start' => ['required', 'date_format:H:i'], 'end' => ['required', 'date_format:H:i', 'after:start'],
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        AcademicExams::saveSettings($slug, ['mode' => $d['mode'], 'start' => $d['start'], 'end' => $d['end'], 'date' => $d['date'] ?? '']);

        return back()->with('success', 'Horario del examen guardado.');
    }

    public function show(AcademicExamAttempt $attempt)
    {
        $attempt->load('course.university');
        $bank = AcademicExams::bank($attempt->course->slug);
        $readable = $attempt->layout ? AcademicExams::readable($bank, $attempt->layout, $attempt->answers ?? []) : null;

        return view('admin.academico.examen-detalle', [
            'a' => $attempt, 'readable' => $readable, 'openMax' => AcademicExams::OPEN_MAX, 'grade' => $attempt->finalGrade($this->openMax($attempt)),
            'nextUrl' => $this->nextPending($attempt) ? '1' : null,
        ]);
    }

    public function grade(Request $request, AcademicExamAttempt $attempt)
    {
        $max = AcademicExams::OPEN_MAX;
        $scores = [];
        $wantsNext = $request->boolean('siguiente');
        foreach ((array) $request->input('scores', []) as $k => $v) {
            if (preg_match('/^op\d{1,2}$/', (string) $k) && $v !== null && $v !== '' && is_numeric($v)) {
                $scores[$k] = max(0, min($max, round((float) $v, 2)));
            }
        }
        $attempt->open_scores = $scores;
        $attempt->feedback = filled($request->input('feedback')) ? Str::limit(trim((string) $request->input('feedback')), 1500, '') : null;
        $attempt->save();

        if ($wantsNext && ($next = $this->nextPending($attempt))) {
            return redirect($this->detailUrl($next))->with('success', 'Calificación guardada. Este es el siguiente alumno por calificar.');
        }

        return back()->with('success', $wantsNext ? 'Calificación guardada. No quedan más alumnos por calificar.' : 'Calificación guardada.');
    }

    /** Siguiente intento enviado del mismo curso al que todavía le faltan abiertas por calificar. */
    protected function nextPending(AcademicExamAttempt $current): ?AcademicExamAttempt
    {
        return AcademicExamAttempt::where('academic_course_id', $current->academic_course_id)
            ->where('status', 'enviado')->where('id', '!=', $current->id)
            ->orderBy('student_name')->get()
            ->first(fn ($a) => count($a->open_scores ?? []) < count(AcademicExams::bank($a->course->slug)['open']));
    }

    protected function detailUrl(AcademicExamAttempt $a): string
    {
        return route('admin.exams.show', $a);
    }

    public function destroy(AcademicExamAttempt $attempt)
    {
        $attempt->delete();

        return redirect()->route('admin.exams.index')->with('success', 'Intento eliminado: el alumno podrá rendir el examen de nuevo.');
    }

    public function excel(Request $request)
    {
        $rows = $this->query($request)->get();
        $data = [['N.º', 'Alumno', 'Correo o código', 'Curso', 'Estado', 'Inicio', 'Envío', 'Duración', 'Incidencias', 'Puntaje automático', 'Máx. automático', 'Abiertas (de '.(int) AcademicExams::OPEN_MAX.' c/u)', 'Nota (0 a 20)']];
        foreach ($rows as $i => $a) {
            $open = array_sum(array_map('floatval', $a->open_scores ?? []));
            $data[] = [$i + 1, $a->student_name, $a->student_ref, $a->course->name ?? '', $a->status, $a->started_at?->format('d/m/Y H:i') ?? '', $a->submitted_at?->format('d/m/Y H:i') ?? '', $a->durationLabel(), (int) $a->infractions, $a->auto_score === null ? null : (float) $a->auto_score, $a->auto_max === null ? null : (float) $a->auto_max, $a->status === 'enviado' ? (float) $open : null, $a->finalGrade($this->openMax($a))];
        }
        $bin = SimpleXlsx::build('Examen final', $data, [6, 32, 28, 28, 12, 17, 17, 14, 12, 14, 12, 14, 12]);

        return response($bin, 200, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'Content-Disposition' => 'attachment; filename="EXAMEN_FINAL_'.now()->format('Ymd').'.xlsx"']);
    }
}
