<?php

namespace App\Http\Controllers;

use App\Models\AcademicActivity;
use App\Models\AcademicActivityVisit;
use App\Models\AcademicCourse;
use App\Models\AcademicDelivery;
use App\Models\AcademicResponse;
use App\Models\AcademicSubmission;
use App\Models\AcademicSubmissionMember;
use App\Models\AcademicUniversity;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AcademicoController extends Controller
{
    public function index()
    {
        return view('academico.index');
    }

    public function visitante()
    {
        return view('academico.visitante');
    }

    public function alumno()
    {
        $universities = AcademicUniversity::orderBy('order')->get();

        return view('academico.alumno', compact('universities'));
    }

    public function university(string $universitySlug)
    {
        $university = AcademicUniversity::where('slug', $universitySlug)->firstOrFail();

        abort_unless($university->isActive(), 404);

        $courses = $university->courses()->get();

        return view('academico.university', compact('university', 'courses'));
    }

    public function course(string $universitySlug, string $courseSlug)
    {
        [$university, $course] = $this->resolve($universitySlug, $courseSlug);

        // La página del curso (y su casilla de entregas) es abierta: el código solo se pide al abrir una actividad.
        $done = $this->doneSubmissions(request(), $course);

        return view('academico.course', compact('university', 'course', 'done'));
    }

    /** Casilla de entregas: nombre (APELLIDOS, NOMBRES) + archivo, comentarios opcionales. Sin cuenta ni código. */
    public function deliveryStore(Request $request, string $universitySlug, string $courseSlug)
    {
        [$university, $course] = $this->resolve($universitySlug, $courseSlug);

        // Campo trampa: los programas automáticos lo llenan, las personas no lo ven.
        if (filled($request->input('website'))) {
            return back();
        }

        $data = $request->validate([
            'student_name' => ['required', 'string', 'max:160', 'regex:/^\S{2,}(\s+\S{2,})+$/u'],
            'comments' => ['nullable', 'string', 'max:1500'],
            'file' => ['required', 'file', 'max:'.AcademicDelivery::maxKb(), 'extensions:'.implode(',', AcademicDelivery::EXTENSIONS)],
        ], [
            'student_name.required' => 'Escriba su nombre completo.',
            'student_name.regex' => 'Escriba su nombre y apellido completos.',
            'file.required' => 'Adjunte el archivo. Si ya lo eligió, puede pesar demasiado (máximo '.AcademicDelivery::maxMb().' MB).',
            'file.max' => 'El archivo pesa más de '.AcademicDelivery::maxMb().' MB.',
            'file.extensions' => 'Formato no permitido. Use PDF, PowerPoint, Word, Excel, imagen o ZIP.',
            'file.uploaded' => 'No se pudo subir el archivo. Puede pesar demasiado (máximo '.AcademicDelivery::maxMb().' MB); inténtelo de nuevo.',
        ]);

        abort_unless(AcademicDelivery::ensureTable(), 503, config('app.debug') ? (string) AcademicDelivery::$lastError : 'La casilla no está disponible por ahora.');

        $file = $request->file('file');
        $ext = strtolower($file->getClientOriginalExtension());
        $stored = $file->storeAs('academico-entregas/'.$course->id, Str::random(16).'.'.$ext, 'local');
        abort_unless($stored, 500);

        $clean = Str::of($data['student_name'])->squish()->toString();
        [$surnames, $names] = AcademicDelivery::splitName($clean);

        AcademicDelivery::create([
            'academic_course_id' => $course->id,
            'student_name' => $clean,
            'surnames' => $surnames,
            'names' => $names,
            'comments' => filled($data['comments'] ?? null) ? trim($data['comments']) : null,
            'file_path' => $stored,
            'file_name' => Str::limit($file->getClientOriginalName(), 200, ''),
            'file_size' => $file->getSize(),
        ]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'file' => $file->getClientOriginalName()]);
        }

        return redirect()->to(route('academico.course', [$university->slug, $course->slug]).'#entrega')
            ->with('delivery_ok', $file->getClientOriginalName());
    }

    public function participacion(string $universitySlug, string $courseSlug)
    {
        [$university, $course] = $this->resolve($universitySlug, $courseSlug);

        if ($gate = $this->courseGate($university, $course)) {
            return $gate;
        }

        // reorder(): the relation already orders by week_number ascending, and a second
        // orderBy would only be appended after it. Enabled activities first, then the rest (greyed out).
        $activities = $course->activities()->reorder()->visible()
            ->where('type', 'participacion')
            ->orderByRaw("status = 'disponible' desc")
            ->orderByDesc('week_number')
            ->get();

        return view('academico.participacion-index', compact('university', 'course', 'activities'));
    }

    /**
     * Find the activity (if any) that gates entry to this course, and return the
     * access-code screen for it when it hasn't been unlocked yet in this session.
     */
    private function findGatingActivity(AcademicCourse $course): ?AcademicActivity
    {
        // reorder() first: the activities() relation already applies its own
        // orderBy('week_number') ascending, and orderByDesc() alone would just append a
        // second ORDER BY clause after it instead of replacing it — MySQL then sorts by
        // the (ascending) clause that came first, silently ignoring the desc one. That
        // stayed invisible while each course had at most one access-coded activity; with
        // two (e.g. an old week's case still open alongside the current week's), it picked
        // the oldest one as "the" course gate instead of the latest.
        return $course->activities()
            ->whereNotNull('access_code')
            ->where('status', 'disponible')
            ->reorder('week_number', 'desc')
            ->first();
    }

    private function courseGate(AcademicUniversity $university, AcademicCourse $course)
    {
        $gatingActivity = $this->findGatingActivity($course);

        if ($gatingActivity && ! session($this->courseUnlockSessionKey($course))) {
            return view('academico.access-code', [
                'university' => $university,
                'course' => $course,
                'activity' => $gatingActivity,
                'formAction' => route('academico.course.unlock', [$university->slug, $course->slug]),
            ]);
        }

        return null;
    }

    /**
     * The access code is for the course as a whole, not for one specific activity: once a
     * student unlocks it (with any code that has ever been issued for a still-listed
     * activity in this course), every gated activity in the course becomes accessible
     * without asking again. Matching against all of them (not just the current "gating"
     * one) keeps codes handed out in previous weeks working too.
     */
    private function courseAccessCodeMatches(AcademicCourse $course, ?string $code): bool
    {
        return $course->activities()
            ->whereNotNull('access_code')
            ->get()
            ->contains(fn (AcademicActivity $activity) => $activity->checkAccessCode($code));
    }

    public function unlockCourse(Request $request, string $universitySlug, string $courseSlug)
    {
        [$university, $course] = $this->resolve($universitySlug, $courseSlug);

        $gatingActivity = $this->findGatingActivity($course);
        abort_unless($gatingActivity, 404);

        $data = $request->validate(['code' => ['required', 'string', 'max:100']]);

        if (! $this->courseAccessCodeMatches($course, $data['code'])) {
            return back()->withErrors(['code' => 'El código de acceso no es correcto.'])->withInput();
        }

        session([$this->courseUnlockSessionKey($course) => true]);

        return redirect()->route('academico.course', [$universitySlug, $courseSlug]);
    }

    public function activity(Request $request, string $universitySlug, string $courseSlug, string $activitySlug)
    {
        [$university, $course] = $this->resolve($universitySlug, $courseSlug);

        $activity = $course->activities()->where('slug', $activitySlug)->firstOrFail();

        AcademicActivityVisit::create([
            'academic_activity_id' => $activity->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'visited_at' => now(),
        ]);

        if (! $activity->isAvailable()) {
            return redirect()
                ->route('academico.participacion.index', [$universitySlug, $courseSlug])
                ->with('academico_error', 'Esta actividad no está disponible por ahora.');
        }

        if ($activity->requiresAccessCode()) {
            return $this->activityGated($request, $university, $course, $activity);
        }

        $activity->load('questions.responses');

        $user = $request->user();
        $responses = [];
        if ($user) {
            foreach ($activity->questions as $question) {
                $responses[$question->id] = $question->responseFor($user);
            }
        }

        return view('academico.activity', compact('university', 'course', 'activity', 'responses'));
    }

    private function activityGated(Request $request, AcademicUniversity $university, AcademicCourse $course, AcademicActivity $activity)
    {
        if (! session($this->courseUnlockSessionKey($course))) {
            return view('academico.access-code', [
                'university' => $university,
                'course' => $course,
                'activity' => $activity,
                'formAction' => route('academico.activity.unlock', [$university->slug, $course->slug, $activity->slug]),
            ]);
        }

        $submission = $this->currentSubmission($request, $activity);

        if (! $submission) {
            return view('academico.register', compact('university', 'course', 'activity'));
        }

        $submission->load('members');
        $activity->load('questions', 'exercises');

        $grading = $submission->isSubmitted() ? $activity->grade($submission) : null;

        $exercisesData = $activity->exercises->map(function ($exercise) use ($grading) {
            return $grading
                ? $grading['items'][$exercise->id]
                : $exercise->toPublicArray();
        })->values();

        return view('academico.interactive', [
            'university' => $university,
            'course' => $course,
            'activity' => $activity,
            'submission' => $submission,
            'exercisesData' => $exercisesData,
            'grading' => $grading,
            'isClosed' => $activity->isPastDue() && $submission->isSubmitted(),
            'canEdit' => ! $activity->isPastDue() || ! $submission->isSubmitted(),
            'justRegistered' => (bool) session('academico_just_registered'),
        ]);
    }

    public function downloadCasePdf(string $universitySlug, string $courseSlug, string $activitySlug)
    {
        [$university, $course] = $this->resolve($universitySlug, $courseSlug);
        $activity = $course->activities()->where('slug', $activitySlug)->firstOrFail();

        abort_unless(
            ! $activity->requiresAccessCode() || session($this->courseUnlockSessionKey($course)),
            403
        );

        $pdf = Pdf::loadView('academico.case-pdf', compact('university', 'course', 'activity'));

        return $pdf->download(Str::slug($activity->title.'-'.($activity->case_title ?: 'caso')).'.pdf');
    }

    public function unlockActivity(Request $request, string $universitySlug, string $courseSlug, string $activitySlug)
    {
        [$university, $course] = $this->resolve($universitySlug, $courseSlug);
        $activity = $course->activities()->where('slug', $activitySlug)->firstOrFail();

        $data = $request->validate(['code' => ['required', 'string', 'max:100']]);

        if (! $this->courseAccessCodeMatches($course, $data['code'])) {
            return back()->withErrors(['code' => 'El código de acceso no es correcto.'])->withInput();
        }

        session([$this->courseUnlockSessionKey($course) => true]);

        return redirect()->route('academico.activity.show', [$universitySlug, $courseSlug, $activitySlug]);
    }

    public function registerSubmission(Request $request, string $universitySlug, string $courseSlug, string $activitySlug)
    {
        [$university, $course] = $this->resolve($universitySlug, $courseSlug);
        $activity = $course->activities()->where('slug', $activitySlug)->firstOrFail();

        abort_unless($activity->isAvailable() && $activity->requiresAccessCode() && session($this->courseUnlockSessionKey($course)), 403);

        $data = $request->validate([
            'mode' => ['required', 'in:individual,grupal'],
            'full_name' => ['required_if:mode,individual', 'nullable', 'string', 'max:255'],
            'email' => ['required_if:mode,individual', 'nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'members' => ['required_if:mode,grupal', 'nullable', 'array', 'min:2'],
            'members.*.full_name' => ['required_with:members', 'string', 'max:255'],
            'members.*.email' => ['required_with:members', 'email', 'max:255'],
            'members.*.phone' => ['nullable', 'string', 'max:30'],
        ]);

        // ¿Ya registró esta actividad con el mismo correo (otro día, otro celular)?
        // Se le muestra su envío en lugar de crear uno duplicado.
        $emails = $data['mode'] === 'individual'
            ? [$data['email']]
            : collect($data['members'] ?? [])->pluck('email')->filter()->all();
        $this->rememberEmails($emails);
        if ($previous = $this->findSubmissionByEmails($activity, $emails)) {
            $this->rememberSubmission($activity, $previous);
            if ($previous->isSubmitted()) {
                session()->flash('academico_success', 'Ya habías enviado esta actividad. Aquí está tu resultado.');
            } else {
                session()->flash('academico_just_registered', true);
            }

            return redirect()->route('academico.activity.show', [$universitySlug, $courseSlug, $activitySlug]);
        }

        $submission = new AcademicSubmission([
            'academic_activity_id' => $activity->id,
            'mode' => $data['mode'],
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
        ]);

        if ($data['mode'] === 'grupal') {
            $submission->group_code = AcademicSubmission::generateGroupCode($university, $course);
        }

        $submission->save();

        if ($data['mode'] === 'individual') {
            AcademicSubmissionMember::create([
                'academic_submission_id' => $submission->id,
                'full_name' => Str::title(Str::lower(trim($data['full_name']))),
                'email' => $data['email'],
                'phone' => trim((string) ($data['phone'] ?? '')) ?: null,
            ]);
        } else {
            foreach ($data['members'] as $member) {
                AcademicSubmissionMember::create([
                    'academic_submission_id' => $submission->id,
                    'full_name' => Str::title(Str::lower(trim($member['full_name']))),
                    'email' => $member['email'],
                    'phone' => trim((string) ($member['phone'] ?? '')) ?: null,
                ]);
            }
        }

        $this->rememberSubmission($activity, $submission);
        // One-shot flag (flash session, read once on the very next request) so the
        // interactive page can greet the student by name right after registering,
        // without showing that welcome screen again on every later visit/reload.
        session()->flash('academico_just_registered', true);

        return redirect()->route('academico.activity.show', [$universitySlug, $courseSlug, $activitySlug]);
    }

    public function saveSubmission(Request $request, string $universitySlug, string $courseSlug, string $activitySlug)
    {
        [, $course] = $this->resolve($universitySlug, $courseSlug);
        $activity = $course->activities()->where('slug', $activitySlug)->firstOrFail();

        $submission = $this->currentSubmission($request, $activity);
        if (! $submission) {
            if ($request->wantsJson()) {
                return response()->json(['ok' => false, 'message' => 'Sesión expirada.'], 403);
            }
            abort(403);
        }

        if (! $activity->isAvailable()) {
            $message = 'Esta actividad ya no está habilitada.';
            if ($request->wantsJson()) {
                return response()->json(['ok' => false, 'message' => $message], 403);
            }

            return redirect()
                ->route('academico.participacion.index', [$universitySlug, $courseSlug])
                ->with('academico_error', $message);
        }

        $data = $request->validate([
            'answers' => ['nullable', 'string'],
            'action' => ['required', 'in:borrador,enviar'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx', 'max:20480'],
        ], [
            'file.mimes' => 'El archivo debe ser PDF, Word o PowerPoint (.pdf, .doc, .docx, .ppt, .pptx).',
            'file.max' => 'El archivo no debe pesar más de 20 MB.',
            'file.uploaded' => 'No se pudo subir el archivo. Verifica que pese menos de 20 MB e inténtalo de nuevo.',
        ]);

        if ($data['action'] === 'enviar' && $activity->isPastDue()) {
            $message = 'El plazo de entrega venció. Tu avance quedó guardado como borrador, pero ya no se puede enviar.';
            if ($request->wantsJson()) {
                return response()->json(['ok' => false, 'message' => $message], 422);
            }

            return back()->with('academico_error', $message);
        }

        $decoded = null;
        if (! empty($data['answers'])) {
            $decoded = json_decode($data['answers'], true);
        }

        $submission->answers = is_array($decoded) ? $decoded : $submission->answers;

        // Optional bonus upload (PDF/Word). Autosave requests never carry a file, so an
        // already-attached one is only ever replaced when a new one is actually sent.
        if ($activity->hasUpload() && $request->hasFile('file')) {
            $upload = $request->file('file');
            $previous = $submission->file_path;
            $submission->file_path = $upload->store('academic-submissions/'.$activity->id, 'public');
            $submission->file_name = mb_substr($upload->getClientOriginalName(), 0, 255);
            if ($previous) {
                Storage::disk('public')->delete($previous);
            }
        }

        // A required work file blocks the final send: the answers are still saved as a
        // draft (nothing typed is lost) and the student is told what is missing.
        $missingRequiredFile = $data['action'] === 'enviar' && $activity->upload_required && ! $submission->hasFile();

        if ($data['action'] === 'enviar' && ! $missingRequiredFile) {
            $submission->submitted_at = now();
        }

        $submission->save();

        if ($missingRequiredFile) {
            return redirect()
                ->route('academico.activity.show', [$universitySlug, $courseSlug, $activitySlug])
                ->withErrors(['file' => 'Para enviar la actividad debes adjuntar tu trabajo (PDF, Word o PowerPoint). Tus respuestas quedaron guardadas como borrador: sube el archivo y vuelve a enviar.']);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'ok' => true,
                'action' => $data['action'],
                'saved_at' => now()->timezone('America/Lima')->format('H:i'),
            ]);
        }

        return redirect()
            ->route('academico.activity.show', [$universitySlug, $courseSlug, $activitySlug])
            ->with('academico_success', $data['action'] === 'enviar' ? 'Enviado correctamente.' : 'Avance guardado.');
    }

    /**
     * Let a student close out their Espacio Académico session: forgets which access
     * codes they unlocked and which submission belongs to them, and logs out the guest
     * account created by the identify flow (used by the older, non-gated activities).
     * Lets someone else pick up the same shared/classroom computer with a clean slate.
     */
    public function logout(Request $request)
    {
        if ($request->user()) {
            Auth::logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        cookie()->queue(cookie()->forget(self::REMEMBER_COOKIE));
        cookie()->queue(cookie()->forget(self::EMAILS_COOKIE));

        return redirect()->route('academico.index')->with('academico_success', 'Cerraste tu sesión del espacio académico.');
    }

    /**
     * The access code unlocks the whole course, not one activity — see
     * courseAccessCodeMatches() — so this key is scoped to the course, not to whichever
     * activity happened to prompt for it.
     */
    private function courseUnlockSessionKey(AcademicCourse $course): string
    {
        return "academico_unlocked_course_{$course->id}";
    }

    private function submissionSessionKey(AcademicActivity $activity): string
    {
        return "academico_submission_activity_{$activity->id}";
    }

    private function currentSubmission(Request $request, AcademicActivity $activity): ?AcademicSubmission
    {
        $id = session($this->submissionSessionKey($activity)) ?? ($this->rememberedSubmissions($request)[$activity->id] ?? null);
        $submission = $id ? AcademicSubmission::where('academic_activity_id', $activity->id)->find($id) : null;
        if ($submission && ! session($this->submissionSessionKey($activity))) {
            session([$this->submissionSessionKey($activity) => $submission->id]);
        }

        return $submission;
    }

    /** Cookie (cifrada, 6 meses) con los envíos de este navegador: actividad => envío. */
    private const REMEMBER_COOKIE = 'academico_envios';

    private function rememberedSubmissions(Request $request): array
    {
        $map = json_decode((string) $request->cookie(self::REMEMBER_COOKIE), true);

        return is_array($map) ? array_filter($map, 'is_int') : [];
    }

    private function rememberSubmission(AcademicActivity $activity, AcademicSubmission $submission): void
    {
        session([$this->submissionSessionKey($activity) => $submission->id]);
        $map = $this->rememberedSubmissions(request());
        $map[$activity->id] = $submission->id;
        cookie()->queue(self::REMEMBER_COOKIE, json_encode(array_slice($map, -60, null, true)), 60 * 24 * 180);
    }

    private const EMAILS_COOKIE = 'academico_correos';

    private function rememberedEmails(Request $request): array
    {
        $list = json_decode((string) $request->cookie(self::EMAILS_COOKIE), true);

        return is_array($list) ? array_values(array_filter($list, 'is_string')) : [];
    }

    private function rememberEmails(array $emails): void
    {
        $list = array_values(array_unique(array_merge($this->rememberedEmails(request()), array_map(fn ($e) => mb_strtolower(trim((string) $e)), array_filter($emails)))));
        cookie()->queue(self::EMAILS_COOKIE, json_encode(array_slice($list, -10)), 60 * 24 * 180);
    }

    /** Envío previo de esta actividad hecho con alguno de estos correos (el enviado primero, si hay varios). */
    private function findSubmissionByEmails(AcademicActivity $activity, array $emails): ?AcademicSubmission
    {
        $emails = array_values(array_unique(array_map(fn ($e) => mb_strtolower(trim((string) $e)), $emails)));
        if (! $emails) {
            return null;
        }

        return AcademicSubmission::where('academic_activity_id', $activity->id)
            ->whereHas('members', fn ($q) => $q->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(email)'), $emails))
            ->orderByRaw('submitted_at IS NULL')->orderBy('submitted_at')->orderByDesc('id')
            ->first();
    }

    /** Envíos de este alumno (sesión o cookie) en las actividades del curso, ya enviados. */
    private function doneSubmissions(Request $request, AcademicCourse $course)
    {
        $map = $this->rememberedSubmissions($request);
        foreach ($course->activities()->pluck('id') as $aid) {
            if ($sid = session("academico_submission_activity_{$aid}")) {
                $map[$aid] = $sid;
            }
        }
        $emails = $this->rememberedEmails($request);
        if (! $map && ! $emails) {
            return collect();
        }

        return AcademicSubmission::whereNotNull('submitted_at')
            ->whereIn('academic_activity_id', $course->activities()->pluck('id'))
            ->where(function ($q) use ($map, $emails) {
                $q->whereIn('id', array_values($map) ?: [0]);
                if ($emails) {
                    $q->orWhereHas('members', fn ($m) => $m->whereIn(\Illuminate\Support\Facades\DB::raw('LOWER(email)'), $emails));
                }
            })
            ->with('activity.exercises')->orderBy('submitted_at')->get()
            ->unique('academic_activity_id')->keyBy('academic_activity_id');
    }

    public function identify(Request $request)
    {
        $intended = $request->query('intended', route('academico.index'));

        return view('academico.identify', compact('intended'));
    }

    public function identifyStore(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'intended' => ['nullable', 'string'],
        ]);

        $user = $request->user();

        if (! $user) {
            $user = ! empty($data['email'])
                ? User::where('email', $data['email'])->first()
                : null;

            if (! $user) {
                $user = User::create([
                    'name' => Str::title(Str::lower(trim($data['full_name']))),
                    'email' => $data['email'] ?: 'estudiante-'.Str::random(12).'@guest.romanicompliance.com',
                    'role' => 'student',
                    'is_guest' => true,
                    'email_verified_at' => now(),
                ]);
            }

            Auth::login($user, remember: true);
        }

        return redirect($data['intended'] ?? route('academico.index'));
    }

    public function respond(Request $request, string $universitySlug, string $courseSlug, string $activitySlug)
    {
        [, $course] = $this->resolve($universitySlug, $courseSlug);
        $activity = $course->activities()->where('slug', $activitySlug)->firstOrFail();

        if (! $request->user()) {
            $activityUrl = route('academico.activity.show', [$universitySlug, $courseSlug, $activitySlug]);

            return redirect()->route('academico.identify', ['intended' => $activityUrl]);
        }

        $data = $request->validate([
            'question_id' => ['required', 'integer'],
            'body' => ['nullable', 'string', 'max:8000'],
            'action' => ['required', 'in:borrador,enviar'],
        ]);

        $question = $activity->questions()->findOrFail($data['question_id']);

        $response = AcademicResponse::updateOrCreate(
            ['academic_activity_question_id' => $question->id, 'user_id' => $request->user()->id],
            [
                'body' => $data['body'] ?? '',
                'status' => $data['action'] === 'enviar' ? 'enviada' : 'borrador',
                'submitted_at' => $data['action'] === 'enviar' ? now() : null,
            ]
        );

        return back()->with('academico_success', $data['action'] === 'enviar' ? 'Participación registrada correctamente.' : 'Borrador guardado.');
    }

    private function resolve(string $universitySlug, string $courseSlug): array
    {
        $university = AcademicUniversity::where('slug', $universitySlug)->firstOrFail();
        abort_unless($university->isActive(), 404);

        $course = AcademicCourse::where('university_id', $university->id)->where('slug', $courseSlug)->firstOrFail();
        abort_unless($course->isActive(), 404);

        return [$university, $course];
    }
}
