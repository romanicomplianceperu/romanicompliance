@extends('layouts.site')

@section('title', 'Certificados de pasantía · Romani Compliance')
@section('robots', 'noindex, nofollow')

@section('styles')
.ps { padding: clamp(40px, 7vw, 96px) 0; }
.ps-card { max-width: 520px; margin: 0 auto; padding: clamp(24px, 4vw, 38px); border-radius: 22px; background: #fff; border: 1px solid var(--line); box-shadow: 0 24px 50px -34px rgba(11,23,48,.5); }
.ps-card h1 { font-size: 1.6rem; font-weight: 800; letter-spacing: -.02em; margin: 0 0 8px; }
.ps-card p { color: var(--muted); line-height: 1.6; margin: 0 0 18px; }
.ps-card form { display: flex; gap: 10px; flex-wrap: wrap; }
.ps-card input { flex: 1; min-width: 200px; padding: 14px 15px; border: 2px solid #DCE5F8; border-radius: 14px; font: inherit; font-size: 1rem; }
.ps-card input:focus { outline: none; border-color: var(--blue, #1F4FD8); }
.ps-card button { padding: 14px 24px; border: 0; border-radius: 14px; background: #0B1730; color: #fff; font: inherit; font-weight: 800; cursor: pointer; }
.ps-err { margin-bottom: 12px; padding: 11px 14px; border-radius: 12px; background: #FFF3F3; color: #B3303A; font-weight: 700; font-size: .92rem; }
@endsection

@section('content')
<section class="ps"><div class="wrap">
  <div class="ps-card">
    <h1>Certificados de pasantía</h1>
    <p>Escanee el código QR del certificado, o escriba aquí el código de verificación que figura al pie del documento.</p>
    @if($error)<div class="ps-err" role="alert">No encontramos un certificado con ese código. Revise que esté escrito tal como aparece en el documento.</div>@endif
    <form method="POST" action="{{ route('pasantes.lookup') }}">
      @csrf
      <input type="text" name="codigo" placeholder="Código de verificación" autocomplete="off" required>
      <button type="submit">Verificar</button>
    </form>
  </div>
</div></section>
@endsection
