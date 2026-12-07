<?php

namespace App\Http\Controllers;

use App\Models\AcademicCourse;
use App\Models\AcademicDelivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Página abierta (sin sesión ni contraseña) para ver y descargar las entregas de los cursos. No se enlaza desde el sitio ni se indexa. */
class PublicDeliveryController extends Controller
{
    public function index(Request $request)
    {
        AcademicDelivery::ensureTable();

        $courseId = (int) $request->query('curso');
        $q = trim((string) $request->query('q'));

        $deliveries = AcademicDelivery::with('course.university')
            ->when($courseId, fn ($qb) => $qb->where('academic_course_id', $courseId))
            ->when($q !== '', fn ($qb) => $qb->where(fn ($w) => $w->where('student_name', 'like', '%'.$q.'%')->orWhere('file_name', 'like', '%'.$q.'%')->orWhere('comments', 'like', '%'.$q.'%')))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $courses = AcademicCourse::with('university')->orderBy('university_id')->orderBy('name')->get();
        $counts = AcademicDelivery::selectRaw('academic_course_id, count(*) as n')->groupBy('academic_course_id')->pluck('n', 'academic_course_id');

        return response()
            ->view('entregas', compact('deliveries', 'courses', 'counts', 'courseId', 'q'))
            ->header('X-Robots-Tag', 'noindex, nofollow, noarchive');
    }

    public function download(AcademicDelivery $delivery)
    {
        abort_unless(Storage::disk('local')->exists($delivery->file_path), 404);

        $ext = $delivery->extension();
        $last = Str::slug(Str::before($delivery->student_name, ',') ?: 'entrega', '_');
        $first = Str::slug(trim(Str::after($delivery->student_name, ',')), '_');
        $name = Str::upper(trim($last.($first ? '_'.$first : ''), '_')).($ext ? '.'.$ext : '');

        return Storage::disk('local')->download($delivery->file_path, $name, ['X-Robots-Tag' => 'noindex']);
    }
}
