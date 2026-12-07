<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicCourse;
use App\Models\AcademicDelivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AcademicDeliveryController extends Controller
{
    public function index(Request $request)
    {
        AcademicDelivery::ensureTable();

        $courseId = (int) $request->query('course');
        $q = trim((string) $request->query('q'));

        $deliveries = AcademicDelivery::with('course.university')
            ->when($courseId, fn ($qb) => $qb->where('academic_course_id', $courseId))
            ->when($q !== '', fn ($qb) => $qb->where(fn ($w) => $w->where('student_name', 'like', '%'.$q.'%')->orWhere('file_name', 'like', '%'.$q.'%')->orWhere('comments', 'like', '%'.$q.'%')))
            ->latest()
            ->paginate(40)
            ->withQueryString();

        $courses = AcademicCourse::with('university')->orderBy('university_id')->orderBy('name')->get();
        $counts = AcademicDelivery::selectRaw('academic_course_id, count(*) as n')->groupBy('academic_course_id')->pluck('n', 'academic_course_id');

        return view('admin.academico.entregas', compact('deliveries', 'courses', 'counts', 'courseId', 'q'));
    }

    public function download(AcademicDelivery $delivery)
    {
        abort_unless(Storage::disk('local')->exists($delivery->file_path), 404);

        $ext = $delivery->extension();
        $base = Str::slug(Str::before($delivery->student_name, ',') ?: 'entrega', '_');
        $first = Str::slug(trim(Str::after($delivery->student_name, ',')), '_');
        $name = Str::upper(trim($base.($first ? '_'.$first : ''), '_')).($ext ? '.'.$ext : '');

        return Storage::disk('local')->download($delivery->file_path, $name);
    }

    public function destroy(AcademicDelivery $delivery)
    {
        Storage::disk('local')->delete($delivery->file_path);
        $delivery->delete();

        return back()->with('success', 'Entrega eliminada.');
    }
}
