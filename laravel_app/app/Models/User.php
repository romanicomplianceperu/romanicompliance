<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'slug',
        'email',
        'phone',
        'password',
        'google_id',
        'avatar',
        'role',
        'is_guest',
        'title',
        'bio',
        'photo',
        'credentials',
        'linkedin_url',
        'is_team_member',
        'team_rank',
        'team_order',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_team_member' => 'boolean',
            'is_guest' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function hasCompletedPhoneProfile(): bool
    {
        return ! empty($this->phone);
    }

    public function displayPhoto(): ?string
    {
        // Denis Romani: foto nueva, sin fondo y centrada en el rostro.
        if ($this->email === 'denis@romanicompliance.com') {
            return asset('images/denis-romani-avatar.webp').'?v=2';
        }
        if (env('VERCEL') && \App\Support\BundledFiles::hasTeamPhoto($this->photo)) {
            return asset('storage/'.$this->photo);
        }
        if ($this->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->photo)) {
            return asset('storage/'.$this->photo);
        }

        return $this->avatar;
    }

    public function credentialsList(): array
    {
        return $this->credentials
            ? array_map('trim', explode(',', $this->credentials))
            : [];
    }

    public function scopeTeamMembers($query)
    {
        return $query->where('is_team_member', true)->orderBy('team_order');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function courseQuestions(): HasMany
    {
        return $this->hasMany(CourseQuestion::class);
    }

    public function isGuest(): bool
    {
        return (bool) $this->is_guest;
    }

    /**
     * Heurística simple de género por nombre de pila, solo para elegir
     * "Bienvenido"/"Bienvenida" en saludos. No es exacta; ante la duda
     * usa la forma masculina como neutra.
     */
    public function greetingWord(): string
    {
        $first = \Illuminate\Support\Str::of(explode(' ', trim($this->name))[0] ?? '')->lower()->ascii()->toString();

        $female = ['rosario', 'laura', 'maria', 'ana', 'carmen', 'lucia', 'sofia', 'valentina', 'camila',
            'daniela', 'gabriela', 'alejandra', 'andrea', 'patricia', 'claudia', 'monica', 'sandra',
            'karen', 'diana', 'paola', 'fiorella', 'milagros', 'jazmin', 'katherine', 'melissa', 'carla',
            'natalia', 'veronica', 'silvia', 'teresa', 'rosa', 'elena', 'julia', 'kyra', 'alejandra'];
        $maleEndingInA = ['joshua', 'noa', 'luca', 'matias', 'elias', 'jonas', 'tobias'];

        if (in_array($first, $female, true)) {
            return 'Bienvenida';
        }

        if (str_ends_with($first, 'a') && ! in_array($first, $maleEndingInA, true)) {
            return 'Bienvenida';
        }

        return 'Bienvenido';
    }

    /** Correo para mostrar: el de contacto si el usuario es un invitado con correo ajeno. */
    public function displayEmail(): string
    {
        return $this->attributes['contact_email'] ?? $this->email;
    }
}
