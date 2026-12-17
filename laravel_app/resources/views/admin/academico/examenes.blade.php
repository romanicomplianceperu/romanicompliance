@extends('admin.layout')

@section('title', 'Exámenes finales')

@section('content')
<div class="page-head">
  <div>
    <h2 style="font-size:1.15rem">Exámenes finales</h2>
    <div class="form-hint">Intentos de los alumnos en el examen supervisado. Las preguntas cerradas se califican solas; las abiertas las califica usted.</div>
  </div>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card" style="margin-bottom:1.2rem;">
  <h3 style="font-size:1rem;margin:0 0 4px;">Horario del examen (hora de Lima)</h3>
  <div class="form-hint" style="margin-bottom:10px">«Según horario» solo permite iniciar entre la hora de inicio y la de fin (con fecha, solo ese día). «Abierto» lo habilita sin restricción; «Cerrado» lo bloquea. Quien ya empezó conserva sus 45 minutos.</div>
  @foreach($courses as $c)
    @php($w = $windows[$c->slug])
    <form method="POST" action="{{ route('admin.exams.schedule', $c->slug) }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;padding:10px 0;border-top:1px solid var(--line);">
      @csrf @method('PATCH')
      <div style="min-width:170px;flex:1"><b>{{ $c->name }}</b><div class="form-hint">Ahora: {{ $w['open'] ? 'habilitado' : 'bloqueado' }} · {{ $w['label'] }}</div></div>
      <div><label class="form-hint" style="display:block">Modo</label><select name="mode">@foreach(['horario' => 'Según horario', 'abierto' => 'Abierto', 'cerrado' => 'Cerrado'] as $k => $l)<option value="{{ $k }}" @selected($w['mode'] === $k)>{{ $l }}</option>@endforeach</select></div>
      <div><label class="form-hint" style="display:block">Inicio</label><input type="time" name="start" value="{{ $w['cfg']['start'] }}" required></div>
      <div><label class="form-hint" style="display:block">Fin</label><input type="time" name="end" value="{{ $w['cfg']['end'] }}" required></div>
      <div><label class="form-hint" style="display:block">Fecha (opcional)</label><input type="date" name="date" value="{{ $w['cfg']['date'] }}"></div>
      <button class="btn btn-gold btn-sm" type="submit">Guardar</button>
    </form>
  @endforeach
  @if($errors->any())<div class="alert alert-error" style="margin-top:8px">{{ $errors->first() }}</div>@endif
</div>
<div class="card" style="margin-bottom:1.2rem;display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
  <form method="GET" action="{{ route('admin.exams.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;flex:1;">
    <div style="flex:1;min-width:200px;"><label class="form-hint" style="display:block;margin-bottom:4px;">Buscar alumno, correo o código</label><input type="search" name="q" value="{{ $q }}" style="width:100%;"></div>
    <div><label class="form-hint" style="display:block;margin-bottom:4px;">Curso</label><select name="course" onchange="this.form.submit()"><option value="">Todos</option>@foreach($courses as $c)<option value="{{ $c->id }}" @selected($courseId === $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <button class="btn btn-gold btn-sm" type="submit">Buscar</button>
  </form>
  <a class="btn btn-sm" style="background:#fff;border:1px solid var(--line);" data-no-loader href="{{ route('admin.exams.excel', request()->only('course', 'q')) }}">Descargar Excel</a>
</div>
<div class="card"><div class="table-wrap"><table class="table">
  <thead><tr><th>Alumno</th><th>Curso</th><th>Estado</th><th>Envío</th><th>Duración</th><th>Incidencias</th><th>Autom.</th><th>Nota</th><th></th></tr></thead>
  <tbody>
  @forelse($attempts as $a)
    @php($max = \App\Support\AcademicExams::openMax(\App\Support\AcademicExams::bank($a->course->slug)))
    <tr>
      <td><b>{{ $a->student_name }}</b> @include('academico.exam._device', ['a' => $a])<br><span class="form-hint">{{ $a->student_ref }}</span></td>
      <td>{{ $a->course->name }}</td>
      <td><span class="badge {{ $a->status === 'enviado' ? 'badge-gold' : 'badge-gray' }}">{{ $a->status }}</span></td>
      <td>{{ $a->submitted_at?->format('d/m H:i') ?? '—' }}</td>
      <td>{{ $a->durationLabel() }}</td>
      <td><b style="color:{{ $a->infractions > 0 ? '#B3303A' : 'inherit' }}">{{ $a->infractions }}</b></td>
      <td>{{ $a->auto_score !== null ? rtrim(rtrim(number_format($a->auto_score, 2), '0'), '.').' / '.(int) $a->auto_max : '—' }}</td>
      <td><b>{{ $a->finalGrade($max) ?? '—' }}</b>@if($a->status === 'enviado' && count($a->open_scores ?? []) < 5)<br><span class="form-hint">faltan abiertas</span>@endif</td>
      <td><a class="btn btn-gold btn-sm" href="{{ route('admin.exams.show', $a) }}">Revisar</a></td>
    </tr>
  @empty
    <tr><td colspan="9" class="form-hint">Todavía no hay intentos.</td></tr>
  @endforelse
  </tbody></table></div></div>
<div style="margin-top:1rem;">{{ $attempts->links() }}</div>
@endsection
