@extends('admin.layout')

@section('title', 'Encuesta · '.$course->title)

@section('content')
<div class="page-head">
  <h2 style="font-size:1.15rem">{{ $course->title }} — encuesta de satisfacción</h2>
  <a href="{{ route('admin.courses.participants', $course) }}" class="btn btn-outline btn-sm">← Participantes</a>
</div>

<div class="card" style="margin-bottom:1rem;padding:1.2rem 1.4rem;">
  <strong>{{ $surveys->count() }}</strong> {{ $surveys->count() === 1 ? 'respuesta' : 'respuestas' }} anónimas
  @if($recommend !== null) · <strong>{{ $recommend }}%</strong> recomendaría el taller @endif
</div>

@if($surveys->isNotEmpty())
<div class="card" style="margin-bottom:1rem;">
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Criterio</th><th>Promedio (1–5)</th></tr></thead>
    <tbody>
      <tr><td><strong>Calificación general</strong></td><td><strong>{{ $general ?? '—' }}</strong></td></tr>
      @foreach(\App\Models\CourseSurvey::RATINGS as $key => $label)
        <tr><td>{{ $label }}</td><td><strong>{{ $averages[$key] ?? '—' }}</strong></td></tr>
      @endforeach
    </tbody>
  </table></div>
</div>

<div class="card">
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Fecha</th><th>General</th><th>Recomienda</th><th>Lo más útil</th><th>Qué mejoraría</th></tr></thead>
    <tbody>
      @foreach($surveys as $s)
        <tr>
          <td>{{ $s->created_at->timezone('America/Lima')->format('d/m/Y H:i') }}</td>
          <td>{{ $s->ratings['general'] ?? '—' }}</td>
          <td>{{ $s->recommend === null ? '—' : ($s->recommend ? 'Sí' : 'No') }}</td>
          <td>{{ $s->most_useful ?: '—' }}</td>
          <td>{{ $s->to_improve ?: '—' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table></div>
</div>
@else
<div class="card"><div class="empty-state">Todavía no hay respuestas.</div></div>
@endif
@endsection
