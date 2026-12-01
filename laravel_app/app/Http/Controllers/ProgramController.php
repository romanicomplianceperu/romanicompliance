<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSurvey;
use App\Support\ActivityPrograms;
use Illuminate\Http\Request;

/** Examen rápido y encuesta anónima de cada edición del programa (p. ej. /examen-rapido-arequipa). */
class ProgramController extends Controller
{
    private function load(string $edition): array
    {
        $program = ActivityPrograms::find($edition);
        abort_unless($program, 404);
        $course = Course::with('exam.questions', 'modules.lessons')->where('slug', $program['course'])->where('is_published', true)->first();
        abort_unless($course, 404);

        return [$program, $course];
    }

    /** Página pública de acceso directo a la evaluación: se identifica y rinde el examen. */
    public function quickExam(Request $request, string $edition)
    {
        [$program, $course] = $this->load($edition);
        $user = $request->user();
        $enrolled = $user && $course->isEnrolledBy($user);

        return view('programs.quick-exam', [
            'program' => $program,
            'course' => $course,
            'exam' => $course->exam,
            'enrolled' => $enrolled,
        ]);
    }

    public function survey(string $edition)
    {
        [$program, $course] = $this->load($edition);

        return view('programs.survey', ['program' => $program, 'course' => $course]);
    }

    /** Primera calificación (estrellas de la tarjeta): crea la respuesta anónima y la recuerda en la sesión. */
    public function rate(Request $request, string $edition)
    {
        [$program, $course] = $this->load($edition);
        $data = $request->validate(['overall' => ['required', 'integer', 'between:1,5']]);
        abort_unless(CourseSurvey::ensureTable(), 503, 'La encuesta no está disponible en este momento.');

        $row = $this->currentRow($course);
        $ratings = array_merge($row?->ratings ?? [], [CourseSurvey::OVERALL => (int) $data['overall']]);
        if ($row) {
            $row->update(['ratings' => $ratings]);
        } else {
            $row = CourseSurvey::create(['course_id' => $course->id, 'ratings' => $ratings]);
            session(['survey_row_'.$course->id => $row->id]);
        }

        return response()->json(['ok' => true]);
    }

    /** Aspectos adicionales (ventana emergente): completa la misma respuesta anónima. */
    public function surveyStore(Request $request, string $edition)
    {
        [$program, $course] = $this->load($edition);

        $rules = ['recommend' => ['nullable', 'in:1,0'], 'most_useful' => ['nullable', 'string', 'max:1500'], 'to_improve' => ['nullable', 'string', 'max:1500']];
        foreach (array_keys(CourseSurvey::RATINGS) as $key) {
            $rules['ratings.'.$key] = ['nullable', 'integer', 'between:1,5'];
        }
        $data = $request->validate($rules);
        abort_unless(CourseSurvey::ensureTable(), 503, 'La encuesta no está disponible en este momento.');

        $row = $this->currentRow($course);
        $ratings = array_merge($row?->ratings ?? [], array_map('intval', array_filter($data['ratings'] ?? [], fn ($v) => $v !== null && $v !== '')));
        $attrs = [
            'ratings' => $ratings,
            'recommend' => isset($data['recommend']) ? $data['recommend'] === '1' : ($row?->recommend),
            'most_useful' => $data['most_useful'] ?? $row?->most_useful,
            'to_improve' => $data['to_improve'] ?? $row?->to_improve,
        ];
        if ($row) {
            $row->update($attrs);
        } else {
            $row = CourseSurvey::create($attrs + ['course_id' => $course->id]);
            session(['survey_row_'.$course->id => $row->id]);
        }

        return response()->json(['ok' => true]);
    }

    private function currentRow(Course $course): ?CourseSurvey
    {
        $id = session('survey_row_'.$course->id);

        return $id ? CourseSurvey::where('course_id', $course->id)->find($id) : null;
    }
}
