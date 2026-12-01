@extends('layouts.site')

@section('title', 'Capacitaciones · Romani Compliance')

@section('styles')
.ap-hero { padding: clamp(40px, 6vw, 80px) 0 clamp(24px, 3vw, 36px); }
.ap-back { display: flex; width: fit-content; align-items: center; gap: 6px; font-weight: 700; color: var(--muted); margin-bottom: 22px; }
.ap-back:hover { color: var(--blue); }
.ap-back svg { width: 18px; height: 18px; }
.ap-hero .lead { margin-top: 14px; }
/* Tarjeta del curso */
.ap-course { position: relative; display: flex; flex-direction: column; gap: 16px; max-width: 760px; padding: clamp(24px, 4vw, 38px); border-radius: 24px; color: #fff; background: linear-gradient(150deg, #2a5ce8 0%, #1f4fd8 45%, #153aa8 100%); box-shadow: 0 26px 50px -26px rgba(31,79,216,.75); overflow: hidden; transition: transform .3s var(--ease), box-shadow .25s; }
.ap-course::after { content: ''; position: absolute; right: -90px; top: -90px; width: 260px; height: 260px; border-radius: 50%; background: rgba(255,255,255,.08); pointer-events: none; }
.ap-course:hover { transform: translateY(-4px); box-shadow: 0 30px 56px -26px rgba(31,79,216,.85); }
.ap-course .tag { align-self: flex-start; padding: 6px 13px; border-radius: 999px; background: rgba(255,255,255,.16); font-weight: 700; font-size: .82rem; }
.ap-course h2 { font-size: clamp(1.4rem, 2.6vw, 2rem); font-weight: 800; letter-spacing: -0.025em; line-height: 1.2; color: #fff; }
.ap-course p { color: rgba(255,255,255,.84); line-height: 1.6; }
.ap-meta { display: flex; flex-wrap: wrap; gap: 8px 18px; font-size: .9rem; font-weight: 600; color: rgba(255,255,255,.92); }
.ap-meta span { display: inline-flex; align-items: center; gap: 7px; }
.ap-meta svg { width: 17px; height: 17px; }
.ap-by { display: flex; align-items: center; gap: 12px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,.2); }
.ap-by img { width: 46px; height: 46px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255,255,255,.7); flex-shrink: 0; }
.ap-by b { display: block; font-size: .98rem; line-height: 1.25; }
.ap-by small { display: block; font-size: .8rem; opacity: .8; }
.ap-course .go { display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 4px; padding: 15px 22px; border-radius: 14px; background: #fff; color: var(--blue); font-weight: 800; font-size: 1rem; transition: transform .2s; }
.ap-course .go .ic { width: 20px; height: 20px; }
.ap-course:hover .go { transform: translateX(3px); }
@media (min-width: 721px) { .ap-course .go { align-self: flex-start; padding: 14px 26px; } }
@endsection

@section('content')
<section class="ap-hero">
  <div class="wrap">
    <a href="{{ route('aprendizaje.index') }}" class="ap-back"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg> Volver</a>
    <div class="kicker rv">Aprendizaje</div>
    <h1 class="display rv">Capacitaciones</h1>
    <p class="lead rv">Programas de formación en compliance, prevención LA/FT y gestión de riesgos.</p>
  </div>
</section>

@php
  $programs = \App\Models\Course::where('slug', 'cuestiones-problematicas-lavado-activos-arequipa')->where('is_published', true)->get();
@endphp

<section class="sec" style="padding-top:0">
  <div class="wrap">
    @if($programs->isNotEmpty())
    @foreach($programs as $featured)
      @php $mins = (int) $featured->duration_minutes; $dur = $mins >= 60 ? intdiv($mins, 60).' h'.($mins % 60 ? ' '.($mins % 60).' min' : '') : $mins.' min'; @endphp
      <a href="{{ route('courses.show', $featured) }}" class="ap-course rv">
        <span class="tag">Taller · Edición Arequipa</span>
        <h2>{{ $featured->title }}</h2>
        <p>{{ \Illuminate\Support\Str::limit($featured->description, 150, '…', true) }}</p>
        <div class="ap-meta">
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>Aprox. {{ $dur }} de actividades</span>
          <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="5" width="17" height="15" rx="2.5"/><path d="M3.5 10h17M8 3v4M16 3v4"/></svg>3 sesiones</span>
        </div>
        <div class="ap-by">
          <img src="{{ asset('images/denis-romani-avatar.webp') }}" alt="Denis Gabriel Romani Seminario" width="46" height="46" loading="lazy">
          <div><b>Denis Gabriel Romani Seminario</b><small>Docente</small></div>
        </div>
        <span class="go">Entrar al curso @include('site.partials.icon', ['name' => 'arrow'])</span>
      </a>
    @endforeach
    @else
      <p class="lead">Estamos preparando esta sección. Muy pronto encontrará aquí más programas de formación.</p>
    @endif
    <p class="muted" style="margin-top:28px">¿Busca una capacitación para su empresa? <a class="lnk" href="{{ route('capacitaciones') }}">Ver programas corporativos @include('site.partials.icon', ['name' => 'arrow'])</a></p>
  </div>
</section>
@endsection
