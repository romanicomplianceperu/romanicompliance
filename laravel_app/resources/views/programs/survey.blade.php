@extends('layouts.site')

@section('title', 'Encuesta del taller · Edición '.$program['label'].' · Romani Compliance')
@section('description', 'Encuesta anónima del taller sobre lavado de activos, edición '.$program['label'].'.')
@section('robots', 'noindex, nofollow')

@section('styles')
.sv-hero { background: var(--ink); color: #fff; padding: clamp(36px, 6vw, 72px) 0 clamp(70px, 9vw, 110px); }
.sv-hero h1 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; letter-spacing: -0.04em; line-height: 1.08; margin: 0; }
.sv-hero p { color: rgba(255,255,255,.7); margin-top: 14px; max-width: 520px; }
.sv-wrap { max-width: 640px; margin: -56px auto 0; padding: 0 20px 90px; position: relative; z-index: 2; }
@endsection

@section('content')
<section class="sv-hero">
  <div class="wrap">
    <h1 class="rv">Encuesta del taller</h1>
    <p class="rv">Edición {{ $program['label'] }}. Toma menos de un minuto.</p>
  </div>
</section>
<div class="sv-wrap">
  @include('programs._survey-card', ['program' => $program, 'course' => $course])
</div>
@endsection
