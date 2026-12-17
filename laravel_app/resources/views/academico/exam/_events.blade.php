{{-- Incidentes (en rojo, con fecha y hora) y actividad del examen. Requiere $timeline (AcademicExamAttempt::timeline()). --}}
@php($inc = array_values(array_filter($timeline, fn ($e) => $e['incident'])))
@php($act = array_values(array_filter($timeline, fn ($e) => ! $e['incident'])))
<style>
.evx h3 { margin: 24px 0 8px; font-size: 1.05rem; font-weight: 800; }
.evx-inc { border: 2px solid #E3A3A3; border-radius: 16px; background: #FFF5F5; overflow: hidden; }
.evx-inc .row { display: grid; grid-template-columns: 150px 1fr; gap: 6px 14px; padding: 11px 16px; border-bottom: 1px solid #F1CACA; font-size: .88rem; line-height: 1.45; }
.evx-inc .row:last-child { border-bottom: 0; }
.evx-inc time { color: #8A1F1F; font-weight: 800; font-variant-numeric: tabular-nums; }
.evx-inc b { color: #B3262E; }
.evx-inc small { display: block; color: #6B3B3B; }
.evx-none { padding: 14px 16px; border-radius: 14px; background: #EEF8F2; color: #0E6B4A; font-weight: 700; font-size: .9rem; }
.evx-act { max-height: 280px; overflow: auto; border: 1px solid #DCE2F0; border-radius: 14px; font-size: .83rem; }
.evx-act table { width: 100%; border-collapse: collapse; } .evx-act td { padding: 6px 12px; border-bottom: 1px solid #ECEFF6; vertical-align: top; }
.evx-act td:first-child { white-space: nowrap; color: #44506B; font-variant-numeric: tabular-nums; }
@media (max-width: 560px) { .evx-inc .row { grid-template-columns: 1fr; } }
</style>
<div class="evx">
  <h3 style="color:#B3262E">Incidentes ({{ count($inc) }})</h3>
  @if($inc)
    <div class="evx-inc">@foreach($inc as $e)<div class="row"><time>{{ $e['at'] }}</time><div><b>{{ $e['label'] }}</b>@if($e['detail'] !== '' && $e['detail'] !== $e['label'])<small>{{ $e['detail'] }}</small>@endif</div></div>@endforeach</div>
  @else
    <div class="evx-none">Sin incidentes: no se registró ninguna infracción durante el examen.</div>
  @endif
  <h3>Actividad ({{ count($act) }})</h3>
  <div class="evx-act"><table>@forelse($act as $e)<tr><td>{{ $e['at'] }}</td><td><b>{{ $e['label'] }}</b>@if($e['detail'] !== '' && $e['detail'] !== $e['label']) · {{ $e['detail'] }}@endif</td></tr>@empty<tr><td>Sin actividad registrada.</td></tr>@endforelse</table></div>
</div>
