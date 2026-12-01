<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GuestEnrollController extends Controller
{
    /**
     * Inicio rápido sin cuenta: crea (o reutiliza) un usuario liviano a
     * partir del nombre y, opcionalmente, el correo. Reutiliza exactamente
     * el mismo motor de inscripción/progreso/certificados que ya usa el
     * resto de la plataforma, en vez de duplicar lógica para invitados.
     */
    public function start(Request $request, Course $course)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'position' => ['nullable', 'string', 'max:100'],
            'position_other' => ['nullable', 'string', 'max:100'],
            'mode' => ['nullable', 'in:individual,grupal'],
            'members' => ['required_if:mode,grupal', 'nullable', 'array', 'min:2'],
            'members.*.name' => ['required_with:members', 'string', 'max:255'],
            'members.*.role' => ['required_with:members', 'string', 'max:120'],
        ]);

        $positionLabel = null;
        if (! empty($data['position'])) {
            $positionLabel = $data['position'] === 'Otro' && ! empty($data['position_other'])
                ? $data['position_other']
                : $data['position'];
        }

        $user = $request->user();

        if ($user && $user->is_guest) {
            // Ya existe una sesión de invitado activa (cookie "recordarme" de
            // una visita anterior). Si el nombre o correo recién escritos no
            // coinciden con esa identidad, no la reutilizamos en silencio:
            // probablemente es otra persona en el mismo navegador/dispositivo.
            $sameEmail = ! empty($data['email']) && $user->email === $data['email'];
            $sameName = Str::lower(trim($data['full_name'])) === Str::lower($user->name);

            if (! $sameEmail && ! $sameName) {
                $user = null;
            }
        }

        if (! $user) {
            $user = $data['email'] ?? null
                ? User::where('email', $data['email'])->first()
                : null;

            if (! $user) {
                $user = User::create([
                    'name' => Str::title(Str::lower(trim($data['full_name']))),
                    'email' => $data['email'] ?: 'invitado-'.Str::random(12).'@guest.romanicompliance.com',
                    'role' => 'student',
                    'is_guest' => true,
                    'email_verified_at' => now(),
                ]);
            }

            Auth::login($user, remember: true);
        }

        if ($positionLabel && $user->title !== $positionLabel) {
            $user->update(['title' => $positionLabel]);
        }

        $course->enrollments()->firstOrCreate(
            ['user_id' => $user->id],
            ['status' => 'active', 'progress_percent' => 0]
        );

        if (($data['mode'] ?? 'individual') === 'grupal') {
            $members = collect($data['members'])->map(fn ($member) => [
                'name' => trim($member['name']),
                'role' => trim($member['role']),
            ])->values()->all();
            session([
                'course_group_'.$course->id => [
                    'code' => 'GRP-'.strtoupper(Str::random(5)),
                    'members' => $members,
                ],
            ]);
        } else {
            session()->forget('course_group_'.$course->id);
        }

        // Acceso directo a la evaluación (/examen-rapido-…): se salta la bienvenida del curso.
        if ($request->input('next') === 'examen' && $course->exam) {
            return redirect()->route('exams.show', $course);
        }

        return redirect()->route('courses.show', ['course' => $course, 'bienvenida' => 1]);
    }
}
