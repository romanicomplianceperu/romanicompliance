<!doctype html>
<html lang="es"><head><meta charset="utf-8"><title>Notas</title>
<style>
body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #0B1730; }
h1 { font-size: 16px; margin: 0 0 2px; }
.sub { color: #55647C; margin-bottom: 12px; }
table { width: 100%; border-collapse: collapse; }
th { background: #1F4FD8; color: #fff; text-align: left; padding: 6px 7px; font-size: 9px; }
td { padding: 6px 7px; border-bottom: 1px solid #DCE4F2; vertical-align: top; }
tr:nth-child(even) td { background: #F6F8FD; }
.n { text-align: center; width: 28px; } .g { text-align: center; width: 38px; font-weight: bold; }
.small { color: #55647C; font-size: 8.5px; }
.sum { margin-top: 12px; font-size: 10px; }
</style></head><body>
<h1>Registro de notas · Entregas</h1>
<div class="sub">{{ $title }} · Generado el {{ $now->format('d/m/Y H:i') }}</div>
<table>
  <thead><tr><th class="n">N.º</th><th>Apellidos y nombres</th><th>Curso</th><th>Archivo / fecha</th><th class="g">Nota</th><th>Retroalimentación</th></tr></thead>
  <tbody>
  @forelse($rows as $i => $d)
    <tr>
      <td class="n">{{ $i + 1 }}</td>
      <td><strong>{{ $d->displayName() }}</strong></td>
      <td>{{ $d->course->name ?? '' }}</td>
      <td>{{ $d->file_name }}<div class="small">{{ $d->created_at->format('d/m/Y H:i') }}</div></td>
      <td class="g">{{ $d->gradeLabel() !== '' ? $d->gradeLabel() : '—' }}</td>
      <td>{{ $d->feedback }}</td>
    </tr>
  @empty
    <tr><td colspan="6">No hay entregas.</td></tr>
  @endforelse
  </tbody>
</table>
<div class="sum">Entregas: {{ $rows->count() }} · Calificadas: {{ $gradedCount }}@if($avg !== null) · Promedio: {{ number_format($avg, 2) }} (sobre {{ \App\Models\AcademicDelivery::MAX_GRADE }})@endif</div>
</body></html>
