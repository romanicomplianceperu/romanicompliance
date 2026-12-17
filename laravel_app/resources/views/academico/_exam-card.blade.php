{{-- Tarjeta grande del examen final (reemplaza a la casilla de entregas en Derecho Informático y Mercantil II). --}}
@php($exBank = \App\Support\AcademicExams::bank($course->slug))
@php($exW = \App\Support\AcademicExams::window($course->slug))
@php($exN = count($exBank['mc']) + count($exBank['tf']) + count($exBank['cloze']) + count($exBank['open']))
<style>
.xc { position: relative; margin: 0 0 2rem; padding: clamp(24px, 4.5vw, 40px); border-radius: 28px; color: #fff; overflow: hidden; background: linear-gradient(150deg, #2a5ce8 0%, #1F4FD8 45%, #0f2f8f 100%); box-shadow: 0 30px 60px -30px rgba(31,79,216,.85); font-family: 'Manrope', system-ui, -apple-system, 'Segoe UI', sans-serif; }
.xc::after { content: ''; position: absolute; right: -90px; top: -90px; width: 300px; height: 300px; border-radius: 50%; background: rgba(255,255,255,.08); pointer-events: none; }
.xc * { box-sizing: border-box; }
.xc-tag { display: inline-flex; padding: 7px 14px; border-radius: 999px; background: rgba(255,255,255,.16); font-weight: 800; font-size: .84rem; letter-spacing: .02em; }
.xc h3 { margin: 14px 0 8px; font-family: inherit; font-size: clamp(1.6rem, 4.6vw, 2.5rem); font-weight: 800; line-height: 1.1; letter-spacing: -.03em; color: #fff; }
.xc p { margin: 0; max-width: 620px; color: rgba(255,255,255,.88); font-size: 1.02rem; line-height: 1.6; }
.xc-facts { display: flex; flex-wrap: wrap; gap: 10px; margin: 20px 0 24px; }
.xc-facts span { padding: 10px 16px; border-radius: 14px; background: rgba(255,255,255,.14); font-weight: 800; font-size: 1rem; }
.xc-go { display: inline-flex; align-items: center; justify-content: center; gap: 10px; width: 100%; max-width: 460px; padding: 18px 26px; border-radius: 16px; background: #fff; color: #1F4FD8; font-weight: 800; font-size: 1.15rem; text-decoration: none; box-shadow: 0 14px 30px -14px rgba(0,0,0,.5); }
.xc-note { margin-top: 14px; font-size: .88rem; color: rgba(255,255,255,.8); font-weight: 600; }
</style>
<section class="xc" id="examen-final">
  <span class="xc-tag">Evaluación final · {{ $university->short_name }}</span>
  <h3>Examen final de {{ $course->name }}</h3>
  <p>Examen supervisado y cronometrado. Antes de comenzar leerá las reglas una por una y deberá aceptarlas. Se rinde una sola vez.</p>
  <div class="xc-facts">
    <span>{{ $exN }} preguntas</span>
    <span>{{ \App\Support\AcademicExams::MINUTES }} minutos</span>
    <span>{{ $exW['start']->format('H:i') }} a {{ $exW['end']->format('H:i') }} (Lima)</span>
    <span>{{ $exW['open'] ? 'Abierto ahora' : 'Bloqueado fuera de horario' }}</span>
  </div>
  <a class="xc-go" href="{{ route('academico.exam.landing', [$university->slug, $course->slug]) }}">Rendir el examen final &rarr;</a>
  <a class="xc-go" style="margin-top:10px;background:transparent;color:#fff;border:2px solid rgba(255,255,255,.7);box-shadow:none" href="#resultados">Verificar mis resultados</a>
  <div class="xc-note">Necesita su nombre completo y su correo o código de estudiante.</div>
</section>
