@extends('layouts.app')

@section('title', 'Encuesta del taller · Edición '.$program['label'].' · Romani Compliance')

@section('styles')
.sv-hero { background: radial-gradient(120% 100% at 85% 0%, #16283F 0%, #0B1829 55%), var(--ink); padding: 3.4rem 0 3rem; }
.sv-hero .badge { display: inline-flex; font-size: .7rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--gold-light); background: rgba(184,154,86,.1); border: 1px solid rgba(184,154,86,.3); padding: 6px 14px; border-radius: 30px; margin-bottom: 1rem; }
.sv-hero h1 { font-weight: 800; font-size: clamp(1.6rem, 3.4vw, 2.3rem); color: var(--white); letter-spacing: -.02em; margin-bottom: .6rem; }
.sv-hero p { color: rgba(255,255,255,.62); font-size: .92rem; max-width: 560px; line-height: 1.7; }
.sv-wrap { max-width: 760px; margin: -1.6rem auto 4rem; padding: 0 1.2rem; position: relative; z-index: 2; }
.sv-card { background: var(--white); border: 1px solid var(--line); border-radius: 16px; padding: 1.8rem; box-shadow: 0 18px 40px rgba(11,24,41,.08); margin-bottom: 1rem; }
.sv-card h2 { font-family: var(--serif); font-size: 1.1rem; margin-bottom: 1rem; }
.sv-row { display: grid; grid-template-columns: 1fr auto; gap: 12px; align-items: center; padding: 12px 0; border-bottom: 1px solid #eeeae1; }
.sv-row:last-child { border-bottom: 0; }
.sv-row .t { font-size: .9rem; font-weight: 600; color: var(--ink); }
.sv-stars { display: inline-flex; flex-direction: row-reverse; gap: 4px; }
.sv-stars input { position: absolute; opacity: 0; pointer-events: none; }
.sv-stars label { cursor: pointer; width: 36px; height: 36px; border: 1px solid var(--line); border-radius: 10px; display: grid; place-items: center; font-weight: 700; font-size: .9rem; color: var(--slate); transition: all .15s; background: var(--white); }
.sv-stars label:hover, .sv-stars label:hover ~ label { border-color: var(--gold); color: var(--gold); }
.sv-stars input:checked ~ label { background: var(--ink); border-color: var(--ink); color: var(--gold-light); }
.sv-scale { display: flex; justify-content: space-between; font-size: .72rem; color: var(--slate-light); margin: -.4rem 0 .4rem; }
.sv-opts { display: flex; gap: 10px; flex-wrap: wrap; }
.sv-opts label { cursor: pointer; padding: 10px 18px; border: 1px solid var(--line); border-radius: 999px; font-weight: 600; font-size: .86rem; }
.sv-opts input { position: absolute; opacity: 0; }
.sv-opts input:checked + span { color: var(--ink); }
.sv-opts label:has(input:checked) { border-color: var(--gold); background: var(--gold-pale); }
.sv-card textarea { width: 100%; min-height: 88px; padding: 12px 14px; border: 1px solid var(--line); border-radius: 8px; font-family: inherit; font-size: .9rem; box-sizing: border-box; resize: vertical; }
.sv-card textarea:focus { outline: none; border-color: var(--gold); }
.sv-card .l { display: block; font-size: .78rem; font-weight: 600; color: var(--slate); margin: 1rem 0 6px; }
.sv-card .l:first-of-type { margin-top: 0; }
.sv-go { width: 100%; background: linear-gradient(135deg, var(--gold-light), var(--gold)); color: var(--ink); font-weight: 700; font-size: .95rem; padding: 15px; border-radius: 8px; border: 0; cursor: pointer; font-family: inherit; box-shadow: 0 8px 24px rgba(184,154,86,.25); }
.sv-err { background: rgba(179,65,59,.08); color: #B3413B; border-radius: 10px; padding: 12px 16px; font-size: .86rem; margin-bottom: 1rem; }
.sv-ok { text-align: center; padding: 3rem 1.5rem; }
.sv-ok .ic { width: 64px; height: 64px; border-radius: 50%; background: rgba(31,122,77,.1); color: #1F7A4D; display: grid; place-items: center; margin: 0 auto 1.2rem; }
.sv-ok h2 { font-size: 1.5rem; }
.sv-ok p { color: var(--slate); margin: .6rem 0 1.4rem; font-size: .92rem; }
.sv-ok a { display: inline-block; background: var(--ink); color: var(--white); padding: 12px 22px; border-radius: 8px; font-weight: 600; font-size: .88rem; }
@media (max-width: 560px) { .sv-row { grid-template-columns: 1fr; } .sv-stars label { width: 44px; height: 44px; } }
@endsection

@section('content')
<section class="sv-hero">
  <div class="wrap">
    <span class="badge">Edición {{ $program['label'] }} &middot; Encuesta anónima</span>
    <h1>¿Qué le pareció el taller?</h1>
    <p>Su opinión nos ayuda a mejorar los contenidos, la metodología y la aplicabilidad del programa. Es anónima: no se registra su nombre, correo ni dirección.</p>
  </div>
</section>

<div class="sv-wrap">
@if($done)
  <div class="sv-card sv-ok">
    <div class="ic"><svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M5 13l4 4L19 7"/></svg></div>
    <h2>¡Gracias por su opinión!</h2>
    <p>Su respuesta anónima quedó registrada.</p>
    <a href="{{ route('courses.show', $course) }}">Volver al curso</a>
  </div>
@else
  @if($errors->any())<div class="sv-err">{{ $errors->first() }}</div>@endif
  <form method="POST" action="{{ route('encuesta.store', $program['edition']) }}">
    @csrf
    <div class="sv-card">
      <h2>Valore del 1 al 5</h2>
      <div class="sv-scale"><span>1 = muy bajo</span><span>5 = excelente</span></div>
      @foreach($ratings as $key => $label)
        <div class="sv-row">
          <div class="t">{{ $label }}</div>
          <div class="sv-stars" role="radiogroup" aria-label="{{ $label }}">
            @for($i = 5; $i >= 1; $i--)
              <input type="radio" name="ratings[{{ $key }}]" id="r-{{ $key }}-{{ $i }}" value="{{ $i }}" {{ (int) old('ratings.'.$key) === $i ? 'checked' : '' }}><label for="r-{{ $key }}-{{ $i }}">{{ $i }}</label>
            @endfor
          </div>
        </div>
      @endforeach
    </div>

    <div class="sv-card">
      <h2>Sobre usted</h2>
      <span class="l">Su cargo (opcional)</span>
      <div class="sv-opts">
        @foreach(['Juez', 'Fiscal', 'Otro'] as $r)<label><input type="radio" name="role" value="{{ $r }}" {{ old('role') === $r ? 'checked' : '' }}><span>{{ $r }}</span></label>@endforeach
      </div>
      <span class="l">¿Recomendaría este taller a sus colegas?</span>
      <div class="sv-opts">
        <label><input type="radio" name="recommend" value="1" {{ old('recommend') === '1' ? 'checked' : '' }}><span>Sí</span></label>
        <label><input type="radio" name="recommend" value="0" {{ old('recommend') === '0' ? 'checked' : '' }}><span>No</span></label>
      </div>
    </div>

    <div class="sv-card">
      <h2>Sus comentarios</h2>
      <label class="l" for="mu">¿Qué fue lo más útil para su trabajo?</label>
      <textarea id="mu" name="most_useful" maxlength="1500">{{ old('most_useful') }}</textarea>
      <label class="l" for="ti">¿Qué mejoraría?</label>
      <textarea id="ti" name="to_improve" maxlength="1500">{{ old('to_improve') }}</textarea>
      <label class="l" for="ft">¿Qué temas le gustaría ver en próximas capacitaciones?</label>
      <textarea id="ft" name="future_topics" maxlength="1000">{{ old('future_topics') }}</textarea>
    </div>

    <button type="submit" class="sv-go">Enviar encuesta</button>
  </form>
@endif
</div>
@endsection
