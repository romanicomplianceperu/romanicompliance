@extends('layouts.site')

@section('title', 'Respuestas del examen · Romani Compliance')
@section('robots', 'noindex, nofollow')

@section('styles')
.rs-hero { padding: clamp(36px, 5vw, 70px) 0 12px; }
.rs-hero .lead { margin-top: 10px; }
.rs-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 420px), 1fr)); gap: 18px; margin-top: 14px; }
.rs-c { display: flex; flex-direction: column; border-radius: 26px; overflow: hidden; background: #fff; border: 1px solid var(--line); box-shadow: 0 24px 50px -36px rgba(10,23,48,.6); }
.rs-ch { padding: 22px 22px 18px; color: #fff; background: linear-gradient(150deg, #2a5ce8 0%, #1F4FD8 50%, #153aa8 100%); }
.rs-ch small { display: block; font-weight: 700; opacity: .85; }
.rs-ch h2 { margin: 4px 0 12px; font-size: 1.35rem; font-weight: 800; letter-spacing: -.02em; line-height: 1.15; color: #fff; }
.rs-big { display: flex; align-items: baseline; gap: 10px; }
.rs-big b { font-size: 3rem; line-height: 1; font-weight: 800; }
.rs-big span { font-weight: 700; opacity: .92; }
.rs-sub { margin-top: 8px; display: flex; flex-wrap: wrap; gap: 8px; font-size: .8rem; font-weight: 700; }
.rs-sub i { font-style: normal; padding: 5px 11px; border-radius: 999px; background: rgba(255,255,255,.18); }
.rs-act { display: flex; flex-wrap: wrap; gap: 8px; padding: 14px 18px; border-bottom: 1px solid var(--line); }
.rs-act button, .rs-act a { padding: 11px 16px; border-radius: 12px; border: 2px solid var(--line); background: #fff; color: var(--ink); font: inherit; font-weight: 800; font-size: .9rem; cursor: pointer; }
.rs-act button.p { background: var(--blue); border-color: var(--blue); color: #fff; }
.rs-list { margin: 0; padding: 6px 0; list-style: none; max-height: 520px; overflow: auto; }
.rs-list li { border-bottom: 1px solid var(--line); }
.rs-list li:last-child { border-bottom: 0; }
.rs-list a { display: grid; grid-template-columns: 30px 1fr auto; gap: 10px; align-items: center; padding: 12px 18px; }
.rs-list a:hover { background: var(--soft); }
.rs-list .n { color: var(--muted); font-weight: 800; font-size: .85rem; }
.rs-list .nm { font-weight: 700; line-height: 1.3; -webkit-user-select: text; user-select: text; }
.rs-list .nm small { display: block; color: var(--muted); font-weight: 600; }
.rs-tag { padding: 5px 11px; border-radius: 999px; font-weight: 800; font-size: .78rem; white-space: nowrap; background: #FFF1D6; color: #8A5A00; }
.rs-tag.ok { background: #E6F6EF; color: #0E8A5F; }
.rs-empty { padding: 26px 18px; color: var(--muted); text-align: center; }
.rs-toast { position: fixed; left: 50%; bottom: 24px; transform: translateX(-50%); padding: 13px 20px; border-radius: 14px; background: #0B1730; color: #fff; font-weight: 800; z-index: 200; }
.rs-ta { position: absolute; left: -9999px; top: 0; }
@endsection

@section('content')
<section class="rs-hero"><div class="wrap">
  <div class="kicker">Examen final</div>
  <h1 class="display">Respuestas</h1>
  <p class="lead">Alumnos que rindieron el examen en cada curso, con el número de registros. Toque un alumno para ver sus respuestas y calificar las preguntas abiertas.</p>
</div></section>

<section class="sec" style="padding-top:8px"><div class="wrap">
  @if(session('success'))<div class="rs-toast" id="flash">{{ session('success') }}</div><script>setTimeout(function(){var f=document.getElementById('flash');if(f)f.remove();},4500)</script>@endif
  <div class="rs-grid">
  @foreach($groups as $g)
    @php($c = $g['course'])
    @php($lista = "Relación de alumnos que rindieron el examen final — ".$c->name." (".($c->university->short_name ?? 'UNP').")\nTotal registrados: ".$g['done']->count()."\n\n".$g['done']->values()->map(fn ($a, $i) => ($i + 1).'. '.$a->student_name.' — '.$a->student_ref)->implode("\n"))
    <article class="rs-c">
      <div class="rs-ch">
        <small>{{ $c->university->short_name ?? '' }} · Examen final</small>
        <h2>{{ $c->name }}</h2>
        <div class="rs-big"><b>{{ $g['done']->count() }}</b><span>{{ $g['done']->count() === 1 ? 'registro' : 'registros' }}</span></div>
        <div class="rs-sub">
          <i>{{ $g['pending'] }} por calificar</i>
          @if($g['running'])<i>{{ $g['running'] }} rindiendo ahora</i>@endif
        </div>
      </div>
      <div class="rs-act">
        <button type="button" class="p" data-copy="c{{ $c->id }}">Copiar relación de alumnos</button>
        <a href="{{ route('respuestas.excel', ['course' => $c->id]) }}" data-no-loader download>Excel con notas</a>
      </div>
      <textarea class="rs-ta" id="c{{ $c->id }}" readonly tabindex="-1">{{ $lista }}</textarea>
      @if($g['done']->isEmpty())
        <div class="rs-empty">Todavía no hay exámenes enviados en este curso.</div>
      @else
        <ol class="rs-list" style="padding:6px 0">
          @foreach($g['done'] as $i => $a)
            @php($falta = count($a->open_scores ?? []) < count(\App\Support\AcademicExams::bank($c->slug)['open']))
            <li><a href="{{ route('respuestas.alumno', $a) }}">
              <span class="n">{{ $i + 1 }}</span>
              <span class="nm">{{ $a->student_name }} @include('academico.exam._device', ['a' => $a])<small>{{ $a->student_ref }}</small></span>
              <span class="rs-tag {{ $falta ? '' : 'ok' }}">{{ $falta ? 'Por calificar' : 'Nota '.$a->finalGrade($g['max']) }}</span>
            </a></li>
          @endforeach
        </ol>
      @endif
    </article>
  @endforeach
  </div>
</div></section>
<script>
(function () {
  function flash(t) { var d = document.createElement('div'); d.className = 'rs-toast'; d.textContent = t; document.body.appendChild(d); setTimeout(function () { d.remove(); }, 2600); }
  document.querySelectorAll('[data-copy]').forEach(function (b) {
    b.addEventListener('click', function () {
      var ta = document.getElementById(b.dataset.copy), text = ta.value;
      function fallback() { ta.style.position = 'fixed'; ta.style.left = '0'; ta.select(); ta.setSelectionRange(0, text.length); var ok = false; try { ok = document.execCommand('copy'); } catch (e) {} ta.style.position = ''; ta.style.left = ''; flash(ok ? 'Relación copiada. Ya puede pegarla en un mensaje.' : 'No se pudo copiar automáticamente.'); }
      if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(text).then(function () { flash('Relación copiada. Ya puede pegarla en un mensaje.'); }, fallback); else fallback();
    });
  });
})();
</script>
@endsection
