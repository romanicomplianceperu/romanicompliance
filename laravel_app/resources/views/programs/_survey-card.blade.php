{{-- Tarjeta de calificación del taller: estrellas de 1 a 5 y, al calificar, «Gracias, Nombre» abre una ventana con los aspectos adicionales. Requiere $program y $course. --}}
@php
  $svFirst = auth()->check() ? \Illuminate\Support\Str::of(auth()->user()->name)->squish()->before(' ')->title()->toString() : '';
  $svRated = 0;
  $svId = session('survey_row_'.$course->id);
  if ($svId && \Illuminate\Support\Facades\Schema::hasTable('course_surveys')) {
      $svRated = (int) (\App\Models\CourseSurvey::find($svId)->ratings[\App\Models\CourseSurvey::OVERALL] ?? 0);
  }
@endphp
<div class="svc" id="svc" data-rate="{{ route('encuesta.rate', $program['edition']) }}" data-send="{{ route('encuesta.store', $program['edition']) }}" data-name="{{ $svFirst }}" data-rated="{{ $svRated }}">
  <h3 class="svc-t">¿Qué le pareció el taller?</h3>
  <div class="svc-main">
    <div class="svc-stars" role="radiogroup" aria-label="Calificación general">
      @for($i = 1; $i <= 5; $i++)<button type="button" class="svc-star" data-v="{{ $i }}" role="radio" aria-checked="false" aria-label="{{ $i }} de 5">★</button>@endfor
    </div>
    <span class="svc-face" aria-hidden="true">😶</span>
  </div>
  <p class="svc-word" aria-live="polite"></p>
  <button type="button" class="svc-thanks" hidden><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg><span></span></button>
  <p class="svc-legend">Su calificación se mantendrá anónima. Después le preguntaremos por algunos aspectos adicionales en una ventana emergente.</p>

  <div class="svc-modal" hidden role="dialog" aria-modal="true" aria-labelledby="svcMt">
    <div class="svc-back"></div>
    <div class="svc-box">
      <button type="button" class="svc-x" aria-label="Cerrar">&times;</button>
      <div class="svc-form">
        <h4 id="svcMt">Gracias<span class="svc-nm"></span>. ¿Desea calificar algunos aspectos adicionales?</h4>
        <p class="svc-sub">Es opcional y sigue siendo anónimo.</p>
        @foreach(\App\Models\CourseSurvey::RATINGS as $key => $label)
          <div class="svc-row" data-key="{{ $key }}">
            <span class="svc-lb">{{ $label }}</span>
            <span class="svc-mini" role="radiogroup" aria-label="{{ $label }}">@for($i = 1; $i <= 5; $i++)<button type="button" class="svc-ms" data-v="{{ $i }}" aria-label="{{ $i }} de 5">★</button>@endfor</span>
            <span class="svc-mf" aria-hidden="true">😶</span>
          </div>
        @endforeach
        <div class="svc-row svc-reco" data-key="reco">
          <span class="svc-lb">¿Recomendaría el taller?</span>
          <span class="svc-yn"><button type="button" data-r="1">Sí</button><button type="button" data-r="0">No</button></span>
        </div>
        <label class="svc-l" for="svcU">¿Qué fue lo más útil?</label>
        <textarea id="svcU" maxlength="1500"></textarea>
        <label class="svc-l" for="svcM">¿Qué mejoraría?</label>
        <textarea id="svcM" maxlength="1500"></textarea>
        <p class="svc-err" hidden></p>
        <div class="svc-acts"><button type="button" class="svc-send">Enviar</button><button type="button" class="svc-skip">Ahora no</button></div>
      </div>
      <div class="svc-done" hidden>
        <div class="svc-check"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
        <h4>Gracias<span class="svc-nm"></span></h4>
        <p>Sus respuestas quedaron registradas de forma anónima.</p>
        <button type="button" class="svc-skip">Cerrar</button>
      </div>
    </div>
  </div>
</div>

