@extends('layouts.site')

@section('title', 'Encuesta del taller · Edición '.$program['label'].' · Romani Compliance')
@section('description', 'Encuesta anónima de satisfacción del taller sobre lavado de activos, edición '.$program['label'].'.')
@section('robots', 'noindex, nofollow')

@section('styles')
.sv-hero { position: relative; background: var(--ink); color: #fff; padding: clamp(40px, 6vw, 76px) 0 clamp(70px, 8vw, 104px); overflow: hidden; }
.sv-hero::before { content: ''; position: absolute; width: 640px; height: 640px; right: -200px; top: -260px; border-radius: 50%; background: radial-gradient(circle, rgba(127,163,255,.28), transparent 62%); }
.sv-hero .wrap { position: relative; }
.sv-hero .tag { display: inline-flex; gap: 10px; align-items: center; padding: 8px 16px; border-radius: 999px; background: rgba(127,163,255,.14); border: 1px solid rgba(127,163,255,.3); color: var(--blue-l); font-weight: 700; font-size: .9rem; }
.sv-hero h1 { font-size: clamp(2rem, 4vw, 3.2rem); font-weight: 800; letter-spacing: -0.04em; line-height: 1.06; margin: 18px 0 0; }
.sv-hero p { color: rgba(255,255,255,.72); margin-top: 16px; max-width: 580px; }
.sv-wrap { max-width: 800px; margin: -56px auto 0; padding: 0 20px 90px; position: relative; z-index: 2; }
.sv-card { background: #fff; border: 1px solid var(--line); border-radius: 26px; padding: clamp(22px, 3.4vw, 36px); box-shadow: 0 30px 70px -44px rgba(10,23,48,.5); margin-bottom: 16px; }
.sv-card h2 { font-size: 1.25rem; font-weight: 800; letter-spacing: -0.02em; display: flex; gap: 10px; align-items: center; }
.sv-card .sub { color: var(--muted); font-size: .94rem; margin: 4px 0 18px; }
.sv-row { display: grid; grid-template-columns: 1fr auto; gap: 8px 18px; align-items: center; padding: 16px 0; border-top: 1px solid var(--line); }
.sv-row:first-of-type { border-top: 0; }
.sv-q { display: flex; gap: 12px; align-items: center; font-weight: 700; }
.sv-q .em { width: 42px; height: 42px; border-radius: 14px; background: var(--blue-50); display: grid; place-items: center; font-size: 1.3rem; flex-shrink: 0; }
.sv-rate { display: flex; align-items: center; gap: 12px; }
.sv-stars { display: inline-flex; flex-direction: row-reverse; }
.sv-stars input { position: absolute; opacity: 0; pointer-events: none; }
.sv-stars label { cursor: pointer; font-size: 2.1rem; line-height: 1; color: #D5DCE8; padding: 2px 3px; transition: color .15s, transform .15s; user-select: none; }
.sv-stars label:hover, .sv-stars label:hover ~ label, .sv-stars input:checked ~ label { color: #F5B301; }
.sv-stars label:hover { transform: scale(1.18); }
.sv-face { width: 46px; text-align: center; font-size: 2rem; line-height: 1; transition: transform .25s var(--ease); }
.sv-face.pop { animation: svPop .35s var(--ease); }
@keyframes svPop { 0% { transform: scale(.6); } 60% { transform: scale(1.25); } 100% { transform: scale(1); } }
.sv-lbl { grid-column: 1 / -1; text-align: right; font-size: .82rem; font-weight: 700; color: var(--muted-2); min-height: 1.2em; }
@media (max-width: 640px) { .sv-row { grid-template-columns: 1fr; } .sv-rate { justify-content: space-between; } .sv-stars label { font-size: 2.4rem; } .sv-lbl { text-align: left; } }
.sv-chips { display: flex; gap: 10px; flex-wrap: wrap; }
.sv-chips label { cursor: pointer; display: inline-flex; align-items: center; gap: 8px; padding: 11px 18px; border: 1.5px solid var(--line); border-radius: 999px; font-weight: 700; font-size: .92rem; transition: border-color .15s, background .15s; }
.sv-chips label:hover { border-color: var(--blue); }
.sv-chips input { position: absolute; opacity: 0; pointer-events: none; }
.sv-chips label:has(input:checked) { border-color: var(--blue); background: var(--blue-50); color: var(--blue); }
.sv-reco { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; max-width: 420px; }
.sv-reco label { cursor: pointer; text-align: center; padding: 18px 10px; border: 1.5px solid var(--line); border-radius: 20px; font-weight: 800; transition: all .15s; }
.sv-reco label span { display: block; font-size: 2.2rem; line-height: 1; margin-bottom: 6px; }
.sv-reco input { position: absolute; opacity: 0; pointer-events: none; }
.sv-reco label:hover { border-color: var(--blue); }
.sv-reco label:has(input:checked) { border-color: var(--blue); background: var(--blue-50); box-shadow: 0 0 0 4px rgba(31,79,216,.1); }
.sv-card .l { display: block; font-weight: 700; margin: 20px 0 8px; }
.sv-card .l:first-of-type { margin-top: 4px; }
.sv-card textarea { width: 100%; min-height: 96px; padding: 14px 16px; border: 1.5px solid var(--line); border-radius: 16px; font: inherit; font-size: 1rem; resize: vertical; color: var(--ink); }
.sv-card textarea:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 4px rgba(31,79,216,.1); }
.sv-err { background: #FBEBE9; color: var(--bad); border-radius: 14px; padding: 14px 18px; font-weight: 600; margin-bottom: 16px; }
.sv-ok { text-align: center; padding: 56px 24px; }
.sv-ok .big { font-size: 3.6rem; line-height: 1; }
.sv-ok h2 { justify-content: center; font-size: 1.8rem; margin-top: 16px; }
.sv-ok p { color: var(--muted); margin: 10px 0 24px; }
@endsection

@section('content')
<section class="sv-hero">
  <div class="wrap">
    <span class="tag rv">💬 Edición {{ $program['label'] }} · Encuesta anónima</span>
    <h1 class="rv">¿Qué le pareció el taller?</h1>
    <p class="rv">Su opinión nos ayuda a mejorar los contenidos, la metodología y la aplicabilidad del programa. Es anónima: no registramos su nombre, correo ni dirección.</p>
  </div>
</section>

<div class="sv-wrap">
@if($done)
  <div class="sv-card sv-ok">
    <div class="big">🎉</div>
    <h2>¡Gracias por su opinión!</h2>
    <p>Su respuesta anónima quedó registrada y nos ayudará a mejorar.</p>
    <a href="{{ route('courses.show', $course) }}" class="b b-primary">Volver al curso @include('site.partials.icon', ['name' => 'arrow'])</a>
  </div>
@else
  @if($errors->any())<div class="sv-err" role="alert">{{ $errors->first() }}</div>@endif
  <form method="POST" action="{{ route('encuesta.store', $program['edition']) }}" id="svForm" data-no-loader>
    @csrf
    <div class="sv-card">
      <h2>⭐ Valore cada aspecto</h2>
      <p class="sub">Toque las estrellas: 1 es muy bajo y 5, excelente.</p>
      @foreach($ratings as $key => $label)
        <div class="sv-row" data-row="{{ $key }}">
          <div class="sv-q"><span class="em">{{ \App\Models\CourseSurvey::RATING_EMOJI[$key] ?? '⭐' }}</span><span>{{ $label }}</span></div>
          <div class="sv-rate">
            <div class="sv-stars" role="radiogroup" aria-label="{{ $label }}">
              @for($i = 5; $i >= 1; $i--)
                <input type="radio" name="ratings[{{ $key }}]" id="r-{{ $key }}-{{ $i }}" value="{{ $i }}" {{ (int) old('ratings.'.$key) === $i ? 'checked' : '' }}><label for="r-{{ $key }}-{{ $i }}" title="{{ $i }} de 5">★</label>
              @endfor
            </div>
            <span class="sv-face" aria-hidden="true">😶</span>
          </div>
          <div class="sv-lbl"></div>
        </div>
      @endforeach
    </div>

    <div class="sv-card">
      <h2>🙋 Sobre usted</h2>
      <span class="l">Su cargo <small style="font-weight:500;color:var(--muted)">(opcional)</small></span>
      <div class="sv-chips">
        @foreach(\App\Support\ActivityPrograms::POSITIONS as $r)<label><input type="radio" name="role" value="{{ $r }}" {{ old('role') === $r ? 'checked' : '' }}>{{ $r }}</label>@endforeach
      </div>
      <span class="l">¿Recomendaría este taller a sus colegas?</span>
      <div class="sv-reco">
        <label><input type="radio" name="recommend" value="1" {{ old('recommend') === '1' ? 'checked' : '' }}><span>👍</span>Sí, lo recomiendo</label>
        <label><input type="radio" name="recommend" value="0" {{ old('recommend') === '0' ? 'checked' : '' }}><span>👎</span>No</label>
      </div>
    </div>

    <div class="sv-card">
      <h2>✍️ Sus comentarios</h2>
      <label class="l" for="mu">💡 ¿Qué fue lo más útil para su trabajo?</label>
      <textarea id="mu" name="most_useful" maxlength="1500">{{ old('most_useful') }}</textarea>
      <label class="l" for="ti">🔧 ¿Qué mejoraría?</label>
      <textarea id="ti" name="to_improve" maxlength="1500">{{ old('to_improve') }}</textarea>
      <label class="l" for="ft">📚 ¿Qué temas le gustaría ver en próximas capacitaciones?</label>
      <textarea id="ft" name="future_topics" maxlength="1000">{{ old('future_topics') }}</textarea>
    </div>

    <button type="submit" class="b b-primary b-block" style="padding:18px 24px;font-size:1.05rem">Enviar encuesta 🚀</button>
  </form>
@endif
</div>
@endsection

@section('scripts')
<script>
(function () {
  const faces = ['😶', '😞', '🙁', '😐', '🙂', '😍'], words = ['', 'Muy bajo', 'Bajo', 'Regular', 'Bueno', 'Excelente'];
  document.querySelectorAll('.sv-row').forEach((row) => {
    const face = row.querySelector('.sv-face'), lbl = row.querySelector('.sv-lbl');
    const show = (v, animate) => { face.textContent = faces[v] || faces[0]; lbl.textContent = words[v] || ''; if (animate) { face.classList.remove('pop'); void face.offsetWidth; face.classList.add('pop'); } };
    row.querySelectorAll('input[type=radio]').forEach((i) => i.addEventListener('change', () => show(+i.value, true)));
    const checked = row.querySelector('input:checked'); if (checked) show(+checked.value, false);
  });
})();
</script>
@endsection
