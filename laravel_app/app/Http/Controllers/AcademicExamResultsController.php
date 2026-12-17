<?php

namespace App\Http\Controllers;

use App\Models\AcademicCourse;
use App\Models\AcademicExamAttempt;
use App\Models\AcademicUniversity;
use App\Support\AcademicExams;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Consulta de resultados por el alumno: con el correo (o código) con el que rindió el examen. */
class AcademicExamResultsController extends Controller
{
    public function lookup(Request $request, string $universitySlug, string $courseSlug)
    {
        abort_unless(AcademicExams::has($courseSlug) && AcademicExamAttempt::ensureTable(), 404);
        $university = AcademicUniversity::where('slug', $universitySlug)->firstOrFail();
        $course = AcademicCourse::where('university_id', $university->id)->where('slug', $courseSlug)->firstOrFail();
        $data = $request->validate(['results_ref' => ['required', 'string', 'max:80']], ['results_ref.required' => 'Escriba el correo con el que rindió el examen.']);
        [, $ref] = AcademicExams::identity($data['results_ref']);
        $a = AcademicExamAttempt::where('academic_course_id', $course->id)->where('ref_key', $ref)->latest('id')->first();
        if (! $a) {
            return redirect(route('academico.course', [$university->slug, $course->slug]).'#resultados')
                ->withErrors(['results_ref' => 'No encontramos un examen con ese correo en este curso. Escríbalo exactamente como lo escribió al rendir el examen.'])->withInput();
        }

        return redirect()->route('academico.results.show', $a->token);
    }

    private function state(AcademicExamAttempt $a): array
    {
        $w = AcademicExams::window($a->course->slug);
        $finished = in_array($a->status, ['enviado', 'expirado'], true);
        $reveal = $a->status === 'enviado' && ($w['mode'] === 'abierto' || ! $w['open']);
        $bank = AcademicExams::bank($a->course->slug);
        $graded = $a->status === 'enviado' && count($a->open_scores ?? []) >= count($bank['open']);

        return ['window' => $w, 'finished' => $finished, 'reveal' => $reveal, 'graded' => $graded];
    }

    public function show(string $token)
    {
        abort_unless(AcademicExamAttempt::ensureTable(), 503);
        $a = AcademicExamAttempt::where('token', $token)->firstOrFail();
        $a->load('course.university');
        if ($a->status === 'en_curso' && $a->isExpired()) {
            $a->status = 'expirado';
            $a->save();
        }
        $st = $this->state($a);
        $rep = app(PublicExamResultsController::class)->reportData($a);

        return response()->view('academico.exam.results', ['a' => $a, 'course' => $a->course, 'university' => $a->course->university, 'rep' => $rep] + $st)
            ->header('Cache-Control', 'no-store')->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function download(string $token)
    {
        $a = AcademicExamAttempt::where('token', $token)->firstOrFail();
        $a->load('course.university');
        $st = $this->state($a);
        abort_unless($st['reveal'] && $st['graded'], 403, 'La nota aún no está disponible.');
        $d = app(PublicExamResultsController::class)->reportData($a);

        return Pdf::loadView('respuestas-export', $d + ['mode' => 'pdf'])->setPaper('a4', 'portrait')
            ->download('MIS_RESULTADOS_'.Str::upper(Str::slug($a->course->name, '_')).'.pdf');
    }
}
