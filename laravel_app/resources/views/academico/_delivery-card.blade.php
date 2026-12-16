{{-- Casilla de entregas del curso: nombre (APELLIDOS, NOMBRES) + archivo; comentarios opcionales. Sin cuenta ni código. --}}
@php($dlOk = session('delivery_ok'))
<style>
.dl { --b: #1F4FD8; --bd: #153aa8; position: relative; margin: 0 0 2rem; padding: clamp(20px, 4vw, 30px); border-radius: 24px; color: #fff; overflow: hidden; background: linear-gradient(150deg, #2a5ce8 0%, #1F4FD8 48%, #153aa8 100%); box-shadow: 0 26px 50px -28px rgba(31,79,216,.8); font-family: 'Manrope', system-ui, -apple-system, 'Segoe UI', sans-serif; }
.dl::after { content: ''; position: absolute; right: -80px; top: -80px; width: 240px; height: 240px; border-radius: 50%; background: rgba(255,255,255,.08); pointer-events: none; }
.dl * { box-sizing: border-box; }
.dl-top { display: flex; gap: 14px; align-items: center; position: relative; z-index: 1; }
.dl-ic { flex: none; width: 48px; height: 48px; border-radius: 14px; background: rgba(255,255,255,.16); display: grid; place-items: center; }
.dl-ic svg { width: 26px; height: 26px; }
.dl h3 { font-family: inherit; margin: 0; font-size: clamp(1.15rem, 3.4vw, 1.4rem); font-weight: 800; letter-spacing: -.02em; line-height: 1.2; color: #fff; }
.dl p.dl-sub { margin: 3px 0 0; font-size: .9rem; color: rgba(255,255,255,.82); line-height: 1.45; }
.dl form { position: relative; z-index: 1; margin-top: 18px; display: grid; gap: 14px; max-width: 640px; }
.dl label.dl-l { display: block; margin-bottom: 6px; font-size: .84rem; font-weight: 700; color: rgba(255,255,255,.92); }
.dl label.dl-l em { font-style: normal; font-weight: 600; opacity: .7; }
.dl input[type=text], .dl textarea { width: 100%; padding: 14px 15px; border: 2px solid transparent; border-radius: 14px; background: #fff; color: #0B1730; font: inherit; font-size: 1rem; }
.dl input[type=text]::placeholder, .dl textarea::placeholder { color: #8A97B0; }
.dl input[type=text]:focus, .dl textarea:focus { outline: none; border-color: #9DB5EB; }
.dl textarea { min-height: 84px; resize: vertical; }
.dl-hint { margin-top: 5px; font-size: .78rem; color: rgba(255,255,255,.75); }
.dl-drop { display: flex; align-items: center; gap: 12px; padding: 16px; border: 2px dashed rgba(255,255,255,.55); border-radius: 16px; background: rgba(255,255,255,.1); cursor: pointer; transition: background .2s, border-color .2s; touch-action: manipulation; }
.dl-drop:hover, .dl-drop.has { background: rgba(255,255,255,.18); border-color: #fff; }
.dl-drop svg { flex: none; width: 28px; height: 28px; }
.dl-drop b { display: block; font-size: .98rem; overflow-wrap: anywhere; }
.dl-drop small { display: block; font-size: .78rem; opacity: .8; margin-top: 2px; }
.dl-drop input { position: absolute; width: 1px; height: 1px; opacity: 0; pointer-events: none; }
.dl-btn { display: flex; align-items: center; justify-content: center; gap: 10px; width: 100%; padding: 16px 20px; border: 0; border-radius: 14px; background: #fff; color: #1F4FD8; font: inherit; font-size: 1.02rem; font-weight: 800; cursor: pointer; touch-action: manipulation; transition: transform .15s, opacity .2s; }
.dl-btn:active { transform: scale(.985); }
.dl-btn[disabled] { opacity: .7; cursor: default; }
.dl-err { padding: 11px 14px; border-radius: 12px; background: #fff; color: #B3303A; font-size: .9rem; font-weight: 600; }
.dl-bar { height: 8px; border-radius: 8px; background: rgba(255,255,255,.25); overflow: hidden; }
.dl-bar i { display: block; height: 100%; width: 0; background: #fff; transition: width .2s; }
.dl-ok { position: relative; z-index: 1; margin-top: 16px; padding: 18px; border-radius: 16px; background: #fff; color: #0B1730; display: flex; gap: 14px; align-items: center; max-width: 640px; }
.dl-ok svg { flex: none; width: 34px; height: 34px; color: #0E8A5F; }
.dl-ok b { display: block; font-size: 1.02rem; }
.dl-ok span { font-size: .86rem; color: #55647C; overflow-wrap: anywhere; }
.dl-ok button { margin-left: auto; padding: 9px 14px; border: 1px solid #cfd8ea; border-radius: 999px; background: #fff; color: #1F4FD8; font: inherit; font-size: .84rem; font-weight: 700; cursor: pointer; }
.dl [hidden] { display: none !important; }
.dl .dl-hp { position: absolute; left: -9999px; width: 1px; height: 1px; overflow: hidden; }
@media (max-width: 520px) { .dl { border-radius: 20px; } .dl-ok { flex-wrap: wrap; } .dl-ok button { margin-left: 0; width: 100%; } }
</style>

<section class="dl" id="entrega" aria-labelledby="dlTitle">
  <div class="dl-top">
    <span class="dl-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4M7 9l5-5 5 5"/><path d="M4 15v3a2 2 0 002 2h12a2 2 0 002-2v-3"/></svg></span>
    <div><h3 id="dlTitle">Casilla de entregas</h3><p class="dl-sub">Suba aquí su presentación o trabajo. No necesita cuenta ni código.</p></div>
  </div>

  <div class="dl-ok" id="dlDone" @if(!$dlOk) hidden @endif role="status">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M8 12.5l3 3 5-6"/></svg>
    <div><b>¡Entrega recibida!</b><span id="dlDoneFile">{{ $dlOk }}</span></div>
    <button type="button" id="dlAgain">Enviar otro archivo</button>
  </div>

  <form id="dlForm" method="POST" action="{{ route('academico.delivery.store', [$university->slug, $course->slug]) }}" enctype="multipart/form-data" novalidate data-no-loader @if($dlOk) hidden @endif>
    @csrf
    <div class="dl-hp" aria-hidden="true"><label>Sitio web<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    @if($errors->any() && old('_dl'))<div class="dl-err" role="alert">{{ $errors->first() }}</div>@endif
    <input type="hidden" name="_dl" value="1">
    <div>
      <label class="dl-l" for="dlName">Nombre completo del alumno</label>
      <input type="text" id="dlName" name="student_name" value="{{ old('student_name') }}" placeholder="Nombre y apellido" autocomplete="name" autocapitalize="words" spellcheck="false" required>
      <div class="dl-hint">Escriba sus nombres y apellidos completos. Ejemplo: Juan Carlos Pérez García</div>
    </div>
    <div>
      <label class="dl-l">Archivo</label>
      <label class="dl-drop" id="dlDrop" for="dlFile">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8l-5-5z"/><path d="M14 3v5h5M12 17v-6M9.5 13.5L12 11l2.5 2.5"/></svg>
        <span><b id="dlFileName">Elegir archivo</b><small id="dlFileInfo">PDF, PowerPoint, Word, Excel, imagen o ZIP · hasta {{ \App\Models\AcademicDelivery::maxMb() }} MB</small></span>
        <input type="file" id="dlFile" name="file" accept=".pdf,.ppt,.pptx,.pps,.ppsx,.odp,.doc,.docx,.xls,.xlsx,.zip,.rar,.jpg,.jpeg,.png" required>
      </label>
    </div>
    <div>
      <label class="dl-l" for="dlCm">Comentarios <em>(opcional)</em></label>
      <textarea id="dlCm" name="comments" maxlength="1500" placeholder="Si desea agregar algo…">{{ old('comments') }}</textarea>
    </div>
    <div class="dl-err" id="dlErr" role="alert" hidden></div>
    <div class="dl-bar" id="dlBar" hidden><i></i></div>
    <button type="submit" class="dl-btn" id="dlSend">Enviar entrega</button>
  </form>
</section>

<script>
(function () {
  const f = document.getElementById('dlForm'); if (!f) return;
  const $ = (id) => document.getElementById(id);
  const file = $('dlFile'), err = $('dlErr'), bar = $('dlBar'), send = $('dlSend'), done = $('dlDone');
  const MAX = {{ \App\Models\AcademicDelivery::maxKb() }} * 1024;
  const OK = @json(\App\Models\AcademicDelivery::EXTENSIONS);
  const fail = (m) => { err.textContent = m; err.hidden = false; err.scrollIntoView({ block: 'nearest', behavior: 'smooth' }); };
  const size = (b) => b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB';
  file.addEventListener('change', () => {
    const x = file.files[0]; err.hidden = true;
    $('dlDrop').classList.toggle('has', !!x);
    $('dlFileName').textContent = x ? x.name : 'Elegir archivo';
    $('dlFileInfo').textContent = x ? size(x.size) + ' · toque para cambiar' : 'PDF, PowerPoint, Word, Excel, imagen o ZIP · hasta {{ \App\Models\AcademicDelivery::maxMb() }} MB';
  });
  $('dlAgain').addEventListener('click', () => { done.hidden = true; f.hidden = false; f.reset(); file.dispatchEvent(new Event('change')); $('dlName').focus(); });
  f.addEventListener('submit', (e) => {
    e.preventDefault(); err.hidden = true;
    const name = $('dlName').value.replace(/\s+/g, ' ').trim();
    if (!/^\S{2,}(\s+\S{2,})+$/.test(name)) return fail('Escriba su nombre y apellido completos.');
    const x = file.files[0];
    if (!x) return fail('Elija el archivo que desea entregar.');
    const ext = x.name.split('.').pop().toLowerCase();
    if (OK.indexOf(ext) < 0) return fail('Formato no permitido. Use PDF, PowerPoint, Word, Excel, imagen o ZIP.');
    if (x.size > MAX) return fail('El archivo pesa ' + size(x.size) + '. El máximo es {{ \App\Models\AcademicDelivery::maxMb() }} MB.');
    const fd = new FormData(f); fd.set('student_name', name);
    const xhr = new XMLHttpRequest();
    xhr.open('POST', f.action); xhr.setRequestHeader('Accept', 'application/json'); xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
    send.disabled = true; send.textContent = 'Subiendo… 0%'; bar.hidden = false; bar.firstElementChild.style.width = '0';
    xhr.upload.onprogress = (ev) => { if (ev.lengthComputable) { const p = Math.round(ev.loaded / ev.total * 100); bar.firstElementChild.style.width = p + '%'; send.textContent = 'Subiendo… ' + p + '%'; } };
    const reset = () => { send.disabled = false; send.textContent = 'Enviar entrega'; bar.hidden = true; };
    xhr.onerror = () => { reset(); fail('No se pudo enviar. Revise su conexión e inténtelo de nuevo.'); };
    xhr.onload = () => {
      reset();
      if (xhr.status >= 200 && xhr.status < 300) {
        $('dlDoneFile').textContent = x.name; f.hidden = true; done.hidden = false; done.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
      } else if (xhr.status === 422) {
        let m = 'Revise los datos e inténtelo de nuevo.'; try { const j = JSON.parse(xhr.responseText); m = Object.values(j.errors || {})[0][0] || m; } catch (_) {}
        fail(m);
      } else if (xhr.status === 413) { fail('El archivo es demasiado pesado para el servidor. Intente con uno más liviano.');
      } else if (xhr.status === 429) { fail('Demasiados intentos seguidos. Espere un minuto e inténtelo de nuevo.');
      } else { fail('No se pudo guardar la entrega (error ' + xhr.status + '). Inténtelo de nuevo.'); }
    };
    xhr.send(fd);
  });
})();
</script>
