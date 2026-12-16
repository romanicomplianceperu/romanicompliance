@extends('layouts.site')

@section('title', $course->title.' · Romani Compliance')
@section('robots', 'noindex')

@section('styles')
.cl { padding: clamp(40px, 6vw, 80px) 0; }
.cl-card { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); gap: clamp(20px, 4vw, 44px); align-items: center; max-width: 980px; }
.cl-cv { position: relative; border-radius: 24px; overflow: hidden; background: var(--ink); aspect-ratio: 16 / 9; }
.cl-cv img { width: 100%; height: 100%; object-fit: cover; filter: grayscale(.5); }
.cl-lock { position: absolute; left: 14px; top: 14px; padding: 7px 14px; border-radius: 999px; background: #0B1730; color: #fff; font-weight: 800; font-size: .85rem; }
.cl h1 { font-size: clamp(1.6rem, 3.4vw, 2.4rem); font-weight: 800; letter-spacing: -.025em; line-height: 1.15; }
.cl p { color: var(--muted); margin-top: 12px; line-height: 1.65; }
.cl-note { margin-top: 18px; padding: 16px 18px; border-radius: 16px; background: var(--blue-50); color: var(--ink); font-weight: 600; line-height: 1.55; }
.cl-go { display: inline-flex; margin-top: 20px; padding: 14px 24px; border-radius: 14px; background: var(--blue); color: #fff; font-weight: 800; }
@media (max-width: 760px) { .cl-card { grid-template-columns: 1fr; } }
@endsection

@section('content')
<section class="cl">
  <div class="wrap">
    <div class="cl-card">
      <div class="cl-cv">
        @if($course->cover_image)<img src="{{ asset('storage/'.$course->cover_image) }}" alt="{{ $course->title }}">@endif
        <span class="cl-lock">&#128274; Curso cerrado</span>
      </div>
      <div>
        <div class="kicker">{{ $course->category->name ?? 'Curso' }}</div>
        <h1>{{ $course->title }}</h1>
        @if($course->description)<p>{{ \Illuminate\Support\Str::limit($course->description, 260) }}</p>@endif
        <div class="cl-note">Este curso está cerrado por ahora. Las instrucciones de acceso se publicarán cuando se abra la inscripción.</div>
        <a class="cl-go" href="{{ route('courses.catalog') }}">Ver los demás cursos</a>
      </div>
    </div>
  </div>
</section>
@endsection
