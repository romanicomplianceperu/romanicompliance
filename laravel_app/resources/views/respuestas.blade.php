@extends('layouts.site')

@section('title', 'Respuestas del examen · Romani Compliance')
@section('robots', 'noindex, nofollow')

@section('styles')
.rs-hero { padding: clamp(36px, 5vw, 70px) 0 18px; }
.rs-hero .lead { margin-top: 10px; }
.rs-bar { display: grid; grid-template-columns: 1fr auto auto auto; gap: 10px; margin: 20px 0 14px; }
.rs-bar input, .rs-bar select { min-width: 0; padding: 13px 15px; border: 1.5px solid var(--line); border-radius: 14px; background: #fff; font: inherit; color: var(--ink); }
.rs-bar button { padding: 13px 20px; border: 0; border-radius: 14px; background: var(--blue); color: #fff; font: inherit; font-weight: 800; cursor: pointer; }
.rs-top { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; justify-content: space-between; padding: 14px 18px; margin-bottom: 14px; border-radius: 18px; background: linear-gradient(150deg, #2a5ce8, #153aa8); color: #fff; font-weight: 700; }
.rs-top a { padding: 10px 16px; border-radius: 12px; background: #fff; color: var(--blue); font-weight: 800; }
.rs-card { margin-bottom: 12px; border: 1px solid var(--line); border-radius: 20px; background: #fff; overflow: hidden; }
.rs-card > summary { list-style: none; display: grid; grid-template-columns: minmax(0, 1.6fr) repeat(4, auto); gap: 10px 18px; align-items: center; padding: 16px 18px; cursor: pointer; }
.rs-card > summary::-webkit-details-marker { display: none; }
.rs-n { font-weight: 800; line-height: 1.25; } .rs-n small { display: block; color: var(--muted); font-weight: 600; margin-top: 2px; overflow-wrap: anywhere; }
.rs-pill { padding: 6px 12px; border-radius: 999px; background: var(--soft); font-weight: 800; font-size: .84rem; white-space: nowrap; }
.rs-pill.bad { background: #FDE2E2; color: #9A2B2B; } .rs-pill.ok { background: #E6F6EF; color: #0E8A5F; }
.rs-body { padding: 4px 18px 20px; border-top: 1px solid var(--line); }
.rs-body h4 { margin: 18px 0 8px; font-size: .95rem; font-weight: 800; }
.rs-q { padding: 10px 0; border-bottom: 1px solid var(--line); font-size: .9rem; line-height: 1.5; }
.rs-ok { color: #0E8A5F; font-weight: 700; } .rs-no { color: #B3303A; font-weight: 700; }
.rs-ans { white-space: pre-wrap; overflow-wrap: anywhere; padding: 10px 12px; margin: 6px 0; border-radius: 12px; background: var(--soft); }
.rs-ev { max-height: 240px; overflow: auto; font-size: .82rem; border: 1px solid var(--line); border-radius: 12px; }
.rs-ev table { width: 100%; border-collapse: collapse; } .rs-ev td { padding: 6px 10px; border-bottom: 1px solid var(--line); }
.rs-gr input[type=number] { width: 84px; padding: 8px; border: 1.5px solid var(--line); border-radius: 10px; font: inherit; font-weight: 800; text-align: center; }
.rs-gr textarea { width: 100%; min-height: 60px; padding: 10px; border: 1.5px solid var(--line); border-radius: 12px; font: inherit; }
.rs-save { margin-top: 10px; padding: 12px 20px; border: 0; border-radius: 12px; background: var(--ink); color: #fff; font: inherit; font-weight: 800; cursor: pointer; }
.rs-empty { padding: 34px 20px; text-align: center; border: 1.5px dashed var(--line); border-radius: 20px; color: var(--muted); }
@media (max-width: 820px) { .rs-bar { grid-template-columns: 1fr; } .rs-card > summary { grid-template-columns: 1fr 1fr; } .rs-n { grid-column: 1 / -1; } }
@endsection

@section('content')
<section class="rs-hero">
  <div class="wrap">
    <div class="kicker">Examen final</div>
    <h1 class="display">Respuestas</h1>
    <p class="lead">Intentos enviados con sus respuestas, incidencias registradas y calificación. Toque un alumno para ver el detalle.</p>
    <form class="rs-bar" method="GET" action="{{ route('respuestas') }}">
      <input type="search" name="q" value="{{ $q }}" placeholder="Buscar por alumno, correo o código" aria-label="Buscar">
      <select name="curso" aria-label="Curso" onchange="this.form.submit()"><option value="">Todos los cursos</option>@foreach($courses as $c)<option value="{{ $c->id }}" @selected($courseId === $c->id)>{{ $c->name }}</option>@endforeach</select>
      <select name="estado" aria-label="Estado" onchange="this.form.submit()"><option value="">Solo enviados</option><option value="todos" @selected($all)>Todos (incluye en curso)</option></select>
      <button type="submit">Buscar</button>
    </form>
  </div>
</section>
<section class="sec" style="padding-top:0"><div class="wrap">
  @if(session('success'))<div class="rs-top" style="background:#0E8A5F">{{ session('success') }}</div>@endif
  <div class="rs-top"><span>{{ $attempts->count() }} {{ $attempts->count() === 1 ? 'intento' : 'intentos' }}</span><a href="{{ route('respuestas.excel', request()->only('curso', 'estado', 'q') ? ['course' => $courseId, 'q' => $q] : []) }}" data-no-loader download>Descargar Excel con notas</a></div>
  @forelse($attempts as $a)
    @php($max = \App\Support\AcademicExams::openMax(\App\Support\AcademicExams::bank($a->course->slug)))
    @php($grade = $a->finalGrade($max))
    <details class="rs-card" id="a{{ $a->id }}" @if(request('abrir') == $a->id) open @endif>
      <summary>
        <div class="rs-n">{{ $a->student_name }}<small>{{ $a->student_ref }} · {{ $a->course->name }}</small></div>
        <span class="rs-pill {{ $a->status === 'enviado' ? 'ok' : '' }}">{{ $a->status }}</span>
        <span class="rs-pill">{{ $a->submitted_at?->format('d/m H:i') ?? '—' }}</span>
        <span class="rs-pill {{ $a->infractions ? 'bad' : '' }}">{{ $a->infractions }} incidencias</span>
        <span class="rs-pill">Nota: {{ $grade ?? '—' }}</span>
      </summary>
      <div class="rs-body">
        <p style="margin:12px 0 0;color:var(--muted)">Inicio {{ $a->started_at?->format('d/m/Y H:i:s') ?? '—' }} · Duración {{ $a->durationLabel() }} · Automático {{ $a->auto_score !== null ? rtrim(rtrim(number_format($a->auto_score, 2), '0'), '.').' / '.(int) $a->auto_max : '—' }}</p>
        @if($details[$a->id])
          <form class="rs-gr" method="POST" action="{{ route('respuestas.calificar', $a) }}">@csrf @method('PATCH')
            <h4>Preguntas abiertas (0 a {{ (int) $openMax }} puntos cada una)</h4>
            @foreach($details[$a->id]['open'] as $i => $o)
              <div class="rs-q"><b>{{ $i + 1 }}. {{ $o['q'] }}</b><div class="rs-ans">{{ $o['given'] !== '' ? $o['given'] : '(sin respuesta)' }}</div>
              Puntaje: <input type="number" name="scores[op{{ $i }}]" min="0" max="{{ (int) $openMax }}" step="0.25" value="{{ $a->open_scores['op'.$i] ?? '' }}"> / {{ (int) $openMax }}</div>
            @endforeach
            <textarea name="feedback" placeholder="Comentario general (opcional)">{{ $a->feedback }}</textarea>
            <button class="rs-save" type="submit">Guardar calificación</button>
          </form>
          <h4>Opción múltiple</h4>
          @foreach($details[$a->id]['mc'] as $i => $m)<div class="rs-q"><b>{{ $i + 1 }}. {{ $m['q'] }}</b><div class="{{ $m['ok'] ? 'rs-ok' : 'rs-no' }}">{{ $m['ok'] ? '✓' : '✗' }} {{ $m['given'] ?? '(sin responder)' }}</div></div>@endforeach
          <h4>Verdadero o falso</h4>
          @foreach($details[$a->id]['tf'] as $i => $m)<div class="rs-q"><b>{{ $i + 1 }}. {{ $m['q'] }}</b><div class="{{ $m['ok'] ? 'rs-ok' : 'rs-no' }}">{{ $m['ok'] ? '✓' : '✗' }} {{ $m['given'] ?? '(sin responder)' }}</div></div>@endforeach
          <h4>Completar con selectores</h4>
          @foreach($details[$a->id]['cloze'] as $i => $m)<div class="rs-q"><b>{{ $i + 1 }}. {{ $m['t'] }}</b>@foreach($m['parts'] as $k => $p)<div class="{{ $p['ok'] ? 'rs-ok' : 'rs-no' }}">Espacio {{ $k + 1 }}: {{ $p['ok'] ? '✓' : '✗' }} {{ $p['given'] ?? '(sin responder)' }}</div>@endforeach</div>@endforeach
        @else
          <p>Este alumno todavía no comenzó el examen.</p>
        @endif
        <h4>Registro de incidencias ({{ count($a->events ?? []) }})</h4>
        <div class="rs-ev"><table>@forelse($a->events ?? [] as $e)<tr><td>{{ $e['at'] ?? '' }}</td><td><b>{{ $e['type'] ?? '' }}</b></td><td>{{ $e['d'] ?? '' }}</td></tr>@empty<tr><td>Sin incidencias.</td></tr>@endforelse</table></div>
      </div>
    </details>
  @empty
    <div class="rs-empty">Todavía no hay intentos{{ $all ? '' : ' enviados' }}{{ $q || $courseId ? ' con ese filtro' : '' }}.</div>
  @endforelse
</div></section>
@endsection
