@extends('layouts.site')

@section('title', 'Mis resultados · '.$course->name)
@section('robots', 'noindex, nofollow')

@section('styles')
.rs { padding: clamp(28px, 4vw, 56px) 0 48px; }
.rs-back { display: inline-flex; font-weight: 800; color: var(--muted); margin-bottom: 14px; }
.rs h1 { font-size: clamp(1.5rem, 3.4vw, 2.2rem); font-weight: 800; letter-spacing: -.02em; line-height: 1.15; }
.rs-sub { color: var(--muted); font-weight: 600; margin-top: 4px; overflow-wrap: anywhere; }
.rs-banner { margin: 18px 0; padding: 16px 18px; border-radius: 16px; font-weight: 700; line-height: 1.55; }
.rs-wait { background: #FFF8E6; border: 1px solid #F0DCA0; color: #7A5A00; } .rs-bad { background: #FFF3F3; border: 1px solid #F1C4C4; color: #8A1F1F; } .rs-good { background: #EEF8F2; border: 1px solid #BFE3CF; color: #0E6B4A; }
.rs-st { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin: 18px 0; }
.rs-st div { padding: 14px 16px; border-radius: 16px; background: var(--soft); }
.rs-st b { display: block; font-size: 1.5rem; font-weight: 800; line-height: 1.1; } .rs-st span { font-size: .8rem; color: var(--muted); font-weight: 700; }
.rs-st .bad b { color: #B3262E; }
.rs h3 { margin: 26px 0 8px; font-size: 1.1rem; font-weight: 800; }
.rs-q { padding: 10px 0; border-bottom: 1px solid var(--line); font-size: .92rem; line-height: 1.5; }
.rs-ok { color: #0E8A5F; font-weight: 700; } .rs-no { color: #B3303A; font-weight: 700; }
.rs-ans { white-space: pre-wrap; padding: 10px 12px; border-radius: 10px; background: var(--soft); margin: 6px 0; overflow-wrap: anywhere; }
.rs-dl { display: inline-flex; padding: 12px 20px; border-radius: 12px; background: #0B1730; color: #fff; font-weight: 800; }
@endsection

@section('content')
<section class="rs"><div class="wrap" style="max-width:900px">
  <a class="rs-back" href="{{ route('academico.course', [$university->slug, $course->slug]) }}">&larr; Volver al curso</a>
  <h1>{{ $a->student_name }} @include('academico.exam._device', ['a' => $a])</h1>
  <div class="rs-sub">{{ $a->student_ref }} · {{ $course->name }}</div>

  @if(! $finished)
    <div class="rs-banner rs-wait">{{ $a->status === 'en_curso' ? 'Su examen está en curso y todavía no fue enviado.' : 'Todavía no comenzó el examen con este correo.' }}</div>
  @elseif($a->status === 'expirado')
    <div class="rs-banner rs-bad">No envió el examen antes de que terminara el tiempo, por lo que su examen no quedó registrado y no cuenta. Abajo puede ver lo ocurrido durante su intento. Ante cualquier duda, comuníquese con el docente.</div>
  @elseif(! $reveal)
    <div class="rs-banner rs-wait">Su examen fue recibido. Sus respuestas y su nota estarán disponibles cuando termine el horario del examen ({{ $window['label'] }}). Vuelva a ingresar su correo después de esa hora.</div>
  @elseif(! $graded)
    <div class="rs-banner rs-wait">Su examen fue recibido. La nota total está pendiente: el docente aún debe calificar las preguntas abiertas. Mientras tanto puede ver sus respuestas de marcar y de listas desplegables.</div>
  @else
    <div class="rs-banner rs-good">Su examen ya está calificado.</div>
  @endif

  @if($finished)
    <div class="rs-st">
      <div><b>{{ $reveal && $graded ? $rep['grade'].' / 20' : 'Pendiente' }}</b><span>Nota total</span></div>
      <div class="{{ $rep['inc'] ? 'bad' : '' }}"><b>{{ $rep['inc'] }}</b><span>Incidentes</span></div>
      @if($reveal)
        <div><b>{{ $rep['mcOk'] }} / {{ $rep['mcN'] }}</b><span>Opción múltiple correctas</span></div>
        <div><b>{{ $rep['clOk'] }} / {{ $rep['clN'] }}</b><span>Espacios desplegables correctos</span></div>
        <div class="{{ $rep['wrong'] ? 'bad' : '' }}"><b>−{{ str_replace('.', ',', $rep['wrong'] * $rep['penalty']) }}</b><span>Descuento por {{ $rep['wrong'] }} incorrecta(s)</span></div>
      @endif
    </div>
    @if($reveal && trim($rep['feedback']) !== '')
      <div class="rs-banner" style="background:#EAF0FB;border:1px solid #BCD0F5;color:#0B1730"><b style="display:block;margin-bottom:4px;color:#1F4FD8">Comentario del docente</b><span style="white-space:pre-wrap;font-weight:600">{{ $rep['feedback'] }}</span></div>
    @endif
    @if($reveal && $graded)<a class="rs-dl" data-no-loader href="{{ route('academico.results.download', $a->token) }}">Descargar mi nota (PDF)</a>@endif

    @include('academico.exam._events', ['timeline' => $rep['timeline']])

    @if($reveal)
      <h3>Opción múltiple</h3>
      @foreach($rep['mc'] as $i => $m)<div class="rs-q"><b>{{ $i + 1 }}. {{ $m['q'] }}</b><div class="{{ $m['ok'] ? 'rs-ok' : 'rs-no' }}">{{ $m['ok'] ? '✓ Correcta' : '✗ Incorrecta' }} · su respuesta: {{ $m['given'] ?? '(sin responder)' }}</div>@unless($m['ok'])<div class="rs-ok">Respuesta correcta: {{ $m['correct'] }}</div>@endunless</div>@endforeach
      <h3>Listas desplegables</h3>
      @foreach($rep['cloze'] as $i => $m)<div class="rs-q"><b>{{ $i + 1 }}. {{ $m['t'] }}</b>@foreach($m['parts'] as $k => $p)<div class="{{ $p['ok'] ? 'rs-ok' : 'rs-no' }}">Espacio {{ $k + 1 }}: {{ $p['ok'] ? '✓' : '✗' }} {{ $p['given'] ?? '(sin responder)' }}@unless($p['ok']) · <span class="rs-ok">correcta: {{ $p['correct'] }}</span>@endunless</div>@endforeach</div>@endforeach
      <h3>Preguntas abiertas</h3>
      @foreach($rep['open'] as $i => $o)<div class="rs-q"><b>{{ $i + 1 }}. {{ $o['q'] }}</b><div class="rs-ans">{{ $o['given'] !== '' ? $o['given'] : '(sin responder)' }}</div><div><b>Puntaje:</b> {{ $o['score'] === null ? 'pendiente de calificar' : $o['score'] }}</div></div>@endforeach
    @endif
  @endif
</div></section>
@endsection
