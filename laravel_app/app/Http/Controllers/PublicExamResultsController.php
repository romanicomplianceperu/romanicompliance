<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\AcademicExamAdminController;
use App\Models\AcademicCourse;
use App\Models\AcademicExamAttempt;
use App\Support\AcademicExams;
use Illuminate\Http\Request;

/**
 * Página abierta (sin sesión) en /respuestas: intentos de examen enviados con sus respuestas, incidencias y calificación
 * de las abiertas. No muestra las respuestas correctas ni los criterios, para no filtrar la clave del examen. No se indexa.
 */
class PublicExamResultsController extends AcademicExamAdminController
{
    public function index(Request $request)
    {
        AcademicExamAttempt::ensureTable();
        $all = $request->query('estado') === 'todos';
        $courseId = (int) $request->query('curso');
        $q = trim((string) $request->query('q'));

        $attempts = AcademicExamAttempt::with('course.university')
            ->when(! $all, fn ($b) => $b->where('status', 'enviado'))
            ->when($courseId, fn ($b) => $b->where('academic_course_id', $courseId))
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w->where('student_name', 'like', "%$q%")->orWhere('student_ref', 'like', "%$q%")))
            ->orderBy('student_name')->get();

        $details = [];
        foreach ($attempts as $a) {
            $bank = AcademicExams::bank($a->course->slug);
            $details[$a->id] = $a->layout ? AcademicExams::readable($bank, $a->layout, $a->answers ?? []) : null;
        }
        $courses = AcademicCourse::whereIn('slug', array_keys(AcademicExams::COURSES))->orderBy('name')->get();

        return response()->view('respuestas', [
            'attempts' => $attempts, 'details' => $details, 'courses' => $courses, 'courseId' => $courseId, 'q' => $q, 'all' => $all,
            'openMax' => AcademicExams::OPEN_MAX,
        ])->header('X-Robots-Tag', 'noindex, nofollow, noarchive')->header('Cache-Control', 'no-store');
    }

    public function excelPublic(Request $request)
    {
        return $this->excel($request);
    }

    public function gradePublic(Request $request, AcademicExamAttempt $attempt)
    {
        $this->grade($request, $attempt);

        return redirect()->to(route('respuestas', request()->only('curso', 'estado', 'q')).'#a'.$attempt->id)->with('success', 'Calificación guardada.');
    }
}
