@extends('layouts.site')

@section('title', $a->student_name.' · Respuestas del examen')
@section('robots', 'noindex, nofollow')

@section('styles')
.ra { padding: clamp(28px, 4vw, 56px) 0 40px; }
.ra-back { display: inline-flex; gap: 6px; font-weight: 800; color: var(--muted); margin-bottom: 14px; }
.ra h1 { font-size: clamp(1.5rem, 3.4vw, 2.2rem); font-weight: 800; letter-spacing: -.02em; line-height: 1.15; }
.ra-sub { color: var(--muted); font-weight: 600; margin-top: 4px; overflow-wrap: anywhere; }
.ra-st { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin: 18px 0; }
.ra-st div { padding: 14px 16px; border-radius: 16px; background: var(--soft); }
.ra-st b { display: block; font-size: 1.5rem; font-weight: 800; line-height: 1.1; } .ra-st span { font-size: .8rem; color: var(--muted); font-weight: 700; }
.ra-st .bad b { color: #B3303A; }
.ra h3 { margin: 26px 0 8px; font-size: 1.1rem; font-weight: 800; }
.ra-q { padding: 10px 0; border-bottom: 1px solid var(--line); font-size: .92rem; line-height: 1.5; }
.ra-ok { color: #0E8A5F; font-weight: 700; } .ra-no { color: #B3303A; font-weight: 700; }
.ra-ev { max-height: 260px; overflow: auto; border: 1px solid var(--line); border-radius: 14px; font-size: .82rem; }
.ra-ev table { width: 100%; border-collapse: collapse; } .ra-ev td { padding: 6px 10px; border-bottom: 1px solid var(--line); }
.rs-toast { position: fixed; left: 50%; bottom: 24px; transform: translateX(-50%); padding: 13px 20px; border-radius: 14px; background: #0B1730; color: #fff; font-weight: 800; z-index: 200; }
@endsection

@section('content')
<section class="ra"><div class="wrap" style="max-width:900px">
  @if(session('success'))<div class="rs-toast" id="flash">{{ session('success') }}</div><script>setTimeout(function(){var f=document.getElementById('flash');if(f)f.remove();},4500)</script>@endif
  <a class="ra-back" href="{{ route('respuestas') }}">&larr; Volver a la relación de alumnos</a>
  <h1>{{ $a->student_name }}</h1>
  <div class="ra-sub">{{ $a->student_ref }} · {{ $a->course->name }} · {{ $a->status }}</div>
  <div class="ra-st">
    <div><b>{{ $grade ?? '—' }}</b><span>Nota final sobre 20</span></div>
    <div><b>{{ $a->auto_score !== null ? rtrim(rtrim(number_format($a->auto_score, 2), '0'), '.') : '—' }}</b><span>Automático (de 10)</span></div>
    <div class="{{ $a->infractions ? 'bad' : '' }}"><b>{{ $a->infractions }}</b><span>Incidencias</span></div>
    <div><b>{{ $a->durationLabel() }}</b><span>Duración</span></div>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;margin:6px 0 4px">
    <span class="ra-sub" style="align-self:center;margin:0">Descargar respuestas correctas y escritas:</span>
    @foreach(['word' => 'Word', 'pdf' => 'PDF', 'excel' => 'Excel'] as $f => $l)<a class="btn" data-no-loader href="{{ route('respuestas.descargar', [$a, $f]) }}" style="padding:8px 16px;border-radius:12px;background:#0B1730;color:#fff;font-weight:800;font-size:.9rem">{{ $l }}</a>@endforeach
  </div>
  @if($readable)
    <h3>Resumen autocalificado</h3>
    <div class="ra-st">
      <div><b>{{ $rep['mcOk'] }} / {{ $rep['mcN'] }}</b><span>Opción múltiple correctas</span></div>
      <div><b>{{ $rep['clOk'] }} / {{ $rep['clN'] }}</b><span>Espacios desplegables correctos</span></div>
      <div class="{{ $rep['wrong'] ? 'bad' : '' }}"><b>{{ $rep['wrong'] }} → −{{ str_replace('.', ',', $rep['wrong'] * $rep['penalty']) }}</b><span>Incorrectas y descuento</span></div>
      <div><b>{{ $rep['auto'] }} / {{ $rep['autoMax'] }}</b><span>Puntaje automático (con descuento)</span></div>
    </div>
    <h3>Opción múltiple</h3>
    @foreach($readable['mc'] as $i => $m)<div class="ra-q"><b>{{ $i + 1 }}. {{ $m['q'] }}</b><div class="{{ $m['ok'] ? 'ra-ok' : 'ra-no' }}">{{ $m['ok'] ? '✓' : '✗' }} Alumno: {{ $m['given'] ?? '(sin responder)' }}</div>@unless($m['ok'])<div class="ra-ok">Correcta: {{ $m['correct'] }}</div>@endunless</div>@endforeach
    <h3>Listas desplegables</h3>
    @foreach($rep['cloze'] as $i => $m)<div class="ra-q"><b>{{ $i + 1 }}. {{ $m['t'] }}</b>@foreach($m['parts'] as $k => $p)<div class="{{ $p['ok'] ? 'ra-ok' : 'ra-no' }}">Espacio {{ $k + 1 }}: {{ $p['ok'] ? '✓' : '✗' }} {{ $p['given'] ?? '(sin responder)' }}@unless($p['ok']) · <span class="ra-ok">correcta: {{ $p['correct'] }}</span>@endunless</div>@endforeach</div>@endforeach
    <h3>Preguntas abiertas: lo que escribió el alumno y calificación</h3>
    <p class="ra-sub" style="margin:0">Toque el puntaje de cada respuesta. La nota total se actualiza sola y no se muestra al alumno.</p>
    @include('academico.exam._grading', ['a' => $a, 'open' => $readable['open'], 'action' => route('respuestas.calificar', $a), 'openMax' => $openMax, 'showHint' => false, 'nextUrl' => $nextUrl])
  @else
    <p>Este alumno todavía no comenzó el examen.</p>
  @endif
  <h3>Registro de incidencias ({{ count($a->events ?? []) }})</h3>
  <div class="ra-ev"><table>@forelse($a->events ?? [] as $e)<tr><td>{{ $e['at'] ?? '' }}</td><td><b>{{ $e['type'] ?? '' }}</b></td><td>{{ $e['d'] ?? '' }}</td></tr>@empty<tr><td>Sin incidencias registradas.</td></tr>@endforelse</table></div>
</div></section>
@endsection
