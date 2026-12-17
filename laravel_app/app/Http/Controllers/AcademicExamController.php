<?php

namespace App\Http\Controllers;

use App\Models\AcademicCourse;
use App\Models\AcademicExamAttempt;
use App\Models\AcademicUniversity;
use App\Support\AcademicExams;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Examen final supervisado: identificación, reglas, examen cronometrado con registro de incidencias y envío único. */
class AcademicExamController extends Controller
{
    /** Tiempo de gracia (segundos) para que llegue el envío si la red tarda justo al final. */
    private const GRACE = 30;

    private function resolve(string $universitySlug, string $courseSlug): array
    {
        abort_unless(AcademicExams::has($courseSlug), 404);
        $university = AcademicUniversity::where('slug', $universitySlug)->firstOrFail();
        $course = AcademicCourse::where('university_id', $university->id)->where('slug', $courseSlug)->firstOrFail();
        abort_unless($course->isActive(), 404);
        abort_unless(AcademicExamAttempt::ensureTable(), 503);

        return [$university, $course];
    }

    private function attempt(string $token): AcademicExamAttempt
    {
        abort_unless(AcademicExamAttempt::ensureTable(), 503);

        return AcademicExamAttempt::where('token', $token)->firstOrFail();
    }

    private function log(AcademicExamAttempt $a, string $type, string $detail = ''): void
    {
        $events = $a->events ?? [];
        if (count($events) >= 800) {
            return;
        }
        $events[] = ['at' => now('America/Lima')->format('H:i:s'), 'ts' => now()->toIso8601String(), 'type' => $type, 'd' => Str::limit($detail, 160, '')];
        $a->events = $events;
        if (! in_array($type, AcademicExamAttempt::INFRACTION_EXEMPT, true)) {
            $a->infractions = (int) $a->infractions + 1;
        }
    }

    private function lateMinutes(string $slug, $at): int
    {
        $w = AcademicExams::window($slug);

        return $w['mode'] === 'horario' ? max(0, (int) floor($w['start']->diffInSeconds($at, false) / 60)) : 0;
    }

    public function landing(string $universitySlug, string $courseSlug)
    {
        [$university, $course] = $this->resolve($universitySlug, $courseSlug);
        $bank = AcademicExams::bank($courseSlug);

        return view('academico.exam.landing', [
            'university' => $university, 'course' => $course, 'counts' => AcademicExams::counts($bank),
            'minutes' => AcademicExams::MINUTES, 'title' => $bank['title'], 'notice' => null, 'window' => AcademicExams::window($courseSlug),
        ]);
    }

