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
/* Portada de la edición */
.ed-hero { background: #0A1730; color: #fff; padding: clamp(36px, 7vw, 84px) 0 clamp(36px, 6vw, 72px); }
.ed-kicker { color: #9FB6F5; font-weight: 700; font-size: .95rem; margin-bottom: 14px; }
.ed-hero h1 { color: #fff; font-size: clamp(1.9rem, 5.4vw, 3.4rem); line-height: 1.08; max-width: 18ch; letter-spacing: -0.035em; }
.ed-by { color: rgba(255,255,255,.62); margin-top: 14px; font-size: 1rem; }
.ed-sessions { list-style: none; margin: clamp(24px, 4vw, 40px) 0 0; padding: 0; max-width: 680px; border-top: 1px solid rgba(255,255,255,.16); }
.ed-sessions li { display: grid; grid-template-columns: 64px 1fr auto; gap: 16px; align-items: baseline; padding: 14px 0; border-bottom: 1px solid rgba(255,255,255,.16); }
.ed-sessions b { font-weight: 800; color: #fff; }
.ed-sessions span { color: rgba(255,255,255,.85); line-height: 1.4; }
.ed-sessions em { font-style: normal; font-size: .82rem; color: #9FB6F5; font-weight: 700; white-space: nowrap; }
.ed-cta { display: flex; gap: 14px 22px; flex-wrap: wrap; align-items: center; margin-top: clamp(24px, 4vw, 36px); }
.ed-link { color: #BFD0FF; font-weight: 700; border-bottom: 1px solid rgba(191,208,255,.4); padding-bottom: 2px; }
@media (max-width: 560px) {
  .ed-sessions li { grid-template-columns: 52px 1fr; row-gap: 2px; padding: 12px 0; }
  .ed-sessions em { grid-column: 2; }
  .ed-cta { flex-direction: column; align-items: stretch; gap: 14px; text-align: center; }
  .ed-cta .rd-btn-primary { justify-content: center; width: 100%; padding: 16px; }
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
.activities-hero { background: radial-gradient(110% 120% at 90% -10%, #1B3C86 0%, #0A1730 60%); }
.activities-hero:after { border-color: rgba(127,163,255,.3); box-shadow: 0 0 0 35px rgba(127,163,255,.05), 0 0 0 70px rgba(127,163,255,.04); }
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
