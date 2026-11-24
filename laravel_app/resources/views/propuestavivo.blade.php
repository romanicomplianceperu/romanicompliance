@extends('layouts.site')

@section('title', 'Propuesta de servicios para Vivo | ROMANI Compliance')
@section('description', 'Capacitación corporativa en compliance con plataforma de aprendizaje virtual y certificado con código QR, preparada para Vivo.')
@section('robots', 'noindex, nofollow, noarchive')
@section('no_wa', '1')

@php
  $pdf = route('propuestavivo.pdf');
  $ico = fn ($n) => view('site.partials.icon', ['name' => $n])->render();

  $incluye = [
    ['t' => 'Capacitación', 'p' => 'Sesión presencial o virtual, con grabación opcional de la clase. Metodología práctica con análisis de casos.'],
    ['t' => 'Plataforma de aprendizaje virtual', 'p' => 'Cada participante accede a recursos, PDF, contenidos y normas descargables, con acceso indefinido una vez registrado en la web.'],
    ['t' => 'Evaluación y certificado', 'p' => 'Evaluación final y certificado con código QR de validación para cada participante.'],
    ['t' => 'Informe de capacitación', 'p' => 'Informe final con el avance y los resultados de los participantes para Recursos Humanos.'],
  ];

  $temas = [
    ['icon' => 'scale', 't' => 'Prevención del delito y anticorrupción', 'o' => 'Reconocer los riesgos de corrupción en el trabajo diario y saber cómo actuar y a quién reportar.',
     'l' => ['Riesgos en pagos y contrataciones', 'Relaciones con funcionarios y terceros', 'Regalos y conflictos de interés', 'Canales de denuncia y gestión de incidentes']],
    ['icon' => 'search', 't' => 'Prevención del lavado de activos y financiamiento del terrorismo (LA/FT)', 'o' => 'Saber cómo evitar que la empresa sea usada para lavar activos o financiar el terrorismo.',
     'l' => ['Debida diligencia de clientes y terceros', 'Identificación del beneficiario final', 'Señales de alerta y monitoreo', 'Procedimientos de escalamiento interno']],
  ];

  $marco = [
    ['icon' => 'gavel', 't' => 'Anticorrupción', 'l' => ['Ley N.° 30424 y su reglamento', 'Decreto Legislativo N.° 1385', 'Código Penal', 'ISO 37001:2021']],
    ['icon' => 'shield', 't' => 'Lavado de activos y financiamiento del terrorismo', 'l' => ['Decreto Legislativo N.° 1106', 'Decreto Legislativo N.° 1372, sobre beneficiario final', 'Recomendaciones del GAFI']],
  ];

  $precios = [
    'virtual-120' => ['mod' => 'Virtual', 'min' => 120, 'usd' => '700'],
    'virtual-240' => ['mod' => 'Virtual', 'min' => 240, 'usd' => '800'],
    'presencial-120' => ['mod' => 'Presencial', 'min' => 120, 'usd' => '900'],
    'presencial-240' => ['mod' => 'Presencial', 'min' => 240, 'usd' => '1,000'],
  ];

  $condiciones = [
    ['Vigencia de la propuesta', 'quince (15) días calendario.'],
    ['Forma de pago', '50% al confirmar la fecha de la capacitación y 50% contra entrega del informe de capacitación.'],
    ['Moneda e impuestos', 'honorario en USD con impuestos incluidos (IR asumido por ROMANI Compliance). De facturarse en soles, se aplica el tipo de cambio venta SBS de la fecha de facturación.'],
    ['Confidencialidad', 'la información recibida de Vivo se tratará de forma reservada, conforme a la normativa aplicable.'],
    ['Alcance de la capacitación', 'la capacitación y los certificados no suponen certificación ni auditoría del sistema de prevención de Vivo.'],
  ];

  $exclusiones = [
    ['Diseño e implementación', 'elaboración de manuales, políticas, matrices de riesgo, procedimientos u otros documentos del sistema de prevención de Vivo.'],
    ['Auditoría y certificaciones', 'auditorías internas o externas y certificaciones del sistema de prevención.'],
    ['Representación', 'atención o representación ante la SBS, la UIF-Perú, la Fiscalía u otras autoridades.'],
    ['Servicios posteriores', 'sesiones adicionales y actualización por cambios normativos.'],
    ['Otras materias', 'asesoría fuera de prevención del delito, anticorrupción y LA/FT, incluidos asuntos tributarios, laborales o de protección de datos.'],
  ];
@endphp

@section('styles')
.pv-anchor { scroll-margin-top: 84px; }
.hl { color: var(--blue); }
.sec-dark .hl, .pv-hero .hl { color: var(--blue-l); }
.pv-h2 { font-size: clamp(1.9rem, 3.8vw, 3rem); font-weight: 800; line-height: 1.08; letter-spacing: -0.035em; }
.pv-sub { margin-top: 16px; color: var(--muted); max-width: 620px; font-size: clamp(1.02rem, 1.4vw, 1.15rem); }
.sec-dark .pv-sub { color: rgba(255,255,255,.7); }
.pv-head { margin-bottom: clamp(30px, 4vw, 52px); }

