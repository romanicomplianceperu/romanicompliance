<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseGroup;
use App\Models\User;
use App\Support\ActivityPrograms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class GuestEnrollController extends Controller
{
    /**
     * Inicio rápido sin cuenta: crea (o reutiliza) un usuario liviano a partir del nombre y el
     * correo. Reutiliza el mismo motor de inscripción, progreso y certificados que el resto de
     * la plataforma. Está pensado para que CUALQUIER persona pueda registrarse, con sesión
     * iniciada o sin ella, con un correo nuevo o ya conocido.
     */
    public function start(Request $request, Course $course)
    {
        abort_if($course->isClosed() && ! $request->user()?->isAdmin(), 403, 'Este curso está cerrado por ahora.');
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'access_code' => ['nullable', 'string', 'max:60'],
            'position' => ['nullable', 'string', 'max:100'],
            'position_other' => ['nullable', 'string', 'max:100'],
            'mode' => ['nullable', 'in:individual,grupal'],
            'group_action' => ['nullable', 'in:crear,unirse'],
            'group_code' => ['nullable', 'string', 'max:20'],
            'group_member' => ['nullable', 'integer', 'min:0', 'max:200'],
            'members' => ['nullable', 'array', 'max:30'],
            'members.*.name' => ['nullable', 'string', 'max:255'],
            'members.*.role' => ['nullable', 'string', 'max:120'],
            'members.*.role_other' => ['nullable', 'string', 'max:120'],
        ], [
            'full_name.required' => 'Escriba su nombre y apellido.',
            'email.required' => 'Escriba su correo electrónico.',
            'email.email' => 'Escriba un correo electrónico válido.',
        ]);

        // Quien se une a un grupo ya creado entra con el código del grupo, que reemplaza al del curso.
        $joining = ($data['mode'] ?? 'individual') === 'grupal' && ($data['group_action'] ?? 'crear') === 'unirse';
        $group = null;
        if ($joining) {
            $group = CourseGroup::findByCode($course->id, $data['group_code'] ?? null);
            if (! $group) {
                throw ValidationException::withMessages(['group_code' => 'No encontramos un grupo con ese código. Revíselo o pídaselo a su compañero.']);
            }
        }

        // Si se eligió un nombre de la lista del grupo, se usa tal como lo escribió el representante.
        $picked = null;
        if ($group && isset($data['group_member']) && $data['group_member'] !== null) {
            $picked = collect($group->members ?? [])->values()->get((int) $data['group_member']);
            if ($picked) {
                $data['full_name'] = $picked['name'];
            }
        }

        // Código de acceso del curso (los administradores pueden entrar sin él para probar).
        if (! $joining && $course->requiresAccessCode() && ! ($request->user()?->isAdmin()) && ! ActivityPrograms::codeMatches($course, $data['access_code'] ?? null)) {
            throw ValidationException::withMessages(['access_code' => 'El código de acceso no es correcto.']);
        }

        $fullName = Str::of($data['full_name'])->squish()->toString();
        if (! $picked && (! str_contains($fullName, ' ') || mb_strlen($fullName) < 5)) {
            throw ValidationException::withMessages(['full_name' => 'Escriba su nombre y apellido.']);
        }
        if ($course->isActivityProgram()) {
            if (empty($data['position']) || ! in_array($data['position'], ActivityPrograms::POSITIONS, true)) {
                throw ValidationException::withMessages(['position' => 'Seleccione su cargo.']);
            }
            if ($data['position'] === 'Otro' && blank($data['position_other'] ?? null)) {
                throw ValidationException::withMessages(['position_other' => 'Indique cuál es su cargo.']);
            }
        }

        $email = Str::lower(trim($data['email']));
        $positionLabel = null;
        if (! empty($data['position'])) {
            $positionLabel = $data['position'] === 'Otro' && ! empty($data['position_other'])
                ? trim($data['position_other'])
                : $data['position'];
        }

        $user = $this->resolveUser($request, $fullName, $email);

        // El cargo solo se guarda en invitados: una cuenta real conserva su propio cargo (p. ej. el del capacitador).
        if ($positionLabel && $user->is_guest && $user->title !== $positionLabel) {
            $user->update(['title' => $positionLabel]);
        }

        $course->enrollments()->firstOrCreate(
            ['user_id' => $user->id],
            ['status' => 'active', 'progress_percent' => 0]
        );

        // Trabajo grupal: solo cuentan los integrantes con nombre. Si no hay ninguno, se entra como individual.
        $members = collect($data['members'] ?? [])
            ->map(function ($m) {
                $role = trim((string) ($m['role'] ?? ''));
                if ($role === 'Otro' && trim((string) ($m['role_other'] ?? '')) !== '') {
                    $role = Str::of($m['role_other'])->squish()->limit(120, '')->toString();
                }

                return ['name' => Str::of($m['name'] ?? '')->squish()->toString(), 'role' => $role];
            })
            ->filter(fn ($m) => $m['name'] !== '')
            ->map(fn ($m) => ['name' => $m['name'], 'role' => $m['role'] !== '' ? $m['role'] : 'Participante'])
            ->values()->all();

        if ($joining && $group) {
            // Se suma a la lista del grupo si todavía no figura (sin distinguir mayúsculas ni tildes).
            $list = collect($group->members ?? []);
            $norm = fn ($n) => Str::of($n)->ascii()->lower()->squish()->toString();
            $mine = Str::title(Str::lower($fullName));
            if (! $list->contains(fn ($m) => $norm($m['name']) === $norm($mine))) {
                $list->push(['name' => $mine, 'role' => $positionLabel ?: 'Participante']);
                try {
                    $group->update(['members' => $list->values()->all()]);
                } catch (\Throwable $e) {
                    // Sin interrumpir la inscripción.
                }
            }
            session(['course_group_'.$course->id => ['code' => $group->code, 'leader' => $group->leader_name, 'members' => $group->members, 'joined' => true]]);
        } elseif (($data['mode'] ?? 'individual') === 'grupal' && $members) {
            $leader = ['name' => Str::title(Str::lower($fullName)), 'role' => $positionLabel ?: 'Representante'];
            $all = array_merge([$leader], $members);
            $code = null;
            $groupError = null;
            try {
                if (CourseGroup::ensureTable()) {
                    $code = CourseGroup::create(['course_id' => $course->id, 'leader_name' => $leader['name'], 'members' => $all])->code;
                }
            } catch (\Throwable $e) {
                // Que un problema al guardar el grupo nunca impida inscribirse.
                $groupError = class_basename($e).': '.Str::limit($e->getMessage(), 160);
                try {
                    report($e);
                } catch (\Throwable $ignored) {
                }
            }
            session(['course_group_'.$course->id => ['code' => $code ?: 'GRUPO', 'leader' => $leader['name'], 'members' => $all, 'created' => (bool) $code, 'error' => $groupError]]);
        } else {
            session()->forget('course_group_'.$course->id);
        }

        // Acceso directo a la evaluación (/examen-rapido-…): se salta la bienvenida del curso.
        if ($request->input('next') === 'examen' && $course->exam) {
            return redirect()->route('exams.show', $course);
        }

        return redirect()->route('courses.show', ['course' => $course, 'bienvenida' => 1]);
    }

    /** Consulta un grupo por su código (para mostrar al compañero quién lo creó y quiénes están inscritos). */
    public function group(Request $request, Course $course)
    {
        $group = CourseGroup::findByCode($course->id, $request->input('code'));
        if (! $group) {
            return response()->json(['found' => false, 'message' => 'No encontramos un grupo con ese código.']);
        }

        return response()->json([
            'found' => true,
            'leader' => $group->leader_name,
            'members' => collect($group->members ?? [])->map(fn ($m) => ['name' => $m['name'], 'role' => $m['role'] ?? ''])->values(),
        ]);
    }

    /**
     * Devuelve el usuario con el que se inscribe y deja la sesión iniciada con él.
     * - Con una cuenta real ya iniciada se usa esa cuenta.
     * - Nunca se inicia sesión en una cuenta real solo por escribir su correo: si el correo
     *   pertenece a una cuenta, la persona entra como invitada y su correo queda como contacto.
     */
    private function resolveUser(Request $request, string $fullName, string $email): User
    {
        $current = $request->user();
        if ($current && ! $current->is_guest) {
            return $current;
        }

        if ($current && $current->is_guest && ($current->email === $email || ($current->contact_email ?? null) === $email)) {
            return $current;
        }

        $existing = User::where('email', $email)->first();
        if ($existing && $existing->is_guest) {
            Auth::login($existing, remember: true);

            return $existing;
        }

        $attrs = [
            'name' => Str::title(Str::lower($fullName)),
            'role' => 'student',
            'is_guest' => true,
            'email_verified_at' => now(),
        ];
        if ($existing) {
            // El correo es de una cuenta real: se registra como invitado con su correo como contacto.
            $attrs['email'] = 'invitado-'.Str::random(12).'@guest.romanicompliance.com';
            if (self::ensureContactEmailColumn()) {
                $attrs['contact_email'] = $email;
            }
        } else {
            $attrs['email'] = $email;
        }

        $user = new User($attrs);
        $user->forceFill($attrs)->save();
        Auth::login($user, remember: true);

        return $user;
    }

    /** users.contact_email: se crea sola si falta (en producción las migraciones no corren solas). */
    public static function ensureContactEmailColumn(): bool
    {
        try {
            if (Schema::hasColumn('users', 'contact_email')) {
                return true;
            }
            Schema::table('users', fn ($t) => $t->string('contact_email')->nullable());

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }
}
