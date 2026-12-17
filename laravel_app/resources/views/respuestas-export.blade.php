<!doctype html>
<html lang="es" @if($mode === 'word') xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" @endif>
<head><meta charset="utf-8"><title>Respuestas · {{ $a->student_name }}</title>
<style>
body { font-family: {{ $mode === 'pdf' ? 'DejaVu Sans' : 'Calibri, Arial' }}, sans-serif; font-size: 10.5pt; color: #111; }
h1 { font-size: 16pt; margin: 0 0 2pt; } h2 { font-size: 12pt; margin: 16pt 0 5pt; border-bottom: 1.5pt solid #1F4FD8; padding-bottom: 2pt; color: #1F4FD8; }
table { width: 100%; border-collapse: collapse; margin: 4pt 0; } td, th { border: .6pt solid #999; padding: 4pt 5pt; vertical-align: top; font-size: 9.5pt; text-align: left; }
th { background: #E8EDF7; } .ok { color: #0E7A55; font-weight: bold; } .no { color: #B3303A; font-weight: bold; }
.meta td { border: none; padding: 1pt 4pt 1pt 0; } .ans { white-space: pre-wrap; border: .6pt solid #bbb; padding: 5pt; margin: 3pt 0 8pt; background: #F7F8FB; }
</style></head><body>
<h1>{{ $a->student_name }}</h1>
<table class="meta"><tr><td><b>Código / correo:</b> {{ $a->student_ref }}</td><td><b>Curso:</b> {{ $course->name }} · {{ $course->university->short_name ?? '' }}</td></tr>
<tr><td><b>Inicio:</b> {{ $start }}</td><td><b>Envío:</b> {{ $end }} · <b>Duración:</b> {{ $duration }}</td></tr>
<tr><td><b>Dispositivo:</b> {{ $a->device()['label'] }}</td><td><b>Incidentes:</b> {{ $inc }} · <b>Estado:</b> {{ $status }}</td></tr></table>

@if(trim($feedback) !== '')<h2>Comentario del docente</h2><div class="ans">{{ $feedback }}</div>@endif

<h2>Resumen autocalificado</h2>
<table><tr><th>Opción múltiple</th><th>Espacios con listas desplegables</th><th>Incorrectas (−{{ str_replace('.', ',', $penalty) }} c/u)</th><th>Puntaje automático</th><th>Nota final (sobre 20)</th></tr>
<tr><td>{{ $mcOk }} de {{ $mcN }} correctas</td><td>{{ $clOk }} de {{ $clN }} correctos</td><td>{{ $wrong }} → −{{ str_replace('.', ',', $wrong * $penalty) }}</td><td>{{ $auto }} de {{ $autoMax }} (ya con el descuento)</td><td>{{ $grade ?? 'pendiente de calificar las abiertas' }}</td></tr></table>

<h2>Parte I · Opción múltiple (respuesta del alumno y respuesta correcta)</h2>
<table><tr><th>N.º</th><th>Pregunta</th><th>Respuesta del alumno</th><th>Respuesta correcta</th><th>Resultado</th></tr>
@foreach($mc as $i => $m)<tr><td>{{ $i + 1 }}</td><td>{{ $m['q'] }}</td><td>{{ $m['given'] ?? '(sin responder)' }}</td><td>{{ $m['correct'] }}</td><td class="{{ $m['ok'] ? 'ok' : 'no' }}">{{ $m['ok'] ? 'Correcta' : 'Incorrecta' }}</td></tr>@endforeach</table>

<h2>Parte II · Listas desplegables</h2>
@foreach($cloze as $i => $q)<p style="margin:6pt 0 2pt"><b>{{ $i + 1 }}.</b> {{ $q['t'] }}</p>
<table><tr><th>Espacio</th><th>Respuesta del alumno</th><th>Respuesta correcta</th><th>Resultado</th></tr>
@foreach($q['parts'] as $k => $p)<tr><td>{{ $k + 1 }}</td><td>{{ $p['given'] ?? '(sin responder)' }}</td><td>{{ $p['correct'] }}</td><td class="{{ $p['ok'] ? 'ok' : 'no' }}">{{ $p['ok'] ? 'Correcto' : 'Incorrecto' }}</td></tr>@endforeach</table>@endforeach

<h2>Parte III · Preguntas abiertas (lo que escribió el alumno)</h2>
@foreach($open as $i => $o)<p style="margin:8pt 0 2pt"><b>{{ $i + 1 }}.</b> {{ $o['q'] }}</p>
<div class="ans">{{ $o['given'] !== '' ? $o['given'] : '(sin responder)' }}</div>
<p style="margin:0"><b>Puntaje:</b> {{ $o['score'] === null ? 'sin calificar' : $o['score'] }}</p>@endforeach

@php($incs = array_values(array_filter($timeline, fn ($e) => $e['incident'])))
<h2 style="color:#B3262E;border-color:#B3262E">Incidentes ({{ count($incs) }})</h2>
@if($incs)<table><tr><th>Fecha y hora (Lima)</th><th>Incidente</th><th>Detalle</th></tr>@foreach($incs as $e)<tr><td class="no">{{ $e['at'] }}</td><td><b>{{ $e['label'] }}</b></td><td>{{ $e['detail'] }}</td></tr>@endforeach</table>
@else<p>Sin incidentes registrados.</p>@endif
</body></html>