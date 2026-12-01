@extends('layouts.site')

@section('title', 'Evaluación final · Edición '.$program['label'].' · Romani Compliance')
@section('description', 'Acceso directo a la evaluación final del taller sobre lavado de activos, edición '.$program['label'].'.')
@section('robots', 'noindex, nofollow')

@section('styles')
.qx-hero { position: relative; background: var(--ink); color: #fff; padding: clamp(40px, 6vw, 84px) 0; overflow: hidden; min-height: 70vh; }
.qx-hero::before { content: ''; position: absolute; width: 700px; height: 700px; right: -220px; top: -280px; border-radius: 50%; background: radial-gradient(circle, rgba(127,163,255,.3), transparent 62%); pointer-events: none; }
.qx-hero::after { content: ''; position: absolute; inset: 0; background-image: linear-gradient(rgba(127,163,255,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(127,163,255,.06) 1px, transparent 1px); background-size: 52px 52px; mask-image: radial-gradient(ellipse at 80% 30%, #000 0%, transparent 70%); pointer-events: none; }
.qx-grid { position: relative; z-index: 1; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 480px); gap: clamp(28px, 5vw, 72px); align-items: center; }
@media (max-width: 960px) { .qx-grid { grid-template-columns: 1fr; } }
.qx-badge { display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px; border-radius: 999px; background: rgba(127,163,255,.14); border: 1px solid rgba(127,163,255,.3); color: var(--blue-l); font-weight: 700; font-size: .9rem; }
.qx-badge i { width: 7px; height: 7px; border-radius: 50%; background: #3DDC97; box-shadow: 0 0 0 4px rgba(61,220,151,.2); }
.qx-hero h1 { font-size: clamp(2rem, 4vw, 3.2rem); font-weight: 800; line-height: 1.06; letter-spacing: -0.04em; margin: 20px 0 0; }
.qx-hero .lead { color: rgba(255,255,255,.74); margin-top: 18px; }
.qx-meta { display: flex; gap: 12px 26px; flex-wrap: wrap; margin-top: 28px; }
.qx-meta b { display: block; font-size: 1.6rem; font-weight: 800; letter-spacing: -0.03em; line-height: 1; }
.qx-meta span { display: block; margin-top: 6px; font-size: .78rem; color: rgba(255,255,255,.55); text-transform: uppercase; letter-spacing: .06em; font-weight: 700; }
.qx-steps { list-style: none; margin: 30px 0 0; padding: 0; display: grid; gap: 12px; }
.qx-steps li { display: flex; gap: 14px; align-items: center; color: rgba(255,255,255,.82); }
.qx-steps b { width: 30px; height: 30px; border-radius: 50%; background: rgba(127,163,255,.18); color: #BFD0FF; display: grid; place-items: center; font-size: .85rem; flex-shrink: 0; }
.qx-card { background: #fff; color: var(--ink); border-radius: 28px; padding: clamp(24px, 3.4vw, 38px); box-shadow: 0 40px 90px -40px rgba(0,0,0,.7); }
.qx-card h2 { font-size: 1.45rem; font-weight: 800; letter-spacing: -0.02em; }
.qx-card .hint { color: var(--muted); font-size: .94rem; margin: 6px 0 22px; }
.qx-f { margin-bottom: 16px; }
.qx-f label.l { display: block; font-weight: 700; font-size: .9rem; margin-bottom: 7px; }
.qx-f input[type=text], .qx-f input[type=email] { width: 100%; padding: 14px 15px; border-radius: 14px; border: 1.5px solid var(--line); font: inherit; font-size: 1rem; background: #fff; color: var(--ink); transition: border-color .2s; }
.qx-f input:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 4px rgba(31,79,216,.1); }
.pos-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
@media (max-width: 440px) { .pos-grid { grid-template-columns: repeat(2, 1fr); } }
.pos-btn { min-height: 88px; padding: 12px 6px; border: 1.5px solid var(--line); border-radius: 16px; background: #fff; color: var(--ink); cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; font: inherit; font-weight: 700; font-size: .84rem; line-height: 1.2; text-align: center; transition: border-color .15s, background .15s, transform .2s var(--ease); }
.pos-btn .pi { width: 38px; height: 38px; border-radius: 12px; background: var(--blue-50); color: var(--blue); display: grid; place-items: center; transition: background .15s, color .15s; }
.pos-btn .pi svg { width: 21px; height: 21px; }
.pos-btn:hover { border-color: var(--blue); transform: translateY(-2px); }
.pos-btn.selected { border-color: var(--blue); background: var(--blue-50); box-shadow: 0 0 0 4px rgba(31,79,216,.1); }
.pos-btn.selected .pi { background: var(--blue); color: #fff; }
.qx-err { background: #FBEBE9; color: var(--bad); border-radius: 12px; padding: 12px 14px; font-weight: 600; font-size: .9rem; margin-bottom: 14px; }
.qx-links { margin-top: 18px; display: flex; gap: 8px 18px; flex-wrap: wrap; justify-content: center; font-weight: 700; font-size: .9rem; }
.qx-links a { color: var(--blue); }
@endsection

@section('content')
<section class="qx-hero">
  <div class="wrap qx-grid">
    <div>
      <span class="qx-badge rv"><i></i>Edición {{ $program['label'] }} · Evaluación final</span>
      <h1 class="rv">Evaluación final del taller</h1>
      <p class="lead rv">{{ $program['title'] }}. Identifíquese y rinda la evaluación en pocos minutos: no necesita crear una cuenta.</p>
      @if($exam)
        <div class="qx-meta rv">
          <div><b>{{ $exam->questions->count() }}</b><span>Preguntas</span></div>
          <div><b>{{ $exam->passing_score }}%</b><span>Nota mínima</span></div>
          @if($exam->time_limit_minutes)<div><b>{{ $exam->time_limit_minutes }}′</b><span>Tiempo</span></div>@endif
          <div><b>{{ $exam->max_attempts }}</b><span>Intentos</span></div>
        </div>
      @endif
      <ol class="qx-steps rv">
        <li><b>1</b><span>Registre su nombre, correo y cargo.</span></li>
        <li><b>2</b><span>Responda las preguntas y envíe.</span></li>
        <li><b>3</b><span>Conozca su nota al instante y comparta su opinión en la encuesta.</span></li>
      </ol>
    </div>

    <div class="qx-card rv" style="--d:.08s">
      @if(! $exam || $exam->questions->isEmpty())
        <h2>Evaluación en preparación</h2>
        <p class="hint">La evaluación todavía no está disponible. Vuelva a intentarlo más tarde.</p>
      @elseif($enrolled)
        <h2>Ya está registrado</h2>
        <p class="hint">{{ auth()->user()->name }}, continúe con su evaluación final.</p>
        <a href="{{ route('exams.show', $course) }}" class="b b-primary b-block">Ir a la evaluación @include('site.partials.icon', ['name' => 'arrow'])</a>
        <div class="qx-links"><a href="{{ route('courses.activities', $course) }}">Actividades del curso</a><a href="{{ route('encuesta.show', $program['edition']) }}">Encuesta anónima</a></div>
      @else
        <h2>Ingrese a la evaluación</h2>
        <p class="hint">Escriba su nombre, apellido y correo. Sirve con o sin cuenta.</p>
        @if($errors->any())<div class="qx-err" role="alert">{{ $errors->first() }}</div>@endif
        <form action="{{ route('courses.guest-start', $course) }}" method="POST" id="qxForm" novalidate data-no-loader>
          @csrf
          <input type="hidden" name="next" value="examen">
          <input type="hidden" name="mode" value="individual">
          @if($course->requiresAccessCode())<div class="qx-f"><label class="l" for="qxCode">Código de acceso</label><input type="text" id="qxCode" name="access_code" required autocomplete="off" autocapitalize="characters" spellcheck="false" value="{{ old('access_code') }}"></div>@endif
          <div class="qx-f"><label class="l" for="qxName">Nombres y apellidos</label><input type="text" id="qxName" name="full_name" required autocomplete="name" spellcheck="false" value="{{ old('full_name') }}"></div>
          <div class="qx-f"><label class="l" for="qxMail">Correo electrónico</label><input type="email" id="qxMail" name="email" required autocomplete="email" inputmode="email" value="{{ old('email') }}"></div>
          <div class="qx-f">
            <label class="l">Cargo</label>
            @include('programs._positions', ['inputId' => 'qxPos'])
          </div>
          <div class="qx-f" id="qxOther" style="display:none"><label class="l" for="qxOtherIn">Especifique su cargo</label><input type="text" id="qxOtherIn" name="position_other" autocomplete="off" value="{{ old('position_other') }}"></div>
          <button type="submit" class="b b-primary b-block" id="qxBtn"><span>Comenzar la evaluación</span> @include('site.partials.icon', ['name' => 'arrow'])</button>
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
  const box = document.createElement('div'); box.className = 'qx-err'; box.style.display = 'none'; box.setAttribute('role', 'alert'); form.prepend(box);
  const fail = (m, f) => { box.textContent = m; box.style.display = 'block'; f?.focus(); return false; };
  form.querySelectorAll('.pos-btn').forEach((b) => b.addEventListener('click', () => {
    form.querySelectorAll('.pos-btn').forEach((x) => { x.classList.toggle('selected', x === b); x.setAttribute('aria-pressed', x === b); });
    pos.value = b.dataset.position; other.style.display = b.dataset.position === 'Otro' ? 'block' : 'none';
  }));
  @if(old('position')) form.querySelector('.pos-btn[data-position="{{ old('position') }}"]')?.click(); @endif
  form.addEventListener('submit', (e) => {
    if (form.elements.access_code && !form.elements.access_code.value.trim()) { e.preventDefault(); return fail('Escriba el código de acceso.', form.elements.access_code); }
    const name = form.elements.full_name.value.trim().replace(/\s+/g, ' '), mail = form.elements.email.value.trim();
    if (name.split(' ').length < 2 || name.length < 5) { e.preventDefault(); return fail('Escriba su nombre y apellido.', form.elements.full_name); }
    if (!/^\S+@\S+\.\S+$/.test(mail)) { e.preventDefault(); return fail('Escriba un correo electrónico válido.', form.elements.email); }
    if (!pos.value) { e.preventDefault(); return fail('Seleccione su cargo.'); }
    if (pos.value === 'Otro' && !form.elements.position_other.value.trim()) { e.preventDefault(); return fail('Indique cuál es su cargo.', form.elements.position_other); }
    const btn = document.getElementById('qxBtn'); btn.disabled = true; btn.querySelector('span').textContent = 'Entrando…';
  });
})();
</script>
@endsection
