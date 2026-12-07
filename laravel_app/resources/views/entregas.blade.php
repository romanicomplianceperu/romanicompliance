@extends('layouts.site')

@section('title', 'Entregas · Romani Compliance')
@section('robots', 'noindex, nofollow')

@section('styles')
.en-hero { padding: clamp(40px, 6vw, 80px) 0 clamp(18px, 3vw, 28px); }
.en-hero .lead { margin-top: 12px; }
.en-bar { display: grid; grid-template-columns: 1fr auto auto auto; gap: 10px; margin: 22px 0 18px; }
.en-bar input, .en-bar select { min-width: 0; padding: 14px 16px; border: 1.5px solid var(--line); border-radius: 14px; background: #fff; font: inherit; font-size: 1rem; color: var(--ink); }
.en-bar input:focus, .en-bar select:focus { outline: none; border-color: var(--blue); }
.en-bar button { padding: 14px 22px; border: 0; border-radius: 14px; background: var(--blue); color: #fff; font: inherit; font-weight: 800; cursor: pointer; }
.en-sum { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding: 16px 18px; margin-bottom: 14px; border-radius: 20px; background: linear-gradient(150deg, #2a5ce8 0%, #1F4FD8 50%, #153aa8 100%); color: #fff; }
.en-stats { display: flex; flex-wrap: wrap; gap: 8px 22px; font-weight: 600; }
.en-stats b { font-size: 1.3rem; font-weight: 800; margin-right: 4px; }
.en-exp { display: flex; flex-wrap: wrap; gap: 8px; }
.en-exp a { display: inline-flex; align-items: center; gap: 8px; padding: 12px 16px; border-radius: 12px; background: #fff; color: var(--blue); font-weight: 800; font-size: .92rem; }
.en-exp svg { width: 17px; height: 17px; }
.en-list { display: grid; gap: 12px; }
.en-card { display: grid; grid-template-columns: minmax(0, 1.5fr) minmax(0, 1fr) 230px; gap: 16px; align-items: start; padding: 18px; border: 1px solid var(--line); border-radius: 20px; background: #fff; box-shadow: 0 18px 40px -34px rgba(10,23,48,.5); }
.en-top { display: flex; gap: 14px; align-items: flex-start; }
.en-ext { flex: none; width: 48px; height: 48px; border-radius: 13px; display: grid; place-items: center; font-size: .68rem; font-weight: 800; color: #fff; background: #64748B; text-transform: uppercase; }
.en-ext.pdf { background: #E5484D; } .en-ext.ppt, .en-ext.pptx, .en-ext.pps, .en-ext.ppsx { background: #E5532B; } .en-ext.doc, .en-ext.docx { background: #1F4FD8; } .en-ext.xls, .en-ext.xlsx { background: #12805C; } .en-ext.zip, .en-ext.rar { background: #7C5CFF; }
.en-name { font-weight: 800; font-size: 1.02rem; color: var(--ink); line-height: 1.25; }
.en-meta { margin-top: 3px; font-size: .84rem; color: var(--muted); overflow-wrap: anywhere; }
.en-cm { margin-top: 6px; font-size: .88rem; color: var(--ink); white-space: pre-line; overflow-wrap: anywhere; }
.en-fix { background: none; border: 0; padding: 0; margin-top: 6px; color: var(--blue); font: inherit; font-size: .8rem; font-weight: 700; cursor: pointer; text-decoration: underline; }
.en-names { display: none; gap: 6px; margin-top: 8px; }
.en-names.on { display: grid; }
.en-names input { padding: 10px 12px; border: 1.5px solid var(--line); border-radius: 10px; font: inherit; font-size: .9rem; min-width: 0; width: 100%; }
.en-dl { display: inline-flex; align-items: center; gap: 8px; padding: 11px 16px; border-radius: 12px; background: var(--blue); color: #fff; font-weight: 800; font-size: .92rem; }
.en-dl svg { width: 17px; height: 17px; }
.en-grade { display: grid; gap: 8px; padding: 12px; border-radius: 16px; background: #F1F5FD; }
.en-gl { display: flex; align-items: center; gap: 8px; }
.en-gl input { width: 92px; padding: 10px; border: 1.5px solid #cfd8ea; border-radius: 12px; font: inherit; font-size: 1.25rem; font-weight: 800; text-align: center; background: #fff; }
.en-gl span { color: var(--muted); font-weight: 700; }
.en-grade textarea { width: 100%; min-height: 56px; padding: 10px 12px; border: 1.5px solid #cfd8ea; border-radius: 12px; font: inherit; font-size: .9rem; resize: vertical; background: #fff; }
.en-save { padding: 12px 16px; border: 0; border-radius: 12px; background: var(--ink); color: #fff; font: inherit; font-weight: 800; cursor: pointer; }
.en-st { font-size: .82rem; font-weight: 700; color: #0E8A5F; min-height: 1.1em; }
.en-st.err { color: #B3303A; }
.en-empty { padding: 36px 20px; text-align: center; border: 1.5px dashed var(--line); border-radius: 20px; color: var(--muted); }
.en-pg { margin-top: 18px; }
@media (max-width: 900px) { .en-card { grid-template-columns: 1fr; } .en-bar { grid-template-columns: 1fr; } }
@endsection

@section('content')
<section class="en-hero">
  <div class="wrap">
    <div class="kicker">Cursos</div>
    <h1 class="display">Entregas</h1>
    <p class="lead">Archivos que los alumnos enviaron desde la casilla de cada curso. Califique aquí mismo y descargue las notas.</p>
    <form class="en-bar" method="GET" action="{{ route('entregas') }}">
      <input type="search" name="q" value="{{ $q }}" placeholder="Buscar por alumno, archivo o comentario" aria-label="Buscar">
      <select name="course" aria-label="Curso" onchange="this.form.submit()">
        <option value="">Todos los cursos</option>
        @foreach($courses as $c)
          <option value="{{ $c->id }}" @selected($courseId === $c->id)>{{ $c->university->short_name ?? '' }} · {{ $c->name }} ({{ $counts[$c->id] ?? 0 }})</option>
        @endforeach
      </select>
      <select name="sort" aria-label="Orden" onchange="this.form.submit()">
        <option value="alpha" @selected($sort === 'alpha')>Alfabético (apellidos)</option>
        <option value="recent" @selected($sort === 'recent')>Más recientes</option>
      </select>
      <button type="submit">Buscar</button>
    </form>
  </div>
</section>

<section class="sec" style="padding-top:0">
  <div class="wrap">
    <div class="en-sum">
      <div class="en-stats">
        <span><b>{{ $stats['total'] }}</b>{{ $stats['total'] === 1 ? 'entrega' : 'entregas' }}</span>
        <span><b id="enGraded">{{ $stats['graded'] }}</b>calificadas</span>
        <span><b>{{ $stats['avg'] !== null ? number_format($stats['avg'], 2) : '—' }}</b>promedio</span>
      </div>
      <div class="en-exp">
        <a href="{{ route('entregas.excel', request()->only('course', 'q')) }}" data-no-loader download><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11M7 11l5 5 5-5"/><path d="M5 20h14"/></svg>Excel con notas</a>
        <a href="{{ route('entregas.pdf', request()->only('course', 'q')) }}" data-no-loader download><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11M7 11l5 5 5-5"/><path d="M5 20h14"/></svg>PDF con notas</a>
      </div>
    </div>

    <div class="en-list">
      @forelse($deliveries as $d)
        <article class="en-card" data-url="{{ route('entregas.update', $d) }}">
          <div>
            <div class="en-name" data-disp>{{ $d->displayName() }}</div>
            <div class="en-meta">{{ $d->course->name ?? 'Curso' }} · {{ $d->created_at->format('d/m/Y H:i') }}</div>
            @if($d->comments)<div class="en-cm">{{ $d->comments }}</div>@endif
            <button type="button" class="en-fix" data-fix>Corregir apellidos / nombres</button>
            <div class="en-names">
              <input type="text" data-sur value="{{ $d->surnames }}" placeholder="Apellidos" aria-label="Apellidos">
              <input type="text" data-nom value="{{ $d->names }}" placeholder="Nombres" aria-label="Nombres">
            </div>
          </div>
          <div class="en-top">
            <span class="en-ext {{ $d->extension() }}">{{ $d->extension() ?: 'file' }}</span>
            <div>
              <div class="en-meta" style="margin-top:0;color:var(--ink);font-weight:600;">{{ $d->file_name }}</div>
              <div class="en-meta">{{ $d->sizeLabel() }}</div>
              <a class="en-dl" style="margin-top:10px;" href="{{ route('entregas.descargar', $d) }}" data-no-loader download>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11M7 11l5 5 5-5"/><path d="M5 20h14"/></svg>Descargar
              </a>
            </div>
          </div>
          <div class="en-grade">
            <div class="en-gl"><input type="number" data-grade min="0" max="{{ \App\Models\AcademicDelivery::MAX_GRADE }}" step="0.5" inputmode="decimal" value="{{ $d->gradeLabel() }}" placeholder="—" aria-label="Nota"><span>/ {{ \App\Models\AcademicDelivery::MAX_GRADE }}</span></div>
            <textarea data-feedback placeholder="Retroalimentación (opcional)" aria-label="Retroalimentación">{{ $d->feedback }}</textarea>
            <button type="button" class="en-save" data-save>Guardar nota</button>
            <div class="en-st" data-st></div>
          </div>
        </article>
      @empty
        <div class="en-empty">Todavía no hay entregas{{ $q || $courseId ? ' con ese filtro' : '' }}.</div>
      @endforelse
    </div>
    <div class="en-pg">{{ $deliveries->links() }}</div>
  </div>
</section>
@endsection

@section('scripts')
<script>
(function () {
  const token = @json(csrf_token());
  document.querySelectorAll('.en-card').forEach(function (row) {
    const st = row.querySelector('[data-st]');
    row.querySelector('[data-fix]').addEventListener('click', function () { row.querySelector('.en-names').classList.toggle('on'); });
    async function save() {
      st.className = 'en-st'; st.textContent = 'Guardando…';
      const g = row.querySelector('[data-grade]').value;
      const body = { grade: g === '' ? null : g, feedback: row.querySelector('[data-feedback]').value, surnames: row.querySelector('[data-sur]').value, names: row.querySelector('[data-nom]').value };
      try {
        const r = await fetch(row.dataset.url, { method: 'PATCH', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(body) });
        if (r.status === 419) throw new Error('La página caducó. Recárguela e inténtelo de nuevo.');
        if (!r.ok) { const j = await r.json().catch(function () { return {}; }); throw new Error(Object.values(j.errors || {})[0]?.[0] || 'No se pudo guardar'); }
        const j = await r.json(); row.querySelector('[data-disp]').textContent = j.name; st.textContent = '✓ Guardado';
      } catch (e) { st.className = 'en-st err'; st.textContent = e.message; }
    }
    row.querySelector('[data-save]').addEventListener('click', save);
    row.querySelector('[data-grade]').addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); save(); } });
  });
})();
</script>
@endsection