    public function enter(Request $request, string $universitySlug, string $courseSlug)
    {
        [$university, $course] = $this->resolve($universitySlug, $courseSlug);
        if (filled($request->input('website'))) {
            return back();
        }
        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:160', 'regex:/^\S{2,}(\s+\S{2,})+$/u'],
            'student_ref' => ['required', 'string', 'max:80'],
        ], [
            'student_name.required' => 'Escriba su nombre completo.',
            'student_name.regex' => 'Escriba su nombre y apellidos completos.',
            'student_ref.required' => 'Escriba su correo de estudiante o su código de estudiante.',
        ]);
        [$type, $ref] = AcademicExams::identity($data['student_ref']);
        if ($type === 'email' && ! filter_var($ref, FILTER_VALIDATE_EMAIL)) {
            return back()->withErrors(['student_ref' => 'Escriba un correo electrónico válido o su código de estudiante.'])->withInput();
        }
        if ($type === 'codigo' && ! preg_match('/^[A-Z0-9\-]{5,20}$/', $ref)) {
            return back()->withErrors(['student_ref' => 'El código de estudiante debe tener entre 5 y 20 letras o números.'])->withInput();
        }

        $existing = AcademicExamAttempt::where('academic_course_id', $course->id)->where('ref_key', $ref)->latest('id')->first();
        if ($existing) {
            if ($existing->status === 'enviado') {
                return $this->notice($university, $course, 'Ya existe un examen enviado con ese correo o código. El examen se rinde una sola vez.');
            }
            if ($existing->status === 'expirado' || ($existing->status === 'en_curso' && $existing->isExpired())) {
                $existing->status = 'expirado';
                $existing->save();

                return $this->notice($university, $course, 'El tiempo de su examen ya terminó y no fue enviado, por lo que no quedó registrado. Comuníquese con el docente.');
            }
            if ($existing->status === 'en_curso') {
                $this->log($existing, 'reingreso', 'Volvió a abrir el examen en curso');
                $existing->save();
            }

            return redirect()->route('academico.exam.take', $existing->token);
        }

        if (! AcademicExams::window($courseSlug)['open']) {
            return $this->notice($university, $course, 'El examen está bloqueado fuera de su horario: '.AcademicExams::window($courseSlug)['label'].'.');
        }

        $attempt = AcademicExamAttempt::create([
            'academic_course_id' => $course->id,
            'token' => Str::random(40),
            'student_name' => Str::of($data['student_name'])->squish()->toString(),
            'student_ref' => $data['student_ref'],
            'ref_type' => $type,
            'ref_key' => $ref,
            'status' => 'pendiente',
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);
        $this->log($attempt, 'ingreso', 'Se identificó e ingresó al examen · IP '.$request->ip());
        $attempt->save();

        return redirect()->route('academico.exam.take', $attempt->token);
    }

    private function notice($university, $course, string $message)
    {
        $bank = AcademicExams::bank($course->slug);

        return view('academico.exam.landing', [
            'university' => $university, 'course' => $course, 'counts' => AcademicExams::counts($bank),
            'minutes' => AcademicExams::MINUTES, 'title' => $bank['title'], 'notice' => $message, 'window' => AcademicExams::window($course->slug),
        ]);
    }

    public function take(string $token)
    {
        $a = $this->attempt($token);
        $course = $a->course()->with('university')->firstOrFail();
        if ($a->status === 'en_curso' && $a->isExpired()) {
            $a->status = 'expirado';
            $a->save();
        }

        return response()->view('academico.exam.take', [
            'a' => $a, 'course' => $course, 'university' => $course->university,
            'title' => AcademicExams::bank($course->slug)['title'], 'minutes' => AcademicExams::MINUTES,
            'window' => AcademicExams::window($course->slug),
        ])->header('Cache-Control', 'no-store')->header('X-Robots-Tag', 'noindex');
    }

    public function start(Request $request, string $token)
    {
        $a = $this->attempt($token);
        $course = $a->course;
        $bank = AcademicExams::bank($course->slug);

        if (in_array($a->status, ['enviado', 'expirado'], true) || ($a->status === 'en_curso' && $a->isExpired())) {
            return response()->json(['ok' => false, 'state' => $a->status === 'enviado' ? 'enviado' : 'expirado'], 409);
        }
        if ($a->status === 'pendiente') {
            if (! AcademicExams::window($course->slug)['open']) {
                return response()->json(['ok' => false, 'state' => 'cerrado', 'label' => AcademicExams::window($course->slug)['label']], 403);
            }
            $a->status = 'en_curso';
            $a->user_agent = Str::limit((string) $request->userAgent(), 250, '');
            $a->started_at = now();
            $a->expires_at = now()->addMinutes(AcademicExams::MINUTES);
            $a->layout = AcademicExams::makeLayout($bank);
            $late = $this->lateMinutes($course->slug, now());
            $this->log($a, 'inicio', 'Aceptó las reglas y comenzó'.($late > 0 ? ' · con '.$late.' min de retraso' : ''));
            if ($late > 0) {
                $this->log($a, 'retraso', 'Ingresó con '.$late.' min de retraso respecto al inicio del horario');
            }
        } else {
            $this->log($a, 'reingreso', 'Recargó o reabrió el examen en curso');
        }
        $a->save();

        return response()->json([
            'ok' => true,
            'now' => now()->getTimestampMs(),
            'expires' => $a->expires_at->getTimestampMs(),
            'late' => $this->lateMinutes($course->slug, $a->started_at),
            'deadline' => $a->expires_at->copy()->setTimezone('America/Lima')->format('H:i:s'),
            'questions' => AcademicExams::clientPayload($bank, $a->layout),
            'answers' => (object) ($a->answers ?? []),
        ])->header('Cache-Control', 'no-store');
    }

    public function event(Request $request, string $token)
    {
        $a = $this->attempt($token);
        if ($a->status === 'enviado') {
            return response()->json(['ok' => false]);
        }
        $list = $request->input('events', []);
        foreach (array_slice(is_array($list) ? $list : [], 0, 20) as $e) {
            $type = Str::limit(preg_replace('/[^a-z_]/', '', (string) ($e['type'] ?? '')), 30, '');
            if ($type !== '') {
                $this->log($a, $type, (string) ($e['d'] ?? ''));
            }
        }
        $a->save();

        return response()->json(['ok' => true, 'infractions' => $a->infractions]);
    }

    public function save(Request $request, string $token)
    {
        $a = $this->attempt($token);
        if ($a->status !== 'en_curso' && ! ($a->status === 'expirado' && $a->layout)) {
            return response()->json(['ok' => false, 'state' => $a->status], 409);
        }
        $a->answers = $this->cleanAnswers($request->input('answers', []));
        $a->save();
        if ($a->status === 'expirado' || $a->isExpired()) {
            return response()->json(['ok' => false, 'state' => 'expirado'], 409);
        }

        return response()->json(['ok' => true]);
    }

    public function submit(Request $request, string $token)
    {
        $a = $this->attempt($token);
        if ($a->status === 'enviado') {
            return response()->json(['ok' => true, 'state' => 'enviado']);
        }
        if ($a->status === 'expirado' && $a->layout && ! $a->submitted_at) {
            $a->answers = $this->cleanAnswers($request->input('answers', []));
            $a->submitted_at = now();
            $this->log($a, 'envio_tardio', 'Intentó enviar '.(int) $a->expires_at->diffInMinutes(now()).' min después de vencido el tiempo (queda registrado, no cuenta)');
            $a->save();

            return response()->json(['ok' => false, 'state' => 'expirado'], 409);
        }
        if ($a->status !== 'en_curso') {
            return response()->json(['ok' => false, 'state' => $a->status], 409);
        }
        if (now()->greaterThan($a->expires_at->copy()->addSeconds(self::GRACE))) {
            $a->status = 'expirado';
            $a->answers = $this->cleanAnswers($request->input('answers', []));
            $a->submitted_at = now();
            $this->log($a, 'envio_tardio', 'Intentó enviar '.(int) $a->expires_at->diffInMinutes(now()).' min después de vencido el tiempo (queda registrado, no cuenta)');
            $a->save();

            return response()->json(['ok' => false, 'state' => 'expirado'], 409);
        }
        $a->answers = $this->cleanAnswers($request->input('answers', []));
        [$score, $max] = AcademicExams::grade(AcademicExams::bank($a->course->slug), $a->layout, $a->answers);
        $a->auto_score = $score;
        $a->auto_max = $max;
        $a->status = 'enviado';
        $a->submitted_at = now();
        $this->log($a, 'envio', 'Examen enviado');
        $a->save();

        return response()->json(['ok' => true, 'state' => 'enviado']);
    }

    /** Solo se guardan tipos esperados: posiciones numéricas, booleanos y texto de las abiertas (con límite). */
    private function cleanAnswers($raw): array
    {
        $out = [];
        foreach (is_array($raw) ? $raw : [] as $k => $v) {
            if (! preg_match('/^(mc|tf|cl|op)\d{1,2}$/', (string) $k)) {
                continue;
            }
            if (str_starts_with($k, 'op')) {
                $out[$k] = Str::limit((string) $v, 4000, '');
            } elseif (str_starts_with($k, 'tf')) {
                $out[$k] = filter_var($v, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
            } elseif (str_starts_with($k, 'cl')) {
                $out[$k] = array_map(fn ($x) => is_numeric($x) ? (int) $x : null, array_slice(is_array($v) ? array_values($v) : [], 0, 6));
            } else {
                $out[$k] = is_numeric($v) ? (int) $v : null;
            }
        }

        return array_filter($out, fn ($v) => $v !== null);
    }
}
