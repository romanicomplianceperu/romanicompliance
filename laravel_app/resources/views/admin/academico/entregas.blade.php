@extends('admin.layout')

@section('title', 'Entregas de alumnos')

@section('content')
<style>
.dl-wrap .dl-row { display: grid; grid-template-columns: 1.4fr 1.3fr 1.6fr auto; gap: 12px; align-items: center; padding: 14px 4px; border-bottom: 1px solid var(--line); }
.dl-wrap .dl-row:last-child { border-bottom: 0; }
.dl-name { font-weight: 700; color: var(--ink); }
.dl-meta { font-size: .78rem; color: var(--slate-light); margin-top: 2px; }
.dl-file { display: flex; align-items: center; gap: 10px; min-width: 0; }
.dl-ext { flex: none; width: 42px; height: 42px; border-radius: 10px; display: grid; place-items: center; font-size: .66rem; font-weight: 800; color: #fff; background: #64748B; text-transform: uppercase; }
.dl-ext.pdf { background: #E5484D; } .dl-ext.ppt, .dl-ext.pptx, .dl-ext.pps, .dl-ext.ppsx { background: #E5532B; } .dl-ext.doc, .dl-ext.docx { background: #1F4FD8; } .dl-ext.xls, .dl-ext.xlsx { background: #12805C; } .dl-ext.zip, .dl-ext.rar { background: #7C5CFF; }
.dl-fname { overflow-wrap: anywhere; font-size: .86rem; }
.dl-cm { font-size: .84rem; color: var(--slate); white-space: pre-line; overflow-wrap: anywhere; }
.dl-act { display: flex; gap: 8px; justify-content: flex-end; }
.dl-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
.dl-chips a { padding: 6px 12px; border-radius: 999px; border: 1px solid var(--line); font-size: .8rem; font-weight: 600; color: var(--slate); }
.dl-chips a.on { background: var(--ink); color: #fff; border-color: var(--ink); }
@media (max-width: 760px) { .dl-wrap .dl-row { grid-template-columns: 1fr; gap: 8px; } .dl-act { justify-content: flex-start; } }
</style>

<div class="page-head">
  <div>
    <h2 style="font-size:1.15rem">Entregas de alumnos</h2>
    <div class="form-hint">Archivos que dejan los alumnos en la casilla de cada curso. Se descargan desde aquí y no llegan a tu correo.</div>
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="card" style="margin-bottom:1.2rem;">
  <form method="GET" action="{{ route('admin.deliveries.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
    <div style="flex:1;min-width:200px;">
      <label class="form-hint" style="display:block;margin-bottom:4px;">Buscar por alumno, archivo o comentario</label>
      <input type="search" name="q" value="{{ $q }}" placeholder="Apellido, nombre…" style="width:100%;">
    </div>
    <div>
      <label class="form-hint" style="display:block;margin-bottom:4px;">Curso</label>
      <select name="course" onchange="this.form.submit()">
        <option value="">Todos</option>
        @foreach($courses as $c)
          <option value="{{ $c->id }}" @selected($courseId === $c->id)>{{ $c->university->short_name ?? '' }} · {{ $c->name }} ({{ $counts[$c->id] ?? 0 }})</option>
        @endforeach
      </select>
    </div>
    <button type="submit" class="btn btn-gold btn-sm">Buscar</button>
  </form>
</div>

<div class="card dl-wrap">
  @forelse($deliveries as $d)
    <div class="dl-row">
      <div>
        <div class="dl-name">{{ $d->student_name }}</div>
        <div class="dl-meta">{{ $d->course->university->short_name ?? '' }} · {{ $d->course->name ?? 'Curso eliminado' }}<br>{{ $d->created_at->format('d/m/Y H:i') }}</div>
      </div>
      <div class="dl-file">
        <span class="dl-ext {{ $d->extension() }}">{{ $d->extension() ?: 'file' }}</span>
        <div><div class="dl-fname">{{ $d->file_name }}</div><div class="dl-meta">{{ $d->sizeLabel() }}</div></div>
      </div>
      <div class="dl-cm">{{ $d->comments ?: '—' }}</div>
      <div class="dl-act">
        <a href="{{ route('admin.deliveries.download', $d) }}" class="btn btn-gold btn-sm" data-no-loader>Descargar</a>
        <form method="POST" action="{{ route('admin.deliveries.destroy', $d) }}" onsubmit="return confirm('¿Eliminar esta entrega y su archivo?');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm" style="background:#fff;border:1px solid var(--line);">Eliminar</button></form>
      </div>
    </div>
  @empty
    <p class="form-hint" style="padding:1rem 0;">Todavía no hay entregas{{ $q || $courseId ? ' con ese filtro' : '' }}.</p>
  @endforelse
</div>

<div style="margin-top:1rem;">{{ $deliveries->links() }}</div>
@endsection
