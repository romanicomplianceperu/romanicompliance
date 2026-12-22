<?php

namespace App\Http\Controllers;

use App\Support\Pasantes;
use Illuminate\Http\Request;

/** Verificación pública de los certificados de pasantía (QR del certificado). */
class PasantesCertificadosController extends Controller
{
    public function index(Request $request)
    {
        return view('pasantes.index', ['error' => $request->boolean('e')]);
    }

    public function lookup(Request $request)
    {
        $code = strtolower(preg_replace('/[^a-z0-9]/i', '', (string) $request->input('codigo')));

        return Pasantes::find($code) ? redirect()->route('pasantes.show', $code) : redirect()->route('pasantes.index', ['e' => 1]);
    }

    public function show(string $code)
    {
        $p = Pasantes::find($code);
        abort_unless($p, 404);

        return response()->view('pasantes.show', ['p' => $p])->header('Cache-Control', 'no-store')->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
