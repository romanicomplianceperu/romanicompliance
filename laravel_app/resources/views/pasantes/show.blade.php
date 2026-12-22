@extends('layouts.site')

@section('title', 'Certificado de pasantía · '.$p['name'])
@section('robots', 'noindex, nofollow')

@section('styles')
.ps { padding: clamp(36px, 6vw, 80px) 0; }
.ps-card { max-width: 640px; margin: 0 auto; padding: clamp(24px, 4vw, 40px); border-radius: 22px; background: #fff; border: 1px solid var(--line); box-shadow: 0 24px 50px -34px rgba(11,23,48,.5); }
.ps-ok { display: inline-flex; align-items: center; gap: 8px; padding: 7px 14px; border-radius: 999px; background: #EAF7F0; color: #0E6B4A; font-weight: 800; font-size: .85rem; }
.ps-card h1 { font-size: clamp(1.5rem, 4vw, 2rem); font-weight: 800; letter-spacing: -.02em; line-height: 1.15; margin: 14px 0 4px; }
.ps-sub { color: var(--muted); font-weight: 600; }
.ps-big { margin: 24px 0 8px; display: flex; align-items: baseline; gap: 10px; flex-wrap: wrap; }
.ps-big b { font-size: clamp(2.4rem, 8vw, 3.4rem); font-weight: 800; letter-spacing: -.04em; line-height: 1; }
.ps-big span { color: var(--muted); font-weight: 700; }
.ps-bar { height: 12px; border-radius: 999px; background: #E8EDF7; overflow: hidden; }
.ps-bar i { display: block; height: 100%; border-radius: 999px; background: linear-gradient(90deg, #1F4FD8, #4C7CF0); }
.ps-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 10px; margin-top: 22px; }
.ps-grid div { padding: 13px 15px; border-radius: 14px; background: var(--soft); }
.ps-grid b { display: block; font-size: 1rem; font-weight: 800; } .ps-grid span { font-size: .78rem; color: var(--muted); font-weight: 700; }
.ps-note { margin-top: 20px; font-size: .84rem; color: var(--muted); line-height: 1.55; }
@endsection

@section('content')
@php($fmt = fn ($d) => $d->locale('es')->translatedFormat('j \d\e F \d\e Y'))
<section class="ps"><div class="wrap">
  <div class="ps-card">
    <span class="ps-ok">✓ Certificado válido · Romani Compliance E.I.R.L.</span>
    <h1>{{ $p['name'] }}</h1>
    <div class="ps-sub">DNI {{ $p['dni'] }} · {{ $p['area'] }}</div>

    <div class="ps-big">
      <b>{{ $p['elapsed'] }}</b><span>de {{ $p['total'] }} días de pasantía @if($p['state'] === 'concluida')· completada @elseif($p['state'] === 'en_curso')· en curso @else· aún no inicia @endif</span>
    </div>
    <div class="ps-bar" aria-hidden="true"><i style="width: {{ round($p['elapsed'] / $p['total'] * 100) }}%"></i></div>

    <div class="ps-grid">
      <div><b>{{ $fmt($p['from_c']) }}</b><span>Inicio de la pasantía</span></div>
      <div><b>{{ $fmt($p['to_c']) }}</b><span>Fin de la pasantía</span></div>
      <div><b>{{ ['pendiente' => 'Aún no inicia', 'en_curso' => 'En curso', 'concluida' => 'Concluida'][$p['state']] }}</b><span>Estado{{ $p['since_end'] !== null && $p['since_end'] > 0 ? ' · hace '.$p['since_end'].' día(s)' : '' }}</span></div>
    </div>
    <p class="ps-note">El tiempo transcurrido se calcula con la fecha de hoy, en hora de Lima, y cuenta ambas fechas del periodo como incluidas. Documento emitido por Romani Compliance E.I.R.L., RUC 20424662572.</p>
  </div>
</div></section>
@endsection
