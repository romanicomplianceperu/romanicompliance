<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

/** Intento de examen final supervisado de un curso del Espacio Académico. */
class AcademicExamAttempt extends Model
{
    public const INFRACTION_EXEMPT = ['inactividad_antifoto', 'ingreso', 'regla', 'reglas_aceptadas', 'retraso', 'aviso_tiempo', 'envio', 'envio_tardio', 'tiempo_agotado', 'guardado_tardio', 'inicio', 'reingreso', 'visible', 'foco', 'pantalla_completa', 'guardado'];

    /** Descripción en español de cada tipo de evento. */
    public const LABELS = [
        'ingreso' => 'Se identificó e ingresó al examen', 'regla' => 'Aceptó una regla', 'reglas_aceptadas' => 'Aceptó todas las reglas',
        'inicio' => 'Comenzó el examen', 'retraso' => 'Ingresó con retraso', 'reingreso' => 'Volvió a abrir el examen', 'aviso_tiempo' => 'Se le mostró un aviso de poco tiempo',
        'envio' => 'Envió el examen', 'envio_tardio' => 'Intentó enviar fuera de tiempo', 'tiempo_agotado' => 'Se acabó el tiempo sin enviar el examen',
        'guardado' => 'Se guardaron sus respuestas', 'visible' => 'Volvió a la página', 'foco' => 'Recuperó el foco', 'pantalla_completa' => 'Entró en pantalla completa',
        'inactividad_antifoto' => 'Se mostró el aviso por inactividad',
        'pagina_oculta' => 'Salió de la página o cambió de pestaña', 'ventana_inactiva' => 'Perdió el foco de la ventana', 'salio_pantalla_completa' => 'Salió de la pantalla completa',
        'cierre' => 'Cerró o recargó la página', 'sin_conexion' => 'Se perdió la conexión', 'inactividad' => 'Inactividad sospechosa',
        'portapapeles_copy' => 'Intentó copiar texto', 'portapapeles_cut' => 'Intentó cortar texto', 'portapapeles_paste' => 'Intentó pegar texto', 'portapapeles_' => 'Intentó copiar o pegar texto',
        'insercion_masiva' => 'Se insertó texto de golpe en una respuesta (posible pegado)', 'menu_contextual' => 'Intentó abrir el menú del clic derecho',
        'captura_atajo' => 'Intentó tomar una captura de pantalla (atajo)', 'captura_tecla' => 'Intentó tomar una captura de pantalla (tecla)', 'impresion' => 'Intentó imprimir',
        'herramientas_desarrollador' => 'Intentó abrir las herramientas del navegador', 'atajo_bloqueado' => 'Usó un atajo de teclado bloqueado',
    ];

    public static function eventLabel(string $type): string
    {
        if (isset(self::LABELS[$type])) {
            return self::LABELS[$type];
        }

        return str_starts_with($type, 'portapapeles_') ? 'Intentó copiar o pegar texto' : ucfirst(str_replace('_', ' ', $type));
    }

    public static function isIncident(string $type): bool
    {
        return ! in_array($type, self::INFRACTION_EXEMPT, true);
    }

    /** Eventos con fecha completa (hora de Lima): ['at' => 'd/m/Y H:i:s', 'type', 'label', 'detail', 'incident' => bool]. */
    public function timeline(): array
    {
        $out = [];
        foreach ($this->events ?? [] as $e) {
            $type = (string) ($e['type'] ?? '');
            try {
                $at = isset($e['ts']) ? \Illuminate\Support\Carbon::parse($e['ts'])->setTimezone('America/Lima')->format('d/m/Y H:i:s') : (string) ($e['at'] ?? '');
            } catch (\Throwable $x) {
                $at = (string) ($e['at'] ?? '');
            }
            $out[] = ['at' => $at, 'type' => $type, 'label' => self::eventLabel($type), 'detail' => (string) ($e['d'] ?? ''), 'incident' => self::isIncident($type)];
        }

        return $out;
    }

    protected $fillable = [
        'academic_course_id', 'token', 'student_name', 'student_ref', 'ref_type', 'ref_key', 'status',
        'started_at', 'expires_at', 'submitted_at', 'layout', 'answers', 'auto_score', 'auto_max',
        'open_scores', 'feedback', 'events', 'infractions', 'user_agent',
    ];

    protected $casts = [
        'started_at' => 'datetime', 'expires_at' => 'datetime', 'submitted_at' => 'datetime',
        'layout' => 'array', 'answers' => 'array', 'open_scores' => 'array', 'events' => 'array',
        'auto_score' => 'float', 'auto_max' => 'float', 'infractions' => 'integer',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(AcademicCourse::class, 'academic_course_id');
    }

