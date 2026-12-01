@extends('layouts.site')

@section('title', 'Capacitaciones · Romani Compliance')

@section('styles')
.ap-hero { padding: clamp(40px, 6vw, 80px) 0 clamp(24px, 3vw, 36px); }
.ap-back { display: inline-flex; align-items: center; gap: 6px; font-weight: 700; color: var(--muted); margin-bottom: 22px; }
.ap-back:hover { color: var(--blue); }
.ap-back svg { width: 18px; height: 18px; }
.ap-hero .lead { margin-top: 14px; }
/* Tarjeta del curso */
.ap-course { display: flex; flex-direction: column; gap: 14px; max-width: 760px; padding: clamp(22px, 4vw, 38px); border: 1px solid var(--line); border-radius: 24px; background: #fff; box-shadow: 0 24px 50px -34px rgba(10,23,48,.45); transition: transform .3s var(--ease), border-color .25s, box-shadow .25s; }
.ap-course:hover { transform: translateY(-4px); border-color: var(--blue); box-shadow: 0 24px 50px -32px rgba(10,23,48,.5); }
.ap-course .cv { background: var(--ink); min-height: 260px; }
.ap-course .cv img { width: 100%; height: 100%; object-fit: cover; }
.ap-course .bd { padding: clamp(24px, 3.5vw, 40px); display: flex; flex-direction: column; gap: 14px; }
.ap-course .badge-x { align-self: flex-start; padding: 6px 12px; border-radius: 999px; background: var(--blue-50); color: var(--blue); font-weight: 700; font-size: .84rem; }
.ap-course h2 { font-size: clamp(1.4rem, 2.6vw, 2rem); font-weight: 800; letter-spacing: -0.025em; line-height: 1.2; }
.ap-course p { color: var(--muted); }
.ap-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
.ap-stats div { background: var(--soft); border-radius: 14px; padding: 12px; text-align: center; }
.ap-stats b { display: block; font-size: 1.4rem; font-weight: 800; line-height: 1.1; }
.ap-stats span { font-size: .78rem; color: var(--muted); font-weight: 600; }
.ap-course .tag { align-self: flex-start; padding: 6px 12px; border-radius: 999px; background: var(--blue-50); color: var(--blue); font-weight: 700; font-size: .84rem; }
.ap-course .go { display: flex; align-items: center; justify-content: center; gap: 10px; margin-top: 6px; padding: 15px 22px; border-radius: 14px; background: var(--blue); color: #fff; font-weight: 800; font-size: 1rem; box-shadow: 0 14px 28px -14px rgba(31,79,216,.75); transition: background .2s; }
.ap-course .go .ic { width: 20px; height: 20px; }
.ap-course:hover .go { background: var(--blue-d); }
@media (min-width: 721px) { .ap-course .go { align-self: flex-start; padding: 14px 26px; } }
@media (max-width: 820px) { .ap-course { grid-template-columns: 1fr; } .ap-course .cv { min-height: 200px; } .ap-stats { grid-template-columns: repeat(2, 1fr); } }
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
      <a href="{{ route('courses.show', $featured) }}" class="ap-course rv">
        <h2>{{ $featured->title }}</h2>
        <p>{{ $featured->description }}</p>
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
