<?php

namespace App\Http\Controllers\Learning;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\LessonNote;
use App\Models\LessonProgress;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    public function resource(Request $request, Lesson $lesson)
    {
        abort_unless($lesson->file_path && $lesson->module->course->is_published, 404);
        abort_if($lesson->module->course->isClosed() && ! $request->user()?->isAdmin(), 403, 'Este curso está cerrado por ahora.');
        $name = \Illuminate\Support\Str::of($lesson->title)->replace('·', '-')->ascii()->replaceMatches('/[\\\\\/:*?"<>|]+/', '')->squish()->toString();
        $ext = strtolower(pathinfo($lesson->file_path, PATHINFO_EXTENSION));

        // Archivos incluidos en el repositorio (database/content): se sirven desde allí, sin depender del disco.
        $bundled = \App\Support\BundledFiles::path($lesson->file_path);
        if ($bundled) {
            return $request->boolean('descargar') ? response()->download($bundled, $name.'.'.$ext) : response()->file($bundled);
        }

        $path = storage_path('app/public/'.$lesson->file_path);
        if (is_file($path)) {
            return $request->boolean('descargar') ? response()->download($path, $name.'.'.$ext) : response()->file($path);
        }

        // Disco remoto (bucket S3 en Vercel).
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        abort_unless($disk->exists($lesson->file_path), 404);

        return $request->boolean('descargar') ? $disk->download($lesson->file_path, $name.'.'.$ext) : redirect()->away($disk->url($lesson->file_path));
    }

    public function show(Request $request, Lesson $lesson)
    {
        $course = $lesson->module->course;
        $user = $request->user();
        abort_if($course->isClosed() && ! $user?->isAdmin(), 403, 'Este curso está cerrado por ahora.');

        abort_unless($course->isEnrolledBy($user) || $user->isAdmin(), 403, 'Debes inscribirte en el curso para ver esta lección.');

        $course->load('modules.lessons', 'exam', 'project.company', 'instructor');

        $flatLessons = $course->modules->flatMap->lessons->values();
        $currentIndex = $flatLessons->search(fn ($l) => $l->id === $lesson->id);
        $previousLesson = $currentIndex > 0 ? $flatLessons->get($currentIndex - 1) : null;
        $nextLesson = $flatLessons->get($currentIndex + 1);

        $completedLessonIds = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $flatLessons->pluck('id'))
            ->pluck('lesson_id');

        // Todas las lecciones quedan libres de navegar; solo el certificado
        // se bloquea hasta completar el curso.
        $lockedLessonIds = collect();

        $isCompleted = $completedLessonIds->contains($lesson->id);

        $totalLessons = $flatLessons->count();
        $progressPercent = $totalLessons > 0 ? (int) round(($completedLessonIds->count() / $totalLessons) * 100) : 0;

        $certificate = $course->certificates()->where('user_id', $user->id)->whereNull('revoked_at')->first();
        $pendingCertificate = ! $certificate && $course->hasPassedExamFor($user);

        $myNotes = LessonNote::where('user_id', $user->id)
            ->whereIn('lesson_id', $flatLessons->pluck('id'))
            ->pluck('content', 'lesson_id');

        $view = $course->project ? 'courses.lesson-project' : 'courses.lesson';

        return view($view, compact(
            'course', 'lesson', 'previousLesson', 'nextLesson', 'completedLessonIds', 'lockedLessonIds', 'isCompleted', 'progressPercent', 'certificate', 'pendingCertificate', 'myNotes'
        ));
    }

    public function complete(Request $request, Lesson $lesson)
    {
        $course = $lesson->module->course;
        $user = $request->user();
        $enrollment = $course->enrollmentFor($user);

        abort_unless($enrollment, 403, 'Debes inscribirte en el curso para completar esta lección.');

        LessonProgress::firstOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['completed_at' => now()]
        );

        $this->recalculateProgress($course, $enrollment);

        $nextLesson = $course->nextLessonFor($user);
        if ($nextLesson && $nextLesson->id !== $lesson->id) {
            return redirect()->route('lessons.show', $nextLesson)->with('success', 'Lección completada.');
        }

        return redirect()->route('courses.show', $course)->with('success', '¡Has completado todas las lecciones del curso!');
    }

    private function recalculateProgress($course, $enrollment): void
    {
        $totalLessons = $course->lessons()->count();
        $completedLessons = LessonProgress::where('user_id', $enrollment->user_id)
            ->whereIn('lesson_id', $course->lessons()->pluck('id'))
            ->count();

        $percent = $totalLessons > 0 ? (int) round(($completedLessons / $totalLessons) * 100) : 0;

        $enrollment->progress_percent = $percent;
        if ($percent >= 100 && ! $enrollment->completed_at) {
            $enrollment->status = 'completed';
            $enrollment->completed_at = now();
        }
        $enrollment->save();
    }
}
