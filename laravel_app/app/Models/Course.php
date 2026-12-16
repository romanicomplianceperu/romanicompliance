<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'created_by',
        'instructor_id',
        'title',
        'slug',
        'description',
        'cover_image',
        'instructor_name',
        'duration_minutes',
        'is_published',
        'certificate_type',
        'certificate_price',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class, 'course_id')->orderBy('order');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function exam(): HasOne
    {
        return $this->hasOne(Exam::class);
    }

    public function project(): HasOne
    {
        return $this->hasOne(Project::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function lessons()
    {
        return Lesson::whereIn('module_id', $this->modules()->pluck('id'));
    }

    public function enrollmentFor(User $user): ?Enrollment
    {
        return $this->enrollments()->where('user_id', $user->id)->first();
    }

    public function isEnrolledBy(User $user): bool
    {
        return $this->enrollmentFor($user) !== null;
    }

    public function hasPassedExamFor(User $user): bool
    {
        return $this->exam !== null
            && $this->exam->attempts()->where('user_id', $user->id)->where('status', 'passed')->exists();
    }

    /**
     * 'none' | 'awaiting_payment' | 'processing' | 'issued'
     */
    public function certificateStageFor(User $user): string
    {
        if (($this->certificate_type ?? 'gratuita') !== 'opcional') {
            return 'none';
        }

        if ($this->certificates()->where('user_id', $user->id)->whereNull('revoked_at')->exists()) {
            return 'issued';
        }

        $enrollment = $this->enrollmentFor($user);

        if ($enrollment && $enrollment->certificate_payment_claimed_at) {
            return 'processing';
        }

        $courseCompleted = $enrollment && $enrollment->progress_percent >= 100;

        if ($courseCompleted || $this->hasPassedExamFor($user)) {
            return 'awaiting_payment';
        }

        return 'none';
    }

    /**
     * Cursos del programa de actividades con jueces y fiscales (Huánuco, Arequipa…): entran por
     * la pantalla de actividades, rinden una evaluación sin pasar por el pago de certificado y
     * el certificado lo emite el equipo según los criterios del Centro de Estudios.
     */
    public const ACTIVITY_PROGRAM_SLUGS = [
        'cuestiones-problematicas-lavado-activos',
        'cuestiones-problematicas-lavado-activos-arequipa',
    ];

    /** Cursos con el aspecto moderno del sitio (azul, Manrope) en lugar del dorado clásico. */
    public const MODERN_THEME_SLUGS = ['cuestiones-problematicas-lavado-activos-arequipa'];

    public function usesModernTheme(): bool
    {
        return in_array($this->slug, self::MODERN_THEME_SLUGS, true);
    }

    /** ¿Para inscribirse se pide un código de acceso? */
    public function requiresAccessCode(): bool
    {
        return (\App\Support\ActivityPrograms::forCourse($this)['access_code'] ?? null) !== null;
    }

    /**
     * Cursos cerrados: en la copia de Vercel solo están abiertos los de COURSES_OPEN (por defecto, el taller de Arequipa);
     * el resto se muestra con su nombre pero no se puede entrar. En Hostinger todos siguen abiertos.
     */
    public function isClosed(): bool
    {
        if (! env('VERCEL')) {
            return false;
        }
        $open = array_filter(array_map('trim', explode(',', (string) env('COURSES_OPEN', 'cuestiones-problematicas-lavado-activos-arequipa'))));

        return ! in_array($this->slug, $open, true);
    }

    public function isActivityProgram(): bool
    {
        return in_array($this->slug, self::ACTIVITY_PROGRAM_SLUGS, true);
    }

    /** Módulos con actividades interactivas (todos salvo los de «Material…»). */
    public function activityModules()
    {
        return $this->modules->reject(fn ($m) => str_starts_with((string) $m->title, 'Material'))->values();
    }

    /** Módulos de material descargable (títulos que empiezan por «Material»). */
    public function materialModules()
    {
        return $this->modules->filter(fn ($m) => str_starts_with((string) $m->title, 'Material'))->values();
    }

    public function lectiveHours(): int
    {
        return max(1, (int) ceil(($this->duration_minutes ?? 0) / 60));
    }

    public function nextLessonFor(User $user): ?Lesson
    {
        $completedLessonIds = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $this->lessons()->pluck('id'))
            ->pluck('lesson_id');

        foreach ($this->modules as $module) {
            foreach ($module->lessons as $lesson) {
                if (! $completedLessonIds->contains($lesson->id)) {
                    return $lesson;
                }
            }
        }

        return null;
    }
}
