<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Admin\AcademicDeliveryController;
use App\Models\AcademicCourse;
use App\Models\AcademicDelivery;
use Illuminate\Http\Request;

/**
 * Página abierta (sin sesión ni contraseña) en /entregas: ver, calificar y descargar (archivos, Excel y PDF con notas).
 * Reutiliza la lógica del panel admin. No se enlaza desde el sitio ni se indexa.
 */
class PublicDeliveryController extends AcademicDeliveryController
{
    public function index(Request $request)
    {
        AcademicDelivery::ensureTable();

        $courseId = (int) $request->query('course');
        $q = trim((string) $request->query('q'));
        $sort = $request->query('sort') === 'recent' ? 'recent' : 'alpha';

        $deliveries = $this->query($request, $sort === 'alpha')->paginate(40)->withQueryString();
        $all = $this->query($request, true)->get(['id', 'grade']);
        $graded = $all->whereNotNull('grade');
        $stats = ['total' => $all->count(), 'graded' => $graded->count(), 'avg' => $graded->count() ? $graded->avg('grade') : null];

        $courses = AcademicCourse::with('university')->orderBy('university_id')->orderBy('name')->get();
        $counts = AcademicDelivery::selectRaw('academic_course_id, count(*) as n')->groupBy('academic_course_id')->pluck('n', 'academic_course_id');

        return response()
            ->view('entregas', compact('deliveries', 'courses', 'counts', 'courseId', 'q', 'sort', 'stats'))
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }
}