/* Cabecera propia: usa los estilos .nav del sitio */
.pv-links { display: flex; align-items: center; gap: 2px; margin-left: auto; }
.pv-links a { position: relative; padding: 10px 12px; border-radius: 999px; font-size: .93rem; font-weight: 600; color: rgba(255,255,255,.72); white-space: nowrap; transition: color .2s; }
.pv-links a::after { content: ''; position: absolute; left: 12px; right: 12px; bottom: 5px; height: 2px; border-radius: 2px; background: var(--blue-l); transform: scaleX(0); transform-origin: left; transition: transform .35s var(--ease); }
.pv-links a:hover, .pv-links a.on { color: #fff; }
.pv-links a:hover::after, .pv-links a.on::after { transform: scaleX(1); }
.pv-cta { display: flex; align-items: center; margin-left: 10px; }
.nav .b-primary { background: var(--blue); color: #fff; }
.nav .b-primary:hover { background: var(--blue-d); }
@media (max-width: 1199px) { .pv-links, .pv-cta { display: none; } }
.m-menu .b-primary { background: var(--blue); color: #fff; }

/* Hero */
.pv-hero { background: var(--ink); color: #fff; padding: clamp(56px, 8vw, 104px) 0 clamp(48px, 6vw, 80px); position: relative; overflow: hidden; }
.pv-hero::before { content: ''; position: absolute; width: 720px; height: 720px; right: -240px; top: -300px; border-radius: 50%; background: radial-gradient(closest-side, rgba(31,79,216,.38), transparent); pointer-events: none; }
.pv-hero .wrap { position: relative; }
.pv-for { color: rgba(255,255,255,.62); font-size: .98rem; margin-bottom: 22px; }
.pv-hero h1 { font-size: clamp(2.4rem, 5.4vw, 4.6rem); font-weight: 800; line-height: 1.02; letter-spacing: -0.045em; max-width: 880px; }
.pv-hero .lead { color: rgba(255,255,255,.72); margin-top: 22px; max-width: 640px; }
.pv-acts { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 34px; }
.pv-topics { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: clamp(40px, 6vw, 72px); }
.pv-topic { display: flex; align-items: center; gap: 18px; padding: 22px 24px; border-radius: var(--r); background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.14); transition: border-color .3s, background .3s; }
.pv-topic:hover { border-color: rgba(127,163,255,.55); background: rgba(255,255,255,.09); }
.pv-topic .icon-tile { background: rgba(127,163,255,.16); color: var(--blue-l); flex-shrink: 0; }
.pv-topic strong { font-size: 1.1rem; font-weight: 700; line-height: 1.3; letter-spacing: -0.01em; }
@media (max-width: 720px) { .pv-topics { grid-template-columns: 1fr; } .pv-acts .b { width: 100%; } }

/* Lo que incluye */
.pv-split { display: grid; grid-template-columns: .85fr 1.15fr; gap: clamp(32px, 6vw, 88px); align-items: start; }
.pv-split .pv-stick { position: sticky; top: 120px; }
@media (max-width: 900px) { .pv-split { grid-template-columns: 1fr; gap: 32px; } .pv-split .pv-stick { position: static; } }
.pv-tl .tl-dot .ic { position: absolute; width: 20px; height: 20px; }
.pv-tl .tl-dot::after { display: none; }
.pv-tl .tl-step h3 { margin-top: 10px; }
@media (max-width: 720px) { .pv-tl .tl-dot .ic { width: 15px; height: 15px; } }
.pv-note { margin-top: 28px; padding: 16px 20px; border-radius: var(--r-s); background: var(--blue-50); color: var(--ink); font-weight: 600; font-size: .96rem; }

/* Slider */
.sl { --gap: 18px; --per: 2; position: relative; }
.sl-track { display: flex; gap: var(--gap); overflow-x: auto; scroll-snap-type: x mandatory; scrollbar-width: none; scroll-behavior: smooth; overscroll-behavior-x: contain; padding: 4px 2px 8px; margin: 0 -2px; }
.sl-track::-webkit-scrollbar { display: none; }
.sl-track:focus-visible { outline: 2px solid var(--blue); outline-offset: 4px; border-radius: 12px; }
.sec-dark .sl-track:focus-visible { outline-color: var(--blue-l); }
.sl-slide { flex: 0 0 calc((100% - (var(--per) - 1) * var(--gap)) / var(--per)); scroll-snap-align: start; min-width: 0; }
.sl[data-per="3"] { --per: 3; }
.sl-ctl { display: flex; align-items: center; justify-content: space-between; gap: 16px; margin-top: 22px; }
.sl-ctl[hidden] { display: none !important; }
.sl-btns { display: flex; gap: 10px; }
.sl-btn { width: 46px; height: 46px; border-radius: 50%; border: 1.5px solid var(--line); background: #fff; color: var(--ink); display: grid; place-items: center; cursor: pointer; font-size: 20px; transition: border-color .2s, background .2s, opacity .2s; }
.sl-btn:hover:not(:disabled) { border-color: var(--blue); background: var(--blue-50); }
.sl-btn:disabled { opacity: .35; cursor: default; }
.sl-btn:focus-visible { outline: 2px solid var(--blue); outline-offset: 3px; }
.sec-dark .sl-btn { background: transparent; border-color: rgba(255,255,255,.25); color: #fff; }
.sec-dark .sl-btn:hover:not(:disabled) { border-color: var(--blue-l); background: rgba(127,163,255,.14); }
.sec-dark .sl-btn:focus-visible { outline-color: var(--blue-l); }
.sl-dots { display: flex; gap: 6px; flex-wrap: wrap; }
.sl-dots button { width: 8px; height: 8px; padding: 0; border: 0; border-radius: 4px; background: var(--line); cursor: pointer; transition: width .3s var(--ease), background .3s; position: relative; }
.sl-dots button::before { content: ''; position: absolute; inset: -10px -4px; }
.sl-dots button[aria-current="true"] { width: 24px; background: var(--blue); }
.sec-dark .sl-dots button { background: rgba(255,255,255,.22); }
.sec-dark .sl-dots button[aria-current="true"] { background: var(--blue-l); }
@media (max-width: 900px) { .sl[data-per="3"] { --per: 2; } }
@media (max-width: 720px) { .sl, .sl[data-per="3"] { --per: 1; --gap: 12px; } .sl-slide { flex-basis: 86%; } .sl-btns { display: none; } .sl-ctl { justify-content: center; } }

/* Tarjetas de tema y marco legal */
.pv-card { height: 100%; background: #fff; border: 1px solid var(--line); border-radius: var(--r); padding: clamp(24px, 3vw, 34px); display: flex; flex-direction: column; gap: 18px; }
.sec-soft .pv-card { background: #fff; }
.pv-card-top { display: flex; align-items: center; gap: 16px; }
.pv-card h3 { font-size: clamp(1.15rem, 1.8vw, 1.35rem); font-weight: 800; line-height: 1.25; letter-spacing: -0.02em; }
.pv-card .obj { color: var(--muted); }
.pv-card hr { border: 0; border-top: 1px solid var(--line); }
.pv-list { list-style: none; display: grid; gap: 11px; }
.pv-list li { display: flex; gap: 12px; align-items: flex-start; }
.pv-list .ic { color: var(--blue); width: 19px; height: 19px; margin-top: 3px; }

/* Plataforma */
.pv-step { height: 100%; border-radius: var(--r); padding: 22px; background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.14); display: flex; flex-direction: column; gap: 16px; }
.pv-step .n { display: flex; align-items: center; gap: 12px; }
.pv-step .n .icon-tile { width: 44px; height: 44px; font-size: 21px; background: rgba(127,163,255,.16); color: var(--blue-l); }
.pv-step .n b { font-size: .95rem; color: rgba(255,255,255,.55); font-variant-numeric: tabular-nums; font-weight: 700; }
.pv-step h3 { font-size: 1.25rem; font-weight: 800; letter-spacing: -0.02em; }
.pv-step p { color: rgba(255,255,255,.7); font-size: .97rem; }
.mk { background: #fff; color: var(--ink); border-radius: 14px; padding: 14px; display: grid; gap: 8px; font-size: .82rem; font-weight: 600; min-height: 176px; align-content: center; }
.mk-row { display: flex; align-items: center; gap: 10px; border: 1px solid var(--line); border-radius: 10px; padding: 8px 10px; background: #fff; }
.mk-tag { font-size: .68rem; font-weight: 800; padding: 3px 6px; border-radius: 6px; flex-shrink: 0; }
.mk-tag.pdf { background: #FBE4E1; color: #B3342A; } .mk-tag.vf { background: #E1F3EB; color: var(--ok); } .mk-tag.play { background: var(--blue-100); color: var(--blue); }
.mk-seg { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
.mk-seg span { border: 1.5px solid var(--line); border-radius: 10px; padding: 8px; text-align: center; }
.mk-seg span.on { border-color: var(--blue); background: var(--blue-50); }
.mk-in { border: 1px solid var(--line); border-radius: 8px; padding: 8px 10px; color: var(--muted-2); font-weight: 500; }
.mk-btn { background: var(--blue); color: #fff; text-align: center; border-radius: 999px; padding: 8px; font-weight: 700; }
.mk-bar { height: 8px; border-radius: 8px; background: var(--soft); overflow: hidden; } .mk-bar i { display: block; height: 100%; width: 58%; background: var(--blue); border-radius: 8px; }
.mk-ok { display: flex; align-items: center; gap: 8px; } .mk-ok i { width: 16px; height: 16px; border-radius: 50%; background: var(--ok); flex-shrink: 0; } .mk-ok i.off { background: #fff; border: 1.5px solid var(--muted-2); }
.mk-vid { aspect-ratio: 16 / 9; border-radius: 10px; background: var(--ink); display: grid; place-items: center; color: #fff; }
.mk-vid .ic { width: 34px; height: 34px; color: var(--blue-l); }
.mk-qr { display: flex; align-items: center; gap: 12px; }
.mk-qr svg { width: 64px; height: 64px; flex-shrink: 0; }
.pv-pts { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 34px; }
.pv-pt { display: flex; gap: 16px; align-items: flex-start; padding: 22px 24px; border-radius: var(--r); background: rgba(127,163,255,.12); border: 1px solid rgba(127,163,255,.28); }
.pv-pt .icon-tile { width: 44px; height: 44px; font-size: 21px; background: rgba(127,163,255,.2); color: var(--blue-l); flex-shrink: 0; }
.pv-pt h3 { font-size: 1.12rem; font-weight: 800; margin-bottom: 4px; }
.pv-pt p { color: rgba(255,255,255,.72); font-size: .96rem; }
@media (max-width: 720px) { .pv-pts { grid-template-columns: 1fr; } }

/* Certificado */
.pv-cert { display: grid; grid-template-columns: 1.25fr 1fr; gap: 20px; align-items: stretch; }
@media (max-width: 900px) { .pv-cert { grid-template-columns: 1fr; } }
.pv-cert .card { padding: clamp(20px, 2.6vw, 30px); display: flex; flex-direction: column; gap: 18px; }
.pv-cert .shot { border-radius: 12px; overflow: hidden; border: 1px solid var(--line); background: var(--ink); }
.pv-cert .shot img { width: 100%; height: auto; display: block; }
.pv-cert h3 { font-size: 1.3rem; font-weight: 800; letter-spacing: -0.02em; }
.pv-cert p { color: var(--muted); }
.pv-url { display: flex; align-items: center; gap: 10px; border: 1px solid var(--line); border-radius: 999px; padding: 10px 16px; background: var(--soft); font-weight: 700; color: var(--muted); font-size: .95rem; justify-content: center; text-align: center; word-break: break-all; }
.pv-valid { border: 1px solid var(--line); border-radius: 14px; padding: 24px 20px; display: grid; gap: 14px; justify-items: center; background: #fff; }
.pv-valid .tick { width: 56px; height: 56px; border-radius: 50%; background: rgba(14,138,95,.12); color: var(--ok); display: grid; place-items: center; font-size: 28px; }
.pv-valid b { font-size: 1.35rem; font-weight: 800; letter-spacing: -0.02em; }
.pv-valid dl { width: 100%; display: grid; gap: 0; }
.pv-valid dl div { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 11px 0; border-top: 1px solid var(--line); font-weight: 700; font-size: .95rem; color: var(--muted); }
.pv-valid dl i { height: 10px; width: 46%; border-radius: 6px; background: var(--line); }
.pv-ref { font-size: .85rem; color: var(--muted-2); }

/* Capacitador */
.pv-trainer { display: grid; grid-template-columns: 230px 1fr; gap: clamp(24px, 4vw, 56px); align-items: center; background: #fff; border: 1px solid var(--line); border-radius: 26px; padding: clamp(24px, 4vw, 48px); }
.pv-photo { width: 220px; height: 220px; border-radius: 50%; overflow: hidden; border: 6px solid #fff; box-shadow: 0 0 0 1px var(--line), 0 22px 50px -22px rgba(10,23,48,.45); background: var(--blue); justify-self: center; }
.pv-photo img { width: 100%; height: 100%; object-fit: cover; object-position: 50% 18%; }
.pv-role { color: var(--blue); font-weight: 700; margin: 6px 0 14px; font-size: 1.1rem; }
.pv-trainer .dir { font-weight: 700; color: var(--blue); font-size: .98rem; }
.pv-trainer h3 { font-size: clamp(1.7rem, 3vw, 2.4rem); font-weight: 800; letter-spacing: -0.03em; line-height: 1.1; margin-top: 4px; }
.pv-trainer p.d { color: var(--muted); max-width: 640px; }
.pv-trainer .chips { margin: 20px 0; }
.pv-trainer .chip { background: #fff; border: 1px solid var(--line); }
.pv-facts { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 16px; }
.pv-fact { background: #fff; border: 1px solid var(--line); border-radius: var(--r); padding: 22px 24px; }
.pv-fact b { display: block; font-size: 1.35rem; font-weight: 800; letter-spacing: -0.02em; }
.pv-fact span { color: var(--muted); }
@media (max-width: 900px) { .pv-trainer { grid-template-columns: 1fr; text-align: center; justify-items: center; } .pv-trainer .chips { justify-content: center; } .pv-facts { grid-template-columns: 1fr; } }

/* Propuesta económica */
.pv-pricing { display: grid; grid-template-columns: 1fr 1.1fr; gap: 20px; align-items: stretch; }
@media (max-width: 900px) { .pv-pricing { grid-template-columns: 1fr; } }
.pv-pricing > form { display: flex; flex-direction: column; justify-content: center; }
.pv-sel { border: 0; padding: 0; min-width: 0; }
.pv-sel + .pv-sel { margin-top: 26px; }
.pv-sel legend { font-weight: 700; margin-bottom: 12px; padding: 0; }
.pv-seg { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.pv-seg label { position: relative; }
.pv-seg input { position: absolute; opacity: 0; inset: 0; width: 100%; height: 100%; cursor: pointer; margin: 0; }
.pv-seg span { display: block; text-align: center; padding: 15px 12px; border: 1.5px solid var(--line); border-radius: 14px; font-weight: 700; background: #fff; transition: border-color .2s, background .2s, color .2s; }
.pv-seg input:hover + span { border-color: var(--blue-100); }
.pv-seg input:checked + span { border-color: var(--blue); background: var(--blue-50); color: var(--blue); }
.pv-seg input:focus-visible + span { outline: 2px solid var(--blue); outline-offset: 3px; }
.pv-price { background: var(--ink); color: #fff; border-radius: 26px; padding: clamp(26px, 3.4vw, 42px); display: flex; flex-direction: column; justify-content: center; gap: 12px; }
.pv-price .lbl { color: rgba(255,255,255,.66); font-weight: 600; }
.pv-price .amt { font-size: clamp(3rem, 7vw, 4.8rem); font-weight: 800; letter-spacing: -0.05em; line-height: 1; }
.pv-price .amt small { font-size: .4em; font-weight: 700; color: var(--blue-l); letter-spacing: 0; margin-right: 6px; }
.pv-price p { color: rgba(255,255,255,.72); font-size: .97rem; }
.pv-price p.fine { color: rgba(255,255,255,.6); font-size: .9rem; padding-top: 12px; border-top: 1px solid rgba(255,255,255,.14); }
.pv-two { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px; align-items: start; }
@media (max-width: 900px) { .pv-two { grid-template-columns: 1fr; } }
.pv-two .card { padding: clamp(22px, 3vw, 34px); }
.pv-two h3 { font-size: 1.3rem; font-weight: 800; letter-spacing: -0.02em; margin-bottom: 18px; }
.pv-dl { display: grid; }
.pv-dl div { padding: 14px 0; border-top: 1px solid var(--line); }
.pv-dl div:first-child { border-top: 0; padding-top: 0; }
.pv-dl dt { font-weight: 800; }
.pv-dl dd { color: var(--muted); }
.pv-fin { margin-top: 18px; color: var(--muted); font-size: .96rem; }
.pv-legal { margin-top: 26px; text-align: center; color: var(--muted-2); font-size: .9rem; }

/* Cierre y pie */
.pv-close { text-align: left; }
.pv-close h2 { font-size: clamp(2.2rem, 5vw, 4rem); font-weight: 800; line-height: 1.04; letter-spacing: -0.04em; max-width: 820px; }
.pv-contact { margin-top: clamp(34px, 5vw, 56px); display: grid; grid-template-columns: 1fr auto; gap: 24px; align-items: center; padding: clamp(22px, 3vw, 34px); border-radius: var(--r); background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.14); }
.pv-contact h3 { font-size: 1.35rem; font-weight: 800; letter-spacing: -0.02em; }
.pv-contact .r { color: rgba(255,255,255,.66); margin: 2px 0 14px; }
.pv-contact ul { list-style: none; display: flex; flex-wrap: wrap; gap: 10px 26px; }
.pv-contact li a { display: inline-flex; align-items: center; gap: 9px; font-weight: 600; transition: color .2s; }
.pv-contact li a:hover { color: var(--blue-l); }
.pv-contact li .ic { color: var(--blue-l); width: 18px; height: 18px; }
@media (max-width: 900px) { .pv-contact { grid-template-columns: 1fr; } }
.pv-foot { background: var(--ink); color: rgba(255,255,255,.6); padding: 0 0 34px; }
.pv-foot .wrap { border-top: 1px solid rgba(255,255,255,.12); padding-top: 26px; display: flex; justify-content: space-between; gap: 12px 24px; flex-wrap: wrap; font-size: .9rem; }
.pv-foot a { color: #fff; font-weight: 600; }
.pv-foot a:hover { color: var(--blue-l); }
.pv-foot img { height: 34px; width: auto; filter: brightness(0) invert(1); }
@media (prefers-reduced-motion: reduce) { .sl-track { scroll-behavior: auto; } .pv-links a::after { transition: none; } }
@endsection

@section('header')
<header class="nav" id="nav">
  <div class="nav-in">
    <a href="#inicio" class="nav-logo" aria-label="ROMANI Compliance, inicio de la propuesta"><img src="{{ asset('images/logo-romani.png') }}" alt="ROMANI Compliance" width="154" height="42"></a>
    <nav class="pv-links" aria-label="Secciones de la propuesta" id="pvLinks">
      <a href="#incluye">Qué incluye</a>
      <a href="#temas">Temas</a>
      <a href="#marco">Marco legal</a>
      <a href="#plataforma">Plataforma</a>
      <a href="#certificado">Certificado</a>
      <a href="#capacitador">Capacitador</a>
      <a href="#propuesta">Propuesta económica</a>
    </nav>
    <div class="pv-cta"><a href="{{ $pdf }}" class="b b-primary b-sm" data-no-loader download>Descargar cotización en PDF</a></div>
    <button class="nav-burger" type="button" aria-label="Abrir menú" aria-expanded="false" id="burger"><span></span></button>
  </div>
</header>
<div class="m-menu" id="mMenu">
  <a class="m-l" href="#incluye">Qué incluye</a>
  <a class="m-l" href="#temas">Temas</a>
  <a class="m-l" href="#marco">Marco legal</a>
  <a class="m-l" href="#plataforma">Plataforma</a>
  <a class="m-l" href="#certificado">Certificado</a>
  <a class="m-l" href="#capacitador">Capacitador</a>
  <a class="m-l" href="#propuesta">Propuesta económica</a>
  <div style="display:grid;gap:10px;margin-top:26px;">
    <a href="{{ $pdf }}" class="b b-primary" data-no-loader download>Descargar cotización en PDF</a>
    <a href="{{ $wa }}" class="b b-light" target="_blank" rel="noopener">Agendar consulta</a>
  </div>
</div>
@endsection

@section('footer')
<footer class="pv-foot">
  <div class="wrap">
    <img src="{{ asset('images/logo-romani.png') }}" alt="ROMANI Compliance" width="125" height="34" loading="lazy">
    <span>Propuesta comercial referencial. No constituye oferta irrevocable ni contrato.</span>
    <a href="https://www.romanicompliance.com">www.romanicompliance.com</a>
  </div>
</footer>
@endsection

@section('content')

{{-- 1. Hero --}}
<section class="pv-hero pv-anchor" id="inicio">
  <div class="wrap">
    <p class="pv-for rv">Preparada para Giannina Trinidad Santos, Jefa de Recursos Humanos de Vivo. Lima, noviembre de 2026.</p>
    <h1 class="rv" style="--d:.05s">Presentación de servicios para <span class="hl">Vivo</span></h1>
    <p class="lead rv" style="--d:.1s">Capacitación corporativa con plataforma de aprendizaje virtual y certificado con código QR.</p>
    <div class="pv-acts rv" style="--d:.15s">
      <a href="{{ $pdf }}" class="b b-primary" data-no-loader download>Descargar cotización en PDF {!! $ico('download') !!}</a>
      <a href="{{ $wa }}" class="b b-light" target="_blank" rel="noopener">Agendar consulta {!! $ico('arrow') !!}</a>
    </div>
    <div class="pv-topics">
      @foreach($temas as $t)
        <a href="#temas" class="pv-topic rv" style="--d:{{ .2 + $loop->index * .08 }}s">
          <span class="icon-tile">{!! $ico($t['icon']) !!}</span>
          <strong>{{ $t['t'] }}</strong>
        </a>
      @endforeach
    </div>
  </div>
</section>

{{-- 2. Lo que incluye --}}
<section class="sec pv-anchor" id="incluye">
  <div class="wrap pv-split">
    <div class="pv-stick rv">
      <h2 class="pv-h2">Lo que <span class="hl">incluye</span></h2>
      <p class="pv-sub">Un servicio completo, desde la sesión de capacitación hasta el informe final para Recursos Humanos.</p>
      <p class="pv-note">El cronograma es referencial y se ajustará a la fecha que defina Vivo.</p>
    </div>
    <div class="tl pv-tl">
      <div class="tl-fill"></div>
      @foreach($incluye as $i)
        <div class="tl-step rv" style="--d:{{ $loop->index * .05 }}s">
          <div class="tl-dot">{!! $ico(['screen', 'laptop', 'clipboard', 'doc'][$loop->index]) !!}</div>
          <div><h3>{{ $i['t'] }}</h3><p>{{ $i['p'] }}</p></div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- 3. Temas --}}
<section class="sec sec-soft pv-anchor" id="temas">
  <div class="wrap">
    <div class="pv-head rv">
      <h2 class="pv-h2">Temas de la <span class="hl">capacitación</span></h2>
      <p class="pv-sub">Dos materias, con objetivos claros y orientadas al trabajo diario de los equipos de Vivo.</p>
    </div>
    <div class="sl rv" data-slider role="region" aria-roledescription="carrusel" aria-label="Temas de la capacitación">
      <div class="sl-track" tabindex="0">
        @foreach($temas as $t)
          <article class="sl-slide" role="group" aria-roledescription="diapositiva" aria-label="{{ $loop->iteration }} de {{ count($temas) }}">
            <div class="pv-card">
              <div class="pv-card-top"><span class="icon-tile">{!! $ico($t['icon']) !!}</span><h3>{{ $t['t'] }}</h3></div>
              <p class="obj">{{ $t['o'] }}</p>
              <hr>
              <ul class="pv-list">@foreach($t['l'] as $li)<li>{!! $ico('check') !!}<span>{{ $li }}</span></li>@endforeach</ul>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </div>
</section>

{{-- 4. Marco legal --}}
<section class="sec pv-anchor" id="marco">
  <div class="wrap">
    <div class="pv-head rv">
      <h2 class="pv-h2">Marco legal de <span class="hl">referencia</span></h2>
    </div>
    <div class="sl rv" data-slider role="region" aria-roledescription="carrusel" aria-label="Marco legal de referencia">
      <div class="sl-track" tabindex="0">
        @foreach($marco as $m)
          <article class="sl-slide" role="group" aria-roledescription="diapositiva" aria-label="{{ $loop->iteration }} de {{ count($marco) }}">
            <div class="pv-card" style="background:var(--soft);border-color:var(--line)">
              <div class="pv-card-top"><span class="icon-tile" style="background:#fff">{!! $ico($m['icon']) !!}</span><h3>{{ $m['t'] }}</h3></div>
              <ul class="pv-list">@foreach($m['l'] as $li)<li>{!! $ico('check') !!}<span>{{ $li }}</span></li>@endforeach</ul>
            </div>
          </article>
        @endforeach
      </div>
    </div>
    <p class="pv-note rv">El marco legal y el tema con mayor énfasis se definen con Vivo, según su operación.</p>
  </div>
</section>

{{-- 5. Plataforma --}}
<section class="sec sec-dark pv-anchor" id="plataforma">
  <div class="wrap">
    <div class="pv-head rv">
      <h2 class="pv-h2">Plataforma de <span class="hl">aprendizaje virtual</span></h2>
      <p class="pv-sub">Además de la capacitación, cada participante accede a nuestra plataforma de aprendizaje virtual. Así es el recorrido, paso a paso.</p>
    </div>
    <div class="sl rv" data-slider data-per="3" role="region" aria-roledescription="carrusel" aria-label="Recorrido de la plataforma de aprendizaje virtual">
      <div class="sl-track" tabindex="0">

        <article class="sl-slide" role="group" aria-roledescription="diapositiva" aria-label="1 de 6">
          <div class="pv-step">
            <div class="mk" aria-hidden="true">
              <div class="mk-seg"><span class="on">Individual</span><span>Grupal</span></div>
              <div class="mk-in">Nombre del participante</div>
              <div class="mk-in">Correo electrónico</div>
              <div class="mk-btn">Entrar al curso</div>
            </div>
            <div class="n"><span class="icon-tile">{!! $ico('user-plus') !!}</span><b>Paso 1</b></div>
            <h3>Registro</h3><p>Individual o por equipo, con nombre y correo.</p>
          </div>
        </article>

        <article class="sl-slide" role="group" aria-roledescription="diapositiva" aria-label="2 de 6">
          <div class="pv-step">
            <div class="mk" aria-hidden="true">
              <div class="mk-row"><span class="mk-tag pdf">PDF</span>Cuaderno del participante</div>
              <div class="mk-row"><span class="mk-tag pdf">PDF</span>Normas de referencia</div>
              <div class="mk-row"><span class="mk-tag pdf">PDF</span>Contenidos y recursos</div>
            </div>
            <div class="n"><span class="icon-tile">{!! $ico('doc') !!}</span><b>Paso 2</b></div>
            <h3>Material</h3><p>Recursos, PDF, contenidos y normas descargables.</p>
          </div>
        </article>

        <article class="sl-slide" role="group" aria-roledescription="diapositiva" aria-label="3 de 6">
          <div class="pv-step">
            <div class="mk" aria-hidden="true">
              <div class="mk-vid">{!! $ico('play') !!}</div>
              <div class="mk-row"><span class="mk-tag play">Video</span>Grabación de la clase</div>
            </div>
            <div class="n"><span class="icon-tile">{!! $ico('video') !!}</span><b>Paso 3</b></div>
            <h3>Grabación</h3><p>Acceso a la grabación de la capacitación.</p>
          </div>
        </article>

        <article class="sl-slide" role="group" aria-roledescription="diapositiva" aria-label="4 de 6">
          <div class="pv-step">
            <div class="mk" aria-hidden="true">
              <div class="mk-row"><span class="mk-tag vf">V / F</span>Verdadero o falso</div>
              <div class="mk-row"><span class="mk-tag vf">1 2 3</span>Ordenar pasos</div>
              <div class="mk-row"><span class="mk-tag vf">_ _ _</span>Completar ideas</div>
            </div>
            <div class="n"><span class="icon-tile">{!! $ico('list') !!}</span><b>Paso 4</b></div>
            <h3>Actividades</h3><p>Verdadero o falso, ordenar pasos y completar ideas.</p>
          </div>
        </article>

        <article class="sl-slide" role="group" aria-roledescription="diapositiva" aria-label="5 de 6">
          <div class="pv-step">
            <div class="mk" aria-hidden="true">
              <b>Tu progreso</b>
              <div class="mk-bar"><i></i></div>
              <div class="mk-ok"><i></i>Cuaderno del participante</div>
              <div class="mk-ok"><i></i>Verdadero o falso</div>
              <div class="mk-ok"><i class="off"></i><span style="color:var(--muted-2)">Ordenar pasos</span></div>
              <div class="mk-btn" style="background:#E1F3EB;color:var(--ok)">Rendir evaluación</div>
            </div>
            <div class="n"><span class="icon-tile">{!! $ico('clipboard') !!}</span><b>Paso 5</b></div>
            <h3>Evaluación</h3><p>Evaluación final, con el avance registrado.</p>
          </div>
        </article>

        <article class="sl-slide" role="group" aria-roledescription="diapositiva" aria-label="6 de 6">
          <div class="pv-step">
            <div class="mk" aria-hidden="true">
              <div class="mk-qr">
                <svg viewBox="0 0 64 64" fill="none" stroke="#0A1730" stroke-width="5"><rect x="4" y="4" width="20" height="20" rx="2"/><rect x="40" y="4" width="20" height="20" rx="2"/><rect x="4" y="40" width="20" height="20" rx="2"/><path d="M40 40h8v8M60 40v.01M40 60h8M60 52v8h-6"/></svg>
                <div><b>Certificado</b><div style="font-weight:500;color:var(--muted)">Verifique su autenticidad escaneando el código</div></div>
              </div>
              <div class="mk-btn">Descargar certificado</div>
            </div>
            <div class="n"><span class="icon-tile">{!! $ico('qr') !!}</span><b>Paso 6</b></div>
            <h3>Certificado</h3><p>Con código QR de validación.</p>
          </div>
        </article>

      </div>
    </div>
    <div class="pv-pts">
      <div class="pv-pt rv"><span class="icon-tile">{!! $ico('download') !!}</span><div><h3>Todo descargable</h3><p>Recursos, PDF, contenidos y normas se pueden descargar.</p></div></div>
      <div class="pv-pt rv" style="--d:.08s"><span class="icon-tile">{!! $ico('infinity') !!}</span><div><h3>Acceso indefinido</h3><p>Una vez registrados en la web, los participantes acceden de forma indefinida al material y a la grabación de la capacitación.</p></div></div>
    </div>
  </div>
</section>

{{-- 6. Certificado --}}
<section class="sec pv-anchor" id="certificado">
  <div class="wrap">
    <div class="pv-head rv">
      <h2 class="pv-h2">Certificado con <span class="hl">código QR</span></h2>
      <p class="pv-sub">Al escanear el código QR del certificado, se abre la página que valida su autenticidad en romanicompliance.com/verificar.</p>
    </div>
    <div class="pv-cert">
      <div class="card rv">
        <div class="shot"><img src="{{ asset('images/propuestavivo/certificado-ejemplo.webp') }}" alt="Certificado de ejemplo a nombre de Participante de prueba, con código QR de validación" width="999" height="707" loading="lazy"></div>
        <div>
          <h3>Certificado de participación</h3>
          <p>Uno por participante, con el temario del curso en la segunda página.</p>
          <p class="pv-ref" style="margin-top:8px">Certificado de ejemplo, con datos de prueba.</p>
        </div>
      </div>
      <div class="card rv" style="--d:.08s">
        <div class="pv-url">{!! $ico('qr') !!} romanicompliance.com/verificar</div>
        <div class="pv-valid" role="img" aria-label="Ilustración de referencia de una página de validación que muestra Certificado válido, con participante, capacitación y código">
          <span class="tick">{!! $ico('check') !!}</span>
          <b>Certificado válido</b>
          <dl aria-hidden="true"><div>Participante<i></i></div><div>Capacitación<i></i></div><div>Código<i></i></div></dl>
        </div>
        <div>
          <h3>Página de validación</h3>
          <p>Confirma que el certificado es auténtico.</p>
          <p class="pv-ref" style="margin-top:8px">Ilustración de referencia.</p>
        </div>
        <a class="lnk" href="{{ route('certificates.verify.form') }}" target="_blank" rel="noopener">Abrir la página de validación {!! $ico('arrow') !!}</a>
      </div>
    </div>
  </div>
</section>

{{-- 7. Capacitador --}}
<section class="sec sec-soft pv-anchor" id="capacitador">
  <div class="wrap">
    <div class="pv-head rv">
      <h2 class="pv-h2">Quién dicta la <span class="hl">capacitación</span></h2>
    </div>
    <div class="pv-trainer rv">
      <div class="pv-photo"><img src="{{ asset('images/denis-romani.webp') }}" alt="Denis Gabriel Romani Seminario" width="220" height="220" loading="lazy"></div>
      <div>
        <span class="dir">Dirección</span>
        <h3>Denis Gabriel Romani Seminario</h3>
        <p class="pv-role">Abogado especialista en compliance y ALA/CFT</p>
        <p class="d">Máster en Derecho Penal (PUCP) y en Cumplimiento Normativo Penal (Universidad de Castilla-La Mancha). Más de quince años en investigación financiera, prevención de lavado de activos y compliance corporativo.</p>
        <div class="chips"><span class="chip">PUCP</span><span class="chip">UCLM</span><span class="chip">ISO 37001:2021</span><span class="chip">Compliance Officer</span></div>
        <a class="b b-primary" href="https://www.linkedin.com/in/denisg-romanis/" target="_blank" rel="noopener noreferrer">{!! $ico('linkedin') !!} Ver perfil en LinkedIn</a>
      </div>
    </div>
    <div class="pv-facts">
      <div class="pv-fact rv"><b>Ex analista principal</b><span>en la UIF-Perú</span></div>
      <div class="pv-fact rv" style="--d:.06s"><b>Evaluador de países</b><span>certificado por GAFILAT</span></div>
      <div class="pv-fact rv" style="--d:.12s"><b>Más de 15 años</b><span>en investigación financiera</span></div>
    </div>
  </div>
</section>

{{-- 8. Propuesta económica --}}
<section class="sec pv-anchor" id="propuesta">
  <div class="wrap">
    <div class="pv-head rv">
      <h2 class="pv-h2">Propuesta <span class="hl">económica</span></h2>
      <p class="pv-sub">Para 60 participantes. Elija la modalidad y la duración para ver el honorario.</p>
    </div>
    <div class="pv-pricing rv">
      <form class="card" onsubmit="return false" aria-label="Selector de modalidad y duración">
        <fieldset class="pv-sel">
          <legend>Modalidad</legend>
          <div class="pv-seg">
            <label><input type="radio" name="mod" value="virtual" checked><span>Virtual</span></label>
            <label><input type="radio" name="mod" value="presencial"><span>Presencial</span></label>
          </div>
        </fieldset>
        <fieldset class="pv-sel">
          <legend>Duración</legend>
          <div class="pv-seg">
            <label><input type="radio" name="min" value="120" checked><span>120 minutos</span></label>
            <label><input type="radio" name="min" value="240"><span>240 minutos</span></label>
          </div>
        </fieldset>
      </form>
      <div class="pv-price" aria-live="polite">
        <span class="lbl" id="pvLbl">Virtual, 120 minutos</span>
        <div class="amt"><small>USD</small><span id="pvAmt">700</span></div>
        <p>Capacitación para 60 participantes, con plataforma de aprendizaje virtual, evaluación, certificado con código QR verificable e informe de capacitación.</p>
        <p class="fine">Honorario único por sesión, según la modalidad y la duración que elija Vivo, por el alcance descrito, con impuestos incluidos (el IR es asumido por ROMANI Compliance).</p>
      </div>
    </div>
    <div class="pv-two">
      <div class="card rv">
        <h3>Condiciones generales</h3>
        <dl class="pv-dl">@foreach($condiciones as $c)<div><dt>{{ $c[0] }}</dt><dd>{{ ucfirst($c[1]) }}</dd></div>@endforeach</dl>
      </div>
      <div class="card rv" style="--d:.08s">
        <h3>Exclusiones del alcance</h3>
        <p class="muted" style="margin-bottom:16px">El honorario cubre los entregables descritos en esta propuesta. Se excluyen las siguientes actividades.</p>
        <dl class="pv-dl">@foreach($exclusiones as $c)<div><dt>{{ $c[0] }}</dt><dd>{{ ucfirst($c[1]) }}</dd></div>@endforeach</dl>
        <p class="pv-fin">Las exclusiones no eliminan las obligaciones legales de Vivo. Los requerimientos adicionales se evaluarán y cotizarán por separado, con aceptación previa de Vivo.</p>
      </div>
    </div>
    <p class="pv-legal">Propuesta comercial referencial. No constituye oferta irrevocable ni contrato.</p>
  </div>
</section>

{{-- 9. Cierre --}}
<section class="sec sec-dark pv-close pv-anchor" id="contacto">
  <div class="wrap">
    <h2 class="rv">Coordinemos la <span class="hl">fecha</span> de la capacitación</h2>
    <p class="pv-sub rv" style="--d:.05s">Quedamos atentos para confirmar fecha y modalidad. Puede descargar la cotización en PDF con el botón de abajo.</p>
    <div class="pv-acts rv" style="--d:.1s">
      <a href="{{ $pdf }}" class="b b-primary" data-no-loader download>Descargar cotización en PDF {!! $ico('download') !!}</a>
      <a href="{{ $wa }}" class="b b-light" target="_blank" rel="noopener">Agendar consulta {!! $ico('arrow') !!}</a>
    </div>
    <div class="pv-contact rv">
      <div>
        <h3>Denis Romani Seminario</h3>
        <p class="r">Abogado y consultor de cumplimiento, ROMANI Compliance</p>
        <ul>
          <li><a href="tel:+51969754983">{!! $ico('phone') !!} 969 754 983</a></li>
          <li><a href="mailto:dromani@pucp.pe">{!! $ico('mail') !!} dromani@pucp.pe</a></li>
          <li><a href="mailto:denis@romanicompliance.com">{!! $ico('mail') !!} denis@romanicompliance.com</a></li>
        </ul>
      </div>
    </div>
  </div>
</section>
@endsection

@section('scripts')
<script>
(function () {
  // Enlace activo en el encabezado
  var links = [].slice.call(document.querySelectorAll('#pvLinks a'));
  var map = {};
  links.forEach(function (a) { map[a.getAttribute('href').slice(1)] = a; });
  var spy = new IntersectionObserver(function (es) {
    es.forEach(function (e) { if (e.isIntersecting && map[e.target.id]) { links.forEach(function (l) { l.classList.remove('on'); l.removeAttribute('aria-current'); }); map[e.target.id].classList.add('on'); map[e.target.id].setAttribute('aria-current', 'true'); } });
  }, { rootMargin: '-45% 0px -50% 0px' });
  Object.keys(map).forEach(function (id) { var s = document.getElementById(id); if (s) spy.observe(s); });

  // Sliders con flechas, puntos y teclado
  document.querySelectorAll('[data-slider]').forEach(function (sl) {
    var track = sl.querySelector('.sl-track'), slides = [].slice.call(track.children);
    var ctl = document.createElement('div'); ctl.className = 'sl-ctl';
    ctl.innerHTML = '<div class="sl-dots"></div><div class="sl-btns"><button type="button" class="sl-btn" data-d="-1" aria-label="Diapositiva anterior">' + @json($ico('chev-l')) + '</button><button type="button" class="sl-btn" data-d="1" aria-label="Diapositiva siguiente">' + @json($ico('chev-r')) + '</button></div>';
    sl.appendChild(ctl);
    var dots = ctl.querySelector('.sl-dots'), prev = ctl.querySelector('[data-d="-1"]'), next = ctl.querySelector('[data-d="1"]');
    function step() { return slides.length > 1 ? slides[1].offsetLeft - slides[0].offsetLeft : track.clientWidth; }
    function maxIdx() { return Math.max(0, Math.round((track.scrollWidth - track.clientWidth) / (step() || 1))); }
    function build() {
      var over = track.scrollWidth - track.clientWidth > 4;
      ctl.hidden = !over;
      dots.innerHTML = '';
      if (!over) return;
      for (var i = 0; i <= maxIdx(); i++) { (function (i) { var b = document.createElement('button'); b.type = 'button'; b.setAttribute('aria-label', 'Ir a la diapositiva ' + (i + 1)); b.addEventListener('click', function () { track.scrollTo({ left: i * step() }); }); dots.appendChild(b); })(i); }
      paint();
    }
    function paint() {
      var i = Math.min(maxIdx(), Math.round(track.scrollLeft / (step() || 1)));
      [].forEach.call(dots.children, function (b, k) { if (k === i) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current'); });
      prev.disabled = track.scrollLeft <= 2; next.disabled = track.scrollLeft >= track.scrollWidth - track.clientWidth - 2;
    }
    [prev, next].forEach(function (b) { b.addEventListener('click', function () { track.scrollBy({ left: step() * Number(b.dataset.d) }); }); });
    track.addEventListener('keydown', function (e) { if (e.key === 'ArrowRight') { e.preventDefault(); next.click(); } if (e.key === 'ArrowLeft') { e.preventDefault(); prev.click(); } });
    var tick = false; track.addEventListener('scroll', function () { if (tick) return; tick = true; requestAnimationFrame(function () { paint(); tick = false; }); }, { passive: true });
    addEventListener('resize', build); build();
  });

  // Selector de honorario
  var P = @json(collect($precios)->map(fn ($p) => ['l' => $p['mod'].', '.$p['min'].' minutos', 'a' => $p['usd']]));
  var amt = document.getElementById('pvAmt'), lbl = document.getElementById('pvLbl');
  function price() {
    var m = document.querySelector('input[name=mod]:checked').value, n = document.querySelector('input[name=min]:checked').value, p = P[m + '-' + n];
    amt.textContent = p.a; lbl.textContent = p.l;
  }
  document.querySelectorAll('input[name=mod], input[name=min]').forEach(function (i) { i.addEventListener('change', price); });
})();
</script>
@endsection