@once
<style>
  .svc { background: #fff; border: 1px solid #E2E7F0; border-radius: 22px; padding: clamp(20px, 3vw, 30px); box-shadow: 0 24px 50px -36px rgba(10,23,48,.45); text-align: center; color: #0A1730; }
  .svc-t { font-size: 1.3rem; font-weight: 800; letter-spacing: -0.02em; margin: 0 0 14px; }
  .svc-main { display: inline-flex; align-items: center; gap: 14px; }
  .svc-stars { display: inline-flex; gap: 2px; }
  .svc-star { border: 0; background: none; padding: 0 3px; font-size: 2.6rem; line-height: 1; color: #D5DCE8; cursor: pointer; transition: color .15s, transform .15s; touch-action: manipulation; -webkit-tap-highlight-color: transparent; }
  .svc-star.on { color: #F5B301; }
  .svc-star:hover { transform: scale(1.15); }
  .svc-face { font-size: 2.2rem; width: 48px; line-height: 1; }
  .svc-face.pop, .svc-mf.pop { animation: svcPop .35s cubic-bezier(.22,1,.36,1); }
  @keyframes svcPop { 0% { transform: scale(.6); } 60% { transform: scale(1.25); } 100% { transform: scale(1); } }
  .svc-word { min-height: 1.3em; margin: 6px 0 0; font-weight: 700; color: #55647C; font-size: .9rem; }
  .svc-thanks { display: inline-flex; align-items: center; gap: 10px; margin-top: 14px; padding: 13px 26px; border: 0; border-radius: 14px; background: #1F4FD8; color: #fff; font: inherit; font-weight: 800; font-size: 1rem; cursor: pointer; box-shadow: 0 12px 26px -12px rgba(31,79,216,.75); animation: svcIn .4s cubic-bezier(.22,1,.36,1); }
  .svc-thanks[hidden] { display: none; }
  .svc-thanks svg { width: 20px; height: 20px; }
  @keyframes svcIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
  .svc-legend { margin: 16px auto 0; max-width: 460px; color: #6B7A90; font-size: .84rem; line-height: 1.5; }
  .svc-modal { position: fixed; inset: 0; z-index: 2147483200; display: grid; place-items: center; padding: 16px; }
  .svc-modal[hidden] { display: none; }
  .svc-back { position: absolute; inset: 0; background: rgba(10,23,48,.6); backdrop-filter: blur(4px); }
  .svc-box { position: relative; width: min(560px, 100%); max-height: calc(100vh - 32px); max-height: calc(100dvh - 32px); overflow-y: auto; background: #fff; border-radius: 24px; padding: 28px 24px 22px; text-align: left; box-shadow: 0 40px 90px -30px rgba(0,0,0,.6); }
  .svc-x { position: absolute; top: 12px; right: 12px; width: 38px; height: 38px; border: 0; border-radius: 50%; background: #EEF2F9; color: #0A1730; font-size: 1.5rem; line-height: 1; cursor: pointer; }
  .svc-box h4 { font-size: 1.2rem; font-weight: 800; letter-spacing: -0.02em; line-height: 1.3; margin: 0 40px 4px 0; }
  .svc-sub { margin: 0 0 14px; color: #6B7A90; font-size: .88rem; }
  .svc-row { display: grid; grid-template-columns: 1fr auto 40px; gap: 6px 10px; align-items: center; padding: 11px 0; border-top: 1px solid #EEF2F9; }
  .svc-lb { font-weight: 700; font-size: .92rem; line-height: 1.3; }
  .svc-mini { display: inline-flex; }
  .svc-ms { border: 0; background: none; padding: 0 1px; font-size: 1.7rem; line-height: 1; color: #D5DCE8; cursor: pointer; touch-action: manipulation; }
  .svc-ms.on { color: #F5B301; }
  .svc-mf { font-size: 1.5rem; text-align: center; line-height: 1; }
  .svc-reco { grid-template-columns: 1fr auto; }
  .svc-yn { display: inline-flex; gap: 8px; }
  .svc-yn button { padding: 9px 22px; border: 1.5px solid #E2E7F0; border-radius: 999px; background: #fff; font: inherit; font-weight: 700; cursor: pointer; }
  .svc-yn button.on { border-color: #1F4FD8; background: #EEF3FF; color: #1F4FD8; }
  .svc-l { display: block; font-weight: 700; font-size: .92rem; margin: 14px 0 6px; }
  .svc-box textarea { width: 100%; min-height: 76px; padding: 12px 14px; border: 1.5px solid #E2E7F0; border-radius: 14px; font: inherit; font-size: 1rem; resize: vertical; color: #0A1730; box-sizing: border-box; }
  .svc-box textarea:focus { outline: none; border-color: #1F4FD8; box-shadow: 0 0 0 4px rgba(31,79,216,.1); }
  .svc-err { color: #C0362C; font-weight: 600; font-size: .88rem; margin: 10px 0 0; }
  .svc-acts { display: flex; gap: 10px; margin-top: 18px; }
  .svc-send, .svc-skip { padding: 14px 22px; border-radius: 14px; font: inherit; font-weight: 800; cursor: pointer; }
  .svc-send { flex: 1; border: 0; background: #1F4FD8; color: #fff; }
  .svc-skip { border: 1.5px solid #E2E7F0; background: #fff; color: #0A1730; }
  .svc-done { text-align: center; padding: 18px 6px 4px; }
  .svc-done h4 { margin: 14px 0 6px; }
  .svc-done p { color: #55647C; margin: 0 0 18px; }
  .svc-check { width: 60px; height: 60px; border-radius: 50%; background: #E1F3EC; color: #0E8A5F; display: grid; place-items: center; margin: 0 auto; }
  .svc-check svg { width: 30px; height: 30px; }
  @media (max-width: 520px) {
    .svc-star { font-size: 2.3rem; }
    .svc-row { grid-template-columns: 1fr 40px; }
    .svc-row .svc-mini { grid-column: 1; grid-row: 2; }
    .svc-row .svc-mf { grid-column: 2; grid-row: 2; }
    .svc-ms { font-size: 2rem; padding: 0 3px; }
    .svc-reco { grid-template-columns: 1fr; }
    .svc-box { padding: 26px 18px 18px; }
  }
</style>
<script>
  (function () {
    const FACES = ['😶', '😞', '🙁', '😐', '🙂', '😍'], WORDS = ['', 'Muy bajo', 'Bajo', 'Regular', 'Bueno', 'Excelente'];
    const tok = <?php echo json_encode(csrf_token()); ?>;
    const post = (url, body) => fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': tok }, body: JSON.stringify(body) });
    const paint = (stars, v) => stars.forEach((s) => { const on = +s.dataset.v <= v; s.classList.toggle('on', on); s.setAttribute('aria-checked', +s.dataset.v === v); });
    const pop = (el) => { el.classList.remove('pop'); void el.offsetWidth; el.classList.add('pop'); };
    document.querySelectorAll('.svc').forEach((root) => {
      const stars = [...root.querySelectorAll('.svc-star')], face = root.querySelector('.svc-face'), word = root.querySelector('.svc-word'), thanks = root.querySelector('.svc-thanks');
      const modal = root.querySelector('.svc-modal'), name = root.dataset.name ? ', ' + root.dataset.name : '';
      let rated = +root.dataset.rated || 0, hover = 0;
      const show = (v) => { paint(stars, v); face.textContent = FACES[v] || FACES[0]; word.textContent = WORDS[v] || ''; };
      const after = () => { thanks.hidden = false; thanks.querySelector('span').textContent = 'Gracias' + name; };
      root.querySelectorAll('.svc-nm').forEach((n) => (n.textContent = name));
      if (rated) { show(rated); after(); }
      stars.forEach((s) => {
        s.addEventListener('mouseenter', () => { if (matchMedia('(hover:hover)').matches) show(+s.dataset.v); });
        s.addEventListener('click', async () => {
          const v = +s.dataset.v; rated = v; show(v); pop(face);
          try { await post(root.dataset.rate, { overall: v }); } catch (_) {}
          after();
        });
      });
      root.querySelector('.svc-main').addEventListener('mouseleave', () => show(rated));
      // Ventana de aspectos adicionales
      const open = () => { modal.hidden = false; document.documentElement.style.overflow = 'hidden'; };
      const close = () => { modal.hidden = true; document.documentElement.style.overflow = ''; };
      thanks.addEventListener('click', open);
      modal.querySelector('.svc-x').addEventListener('click', close);
      modal.querySelector('.svc-back').addEventListener('click', close);
      modal.querySelectorAll('.svc-skip').forEach((b) => b.addEventListener('click', close));
      document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) close(); });
      const vals = {}; let reco = null;
      modal.querySelectorAll('.svc-row[data-key]:not(.svc-reco)').forEach((row) => {
        const key = row.dataset.key, ms = [...row.querySelectorAll('.svc-ms')], mf = row.querySelector('.svc-mf');
        ms.forEach((b) => b.addEventListener('click', () => { const v = +b.dataset.v; vals[key] = v; paint(ms, v); mf.textContent = FACES[v]; pop(mf); }));
      });
      modal.querySelectorAll('.svc-yn button').forEach((b) => b.addEventListener('click', () => { reco = b.dataset.r; modal.querySelectorAll('.svc-yn button').forEach((x) => x.classList.toggle('on', x === b)); }));
      modal.querySelector('.svc-send').addEventListener('click', async () => {
        const err = modal.querySelector('.svc-err'), btn = modal.querySelector('.svc-send'); err.hidden = true; btn.disabled = true;
        try {
          const r = await post(root.dataset.send, { ratings: vals, recommend: reco, most_useful: modal.querySelector('#svcU').value, to_improve: modal.querySelector('#svcM').value });
          if (!r.ok) throw new Error();
          modal.querySelector('.svc-form').hidden = true; modal.querySelector('.svc-done').hidden = false;
        } catch (_) { err.textContent = 'No se pudo enviar. Intente nuevamente.'; err.hidden = false; btn.disabled = false; }
      });
    });
  })();
</script>
@endonce
