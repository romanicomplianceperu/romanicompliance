<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\AcademicExamAdminController;
use App\Models\AcademicCourse;
use App\Models\AcademicExamAttempt;
use App\Support\AcademicExams;
use Illuminate\Http\Request;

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
            'a' => $attempt, 'readable' => $readable, 'openMax' => AcademicExams::OPEN_MAX,
            'grade' => $attempt->finalGrade(AcademicExams::openMax($bank)), 'nextUrl' => $this->nextPending($attempt) ? '1' : null,
        ]));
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
