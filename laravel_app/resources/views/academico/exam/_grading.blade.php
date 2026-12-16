{{-- Calificación de las preguntas abiertas: respuesta del alumno + puntaje con un toque + total en vivo sobre 20. --}}
@php($uid = 'g'.$a->id)
@php($autoNow = (float) ($a->auto_score ?? 0))
<style>
.gr { margin-top: 14px; }
.gr-q { margin-bottom: 14px; padding: 16px; border: 1px solid #DCE4F2; border-radius: 18px; background: #fff; }
.gr-q h5 { margin: 0 0 8px; font-size: .95rem; font-weight: 800; line-height: 1.4; }
.gr-a { white-space: pre-wrap; overflow-wrap: anywhere; padding: 12px 14px; border-radius: 12px; background: #F1F5FD; font-size: .95rem; line-height: 1.55; border-left: 4px solid #1F4FD8; }
.gr-a.empty { color: #8A97B0; border-left-color: #DCE4F2; }
.gr-meta { margin: 6px 0 10px; font-size: .78rem; color: #55647C; font-weight: 600; }
.gr-chips { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 10px; }
.gr-chips label { cursor: pointer; }
.gr-chips input { position: absolute; opacity: 0; pointer-events: none; }
.gr-chips span { display: inline-flex; min-width: 54px; justify-content: center; padding: 10px 14px; border: 2px solid #DCE4F2; border-radius: 12px; background: #fff; font-weight: 800; font-size: .95rem; transition: .12s; }
.gr-chips input:checked + span { background: #1F4FD8; border-color: #1F4FD8; color: #fff; }
.gr-chips input:focus-visible + span { outline: 2px solid #1F4FD8; outline-offset: 2px; }
.gr-chips .sug span { border-style: dashed; border-color: #1F4FD8; }
.gr-chips small { color: #55647C; font-weight: 700; }
.gr-hint { margin-top: 8px; font-size: .8rem; color: #55647C; }
.gr-bar { position: sticky; bottom: 0; z-index: 5; display: flex; flex-wrap: wrap; gap: 10px 14px; align-items: center; justify-content: space-between; padding: 14px 16px; margin-top: 6px; border-radius: 18px; background: #0B1730; color: #fff; box-shadow: 0 -10px 30px -18px rgba(0,0,0,.6); }
.gr-bar b { font-size: 1.3rem; }
.gr-bar .bt { display: flex; flex-wrap: wrap; gap: 8px; }
.gr-bar button { padding: 12px 18px; border: 0; border-radius: 12px; background: #fff; color: #0B1730; font: inherit; font-weight: 800; cursor: pointer; }
.gr-bar button.p { background: #1F4FD8; color: #fff; }
.gr-bar button.s { background: transparent; color: #fff; border: 2px solid rgba(255,255,255,.45); }
.gr textarea { width: 100%; min-height: 64px; margin-top: 8px; padding: 12px; border: 1.5px solid #DCE4F2; border-radius: 14px; font: inherit; }
</style>
<form class="gr" id="{{ $uid }}" method="POST" action="{{ $action }}">@csrf @method('PATCH')
  @foreach($open as $i => $o)
    @php($sug = \App\Support\AcademicExams::suggest($o['hint'] ?? '', $o['given']))
    @php($cur = $a->open_scores['op'.$i] ?? null)
    <div class="gr-q">
      <h5>Pregunta {{ $i + 1 }}. {{ $o['q'] }}</h5>
      <div class="gr-a {{ $o['given'] === '' ? 'empty' : '' }}">{{ $o['given'] !== '' ? $o['given'] : '(el alumno no respondió esta pregunta)' }}</div>
      <div class="gr-meta">{{ mb_strlen($o['given']) }} caracteres · {{ str_word_count($o['given']) }} palabras</div>
      @if(!empty($showHint) && ($o['hint'] ?? '') !== '')<div class="gr-hint"><b>Criterios:</b> {{ $o['hint'] }}</div>@endif
      <div class="gr-chips" data-q="{{ $i }}">
        @foreach(range(0, (int) round($openMax * 4), 2) as $step)
          @php($v = $step / 4)
          <label class="{{ abs($v - $sug) < 0.01 ? 'sug' : '' }}"><input type="radio" name="scores[op{{ $i }}]" value="{{ $v }}" @checked($cur !== null && abs((float) $cur - $v) < 0.01)><span>{{ rtrim(rtrim(number_format($v, 2), '0'), '.') ?: '0' }}</span></label>
        @endforeach
        <small>de {{ rtrim(rtrim(number_format($openMax, 2), '0'), '.') }} · sugerencia automática: <b>{{ rtrim(rtrim(number_format($sug, 2), '0'), '.') ?: '0' }}</b> (borde punteado)</small>
      </div>
    </div>
  @endforeach
  <textarea name="feedback" placeholder="Comentario general para el alumno o para sus notas (opcional)">{{ $a->feedback }}</textarea>
  <div class="gr-bar">
    <div>Calificadas: <b data-done>0</b>/{{ count($open) }} · Nota: <b data-total>—</b> / 20 <small style="opacity:.7">(automático {{ rtrim(rtrim(number_format($autoNow, 2), '0'), '.') ?: '0' }} + abiertas)</small></div>
    <div class="bt">
      <button type="button" class="s" data-apply>Aplicar sugerencias</button>
      <button type="submit" class="p">Guardar calificación</button>
      @if(!empty($nextUrl))<button type="submit" name="siguiente" value="1">Guardar y pasar al siguiente</button>@endif
    </div>
  </div>
</form>
<script>
(function () {
  const f = document.getElementById(@json($uid)); if (!f) return;
  const auto = {{ $autoNow }}, n = {{ count($open) }};
  function calc() {
    let sum = 0, done = 0;
    f.querySelectorAll('.gr-chips').forEach((c) => { const r = c.querySelector('input:checked'); if (r) { sum += parseFloat(r.value); done++; } });
    f.querySelector('[data-done]').textContent = done;
    f.querySelector('[data-total]').textContent = done === n ? (Math.round((auto + sum) * 100) / 100) : (Math.round((auto + sum) * 100) / 100) + '*';
  }
  f.addEventListener('change', calc);
  f.querySelector('[data-apply]').addEventListener('click', () => { f.querySelectorAll('.gr-chips').forEach((c) => { const s = c.querySelector('.sug input'); if (s) s.checked = true; }); calc(); });
  calc();
})();
</script>
