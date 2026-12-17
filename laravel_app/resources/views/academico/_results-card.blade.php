{{-- Tarjeta para que el alumno consulte sus resultados con el correo con el que rindió el examen. --}}
<style>
.rc { margin: 0 0 2rem; padding: clamp(22px, 3.6vw, 32px); border-radius: 24px; background: #fff; border: 2px solid #DCE5F8; font-family: 'Manrope', system-ui, -apple-system, 'Segoe UI', sans-serif; }
.rc h3 { margin: 0 0 6px; font-size: 1.35rem; font-weight: 800; letter-spacing: -.02em; color: #0B1730; }
.rc p { margin: 0 0 14px; color: #55627F; line-height: 1.55; max-width: 620px; }
.rc form { display: flex; gap: 10px; flex-wrap: wrap; max-width: 620px; }
.rc input[type=text] { flex: 1; min-width: 220px; padding: 14px 15px; border: 2px solid #DCE5F8; border-radius: 14px; font: inherit; font-size: 1rem; }
.rc input[type=text]:focus { outline: none; border-color: #1F4FD8; }
.rc button { padding: 14px 24px; border: 0; border-radius: 14px; background: #0B1730; color: #fff; font: inherit; font-weight: 800; cursor: pointer; }
.rc-err { margin-bottom: 10px; padding: 11px 14px; border-radius: 12px; background: #FFF3F3; color: #B3303A; font-weight: 700; font-size: .92rem; max-width: 620px; }
</style>
<section class="rc" id="resultados">
  <h3>Verificar mis resultados</h3>
  <p>Si ya rindió el examen, escriba el correo con el que lo rindió para ver sus incidentes, sus respuestas y su nota cuando esté calificada.</p>
  @if($errors->has('results_ref'))<div class="rc-err" role="alert">{{ $errors->first('results_ref') }}</div>@endif
  <form method="POST" action="{{ route('academico.results.lookup', [$university->slug, $course->slug]) }}">
    @csrf
    <input type="text" name="results_ref" value="{{ old('results_ref') }}" placeholder="correo@unp.edu.pe" autocomplete="email" required>
    <button type="submit">Ver mis resultados</button>
  </form>
</section>
