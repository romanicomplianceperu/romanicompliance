{{-- Aspecto moderno del sitio (azul y Manrope) para los cursos del programa de actividades que lo pidan. --}}
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap">
<style>
:root {
  --ink: #0A1730; --ink-90: #0F2347; --ink-light: #16305F;
  --ivory: #F7F9FD; --ivory-dim: #EEF2F9;
  --gold: #1F4FD8; --gold-light: #7FA3FF; --gold-pale: #EEF3FF;
  --slate: #55647C; --slate-light: #8B97AA; --line: #E2E7F0;
  --serif: 'Manrope', system-ui, sans-serif; --sans: 'Manrope', system-ui, sans-serif;
  --radius: 12px;
}
body { font-family: 'Manrope', system-ui, sans-serif; background: #fff; }
h1, h2, h3, h4 { font-family: 'Manrope', system-ui, sans-serif; font-weight: 800; letter-spacing: -0.02em; }
.nav-cta-academico { color: #1F4FD8 !important; background: #EEF3FF; border-color: #DCE6FF !important; }
.nav-cta-academico:hover { background: #1F4FD8; color: #fff !important; }
.nav-avatar-initials { background: #1F4FD8; }
/* Portada de la edición: texto a la izquierda y tarjeta de inscripción a la derecha */
.ed-hero { position: relative; background: #0A1730; color: #fff; padding: clamp(24px, 3.2vw, 36px) 0 clamp(32px, 6vw, 72px); overflow: hidden; }
@media (max-width: 960px) { .ed-hero { padding-top: 32px; } }
.ed-hero::before { content: ''; position: absolute; width: 700px; height: 700px; right: -220px; top: -280px; border-radius: 50%; background: radial-gradient(circle, rgba(127,163,255,.28), transparent 62%); pointer-events: none; }
.ed-grid { position: relative; display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 440px); grid-template-areas: "head card" "steps card"; grid-template-rows: auto 1fr; column-gap: clamp(28px, 5vw, 72px); align-items: start; }
.ed-head { grid-area: head; }
.ed-card { grid-area: card; align-self: start; overflow-y: auto; }
.ed-close { display: none; }
.ed-steps { grid-area: steps; align-self: start; }
@media (max-width: 960px) { .ed-grid { grid-template-columns: 1fr; grid-template-areas: "head" "card" "steps"; row-gap: 28px; } }
.ed-badge { display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px; border-radius: 999px; background: rgba(127,163,255,.14); border: 1px solid rgba(127,163,255,.3); color: #9FB6F5; font-weight: 700; font-size: .9rem; }
.ed-badge i { width: 7px; height: 7px; border-radius: 50%; background: #3DDC97; box-shadow: 0 0 0 4px rgba(61,220,151,.2); }
.ed-hero h1 { color: #fff; font-size: clamp(1.9rem, 4.4vw, 3.1rem); line-height: 1.08; letter-spacing: -0.035em; margin: 20px 0 0; }
.ed-lead { color: rgba(255,255,255,.72); margin-top: 18px; font-size: 1.05rem; line-height: 1.6; max-width: 540px; }
.ed-steps { list-style: none; margin: 34px 0 0; padding: 0; display: grid; gap: 14px; max-width: 540px; }
.ed-steps li { display: flex; gap: 14px; align-items: flex-start; color: rgba(255,255,255,.82); line-height: 1.45; }
.ed-steps b { width: 30px; height: 30px; border-radius: 50%; background: rgba(127,163,255,.18); color: #BFD0FF; display: grid; place-items: center; font-size: .85rem; flex-shrink: 0; margin-top: 1px; }
.ed-steps strong { display: block; color: #fff; font-size: .9rem; margin-bottom: 1px; }
@media (max-width: 960px) { .ed-steps { margin-top: 0; } }
.ed-card { background: #fff; color: #0A1730; border-radius: 26px; padding: clamp(22px, 3vw, 32px); box-shadow: 0 40px 90px -40px rgba(0,0,0,.7); }
.ed-card h2 { font-size: 1.4rem; margin-bottom: 14px; }
.ed-hint { color: #55647C; margin: -6px 0 16px; }
.ed-f { margin-bottom: 13px; }
.ed-f label { display: block; font-weight: 700; font-size: .84rem; margin: 0 0 6px; text-transform: none; letter-spacing: 0; color: #0A1730; }
.ed-f input[type=text], .ed-f input[type=email] { width: 100%; padding: 12px 14px; border-radius: 13px; border: 1.5px solid #E2E7F0; font: inherit; font-size: 1rem; color: #0A1730; background: #fff; }
.ed-f input:focus { outline: none; border-color: #1F4FD8; box-shadow: 0 0 0 4px rgba(31,79,216,.1); }
.ed-f label.ed-check { display: flex; align-items: center; gap: 10px; font-weight: 600; color: #55647C; cursor: pointer; }
.ed-f label.ed-check input { width: 18px; height: 18px; accent-color: #1F4FD8; }
.ed-card .pos-btn { flex-direction: row; justify-content: flex-start; min-height: 46px; padding: 7px 10px; gap: 9px; text-align: left; font-size: .8rem; }
.ed-card .pos-btn .pi { width: 28px; height: 28px; border-radius: 9px; flex-shrink: 0; }
.ed-card .pos-btn .pi svg { width: 16px; height: 16px; }
.ed-card .rd-group-members { padding: 0; margin-bottom: 12px; border: 0; background: none; }
.ed-card .rd-member-row { grid-template-columns: 1fr 1fr auto; }
@media (max-width: 440px) { .ed-card .rd-member-row { grid-template-columns: 1fr; } }
.ed-go { display: flex; justify-content: center; width: 100%; padding: 15px; border: 0; border-radius: 14px; background: #1F4FD8; color: #fff; font: inherit; font-weight: 800; font-size: 1rem; cursor: pointer; margin-top: 4px; box-shadow: 0 12px 26px -12px rgba(31,79,216,.7); }
.ed-go:hover { background: #173DAE; }
.ed-alt { display: flex; justify-content: center; width: 100%; padding: 13px; margin-top: 10px; border: 1.5px solid #E2E7F0; border-radius: 14px; background: #fff; color: #0A1730; font: inherit; font-weight: 700; cursor: pointer; }
.ed-alt:hover { border-color: #1F4FD8; color: #1F4FD8; }
.ed-link { display: block; text-align: center; margin-top: 16px; color: #1F4FD8; font-weight: 700; font-size: .92rem; }
/* Sin rótulos azules de sección */
.rd-eyebrow { display: none !important; }
/* Individual / Grupal */
.ed-gbox { margin-top: 12px; display: grid; gap: 10px; }
.ed-seg-s span { padding: 8px 6px; font-size: .86rem; }
.ed-note { margin: 10px 2px 0; font-size: .82rem; color: #55647C; line-height: 1.45; }
.ed-join { padding: 14px; border: 1px solid #DCE4F2; border-radius: 14px; background: #F6F8FD; }
.ed-join[hidden], .ed-gres[hidden], .ed-gbox[hidden], .rd-group-members[hidden] { display: none !important; }
.ed-q { margin: 0 0 10px; font-weight: 700; color: #0B1730; }
.ed-gcode { width: 100%; padding: 14px; text-align: center; font-size: 1.6rem; font-weight: 800; letter-spacing: .35em; text-indent: .35em; text-transform: uppercase; border: 2px solid #DCE4F2; border-radius: 12px; background: #fff; color: #0B1730; }
.ed-gcode::placeholder { color: #C3CCE0; }
.ed-gcode:focus { outline: none; border-color: #1F4FD8; }
.ed-ghint { display: block; margin-top: 6px; font-size: .8rem; color: #55647C; text-align: center; }
.ed-gres { margin-top: 12px; padding: 12px 14px; border-radius: 12px; background: #fff; border: 1px solid #DCE4F2; font-size: .9rem; color: #0B1730; }
.ed-gres.ok { border-color: #1F4FD8; }
.ed-gres.bad { border-color: #E5A0A0; color: #9A2B2B; background: #FFF6F6; }
.ed-gres b { display: block; color: #1F4FD8; font-size: 1rem; margin-bottom: 8px; }
.ed-gres ul { list-style: none; margin: 6px 0; padding: 0; display: grid; gap: 4px; }
.ed-gres li { display: flex; justify-content: space-between; gap: 10px; padding: 7px 10px; border-radius: 9px; background: #EEF2F9; }
.ed-gres li small { color: #55647C; font-weight: 600; text-align: right; }
.ed-who { display: grid; gap: 6px; margin-top: 8px; }
.ed-who label { margin: 0 !important; cursor: pointer; }
.ed-who input { position: absolute; opacity: 0; pointer-events: none; }
.ed-who span { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 11px 12px; border-radius: 11px; background: #EEF2F9; border: 2px solid transparent; transition: border-color .15s, background .15s; }
.ed-who i { font-style: normal; font-weight: 700; }
.ed-who small { color: #55647C; font-weight: 600; text-align: right; }
.ed-who input:checked + span { border-color: #1F4FD8; background: #fff; }
.ed-who input:focus-visible + span { outline: 2px solid #1F4FD8; }
#edName[readonly] { background: #EEF2F9; }
.ed-gl { display: block; margin-top: 8px; font-size: .8rem; color: #55647C; }
.ed-seg { display: grid; grid-template-columns: 1fr 1fr; gap: 4px; padding: 4px; background: #EEF2F9; border-radius: 14px; }
.ed-seg label { margin: 0 !important; cursor: pointer; }
.ed-seg input { position: absolute; opacity: 0; pointer-events: none; }
.ed-seg span { display: flex; align-items: center; justify-content: center; gap: 8px; padding: 10px 8px; border-radius: 11px; font-weight: 700; font-size: .92rem; color: #55647C; transition: background .2s, color .2s, box-shadow .2s; }
.ed-seg span svg { width: 18px; height: 18px; }
.ed-seg input:checked + span { background: #fff; color: #1F4FD8; box-shadow: 0 2px 10px rgba(10,23,48,.12); }
.ed-seg input:focus-visible + span { outline: 2px solid #1F4FD8; }
/* Aviso para bajar (solo móvil) */
.ed-swipe { display: none; }
@media (max-width: 960px) {
  .ed-swipe { display: inline-flex; align-items: center; gap: 10px; margin-top: 22px; padding: 14px 22px; border: 1.5px solid rgba(191,208,255,.5); border-radius: 999px; background: rgba(127,163,255,.12); color: #fff; font: inherit; font-weight: 700; font-size: 1rem; cursor: pointer; }
  .ed-swipe svg { width: 20px; height: 20px; animation: edBob 1.4s ease-in-out infinite; }
}
@keyframes edBob { 0%, 100% { transform: translateY(-2px); opacity: .6; } 50% { transform: translateY(4px); opacity: 1; } }
@media (prefers-reduced-motion: reduce) { .ed-swipe svg { animation: none; } }
/* Código de acceso en negrita */
.ed-code-l, .qx-f label.l[for=qxCode] { font-weight: 800 !important; }
.ed-code, #qxCode { font-weight: 800 !important; letter-spacing: .06em; text-transform: uppercase; }
/* Ajuste en computadora para que la tarjeta se vea completa */
.ed-card.c1 { padding: 18px 22px; }
.ed-card.c1 h2 { font-size: 1.2rem; margin-bottom: 8px; }
.ed-card.c1 .ed-f { margin-bottom: 8px; }
.ed-card.c1 .ed-f label { margin-bottom: 4px; font-size: .8rem; }
.ed-card.c1 .ed-f input[type=text], .ed-card.c1 .ed-f input[type=email] { padding: 9px 12px; }
.ed-card.c1 .pos-btn { min-height: 38px; padding: 4px 8px; }
.ed-card.c1 .ed-go { padding: 12px; }
.ed-card.c2 .ed-link, .ed-card.c2 .ed-f label.ed-check { display: none; }
.ed-card.c2 .pos-btn .pi { display: none; }
/* Móvil: la tarjeta es una hoja que aparece al pulsar «Registrarse» al final de la página */
.ed-end { display: none; }
@media (max-width: 960px) {
  .ed-card:not(.ed-enrolled) { display: none; }
  .ed-card.ed-sheet.open { display: block; position: fixed; inset: 0; width: 100%; height: 100vh; height: 100dvh; align-self: auto; z-index: 2147483000; border-radius: 0; overflow-y: auto; padding: 56px 20px 28px; box-shadow: none; max-height: none !important; }
  .ed-close { display: grid; place-items: center; position: absolute; top: 12px; right: 12px; width: 40px; height: 40px; border: 0; border-radius: 50%; background: #EEF2F9; color: #0A1730; font-size: 1.6rem; line-height: 1; cursor: pointer; }
  .ed-end { display: block; padding: 40px 0 56px; background: #F7F9FD; text-align: center; }
  .ed-end p { color: #55647C; margin-bottom: 16px; }
  .ed-end .ed-go { max-width: 360px; margin: 0 auto; padding: 17px; font-size: 1.05rem; }
  .ed-grid { grid-template-areas: "head" "steps"; }
  .ed-grid:has(.ed-enrolled) { grid-template-areas: "head" "card" "steps"; }
}
/* Portada y botones */
.rd-hero { background: radial-gradient(110% 120% at 90% -10%, #1B3C86 0%, #0A1730 60%); }
.rd-hero::after { background-image: linear-gradient(rgba(127,163,255,.07) 1px, transparent 1px), linear-gradient(90deg, rgba(127,163,255,.07) 1px, transparent 1px); }
.rd-badge-company { background: rgba(127,163,255,.14); border-color: rgba(127,163,255,.3); color: #BFD0FF; }
.rd-badge-company .dot { background: #3DDC97; }
.rd-btn-primary, .qx-go, .sv-go, .btn-gold { background: #1F4FD8; color: #fff; box-shadow: 0 10px 26px -10px rgba(31,79,216,.7); border-radius: 12px; }
.rd-btn-primary:hover, .btn-gold:hover { background: #173DAE; box-shadow: 0 14px 30px -10px rgba(31,79,216,.8); }
.rd-btn-secondary:hover { border-color: #7FA3FF; background: rgba(127,163,255,.14); }
.floating-quiz-cta { background: #1F4FD8; color: #fff; box-shadow: 0 16px 36px rgba(31,79,216,.45); animation: none; }
.floating-quiz-cta .fqc-icon { background: rgba(255,255,255,.18); }
.floating-quiz-close { background: #0A1730; }
.stat-pill .num { font-family: 'Manrope', sans-serif; font-weight: 800; }
.learn-item svg { color: #1F4FD8; }
.rd-module-card { border-radius: 18px; }
.rd-module-card:hover { border-color: #1F4FD8; box-shadow: 0 18px 40px -26px rgba(31,79,216,.5); }
.rd-module-num { background: #EEF3FF; color: #1F4FD8; border-radius: 12px; }
/* Ilustración de portada moderna */
.rd-illustration svg { display: none; }
.rd-mini { display: grid; gap: 12px; }
.rd-mini .row { display: flex; gap: 14px; align-items: center; padding: 16px 18px; border-radius: 18px; background: rgba(255,255,255,.07); border: 1px solid rgba(255,255,255,.14); backdrop-filter: blur(6px); }
.rd-mini .ic { width: 44px; height: 44px; border-radius: 14px; background: rgba(127,163,255,.18); color: #BFD0FF; display: grid; place-items: center; flex-shrink: 0; }
.rd-mini .ic svg { display: block; width: 22px; height: 22px; filter: none; }
.rd-mini b { display: block; color: #fff; font-size: .95rem; line-height: 1.3; }
.rd-mini span { color: rgba(255,255,255,.6); font-size: .8rem; }
/* Onboarding y modal de registro */
#rdOnboard::before { background: radial-gradient(60% 50% at 50% 0%, rgba(127,163,255,.2), transparent 70%); }
#rdOnboard::after { background-image: linear-gradient(rgba(127,163,255,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(127,163,255,.06) 1px, transparent 1px); }
.rd-ob-spinner, .rd-ob-mini-spinner { border-color: rgba(127,163,255,.25); border-top-color: #7FA3FF; }
.rd-ob-cert-badge { border-color: #DCE6FF; }
.rd-mode-choice { background: #fff; border-radius: 16px; }
.rd-mode-choice:hover { border-color: #1F4FD8; box-shadow: 0 12px 26px -16px rgba(31,79,216,.45); }
.rd-mode-choice:has(input:checked) { border-color: #1F4FD8; background: #EEF3FF; box-shadow: 0 0 0 3px rgba(31,79,216,.14); }
.rd-mode-icon { background: #EEF3FF; color: #1F4FD8; border-radius: 12px; }
.rd-position-choice { border-radius: 14px; }
.rd-position-choice svg { color: #1F4FD8; }
.rd-position-choice:hover, .rd-position-choice.selected { border-color: #1F4FD8; background: #EEF3FF; box-shadow: 0 0 0 3px rgba(31,79,216,.12); }
.rd-form-group input { border-radius: 12px; }
.rd-form-group input:focus { outline: none; border-color: #1F4FD8; box-shadow: 0 0 0 3px rgba(31,79,216,.12); }
/* Registro compacto: debe entrar en una pantalla de computadora */
.rd-welcome-modal { padding: 1.4rem 1.6rem; max-height: calc(100vh - 32px); overflow-y: auto; }
.rd-welcome-modal h3 { font-size: 1.35rem; margin-bottom: .2rem; }
.rd-mode-grid { gap: 10px; margin: .7rem 0 1rem; grid-template-columns: 1fr 1fr !important; }
.rd-welcome-modal label.rd-mode-choice { display: flex !important; flex-direction: row; align-items: center; text-transform: none; letter-spacing: 0; margin: 0; }
.rd-mode-choice { min-height: 0; padding: 11px 14px; gap: 12px; }
.rd-mode-icon { width: 38px; height: 38px; flex: 0 0 38px; }
.rd-mode-icon svg { width: 20px; height: 20px; }
.rd-mode-copy strong { font-size: .95rem; text-transform: none; letter-spacing: 0; display: block; }
@media (max-width: 420px) { .rd-welcome-modal { padding: 1.2rem 1rem; } .rd-mode-icon { display: none; } .rd-welcome-modal label.rd-mode-choice { justify-content: center; padding: 13px 8px; } }
.rd-mode-copy span { display: none; }
.rd-welcome-modal .rd-form-group { margin-bottom: .8rem; }
.rd-welcome-modal .rd-form-group label { font-size: .74rem; margin-bottom: 5px; }
.rd-welcome-modal .rd-form-group input { padding: 11px 13px; }
.rd-welcome-modal .pos-grid { gap: 8px; }
.rd-welcome-modal .pos-btn { flex-direction: row; justify-content: flex-start; min-height: 48px; padding: 8px 10px; gap: 9px; text-align: left; font-size: .8rem; }
.rd-welcome-modal .pos-btn .pi { width: 30px; height: 30px; border-radius: 9px; flex-shrink: 0; }
.rd-welcome-modal .pos-btn .pi svg { width: 17px; height: 17px; }
.rd-welcome-modal .rd-group-members { padding: .8rem; margin-top: 0; margin-bottom: .8rem; }
.rd-welcome-modal .btn-block { padding: 13px; }
/* Pantalla de actividades */
.activities-page { background: #F7F9FD; }
.activities-hero { background: #0A1730; padding: clamp(28px, 6vw, 56px) 1.2rem clamp(56px, 8vw, 80px); }
.activities-hero:after { display: none; }
.activities-hero h1 { margin: 0; font-size: clamp(1.7rem, 4.6vw, 2.7rem); letter-spacing: -0.03em; }
.activity-card { min-height: 0; }
.activity-icon { margin: 0 0 1rem; }
.activity-panel { margin-top: -2.2rem; }
.activity-kicker { color: #BFD0FF; } .activity-kicker:before { background: #7FA3FF; }
.activity-card { border-color: #E2E7F0; border-radius: 22px; box-shadow: 0 18px 40px -28px rgba(10,23,48,.4); }
.activity-card:hover { border-color: #1F4FD8; box-shadow: 0 22px 44px -26px rgba(31,79,216,.45); }
.activity-index, .activity-link { color: #1F4FD8; }
.activity-icon { background: #EEF3FF; color: #1F4FD8; border-radius: 16px; }
.activity-status { color: #0E8A5F; background: #E1F3EC; }
.activity-card h2 { font-family: 'Manrope', sans-serif; font-weight: 800; color: #0A1730; }
.activity-link { border-top-color: #EEF2F9; }
.group-summary { background: #EEF3FF; border-color: #DCE6FF; color: #0A1730; border-radius: 16px; }
.group-summary a { color: #1F4FD8 !important; }
/* Material */
.mat-item { border-radius: 16px; }
.mat-item:hover { border-color: #1F4FD8; box-shadow: 0 14px 30px -22px rgba(31,79,216,.5); }
.mat-ico { background: #EEF3FF; color: #1F4FD8; border-radius: 12px; }
.mat-box h3 { font-family: 'Manrope', sans-serif; font-weight: 800; }
/* Sesiones y accesos de la portada */
.rd-sess > div, .rd-fin a { border-radius: 18px; }
.rd-sess .n { color: #1F4FD8; } .rd-sess .m { background: #EEF3FF; color: #1F4FD8; }
.rd-fin a:hover { border-color: #1F4FD8; }
/* Actividad interactiva y examen */
.memory-card { background: #0A1730; color: #BFD0FF; border-color: #DCE6FF; }
.option-row:hover { border-color: #1F4FD8; }
</style>
