@extends('layouts.site')

@section('title', $title.' · Romani Compliance')
@section('robots', 'noindex, nofollow')

@section('styles')
.ex-hero { padding: clamp(36px, 6vw, 80px) 0; }
.ex-grid { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); gap: clamp(22px, 4vw, 48px); align-items: start; max-width: 1040px; }
.ex-top { display: flex; align-items: center; gap: 14px; margin-bottom: 18px; }
.ex-top img { height: 46px; width: auto; }
.ex-tag { display: inline-flex; padding: 7px 14px; border-radius: 999px; background: var(--blue-50); color: var(--blue); font-weight: 800; font-size: .85rem; }
.ex-hero h1 { font-size: clamp(1.8rem, 4vw, 2.8rem); font-weight: 800; letter-spacing: -.03em; line-height: 1.1; margin: 8px 0 14px; }
.ex-lead { color: var(--muted); line-height: 1.65; }
.ex-facts { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 22px; }
.ex-facts div { padding: 14px 16px; border-radius: 16px; background: var(--soft); }
.ex-facts b { display: block; font-size: 1.5rem; font-weight: 800; color: var(--ink); line-height: 1.1; }
.ex-facts span { font-size: .84rem; color: var(--muted); font-weight: 600; }
.ex-warn { margin-top: 18px; padding: 16px 18px; border-radius: 16px; background: #FFF3F3; border: 1px solid #F1C4C4; color: #8A1F1F; font-weight: 600; line-height: 1.55; }
.ex-card { padding: clamp(22px, 3.4vw, 32px); border-radius: 24px; color: #fff; background: linear-gradient(150deg, #2a5ce8 0%, #1F4FD8 48%, #153aa8 100%); box-shadow: 0 26px 50px -28px rgba(31,79,216,.8); }
.ex-card h2 { font-size: 1.3rem; font-weight: 800; margin: 0 0 4px; color: #fff; }
.ex-card p { margin: 0 0 16px; color: rgba(255,255,255,.85); font-size: .92rem; }
.ex-card label { display: block; margin: 12px 0 6px; font-size: .84rem; font-weight: 700; }
.ex-card input[type=text] { width: 100%; padding: 14px 15px; border: 2px solid transparent; border-radius: 14px; background: #fff; color: #0B1730; font: inherit; font-size: 1rem; }
.ex-card input[type=text]:focus { outline: none; border-color: #9DB5EB; }
.ex-hint { margin-top: 5px; font-size: .78rem; color: rgba(255,255,255,.78); }
.ex-err { margin-bottom: 8px; padding: 11px 14px; border-radius: 12px; background: #fff; color: #B3303A; font-weight: 700; font-size: .9rem; }
.ex-go { margin-top: 18px; width: 100%; padding: 16px 20px; border: 0; border-radius: 14px; background: #fff; color: #1F4FD8; font: inherit; font-size: 1.02rem; font-weight: 800; cursor: pointer; }
.ex-notice { padding: 16px 18px; margin-bottom: 18px; border-radius: 16px; background: #FFF3F3; border: 1px solid #F1C4C4; color: #8A1F1F; font-weight: 700; line-height: 1.5; }
.ex-hp { position: absolute; left: -9999px; }
@media (max-width: 820px) { .ex-grid { grid-template-columns: 1fr; } }
@endsection

@section('content')
<section class="ex-hero">
  <div class="wrap">
    <div class="ex-grid">
      <div>
        <div class="ex-top">
          @if($university->logo_url)<img src="{{ $university->logo_url }}" alt="{{ $university->short_name }}">@endif
          <span class="ex-tag">Examen final supervisado</span>
        </div>
        <h1>{{ $course->name }}</h1>
        <p class="ex-lead">{{ $university->name }} · {{ $course->faculty }}. Este examen se rinde una sola vez, con identificación y bajo supervisión automática de la plataforma.</p>
        <div class="ex-facts">
          <div><b>{{ $counts['mc'] + $counts['tf'] + $counts['cloze'] + $counts['open'] }}</b><span>preguntas en total</span></div>
          <div><b>{{ $minutes }} min</b><span>de tiempo para resolverlo</span></div>
          <div><b>{{ $counts['mc'] }} + {{ $counts['cloze'] }}</b><span>opción múltiple y de seleccionar con listas desplegables</span></div>
          <div><b>{{ $counts['open'] }}</b><span>preguntas abiertas (las de mayor puntaje)</span></div>
          <div><b>{{ $window['start']->format('H:i') }}–{{ $window['end']->format('H:i') }}</b><span>horario del examen (hora de Lima){{ $window['open'] ? ' · abierto ahora' : ' · bloqueado ahora' }}</span></div>
        </div>
        <div class="ex-warn">Cada respuesta incorrecta resta 0,25 puntos del total; las no respondidas no restan. Antes de empezar verá las reglas del examen, una por una. Debe aceptarlas todas. La plataforma detecta y registra salir de la página, copiar y pegar, capturas de pantalla y la inactividad.</div>
      </div>
      <div class="ex-card">
        @if($notice)<div class="ex-notice">{{ $notice }}</div>@endif
        @if(! $window['open'])<div class="ex-notice">Examen bloqueado. Solo se puede iniciar de {{ $window['label'] }}.</div>@endif
        <h2>Identifíquese para ingresar</h2>
        <p>Necesitamos su nombre completo y su correo de estudiante o su código de estudiante.</p>
        <form method="POST" action="{{ route('academico.exam.enter', [$university->slug, $course->slug]) }}">
          @csrf
          <div class="ex-hp"><label>Sitio web<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          @if($errors->any())<div class="ex-err" role="alert">{{ $errors->first() }}</div>@endif
          <label for="exName">Nombre completo</label>
          <input type="text" id="exName" name="student_name" value="{{ old('student_name') }}" placeholder="Nombres y apellidos" autocomplete="name" required>
          <label for="exRef">Correo de estudiante o código de estudiante</label>
          <input type="text" id="exRef" name="student_ref" value="{{ old('student_ref') }}" placeholder="correo@unp.edu.pe o código" autocomplete="off" required>
          <div class="ex-hint">Con este dato se controla que el examen se rinda una sola vez.</div>
          <button class="ex-go" type="submit"@if(! $window['open']) disabled style="opacity:.5;cursor:not-allowed"@endif>Continuar a las reglas del examen</button>
        </form>
      </div>
    </div>
  </div>
</section>
@endsection
