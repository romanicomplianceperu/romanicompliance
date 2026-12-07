<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicCourse;
use App\Models\AcademicDelivery;
use App\Support\SimpleXlsx;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AcademicDeliveryController extends Controller
{
    protected function query(Request $request, bool $alphabetical)
    {
        $courseId = (int) $request->query('course');
        $q = trim((string) $request->query('q'));

        $query = AcademicDelivery::with('course.university')
            ->when($courseId, fn ($qb) => $qb->where('academic_course_id', $courseId))
            ->when($q !== '', fn ($qb) => $qb->where(fn ($w) => $w->where('student_name', 'like', '%'.$q.'%')->orWhere('surnames', 'like', '%'.$q.'%')->orWhere('names', 'like', '%'.$q.'%')->orWhere('file_name', 'like', '%'.$q.'%')->orWhere('comments', 'like', '%'.$q.'%')));

        return $alphabetical ? $query->orderBy('surnames')->orderBy('names')->orderByDesc('id') : $query->latest();
    }

    public function index(Request $request)
    {
        AcademicDelivery::ensureTable();

        $courseId = (int) $request->query('course');
        $q = trim((string) $request->query('q'));
        $sort = $request->query('sort') === 'recent' ? 'recent' : 'alpha';

        $deliveries = $this->query($request, $sort === 'alpha')->paginate(50)->withQueryString();
        $all = $this->query($request, true)->get(['id', 'grade']);
        $graded = $all->whereNotNull('grade');
        $stats = ['total' => $all->count(), 'graded' => $graded->count(), 'avg' => $graded->count() ? $graded->avg('grade') : null];

        $courses = AcademicCourse::with('university')->orderBy('university_id')->orderBy('name')->get();
        $counts = AcademicDelivery::selectRaw('academic_course_id, count(*) as n')->groupBy('academic_course_id')->pluck('n', 'academic_course_id');

        return view('admin.academico.entregas', compact('deliveries', 'courses', 'counts', 'courseId', 'q', 'sort', 'stats'));
    }

    /** Guarda nota, retroalimentación y la corrección del nombre (apellidos / nombres) de una entrega. */
    public function update(Request $request, AcademicDelivery $delivery)
    {
        $data = $request->validate([
            'grade' => ['nullable', 'numeric', 'min:0', 'max:'.AcademicDelivery::MAX_GRADE],
            'feedback' => ['nullable', 'string', 'max:1500'],
            'surnames' => ['nullable', 'string', 'max:120'],
            'names' => ['nullable', 'string', 'max:120'],
        ], [
            'grade.numeric' => 'La nota debe ser un número.',
            'grade.min' => 'La nota no puede ser menor que 0.',
            'grade.max' => 'La nota máxima es '.AcademicDelivery::MAX_GRADE.'.',
        ]);

        if (array_key_exists('grade', $data) || $request->has('grade')) {
            $delivery->grade = ($data['grade'] ?? null) === null ? null : round((float) $data['grade'], 2);
            $delivery->graded_at = $delivery->grade === null ? null : now();
        }
        if ($request->has('feedback')) {
            $delivery->feedback = filled($data['feedback'] ?? null) ? trim($data['feedback']) : null;
        }
        if (filled($data['surnames'] ?? null)) {
            $delivery->surnames = mb_strtoupper(Str::of($data['surnames'])->squish()->toString());
            $delivery->names = mb_strtoupper(Str::of($data['names'] ?? '')->squish()->toString());
        }
        $delivery->save();

        return response()->json(['ok' => true, 'grade' => $delivery->gradeLabel(), 'name' => $delivery->displayName()]);
    }

    public function download(AcademicDelivery $delivery)
    {
        abort_unless(Storage::disk('local')->exists($delivery->file_path), 404);

        $ext = $delivery->extension();
        $name = Str::upper(Str::slug($delivery->surnames.' '.$delivery->names, '_')).($ext ? '.'.$ext : '');

        return Storage::disk('local')->download($delivery->file_path, $name);
    }

    public function destroy(AcademicDelivery $delivery)
    {
        Storage::disk('local')->delete($delivery->file_path);
        $delivery->delete();

        return back()->with('success', 'Entrega eliminada.');
    }

    /** Filas ordenadas por curso y apellidos, para Excel y PDF. */
    private function reportRows(Request $request)
    {
        AcademicDelivery::ensureTable();

        return $this->query($request, true)->get()->sortBy(fn ($d) => ($d->course->name ?? '').'|'.$d->surnames.'|'.$d->names)->values();
    }

    private function reportTitle(Request $request): string
    {
        $c = (int) $request->query('course') ? AcademicCourse::with('university')->find((int) $request->query('course')) : null;

        return $c ? ($c->university->short_name ?? '').' · '.$c->name : 'Todos los cursos';
    }

    public function excel(Request $request)
    {
        $rows = $this->reportRows($request);
        $data = [['N.º', 'Apellidos', 'Nombres', 'Curso', 'Archivo', 'Fecha de entrega', 'Nota', 'Retroalimentación', 'Comentario del alumno']];
        foreach ($rows as $i => $d) {
            $data[] = [$i + 1, $d->surnames, $d->names, $d->course->name ?? '', $d->file_name, $d->created_at->format('d/m/Y H:i'), $d->grade === null ? null : (float) $d->grade, $d->feedback, $d->comments];
        }
        $bin = SimpleXlsx::build('Notas', $data, [6, 28, 26, 30, 34, 18, 8, 36, 36]);
        $name = 'NOTAS_'.Str::upper(Str::slug($this->reportTitle($request), '_')).'_'.now()->format('Ymd').'.xlsx';

        return response($bin, 200, ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'Content-Disposition' => 'attachment; filename="'.$name.'"']);
    }

    public function pdf(Request $request)
    {
        $rows = $this->reportRows($request);
        $graded = $rows->whereNotNull('grade');
        $pdf = Pdf::loadView('admin.academico.entregas-pdf', [
            'rows' => $rows,
            'title' => $this->reportTitle($request),
            'avg' => $graded->count() ? $graded->avg('grade') : null,
            'gradedCount' => $graded->count(),
            'now' => now(),
        ])->setPaper('a4', 'portrait');
        $name = 'NOTAS_'.Str::upper(Str::slug($this->reportTitle($request), '_')).'_'.now()->format('Ymd').'.pdf';

        return $pdf->download($name);
    }
}
