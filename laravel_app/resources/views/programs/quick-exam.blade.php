@extends('layouts.app')

@section('title', 'Evaluación final · Edición '.$program['label'].' · Romani Compliance')

@section('styles')
.qx-hero { position: relative; background: radial-gradient(120% 100% at 85% 0%, #16283F 0%, #0B1829 55%), var(--ink); padding: 4rem 0 3.4rem; overflow: hidden; }
.qx-hero::after { content: ''; position: absolute; inset: 0; background-image: linear-gradient(rgba(184,154,86,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(184,154,86,0.06) 1px, transparent 1px); background-size: 42px 42px; mask-image: radial-gradient(ellipse at 75% 20%, black 0%, transparent 65%); pointer-events: none; }
.qx-grid { position: relative; z-index: 1; display: grid; grid-template-columns: 1.1fr .9fr; gap: 2.5rem; align-items: start; }
@media (max-width: 900px) { .qx-grid { grid-template-columns: 1fr; } }
.qx-badge { display: inline-flex; align-items: center; gap: 8px; font-size: .7rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--gold-light); background: rgba(184,154,86,.1); border: 1px solid rgba(184,154,86,.3); padding: 6px 14px; border-radius: 30px; margin-bottom: 1.2rem; }
.qx-hero h1 { font-weight: 800; font-size: clamp(1.7rem, 3.6vw, 2.5rem); line-height: 1.18; color: var(--white); letter-spacing: -.02em; margin-bottom: 1rem; }
.qx-hero p.sub { font-size: .95rem; color: rgba(255,255,255,.62); line-height: 1.75; max-width: 520px; margin-bottom: 1.6rem; }
.qx-meta { display: flex; gap: 1.6rem; flex-wrap: wrap; margin-bottom: 1.6rem; }
.qx-meta .k { font-size: .65rem; color: rgba(255,255,255,.4); text-transform: uppercase; letter-spacing: .08em; margin-bottom: 4px; }
.qx-meta .v { font-size: 1rem; color: var(--white); font-weight: 700; }
.qx-steps { list-style: none; margin: 0; padding: 0; display: grid; gap: 10px; max-width: 520px; }
.qx-steps li { display: flex; gap: 12px; align-items: flex-start; color: rgba(255,255,255,.78); font-size: .88rem; line-height: 1.5; }
.qx-steps b { flex-shrink: 0; width: 24px; height: 24px; border-radius: 50%; background: rgba(184,154,86,.2); color: var(--gold-light); display: grid; place-items: center; font-size: .75rem; }
.qx-card { background: var(--white); border-radius: 18px; padding: 1.8rem; box-shadow: 0 30px 70px rgba(0,0,0,.35); }
.qx-card h2 { font-family: var(--serif); font-size: 1.3rem; margin-bottom: .3rem; }
.qx-card .hint { color: var(--slate); font-size: .84rem; margin-bottom: 1.2rem; }
.qx-f { margin-bottom: 1rem; }
.qx-f label { display: block; font-size: .75rem; font-weight: 600; color: var(--slate); text-transform: uppercase; letter-spacing: .04em; margin-bottom: 6px; }
.qx-f input[type=text], .qx-f input[type=email] { width: 100%; padding: 12px 14px; border: 1px solid var(--line); border-radius: 8px; font-size: .92rem; box-sizing: border-box; font-family: inherit; }
.qx-f input:focus { outline: none; border-color: var(--gold); box-shadow: 0 0 0 3px rgba(184,154,86,.15); }
.qx-f .h { font-size: .76rem; color: var(--slate-light); margin-top: 4px; }
.qx-pos { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
.qx-pos button { min-height: 74px; border: 1px solid var(--line); border-radius: 12px; background: var(--white); color: var(--ink); cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; font-weight: 600; font-family: inherit; font-size: .88rem; }
.qx-pos svg { width: 24px; height: 24px; color: var(--gold); }
.qx-pos button:hover, .qx-pos button.sel { border-color: var(--gold); background: var(--gold-pale); box-shadow: 0 0 0 3px rgba(184,154,86,.14); }
.qx-go { width: 100%; display: inline-flex; justify-content: center; align-items: center; gap: 8px; background: linear-gradient(135deg, var(--gold-light), var(--gold)); color: var(--ink); font-weight: 700; font-size: .95rem; padding: 15px 28px; border-radius: 8px; border: none; cursor: pointer; box-shadow: 0 8px 24px rgba(184,154,86,.25); font-family: inherit; text-decoration: none; }
.qx-go:hover { transform: translateY(-2px); }
.qx-links { margin-top: 1rem; display: flex; gap: 14px; flex-wrap: wrap; justify-content: center; font-size: .82rem; }
.qx-links a { color: var(--gold); font-weight: 600; }
.qx-err { color: #B3413B; font-size: .82rem; margin-bottom: .8rem; }
@endsection

@section('content')
<section class="qx-hero">
  <div class="wrap qx-grid">
    <div>
      <div class="qx-badge">Edición {{ $program['label'] }} &middot; Evaluación final</div>
      <h1>Evaluación final del taller</h1>
      <p class="sub">{{ $program['title'] }}. Identifíquese y rinda la evaluación en pocos minutos: no necesita crear una cuenta.</p>
      @if($exam)
        <div class="qx-meta">
          <div><div class="k">Preguntas</div><div class="v">{{ $exam->questions->count() }}</div></div>
          <div><div class="k">Nota mínima</div><div class="v">{{ $exam->passing_score }}%</div></div>
          @if($exam->time_limit_minutes)<div><div class="k">Tiempo</div><div class="v">{{ $exam->time_limit_minutes }} min</div></div>@endif
          <div><div class="k">Intentos</div><div class="v">{{ $exam->max_attempts }}</div></div>
        </div>
      @endif
      <ol class="qx-steps">
        <li><b>1</b><span>Registre su nombre y cargo.</span></li>
        <li><b>2</b><span>Responda las preguntas de opción múltiple y envíe.</span></li>
        <li><b>3</b><span>Conozca su nota al instante y responda la encuesta anónima del taller.</span></li>
      </ol>
    </div>

    <div class="qx-card">
      @if(! $exam || $exam->questions->isEmpty())
        <h2>Evaluación en preparación</h2>
        <p class="hint">La evaluación todavía no está disponible. Vuelva a intentarlo más tarde.</p>
      @elseif($enrolled)
        <h2>Ya está registrado</h2>
        <p class="hint">{{ auth()->user()->name }}, continúe con su evaluación final.</p>
        <a href="{{ route('exams.show', $course) }}" class="qx-go">Ir a la evaluación →</a>
        <div class="qx-links"><a href="{{ route('courses.activities', $course) }}">Actividades del curso</a><a href="{{ route('encuesta.show', $program['edition']) }}">Encuesta anónima</a></div>
      @else
        <h2>Ingrese a la evaluación</h2>
        <p class="hint">Solo necesitamos su nombre. El correo es opcional.</p>
        @if($errors->any())<div class="qx-err">{{ $errors->first() }}</div>@endif
        <form action="{{ route('courses.guest-start', $course) }}" method="POST" id="qxForm">
          @csrf
          <input type="hidden" name="next" value="examen">
          <input type="hidden" name="mode" value="individual">
          <div class="qx-f"><label for="qxName">Nombres y apellidos</label><input type="text" id="qxName" name="full_name" required autocomplete="off" spellcheck="false" value="{{ old('full_name') }}"></div>
          <div class="qx-f">
            <label>Cargo</label>
            <input type="hidden" name="position" id="qxPos" required>
            <div class="qx-pos">
              <button type="button" data-p="Juez"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 20h14M7 20V9l5-4 5 4v11M9 12h6M9 16h6"/></svg><span>Juez</span></button>
              <button type="button" data-p="Fiscal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 4h12v16H6zM9 8h6M9 12h6M9 16h4"/></svg><span>Fiscal</span></button>
              <button type="button" data-p="Otro"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M8 12h8M12 8v8"/></svg><span>Otro</span></button>
            </div>
          </div>
          <div class="qx-f" id="qxOther" style="display:none"><label for="qxOtherIn">Especifique su cargo</label><input type="text" id="qxOtherIn" name="position_other" autocomplete="off"></div>
          <div class="qx-f"><label for="qxMail">Correo electrónico (opcional)</label><input type="email" id="qxMail" name="email" autocomplete="off" value="{{ old('email') }}"><div class="h">Si lo deja en blanco, igual podrá rendir la evaluación y ver su nota.</div></div>
          <button type="submit" class="qx-go">Comenzar la evaluación →</button>
        </form>
        <div class="qx-links"><a href="{{ route('courses.show', $course) }}">Ver el curso</a><a href="{{ route('encuesta.show', $program['edition']) }}">Encuesta anónima</a></div>
      @endif
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
(function () {
  const form = document.getElementById('qxForm'); if (!form) return;
  const pos = document.getElementById('qxPos'), other = document.getElementById('qxOther');
  form.querySelectorAll('.qx-pos button').forEach((b) => b.addEventListener('click', () => {
    form.querySelectorAll('.qx-pos button').forEach((x) => x.classList.toggle('sel', x === b));
    pos.value = b.dataset.p; other.style.display = b.dataset.p === 'Otro' ? 'block' : 'none';
  }));
  form.addEventListener('submit', (e) => { if (!pos.value) { e.preventDefault(); alert('Seleccione su cargo: Juez, Fiscal u Otro.'); } });
})();
</script>
@endsection
