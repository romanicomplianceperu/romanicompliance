<?php

namespace App\Http\Controllers;

use App\Support\ServiceCatalog;
use Illuminate\Http\Response;

/**
 * Propuesta comercial privada para Vivo (romanicompliance.com/propuestavivo).
 * No se indexa: meta robots, cabecera X-Robots-Tag y fuera del sitemap y del menú.
 */
class PropuestaVivoController extends Controller
{
    private const NOINDEX = 'noindex, nofollow, noarchive';

    public function show(): Response
    {
        $wa = ServiceCatalog::whatsapp('Hola, vi la propuesta de capacitación en compliance para Vivo y quisiera agendar una consulta.');

        return response(view('propuestavivo', ['wa' => $wa]))
            ->header('X-Robots-Tag', self::NOINDEX)
            ->header('Cache-Control', 'private, no-store');
    }

    public function pdf()
    {
        $file = resource_path('propuestavivo/cotizacion-vivo.pdf');
        abort_unless(is_file($file), 404);

        return response()->download($file, 'Cotizacion-ROMANI-Compliance-Vivo.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Robots-Tag' => self::NOINDEX,
        ]);
    }
}
