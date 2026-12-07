@extends('admin.layout')

@section('title', 'Entregas de alumnos')

@section('content')
<style>
.dl-wrap .dl-row { display: grid; grid-template-columns: minmax(0,1.5fr) minmax(0,1.2fr) 210px; gap: 14px; align-items: start; padding: 16px 4px; border-bottom: 1px solid var(--line); }
.dl-wrap .dl-row:last-child { border-bottom: 0; }
.dl-name { font-weight: 800; color: var(--ink); line-height: 1.25; }
.dl-meta { font-size: .78rem; color: var(--slate-light); margin-top: 3px; }
.dl-edit { background: none; border: 0; padding: 0; margin-top: 4px; color: var(--gold); font-size: .78rem; font-weight: 700; cursor: pointer; text-decoration: underline; }
.dl-names { display: none; gap: 6px; margin-top: 6px; }
.dl-names.on { display: grid; }
.dl-names input { width: 100%; padding: 8px 10px; font-size: .85rem; }
.dl-file { display: flex; align-items: center; gap: 10px; min-width: 0; }
.dl-ext { flex: none; width: 42px; height: 42px; border-radius: 10px; display: grid; place-items: center; font-size: .66rem; font-weight: 800; color: #fff; background: #64748B; text-transform: uppercase; }
.dl-ext.pdf { background: #E5484D; } .dl-ext.ppt, .dl-ext.pptx, .dl-ext.pps, .dl-ext.ppsx { background: #E5532B; } .dl-ext.doc, .dl-ext.docx { background: #1F4FD8; } .dl-ext.xls, .dl-ext.xlsx { background: #12805C; } .dl-ext.zip, .dl-ext.rar { background: #7C5CFF; }
.dl-fname { overflow-wrap: anywhere; font-size: .86rem; }
.dl-cm { margin-top: 8px; font-size: .82rem; color: var(--slate); white-space: pre-line; overflow-wrap: anywhere; }
.dl-grade { display: grid; gap: 8px; }
.dl-grade .gl { display: flex; align-items: center; gap: 8px; }
.dl-grade .gl input { width: 84px; padding: 9px 10px; font-size: 1.05rem; font-weight: 800; text-align: center; }
.dl-grade .gl span { font-size: .8rem; color: var(--slate-light); }
.dl-grade textarea { width: 100%; min-height: 54px; padding: 8px 10px; font-size: .82rem; resize: vertical; }
.dl-grade .st { font-size: .78rem; font-weight: 700; min-height: 1em; color: #0E8A5F; }
.dl-grade .st.err { color: #B3303A; }
.dl-act { display: flex; flex-wrap: wrap; gap: 8px; }
.dl-sum { display: flex; flex-wrap: wrap; gap: 10px 22px; font-size: .9rem; }
.dl-sum b { font-size: 1.15rem; color: var(--ink); }
@media (max-width: 900px) { .dl-wrap .dl-row { grid-template-columns: 1fr; gap: 10px; } }
</style>

<div class="page-head">
  <div>
    <h2 style="font-size:1.15rem">Entregas de alumnos</h2>
    <div class="form-hint">Archivos de la casilla de cada curso. Califica aquí mismo y descarga las notas en Excel o PDF. No llegan a tu correo.</div>
  </div>
</div>

@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif

<div class="card" style="margin-bottom:1.2rem;">
  <form method="GET" action="{{ route('admin.deliveries.index') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
    <div style="flex:1;min-width:200px;">
      <label class="form-hint" style="display:block;margin-bottom:4px;">Buscar por alumno, archivo o comentario</label>
      <input type="search" name="q" value="{{ $q }}" placeholder="Apellido o nombre…" style="width:100%;">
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
    <div>
      <label class="form-hint" style="display:block;margin-bottom:4px;">Orden</label>
      <select name="sort" onchange="this.form.submit()">
        <option value="alpha" @selected($sort === 'alpha')>Alfabético (apellidos)</option>
        <option value="recent" @selected($sort === 'recent')>Más recientes</option>
      </select>
    </div>
    <button type="submit" class="btn btn-gold btn-sm">Buscar</button>
  </form>
</div>

<div class="card" style="margin-bottom:1.2rem;display:flex;flex-wrap:wrap;gap:14px;align-items:center;justify-content:space-between;">
  <div class="dl-sum">
    <span><b>{{ $stats['total'] }}</b> entregas</span>
    <span><b>{{ $stats['graded'] }}</b> calificadas</span>
    <span>Promedio: <b>{{ $stats['avg'] !== null ? number_format($stats['avg'], 2) : '—' }}</b></span>
  </div>
  <div class="dl-act">
    <a class="btn btn-gold btn-sm" data-no-loader href="{{ route('admin.deliveries.excel', request()->only('course', 'q')) }}">Descargar Excel con notas</a>
    <a class="btn btn-sm" style="background:#fff;border:1px solid var(--line);" data-no-loader href="{{ route('admin.deliveries.pdf', request()->only('course', 'q')) }}">Descargar PDF con notas</a>
  </div>
</div>

<div class="card dl-wrap">
  @forelse($deliveries as $d)
    <div class="dl-row" data-id="{{ $d->id }}" data-url="{{ route('admin.deliveries.update', $d) }}">
      <div>
        <div class="dl-name" data-disp>{{ $d->displayName() }}</div>
        <div class="dl-meta">{{ $d->course->university->short_name ?? '' }} · {{ $d->course->name ?? 'Curso eliminado' }}<br>{{ $d->created_at->format('d/m/Y H:i') }}</div>
        <button type="button" class="dl-edit" data-toggle-names>Corregir apellidos / nombres</button>
        <div class="dl-names">
          <input type="text" data-sur value="{{ $d->surnames }}" placeholder="Apellidos" aria-label="Apellidos">
          <input type="text" data-nom value="{{ $d->names }}" placeholder="Nombres" aria-label="Nombres">
        </div>
      </div>
      <div>
        <div class="dl-file">
          <span class="dl-ext {{ $d->extension() }}">{{ $d->extension() ?: 'file' }}</span>
          <div><div class="dl-fname">{{ $d->file_name }}</div><div class="dl-meta">{{ $d->sizeLabel() }}</div></div>
        </div>
        @if($d->comments)<div class="dl-cm">{{ $d->comments }}</div>@endif
        <div class="dl-act" style="margin-top:10px;">
          <a href="{{ route('admin.deliveries.download', $d) }}" class="btn btn-gold btn-sm" data-no-loader>Descargar</a>
          <form method="POST" action="{{ route('admin.deliveries.destroy', $d) }}" onsubmit="return confirm('¿Eliminar esta entrega y su archivo?');">@csrf @method('DELETE')<button type="submit" class="btn btn-sm" style="background:#fff;border:1px solid var(--line);">Eliminar</button></form>
        </div>
      </div>
      <div class="dl-grade">
        <div class="gl"><input type="number" data-grade min="0" max="{{ \App\Models\AcademicDelivery::MAX_GRADE }}" step="0.5" inputmode="decimal" value="{{ $d->gradeLabel() }}" placeholder="—" aria-label="Nota"><span>/ {{ \App\Models\AcademicDelivery::MAX_GRADE }}</span></div>
        <textarea data-feedback placeholder="Retroalimentación (opcional)" aria-label="Retroalimentación">{{ $d->feedback }}</textarea>
        <div class="dl-act"><button type="button" class="btn btn-gold btn-sm" data-save>Guardar nota</button><span class="st" data-st></span></div>
      </div>
    </div>
  @empty
    <p class="form-hint" style="padding:1rem 0;">Todavía no hay entregas{{ $q || $courseId ? ' con ese filtro' : '' }}.</p>
  @endforelse
</div>

<div style="margin-top:1rem;">{{ $deliveries->links() }}</div>

<script>
(function () {
  const token = document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token());
  document.querySelectorAll('.dl-row').forEach(function (row) {
    const st = row.querySelector('[data-st]');
    row.querySelector('[data-toggle-names]').addEventListener('click', function () { row.querySelector('.dl-names').classList.toggle('on'); });
    async function save() {
      st.className = 'st'; st.textContent = 'Guardando…';
      const body = { grade: row.querySelector('[data-grade]').value === '' ? null : row.querySelector('[data-grade]').value, feedback: row.querySelector('[data-feedback]').value, surnames: row.querySelector('[data-sur]').value, names: row.querySelector('[data-nom]').value };
      try {
        const r = await fetch(row.dataset.url, { method: 'PATCH', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token, 'X-Requested-With': 'XMLHttpRequest' }, body: JSON.stringify(body) });
        if (!r.ok) { const j = await r.json().catch(function () { return {}; }); throw new Error(Object.values(j.errors || {})[0]?.[0] || 'No se pudo guardar'); }
        const j = await r.json(); row.querySelector('[data-disp]').textContent = j.name; st.textContent = '✓ Guardado';
      } catch (e) { st.className = 'st err'; st.textContent = e.message; }
    }
    row.querySelector('[data-save]').addEventListener('click', save);
    row.querySelector('[data-grade]').addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); save(); } });
  });
})();
</script>
@endsection