    /** La tabla se crea sola si falta (en producción las migraciones no corren solas). */
    public static function ensureTable(): bool
    {
        try {
            if (! Schema::hasTable('academic_exam_attempts')) {
                Schema::create('academic_exam_attempts', function ($t) {
                    $t->id();
                    $t->unsignedBigInteger('academic_course_id')->index();
                    $t->string('token', 64)->unique();
                    $t->string('student_name');
                    $t->string('student_ref');
                    $t->string('ref_type', 12)->default('codigo');
                    $t->string('ref_key')->index();
                    $t->string('status', 16)->default('pendiente');
                    $t->timestamp('started_at')->nullable();
                    $t->timestamp('expires_at')->nullable();
                    $t->timestamp('submitted_at')->nullable();
                    $t->longText('layout')->nullable();
                    $t->longText('answers')->nullable();
                    $t->decimal('auto_score', 6, 2)->nullable();
                    $t->decimal('auto_max', 6, 2)->nullable();
                    $t->text('open_scores')->nullable();
                    $t->text('feedback')->nullable();
                    $t->longText('events')->nullable();
                    $t->unsignedInteger('infractions')->default(0);
                    $t->text('user_agent')->nullable();
                    $t->timestamps();
                });
            }

            return true;
        } catch (\Throwable $e) {
            report($e);

            return false;
        }
    }

    /** Dispositivo, sistema y navegador a partir del user-agent: ['kind' => movil|tablet|pc|desconocido, 'os', 'browser', 'label']. */
    public function device(): array
    {
        $ua = (string) $this->user_agent;
        if ($ua === '') {
            return ['kind' => 'desconocido', 'os' => '', 'browser' => '', 'label' => 'Dispositivo desconocido'];
        }
        $kind = 'pc';
        if (preg_match('/Android/i', $ua)) {
            $os = 'Android';
            $kind = preg_match('/Mobile/i', $ua) ? 'movil' : 'tablet';
        } elseif (preg_match('/iPhone|iPod/i', $ua)) {
            $os = 'iPhone (iOS)';
            $kind = 'movil';
        } elseif (preg_match('/iPad/i', $ua)) {
            $os = 'iPad (iOS)';
            $kind = 'tablet';
        } elseif (preg_match('/Windows/i', $ua)) {
            $os = 'Windows';
        } elseif (preg_match('/Macintosh|Mac OS X/i', $ua)) {
            $os = 'macOS';
        } elseif (preg_match('/CrOS/i', $ua)) {
            $os = 'ChromeOS';
        } elseif (preg_match('/Linux|X11/i', $ua)) {
            $os = 'Linux';
        } else {
            $os = 'Otro sistema';
        }
        if (preg_match('/Edg(e|A|iOS)?\//i', $ua)) {
            $br = 'Edge';
        } elseif (preg_match('/OPR\/|Opera/i', $ua)) {
            $br = 'Opera';
        } elseif (preg_match('/SamsungBrowser/i', $ua)) {
            $br = 'Samsung Internet';
        } elseif (preg_match('/Firefox|FxiOS/i', $ua)) {
            $br = 'Firefox';
        } elseif (preg_match('/Chrome|CriOS/i', $ua)) {
            $br = 'Chrome';
        } elseif (preg_match('/Safari/i', $ua)) {
            $br = 'Safari';
        } else {
            $br = 'Navegador desconocido';
        }
        $type = ['movil' => 'Celular', 'tablet' => 'Tableta', 'pc' => 'PC'][$kind];

        return ['kind' => $kind, 'os' => $os, 'browser' => $br, 'label' => $type.' · '.$os.' · '.$br];
    }

    public function isExpired(): bool
    {
        return $this->expires_at && now()->greaterThan($this->expires_at);
    }

    /** Nota vigesimal (0 a 20): automáticas + abiertas calificadas, sobre el máximo total del examen. */
    public function finalGrade(float $openMax): ?float
    {
        if ($this->status !== 'enviado') {
            return null;
        }
        $open = array_sum(array_map('floatval', $this->open_scores ?? []));
        $max = (float) $this->auto_max + $openMax;

        return $max > 0 ? round(max(0, min(20, (((float) $this->auto_score) + $open) / $max * 20)), 2) : null;
    }

    public function durationLabel(): string
    {
        if (! $this->started_at || ! $this->submitted_at) {
            return '—';
        }
        $s = $this->started_at->diffInSeconds($this->submitted_at);

        return intdiv($s, 60).' min '.($s % 60).' s';
    }
}
