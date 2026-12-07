@extends('layouts.site')

@section('title', 'Entregas · Romani Compliance')
@section('robots', 'noindex, nofollow')

@section('styles')
.en-hero { padding: clamp(40px, 6vw, 80px) 0 clamp(18px, 3vw, 28px); }
.en-hero .lead { margin-top: 12px; }
.en-bar { display: grid; grid-template-columns: 1fr auto auto; gap: 10px; margin: 22px 0 18px; }
.en-bar input, .en-bar select { min-width: 0; padding: 14px 16px; border: 1.5px solid var(--line); border-radius: 14px; background: #fff; font: inherit; font-size: 1rem; color: var(--ink); }
.en-bar input:focus, .en-bar select:focus { outline: none; border-color: var(--blue); }
.en-bar button { padding: 14px 22px; border: 0; border-radius: 14px; background: var(--blue); color: #fff; font: inherit; font-weight: 800; cursor: pointer; }
.en-count { font-weight: 700; color: var(--muted); margin-bottom: 14px; }
.en-list { display: grid; gap: 12px; }
.en-card { display: grid; grid-template-columns: auto 1fr auto; gap: 16px; align-items: center; padding: 16px 18px; border: 1px solid var(--line); border-radius: 20px; background: #fff; box-shadow: 0 18px 40px -34px rgba(10,23,48,.5); }
.en-ext { width: 52px; height: 52px; border-radius: 14px; display: grid; place-items: center; font-size: .72rem; font-weight: 800; color: #fff; background: #64748B; text-transform: uppercase; }
.en-ext.pdf { background: #E5484D; } .en-ext.ppt, .en-ext.pptx, .en-ext.pps, .en-ext.ppsx { background: #E5532B; } .en-ext.doc, .en-ext.docx { background: #1F4FD8; } .en-ext.xls, .en-ext.xlsx { background: #12805C; } .en-ext.zip, .en-ext.rar { background: #7C5CFF; }
.en-name { font-weight: 800; font-size: 1.02rem; color: var(--ink); line-height: 1.25; }
.en-meta { margin-top: 3px; font-size: .84rem; color: var(--muted); overflow-wrap: anywhere; }
.en-cm { margin-top: 6px; font-size: .88rem; color: var(--ink); white-space: pre-line; overflow-wrap: anywhere; }
.en-dl { display: inline-flex; align-items: center; gap: 8px; padding: 12px 18px; border-radius: 14px; background: var(--blue); color: #fff; font-weight: 800; white-space: nowrap; }
.en-dl svg { width: 18px; height: 18px; }
.en-empty { padding: 36px 20px; text-align: center; border: 1.5px dashed var(--line); border-radius: 20px; color: var(--muted); }
.en-pg { margin-top: 18px; }
@media (max-width: 720px) {
  .en-bar { grid-template-columns: 1fr; }
  .en-card { grid-template-columns: auto 1fr; }
  .en-dl { grid-column: 1 / -1; justify-content: center; }
}
@endsection

@section('content')
<section class="en-hero">
  <div class="wrap">
    <div class="kicker">Cursos</div>
    <h1 class="display">Entregas</h1>
    <p class="lead">Archivos que los alumnos enviaron desde la casilla de cada curso.</p>
    <form class="en-bar" method="GET" action="{{ route('entregas') }}">
      <input type="search" name="q" value="{{ $q }}" placeholder="Buscar por alumno, archivo o comentario" aria-label="Buscar">
      <select name="curso" aria-label="Curso" onchange="this.form.submit()">
        <option value="">Todos los cursos</option>
        @foreach($courses as $c)
          <option value="{{ $c->id }}" @selected($courseId === $c->id)>{{ $c->university->short_name ?? '' }} · {{ $c->name }} ({{ $counts[$c->id] ?? 0 }})</option>
        @endforeach
      </select>
      <button type="submit">Buscar</button>
    </form>
  </div>
</section>

<section class="sec" style="padding-top:0">
  <div class="wrap">
    <div class="en-count">{{ $deliveries->total() }} {{ $deliveries->total() === 1 ? 'entrega' : 'entregas' }}</div>
    <div class="en-list">
      @forelse($deliveries as $d)
        <article class="en-card">
          <span class="en-ext {{ $d->extension() }}">{{ $d->extension() ?: 'file' }}</span>
          <div>
            <div class="en-name">{{ $d->displayName() }}</div>
            <div class="en-meta">{{ $d->course->name ?? 'Curso' }} · {{ $d->created_at->format('d/m/Y H:i') }}<br>{{ $d->file_name }} · {{ $d->sizeLabel() }}</div>
            @if($d->comments)<div class="en-cm">{{ $d->comments }}</div>@endif
          </div>
          <a class="en-dl" href="{{ route('entregas.descargar', $d) }}" data-no-loader download>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11M7 11l5 5 5-5"/><path d="M5 20h14"/></svg>Descargar
          </a>
        </article>
      @empty
        <div class="en-empty">Todavía no hay entregas{{ $q || $courseId ? ' con ese filtro' : '' }}.</div>
      @endforelse
    </div>
    <div class="en-pg">{{ $deliveries->links() }}</div>
  </div>
</section>
@endsection
