{{-- Selector de cargo: Juez, Fiscal, Asistente en función fiscal, Defensor público y Otro. Requiere $inputId; con $dropdown es una lista desplegable. --}}
@php $dropdown = $dropdown ?? false; @endphp
<input type="hidden" name="position" id="{{ $inputId }}">
@if($dropdown)
  <div class="pos-dd" data-pos-for="{{ $inputId }}">
    <button type="button" class="pos-trigger" aria-haspopup="listbox" aria-expanded="false">
      <span class="pos-cur"><span class="pi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! \App\Support\ActivityPrograms::positionIcon('Otro') !!}</svg></span><span class="pt pos-ph">Seleccione su cargo</span></span>
      <svg class="pos-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
    </button>
    <ul class="pos-list" role="listbox" hidden>
      @foreach(\App\Support\ActivityPrograms::POSITIONS as $pos)
        <li role="option"><button type="button" class="pos-btn" data-position="{{ $pos }}" aria-pressed="false"><span class="pi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! \App\Support\ActivityPrograms::positionIcon($pos) !!}</svg></span><span class="pt">{{ $pos }}</span></button></li>
      @endforeach
    </ul>
  </div>
  @once
    <style>
      .pos-dd { position: relative; }
      .pos-trigger { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 8px 12px; border: 1.5px solid #E2E7F0; border-radius: 13px; background: #fff; color: #0A1730; font: inherit; font-size: .95rem; font-weight: 600; cursor: pointer; text-align: left; min-height: 48px; }
      .pos-trigger:hover, .pos-trigger[aria-expanded="true"] { border-color: #1F4FD8; }
      .pos-trigger[aria-expanded="true"] { box-shadow: 0 0 0 4px rgba(31,79,216,.1); }
      .pos-cur { display: flex; align-items: center; gap: 10px; min-width: 0; }
      .pos-cur .pt { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
      .pos-ph { color: #8B97AA; font-weight: 500; }
      .pos-dd .pi { width: 30px; height: 30px; border-radius: 9px; background: #EEF3FF; color: #1F4FD8; display: grid; place-items: center; flex-shrink: 0; }
      .pos-dd .pi svg { width: 17px; height: 17px; }
      .pos-chev { width: 18px; height: 18px; color: #8B97AA; flex-shrink: 0; transition: transform .2s; }
      .pos-trigger[aria-expanded="true"] .pos-chev { transform: rotate(180deg); }
      .pos-list { position: fixed; z-index: 2147483100; margin: 0; padding: 6px; list-style: none; background: #fff; border: 1px solid #E2E7F0; border-radius: 16px; box-shadow: 0 24px 60px -18px rgba(10,23,48,.45); overflow-y: auto; }
      .pos-list[hidden] { display: none; }
      .pos-list .pos-btn { width: 100%; display: flex; flex-direction: row; align-items: center; justify-content: flex-start; gap: 12px; min-height: 46px; padding: 6px 10px; border: 0; border-radius: 11px; background: none; color: #0A1730; font: inherit; font-weight: 600; font-size: .95rem; text-align: left; cursor: pointer; box-shadow: none; transform: none; }
      .pos-list .pos-btn:hover { background: #F4F6FA; }
      .pos-list .pos-btn.selected { background: #EEF3FF; box-shadow: none; }
      .pos-list .pos-btn.selected .pi { background: #1F4FD8; color: #fff; }
    </style>
    <script>
      (function () {
        if (window.__posDd) return; window.__posDd = true;
        const closeAll = () => document.querySelectorAll('.pos-dd').forEach((d) => { d.querySelector('.pos-list').hidden = true; d.querySelector('.pos-trigger').setAttribute('aria-expanded', 'false'); });
        document.addEventListener('click', (e) => {
          const trig = e.target.closest('.pos-trigger');
          if (trig) {
            const dd = trig.closest('.pos-dd'), list = dd.querySelector('.pos-list'), wasOpen = !list.hidden;
            closeAll(); if (wasOpen) return;
            const r = trig.getBoundingClientRect();
            list.hidden = false; list.style.width = r.width + 'px'; list.style.left = r.left + 'px';
            const need = list.scrollHeight, below = window.innerHeight - r.bottom - 12, above = r.top - 12;
            if (need <= below || below >= 190 || below >= above) { list.style.top = (r.bottom + 6) + 'px'; list.style.bottom = ''; list.style.maxHeight = Math.max(160, below) + 'px'; }
            else { list.style.top = ''; list.style.bottom = (window.innerHeight - r.top + 6) + 'px'; list.style.maxHeight = Math.max(160, above) + 'px'; }
            trig.setAttribute('aria-expanded', 'true'); return;
          }
          const opt = e.target.closest('.pos-dd .pos-btn');
          if (opt) {
            const dd = opt.closest('.pos-dd'), cur = dd.querySelector('.pos-cur');
            cur.innerHTML = opt.innerHTML; cur.querySelector('.pt').classList.remove('pos-ph');
            closeAll(); return;
          }
          if (!e.target.closest('.pos-list')) closeAll();
        });
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAll(); });
        window.addEventListener('resize', closeAll);
        window.addEventListener('scroll', (e) => { if (!(e.target && e.target.closest && e.target.closest('.pos-list'))) closeAll(); }, true);
      })();
    </script>
  @endonce
@else
  <div class="pos-grid" data-pos-for="{{ $inputId }}">
    @foreach(\App\Support\ActivityPrograms::POSITIONS as $pos)
      <button type="button" class="pos-btn" data-position="{{ $pos }}" aria-pressed="false">
        <span class="pi"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">{!! \App\Support\ActivityPrograms::positionIcon($pos) !!}</svg></span>
        <span class="pt">{{ $pos }}</span>
      </button>
    @endforeach
  </div>
@endif
