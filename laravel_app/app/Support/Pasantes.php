<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Pasantes certificados por Romani Compliance. Para verificar en /pasantescertificados/{código}.
 * El DNI se guarda enmascarado a propósito: el documento completo vive solo en el certificado impreso.
 */
class Pasantes
{
    public const AREA = 'Compliance legal y regulatorio';

    /** @var array<string, array{name: string, dni: string, from: string, to: string}> */
    private const LIST = [
        '5094bb5e07' => ['name' => 'Piero Martín Reyes Pozo', 'dni' => '73****98', 'from' => '2026-09-15', 'to' => '2026-10-15'],
        '10ae4cba95' => ['name' => 'Marita Anjaly Vegas Tarazona', 'dni' => '72****07', 'from' => '2026-09-15', 'to' => '2026-10-15'],
        '01f9bd03e5' => ['name' => 'Arianna Yamile Rodríguez Fiestas', 'dni' => '72****12', 'from' => '2026-09-25', 'to' => '2026-10-25'],
        'fa51690f83' => ['name' => 'Gonzalo Sabino Virhuez Olivos', 'dni' => '76****88', 'from' => '2026-09-15', 'to' => '2026-10-15'],
    ];

    public static function find(string $code): ?array
    {
        $code = strtolower(trim($code));
        $row = self::LIST[$code] ?? null;
        if (! $row) {
            return null;
        }
        $tz = 'America/Lima';
        $from = Carbon::parse($row['from'], $tz)->startOfDay();
        $to = Carbon::parse($row['to'], $tz)->endOfDay();
        $now = now($tz);
        $total = (int) $from->copy()->startOfDay()->diffInDays($to->copy()->startOfDay()) + 1;
        if ($now->lt($from)) {
            $state = 'pendiente';
            $elapsed = 0;
        } elseif ($now->lte($to)) {
            $state = 'en_curso';
            $elapsed = (int) $from->copy()->startOfDay()->diffInDays($now->copy()->startOfDay()) + 1;
        } else {
            $state = 'concluida';
            $elapsed = $total;
        }

        return $row + [
            'code' => $code, 'from_c' => $from, 'to_c' => $to, 'total' => $total, 'elapsed' => min($elapsed, $total), 'state' => $state,
            'since_end' => $state === 'concluida' ? (int) $to->copy()->startOfDay()->diffInDays($now->copy()->startOfDay()) : null,
            'area' => self::AREA,
        ];
    }
}
