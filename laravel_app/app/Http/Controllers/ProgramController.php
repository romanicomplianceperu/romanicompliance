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

        return view('programs.survey', [
            'program' => $program,
            'course' => $course,
            'ratings' => CourseSurvey::RATINGS,
            'done' => session('survey_done_'.$course->id, false),
        ]);
    }

    public function surveyStore(Request $request, string $edition)
    {
        [$program, $course] = $this->load($edition);

        $rules = ['role' => ['nullable', 'in:'.implode(',', \App\Support\ActivityPrograms::POSITIONS)], 'recommend' => ['required', 'in:1,0'],
            'most_useful' => ['nullable', 'string', 'max:1500'], 'to_improve' => ['nullable', 'string', 'max:1500'],
            'future_topics' => ['nullable', 'string', 'max:1000']];
        foreach (array_keys(CourseSurvey::RATINGS) as $key) {
            $rules['ratings.'.$key] = ['required', 'integer', 'between:1,5'];
        }
        $data = $request->validate($rules, [
            'ratings.*.required' => 'Valore todos los criterios del 1 al 5.',
            'ratings.*.between' => 'Valore todos los criterios del 1 al 5.',
            'recommend.required' => 'Indique si recomendaría el taller.',
        ]);

        abort_unless(CourseSurvey::ensureTable(), 503, 'La encuesta no está disponible en este momento. Intente más tarde.');

        CourseSurvey::create([
            'course_id' => $course->id,
            'role' => $data['role'] ?? null,
            'ratings' => array_map('intval', $data['ratings']),
            'recommend' => $data['recommend'] === '1',
            'most_useful' => $data['most_useful'] ?? null,
            'to_improve' => $data['to_improve'] ?? null,
            'future_topics' => $data['future_topics'] ?? null,
        ]);

        return redirect()->route('encuesta.show', $edition)->with('survey_done_'.$course->id, true);
    }
}
