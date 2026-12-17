@extends('admin.layout')

@section('title', 'Examen de '.$a->student_name)

@section('content')
<style>
.ed-sec { margin-top: 1.4rem; } .ed-q { padding: 12px 0; border-bottom: 1px solid var(--line); font-size: .88rem; }
.ok { color: #0E8A5F; font-weight: 700; } .no { color: #B3303A; font-weight: 700; }
.ed-ans { white-space: pre-wrap; padding: 10px 12px; border-radius: 10px; background: #F6F8FD; margin: 6px 0; overflow-wrap: anywhere; }
.ev { font-size: .8rem; } .ev td { padding: 5px 8px; }
</style>
<div class="page-head"><div><a href="{{ route('admin.exams.index') }}" class="form-hint">← Volver a los exámenes</a><h2 style="font-size:1.15rem;margin-top:4px;">{{ $a->student_name }}</h2>
<div class="form-hint">{{ $a->student_ref }} · {{ $a->course->name }} · {{ $a->status }}</div></div></div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card">
  <p style="margin:0">Inicio: <b>{{ $a->started_at?->format('d/m/Y H:i:s') ?? '—' }}</b> · Envío: <b>{{ $a->submitted_at?->format('d/m/Y H:i:s') ?? '—' }}</b> · Duración: <b>{{ $a->durationLabel() }}</b> · Incidencias: <b style="color:{{ $a->infractions ? '#B3303A' : 'inherit' }}">{{ $a->infractions }}</b></p>
  <p style="margin:8px 0 0">Automático: <b>{{ $a->auto_score !== null ? rtrim(rtrim(number_format($a->auto_score, 2), '0'), '.') : '—' }} / {{ $a->auto_max ? (int) $a->auto_max : '—' }}</b> · Nota final: <b style="font-size:1.2rem">{{ $grade ?? '—' }}</b> / 20</p>
  <div class="form-hint" style="margin-top:6px">{{ $a->user_agent }}</div>
</div>

@php
$lima = fn ($d) => $d ? $d->copy()->setTimezone('America/Lima')->format('d/m/Y H:i:s') : '—';
$evAt = function ($t) use ($a) { foreach ($a->events ?? [] as $e) { if (($e['type'] ?? '') === $t) { return $e['at'] ?? '—'; } } return '—'; };
$exits = collect($a->events ?? [])->filter(fn ($e) => in_array($e['type'] ?? '', ['pagina_oculta', 'ventana_inactiva', 'salio_pantalla_completa', 'cierre', 'sin_conexion'], true))->count();
@endphp
<div class="card ed-sec"><h3 style="font-size:1rem;margin:0 0 8px;">Cronología del alumno (hora de Lima)</h3>
<ul style="margin:0;padding-left:18px;line-height:1.8;font-size:.9rem">
<li>Se identificó e ingresó: <b>{{ $lima($a->created_at) }}</b></li>
<li>Aceptó las reglas (último paso): <b>{{ $evAt('reglas_aceptadas') }}</b></li>
<li>Comenzó el examen: <b>{{ $lima($a->started_at) }}</b>@if($evAt('retraso') !== '—') · <span class="no">entró con retraso</span>@endif</li>
<li>Debía enviar antes de: <b>{{ $lima($a->expires_at) }}</b></li>
<li>Salidas / pérdidas de conexión registradas: <b>{{ $exits }}</b> (ver el registro de abajo)</li>
<li>Envío: <b>@if($a->status === 'enviado'){{ $lima($a->submitted_at) }} (a tiempo)@elseif($a->submitted_at){{ $lima($a->submitted_at) }} — TARDÍO, no cuenta@elseif($a->status === 'en_curso')en curso@elseif($a->status === 'pendiente')no comenzó@else<span class="no">NO ENVIÓ a tiempo</span>@endif</b></li>
</ul></div>

<div class="card ed-sec"><h3 style="font-size:1rem;margin:0 0 8px;">Registro de incidencias ({{ count($a->events ?? []) }})</h3>
<div class="table-wrap" style="max-height:340px;overflow:auto"><table class="table ev"><tbody>
@forelse($a->events ?? [] as $e)<tr><td>{{ $e['at'] ?? '' }}</td><td><b>{{ $e['type'] ?? '' }}</b></td><td>{{ $e['d'] ?? '' }}</td></tr>@empty<tr><td class="form-hint">Sin incidencias registradas.</td></tr>@endforelse
</tbody></table></div></div>

@if($readable)
<div class="card ed-sec"><h3 style="font-size:1rem;margin:0">Calificar preguntas abiertas</h3>
@include('academico.exam._grading', ['a' => $a, 'open' => $readable['open'], 'action' => route('admin.exams.grade', $a), 'openMax' => $openMax, 'showHint' => true, 'nextUrl' => $nextUrl])
</div>

<div class="card ed-sec"><h3 style="font-size:1rem;margin:0 0 8px;">Opción múltiple</h3>
@foreach($readable['mc'] as $i => $m)<div class="ed-q"><b>{{ $i + 1 }}. {{ $m['q'] }}</b><div class="{{ $m['ok'] ? 'ok' : 'no' }}">{{ $m['ok'] ? '✓ Correcta' : '✗ Incorrecta' }} · respondió: {{ $m['given'] ?? '(sin responder)' }}</div>@unless($m['ok'])<div class="form-hint">Correcta: {{ $m['correct'] }}</div>@endunless</div>@endforeach</div>
<div class="card ed-sec"><h3 style="font-size:1rem;margin:0 0 8px;">Verdadero o falso</h3>
@foreach($readable['tf'] as $i => $m)<div class="ed-q"><b>{{ $i + 1 }}. {{ $m['q'] }}</b><div class="{{ $m['ok'] ? 'ok' : 'no' }}">{{ $m['ok'] ? '✓' : '✗' }} respondió: {{ $m['given'] ?? '(sin responder)' }} · correcta: {{ $m['correct'] }}</div></div>@endforeach</div>
<div class="card ed-sec"><h3 style="font-size:1rem;margin:0 0 8px;">Completar con selectores</h3>
@foreach($readable['cloze'] as $i => $m)<div class="ed-q"><b>{{ $i + 1 }}. {{ $m['t'] }}</b>@foreach($m['parts'] as $k => $p)<div class="{{ $p['ok'] ? 'ok' : 'no' }}">Espacio {{ $k + 1 }}: {{ $p['ok'] ? '✓' : '✗' }} {{ $p['given'] ?? '(sin responder)' }}@unless($p['ok']) · correcta: {{ $p['correct'] }}@endunless</div>@endforeach</div>@endforeach</div>
@else
<div class="card ed-sec"><p class="form-hint" style="margin:0">El alumno todavía no comenzó el examen.</p></div>
@endif
<div class="card ed-sec"><form method="POST" action="{{ route('admin.exams.destroy', $a) }}" onsubmit="return confirm('¿Eliminar este intento? El alumno podrá rendir el examen de nuevo y se perderán sus respuestas.');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm" style="background:#fff;border:1px solid #E5A0A0;color:#9A2B2B;">Eliminar este intento</button></form></div>
@endsection
