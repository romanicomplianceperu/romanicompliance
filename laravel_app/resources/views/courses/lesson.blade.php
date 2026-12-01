@extends('layouts.app')

@section('title', $lesson->title.' · '.$course->title)

@section('styles')
.lesson-layout { display: grid; grid-template-columns: 2.2fr 1fr; gap: 2rem; padding: 2.5rem 0; align-items: start; }
.lesson-main h1 { font-size: 1.4rem; margin-bottom: 1.2rem; }
.lesson-video { position: relative; width: 100%; padding-top: 56.25%; background: var(--ink); border-radius: 6px; overflow: hidden; margin-bottom: 1.5rem; }
.lesson-video iframe, .lesson-video video { position: absolute; inset: 0; width: 100%; height: 100%; border: none; }
.lesson-pdf { width: 100%; height: 70vh; border: 1px solid var(--line); border-radius: 6px; margin-bottom: 1.5rem; }
.lesson-progress-line { position: sticky; top: 71px; z-index: 90; height: 4px; background: var(--ivory-dim); }
.lesson-progress-fill { height: 100%; background: linear-gradient(90deg, var(--gold), var(--gold-light)); transition: width 1s cubic-bezier(0.22,1,0.36,1); }
.doc-badge-row { margin-bottom: 10px; }
.doc-badge { display: inline-block; font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; padding: 4px 12px; border-radius: 20px; }
.doc-badge.pdf, .doc-badge.doc, .doc-badge.docx { background: rgba(179,65,59,0.1); color: #B3413B; }
.doc-badge.doc, .doc-badge.docx { background: rgba(41,84,168,0.1); color: #2954A8; }
.doc-badge.xls, .doc-badge.xlsx { background: rgba(31,122,77,0.1); color: #1F7A4D; }
.doc-badge.ppt, .doc-badge.pptx { background: rgba(184,94,42,0.1); color: #B85E2A; }
.lesson-file-link { display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; background: var(--white); border: 1px solid var(--line); border-radius: var(--radius); font-size: 0.85rem; font-weight: 600; color: var(--ink); margin-bottom: 1.5rem; }
.lesson-file-link:hover { border-color: var(--gold); color: var(--gold); }
.lesson-text-content { background: var(--white); border: 1px solid var(--line); border-radius: 6px; padding: 1.8rem; font-size: 0.9rem; line-height: 1.8; color: var(--ink); margin-bottom: 1.5rem; white-space: pre-line; }
.lesson-nav { display: flex; justify-content: space-between; gap: 1rem; margin-top: 1.5rem; }
.lesson-nav a, .lesson-nav button { font-size: 0.82rem; }
.lesson-auto-complete { margin-top: 10px; text-align: right; font-size: 0.76rem; color: #1F7A4D; font-weight: 600; opacity: 0; transition: opacity 0.4s ease; }
.lesson-auto-complete.show { opacity: 1; }

.lesson-sidebar { background: var(--white); border: 1px solid var(--line); border-radius: 10px; padding: 0; position: sticky; top: 90px; overflow: hidden; }
.rdp-panel-head { padding: 1.2rem 1.2rem 1rem; border-bottom: 1px solid var(--line); }
.rdp-sh-title { font-size: 0.9rem; font-weight: 700; color: var(--ink); line-height: 1.3; margin-bottom: 4px; }
.rdp-sh-stat { font-size: 0.72rem; color: var(--slate-light); margin-bottom: 1rem; }
.rdp-progress-label { display: flex; justify-content: space-between; font-size: 0.68rem; color: var(--slate); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; font-weight: 600; }
.rdp-progress-track { background: var(--ivory-dim); border-radius: 20px; height: 8px; overflow: hidden; margin-bottom: 6px; }
.rdp-progress-fill { background: linear-gradient(90deg, var(--gold), var(--gold-light)); height: 100%; transition: width 0.6s cubic-bezier(0.22,1,0.36,1); }
.rdp-progress-sub { font-size: 0.72rem; color: var(--slate-light); }

.rdp-tabs { display: flex; gap: 4px; background: var(--ivory-dim); border-radius: 9px; padding: 4px; margin: 1rem 1.2rem 0; }
.rdp-tab { flex: 1; text-align: center; padding: 9px 4px; border-radius: 6px; font-size: 0.74rem; font-weight: 700; color: var(--slate); cursor: pointer; border: none; background: none; transition: background 0.2s, color 0.2s; }
.rdp-tab.active { background: var(--ink); color: var(--white); }
.rdp-tabpanel { display: none; padding: 1rem 1.2rem 1.4rem; max-height: 480px; overflow-y: auto; }
.rdp-tabpanel.active { display: block; }

.rdp-module { border: 1px solid var(--line); border-radius: 10px; margin-bottom: 8px; overflow: hidden; }
.rdp-module[open] { border-color: var(--gold); box-shadow: 0 4px 16px rgba(11,24,41,0.06); }
.rdp-module summary { list-style: none; cursor: pointer; display: flex; align-items: center; gap: 10px; padding: 12px 12px; user-select: none; background: var(--ivory); }
.rdp-module summary::-webkit-details-marker { display: none; }
.rdp-module-icon { width: 30px; height: 30px; border-radius: 7px; background: var(--gold-pale); color: var(--gold); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.rdp-module-icon svg { width: 15px; height: 15px; }
.rdp-module-head-text { flex: 1; min-width: 0; }
.rdp-module-head-text .t { font-size: 0.82rem; font-weight: 700; color: var(--ink); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.rdp-module-head-text .c { font-size: 0.68rem; color: var(--slate-light); }
.rdp-module-chevron { width: 14px; height: 14px; color: var(--slate-light); transition: transform 0.25s ease; flex-shrink: 0; }
.rdp-module[open] .rdp-module-chevron { transform: rotate(180deg); }
.rdp-module-body { padding: 8px; background: var(--white); }

.rdp-lesson-link { display: flex; align-items: center; gap: 10px; padding: 9px 9px; border-radius: 8px; font-size: 0.82rem; color: var(--ink); border: 1px solid transparent; margin-bottom: 3px; transition: background 0.15s, border-color 0.15s, transform 0.15s; }
.rdp-lesson-link:hover { background: var(--ivory); transform: translateX(2px); }
.rdp-lesson-link.current { background: var(--gold-pale); border-color: var(--gold); font-weight: 700; }
.rdp-lesson-link.done .rdp-lesson-title { color: var(--slate); }
.rdp-lesson-icon { width: 34px; height: 34px; border-radius: 6px; flex-shrink: 0; display: inline-flex; align-items: center; justify-content: center; color: var(--slate-light); background: var(--ivory-dim); }
.rdp-lesson-icon svg { width: 15px; height: 15px; }
.rdp-lesson-link.done .rdp-lesson-icon { color: #1F7A4D; background: rgba(37,150,90,0.1); }
.rdp-lesson-body { flex: 1; min-width: 0; }
.rdp-lesson-title { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block; }
.rdp-lesson-sub { font-size: 0.68rem; color: var(--slate-light); }

.rdp-block-title { display: flex; align-items: center; gap: 8px; font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--slate-light); margin: 1.2rem 0 0.6rem; }
.rdp-extra-link { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 9px; font-size: 0.82rem; color: var(--ink); border: 1px solid var(--line); margin-bottom: 6px; font-weight: 600; }
.rdp-extra-link:hover { border-color: var(--gold); background: var(--gold-pale); }
.rdp-extra-link svg { width: 16px; height: 16px; flex-shrink: 0; color: var(--gold); }

.rdp-resource-card { display: flex; align-items: center; gap: 10px; padding: 11px 12px; border-radius: 10px; border: 1px solid var(--line); margin-bottom: 8px; transition: box-shadow 0.2s, border-color 0.2s; }
.rdp-resource-card:hover { border-color: var(--gold); box-shadow: 0 4px 16px rgba(11,24,41,0.06); }
.rdp-resource-icon { width: 36px; height: 36px; border-radius: 8px; background: var(--gold-pale); color: var(--gold); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.rdp-resource-icon svg { width: 17px; height: 17px; }
.rdp-resource-info { flex: 1; min-width: 0; }
.rdp-resource-info .t { font-size: 0.8rem; font-weight: 700; color: var(--ink); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.rdp-resource-info .m { font-size: 0.68rem; color: var(--slate-light); text-transform: uppercase; }
.rdp-resource-dl { width: 30px; height: 30px; border-radius: 7px; background: var(--ivory-dim); color: var(--ink); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.rdp-resource-dl:hover { background: var(--gold); color: var(--white); }
.rdp-resource-dl svg { width: 15px; height: 15px; }
.rdp-resource-empty { font-size: 0.8rem; color: var(--slate-light); padding: 1rem 0; }

.rdp-notes-title { font-size: 0.8rem; font-weight: 700; color: var(--ink); margin-bottom: 8px; }
.rdp-notes-toolbar { display: flex; gap: 4px; margin-bottom: 6px; }
.rdp-notes-toolbar button { width: 27px; height: 27px; border-radius: 5px; background: var(--ivory-dim); border: 1px solid var(--line); color: var(--slate); font-size: 0.78rem; cursor: pointer; }
.rdp-notes-toolbar button:hover { border-color: var(--gold); color: var(--gold); }
.rdp-notes-box { min-height: 150px; background: var(--white); border: 1px solid var(--line); border-radius: 8px; padding: 10px 12px; font-size: 0.83rem; color: var(--ink); line-height: 1.6; outline: none; }
.rdp-notes-box:focus { border-color: var(--gold); }
.rdp-notes-box:empty::before { content: attr(data-placeholder); color: var(--slate-light); }
.rdp-notes-status { font-size: 0.68rem; color: var(--slate-light); margin-top: 6px; }

.rdp-cert-box { margin: 0 1.2rem 1.4rem; padding-top: 1.2rem; border-top: 1px solid var(--line); }
.rdp-cert-status { display: flex; align-items: center; gap: 10px; padding: 13px 14px; border-radius: 10px; font-size: 0.82rem; font-weight: 700; }
.rdp-cert-status svg { width: 17px; height: 17px; flex-shrink: 0; }
.rdp-cert-locked { background: var(--ivory-dim); color: var(--slate-light); cursor: default; }
.rdp-cert-ready { background: rgba(37,150,90,0.12); color: #1F7A4D; cursor: pointer; font-weight: 800; border: 1px solid rgba(37,150,90,0.3); }
.rdp-cert-ready:hover { background: #1F7A4D; color: var(--white); }
.rdp-cert-pulse { animation: rdpCertPulse 2.4s ease-in-out infinite; }
.rdp-cert-pulse:hover { animation-play-state: paused; }
@keyframes rdpCertPulse { 0%, 100% { box-shadow: 0 0 0 0 rgba(31,122,77,0.25); } 50% { box-shadow: 0 0 0 7px rgba(31,122,77,0); } }
.rdp-change-sector { display: block; width: 100%; margin-top: 10px; background: none; border: none; font-size: 0.74rem; color: var(--slate-light); font-weight: 600; cursor: pointer; text-align: center; }
.rdp-change-sector:hover { color: var(--gold); text-decoration: underline; }
.rdp-cert-hint { font-size: 0.7rem; color: var(--slate-light); text-align: center; margin-top: 8px; }
.rdp-cert-done { background: rgba(37,150,90,0.1); color: #1F7A4D; }

.lesson-drawer-toggle { display: none; }
.lesson-drawer-backdrop { display: none; }

/* Floating "take the quiz / get certified" CTA */
.floating-quiz-cta { position: fixed; left: 22px; bottom: 22px; z-index: 190; display: flex; align-items: center; gap: 10px; background: linear-gradient(135deg, var(--gold-light), var(--gold)); color: var(--ink); padding: 13px 18px 13px 16px; border-radius: 50px; box-shadow: 0 16px 36px rgba(184,154,86,0.4); text-decoration: none; font-weight: 700; font-size: 0.82rem; animation: fqcPulse 2.8s ease-in-out infinite; transition: transform 0.2s ease, box-shadow 0.2s ease; }
.floating-quiz-cta:hover { transform: translateY(-3px); box-shadow: 0 20px 44px rgba(184,154,86,0.5); animation-play-state: paused; }
.floating-quiz-cta .fqc-icon { width: 30px; height: 30px; border-radius: 50%; background: rgba(11,24,41,0.12); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.floating-quiz-cta .fqc-icon svg { width: 16px; height: 16px; }
.floating-quiz-cta .fqc-text { display: flex; flex-direction: column; line-height: 1.25; }
.floating-quiz-cta .fqc-text small { font-weight: 500; opacity: 0.75; font-size: 0.68rem; }
.floating-quiz-close { position: absolute; top: -7px; right: -7px; width: 20px; height: 20px; border-radius: 50%; background: var(--ink); color: var(--white); border: 2px solid var(--white); font-size: 0.66rem; line-height: 1; cursor: pointer; display: flex; align-items: center; justify-content: center; }
@keyframes fqcPulse { 0%, 100% { box-shadow: 0 16px 36px rgba(184,154,86,0.4); } 50% { box-shadow: 0 16px 44px rgba(184,154,86,0.65); } }
@media (max-width: 640px) { .floating-quiz-cta { left: 14px; bottom: 14px; padding: 11px 16px 11px 14px; } .floating-quiz-cta .fqc-text small { display: none; } }

@media (max-width: 960px) {
  .lesson-layout { grid-template-columns: 1fr; padding: 1.5rem 16px; gap: 1.2rem; }
  .lesson-main { order: 1; }
  .lesson-pdf { height: 55vh; }
  .lesson-nav { flex-wrap: wrap; }

  .lesson-sidebar { position: fixed; top: 0; right: 0; bottom: 0; width: 90%; max-width: 380px; max-height: 100vh; z-index: 150; transform: translateX(100%); transition: transform 0.3s ease, box-shadow 0.3s ease; box-shadow: none; border-radius: 0; border-left: none; display: flex; flex-direction: column; overflow-y: auto; }
  .lesson-sidebar.open { transform: translateX(0); box-shadow: -8px 0 30px rgba(0,0,0,0.2); }

  .lesson-drawer-backdrop { display: none; position: fixed; inset: 0; background: rgba(11,24,41,0.5); z-index: 140; }
  .lesson-drawer-backdrop.open { display: block; }

  .lesson-drawer-toggle { display: flex; align-items: center; gap: 8px; padding: 10px 16px; margin: 0 0 1rem auto; background: var(--ink); color: var(--white); border: none; border-radius: 30px; font-size: 0.8rem; font-weight: 600; cursor: pointer; }
  .lesson-drawer-toggle svg { width: 16px; height: 16px; }
}

/* ---- Interactive lesson types: cards / formulas / matrix builder / balance / glossary / memory ---- */
.ix-intro { font-size: 0.9rem; color: var(--slate); line-height: 1.75; margin-bottom: 1.4rem; }
.ix-card-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 14px; margin-bottom: 1.5rem; }
.ix-card { background: var(--white); border: 1px solid var(--line); border-radius: 10px; padding: 1.3rem; transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s; }
.ix-card:hover { transform: translateY(-3px); box-shadow: 0 10px 26px rgba(11,24,41,0.08); border-color: var(--gold); }
.ix-card .icon { display: block; margin-bottom: 10px; }
.ix-card .icon svg { width: 22px; height: 22px; color: var(--gold); }
.ix-card .icon.icon-emoji { font-size: 1.7rem; line-height: 1; }
.ix-card .tag { display: inline-block; font-size: 0.62rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 3px 9px; border-radius: 20px; margin-bottom: 8px; }
.ix-card .tag.gold { background: var(--gold-pale); color: var(--gold); }
.ix-card .tag.green { background: rgba(31,122,77,0.1); color: #1F7A4D; }
.ix-card .tag.red { background: rgba(179,65,59,0.1); color: #B3413B; }
.ix-card .tag.ink { background: rgba(11,24,41,0.06); color: var(--ink); }
.ix-card h4 { font-size: 0.95rem; margin-bottom: 6px; color: var(--ink); }
.ix-card[data-sector].ix-card-mine { border-color: var(--gold); box-shadow: 0 10px 26px rgba(184,154,86,0.2); position: relative; }
.ix-card-mine-ribbon { position: absolute; top: -9px; right: 12px; background: var(--gold); color: var(--ink); font-size: 0.6rem; font-weight: 800; letter-spacing: 0.05em; padding: 3px 9px; border-radius: 20px; }
.ix-sector-banner { display: flex; align-items: center; gap: 10px; background: var(--gold-pale); border: 1px solid rgba(184,154,86,0.35); border-radius: 8px; padding: 10px 14px; font-size: 0.82rem; color: var(--ink); margin-bottom: 1.2rem; }
.ix-sector-banner strong { color: var(--gold); }

/* Subject-type selector (dropdown) */
.ss-wrap { background: var(--white); border: 1px solid var(--line); border-radius: 10px; padding: 1.5rem; margin-bottom: 1.2rem; }
.ss-wrap label { display: block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--slate-light); margin-bottom: 8px; }
.ss-select { width: 100%; padding: 12px 14px; border: 1px solid var(--line); border-radius: var(--radius); font-size: 0.9rem; color: var(--ink); background: var(--white); margin-bottom: 12px; }
.ss-select:focus { border-color: var(--gold); outline: none; }
.ss-confirm { display: flex; align-items: center; gap: 8px; background: rgba(31,122,77,0.1); color: #1F7A4D; border-radius: 8px; padding: 10px 14px; font-size: 0.82rem; font-weight: 600; margin-top: 10px; }
.ss-note { font-size: 0.76rem; color: var(--slate-light); margin-top: 8px; }

/* Source / citation links */
.sl-source-row a, .sl-citation a { color: var(--gold); font-weight: 700; text-decoration: none; }
.sl-source-row a:hover, .sl-citation a:hover { text-decoration: underline; }
.sl-source-link-icon { display: inline-block; margin-left: 4px; font-size: 0.72rem; }
.ix-card p { font-size: 0.82rem; color: var(--slate); line-height: 1.6; }

.ix-formula-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 1.6rem; }
.ix-formula-box { background: linear-gradient(160deg, var(--ink) 0%, var(--ink-light) 100%); border-radius: 12px; padding: 1.6rem; text-align: center; color: var(--white); box-shadow: 0 12px 30px rgba(11,24,41,0.18); }
.ix-formula-box .lbl { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; color: var(--gold-light); margin-bottom: 10px; }
.ix-formula-box .eq { font-family: var(--serif); font-size: 1.9rem; font-weight: 700; margin-bottom: 10px; }
.ix-formula-box .note { font-size: 0.76rem; color: rgba(255,255,255,0.6); line-height: 1.6; }

.ix-table-wrap { overflow-x: auto; margin-bottom: 1.6rem; border-radius: 10px; border: 1px solid var(--line); }
.ix-table { width: 100%; border-collapse: collapse; font-size: 0.82rem; }
.ix-table th { background: var(--ink); color: var(--white); text-align: left; padding: 10px 14px; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.04em; }
.ix-table td { padding: 10px 14px; border-top: 1px solid var(--line); }
.ix-table tr.level-bajo td:first-child, .ix-table tr.level-bajo .lvl-pill { color: #1F7A4D; }
.ix-table tr.level-medio .lvl-pill { color: #8A6D1E; }
.ix-table tr.level-alto .lvl-pill { color: #B3413B; }
.ix-table .lvl-pill { font-weight: 700; }
.ix-table tr.level-bajo { background: rgba(31,122,77,0.05); }
.ix-table tr.level-medio { background: rgba(184,148,46,0.07); }
.ix-table tr.level-alto { background: rgba(179,65,59,0.06); }

.ix-example { background: var(--white); border: 1px solid var(--line); border-radius: 10px; padding: 1.4rem; margin-bottom: 1.6rem; }
.ix-example h4 { font-size: 0.85rem; margin-bottom: 12px; color: var(--gold); text-transform: uppercase; letter-spacing: 0.04em; font-size: 0.72rem; font-weight: 700; }
.ix-step { display: flex; align-items: center; gap: 12px; padding: 9px 0; border-bottom: 1px dashed var(--line); font-size: 0.85rem; }
.ix-step:last-child { border-bottom: none; }
.ix-step .num { width: 24px; height: 24px; border-radius: 50%; background: var(--ink); color: var(--white); font-size: 0.72rem; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.ix-step .txt { flex: 1; color: var(--ink); }
.ix-step .val { font-weight: 700; color: var(--gold); white-space: nowrap; }

.ix-bars { display: flex; flex-direction: column; gap: 12px; margin-bottom: 1.4rem; }
.ix-bar-row { display: grid; grid-template-columns: 90px 1fr 50px; align-items: center; gap: 10px; font-size: 0.82rem; }
.ix-bar-label { font-weight: 700; }
.ix-bar-track { background: var(--ivory-dim); border-radius: 20px; height: 22px; overflow: hidden; }
.ix-bar-fill { height: 100%; border-radius: 20px; display: flex; align-items: center; justify-content: flex-end; padding-right: 8px; color: var(--white); font-size: 0.7rem; font-weight: 700; transition: width 1s cubic-bezier(0.22,1,0.36,1); }
.ix-bar-fill.red { background: #B3413B; }
.ix-bar-fill.amber { background: #B8942E; }
.ix-bar-fill.green { background: #1F7A4D; }

/* Glossary */
.gl-search { width: 100%; padding: 10px 14px; border: 1px solid var(--line); border-radius: var(--radius); font-size: 0.85rem; margin-bottom: 1.2rem; }
.gl-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 10px; }
.gl-term-card { background: var(--white); border: 1px solid var(--line); border-radius: 8px; padding: 14px 12px; text-align: center; cursor: pointer; transition: transform 0.15s, border-color 0.15s, box-shadow 0.15s; }
.gl-term-card:hover { transform: translateY(-2px); border-color: var(--gold); box-shadow: 0 8px 20px rgba(11,24,41,0.08); }
.gl-term-card .icon { display: block; font-size: 1.3rem; margin-bottom: 4px; }
.gl-term-card .t { font-family: var(--serif); font-size: 1.05rem; font-weight: 700; color: var(--ink); }
.gl-term-card .s { font-size: 0.68rem; color: var(--slate-light); margin-top: 2px; }
.gl-confuse { background: var(--gold-pale); border-radius: 8px; padding: 12px 14px; font-size: 0.82rem; color: var(--ink); }
.gl-confuse strong { color: var(--gold); }

/* Tool links (real official search tools) */
.tl-grid { display: grid; gap: 12px; }
.tl-card { display: flex; align-items: flex-start; gap: 14px; background: var(--white); border: 1.5px solid var(--line); border-radius: 12px; padding: 1.2rem 1.4rem; text-decoration: none; transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s; }
.tl-card:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(11,24,41,0.1); }
.tl-card.red { border-left: 4px solid #B3413B; }
.tl-card.gold { border-left: 4px solid var(--gold); }
.tl-card.ink { border-left: 4px solid var(--ink); }
.tl-icon { font-size: 1.6rem; flex-shrink: 0; }
.tl-body { flex: 1; min-width: 0; }
.tl-body h4 { font-size: 0.98rem; color: var(--ink); margin-bottom: 4px; }
.tl-body p { font-size: 0.82rem; color: var(--slate); line-height: 1.55; }
.tl-cta { flex-shrink: 0; font-size: 0.76rem; font-weight: 700; color: var(--gold); white-space: nowrap; align-self: center; }

/* Glossary — centered modal, list format */
.gl-list-modal { max-width: 640px; }
.gl-list { max-height: 60vh; overflow-y: auto; margin-top: 0.5rem; }
.gl-list-item { padding: 16px 4px; border-bottom: 1px solid var(--line); border-radius: 8px; transition: background 0.4s ease; scroll-margin-top: 10px; }
.gl-list-item:last-child { border-bottom: none; }
.gl-list-item.flash { background: var(--gold-pale); }
.gl-list-head { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
.gl-list-icon { font-size: 1.3rem; flex-shrink: 0; }
.gl-list-term { font-family: var(--serif); font-size: 1.05rem; font-weight: 700; color: var(--ink); }
.gl-list-short { font-size: 0.72rem; color: var(--slate-light); }
.gl-list-def { font-size: 0.85rem; color: var(--slate); line-height: 1.65; margin-bottom: 8px; }

/* Screening search (practice tool) */
.sc-search-box { display: flex; gap: 10px; margin-bottom: 1rem; }
.sc-search-box input { flex: 1; padding: 13px 16px; border: 1.5px solid var(--line); border-radius: 8px; font-size: 0.92rem; }
.sc-search-box input:focus { border-color: var(--gold); outline: none; }
.sc-search-box button { padding: 13px 22px; border-radius: 8px; border: none; background: var(--ink); color: var(--white); font-weight: 700; font-size: 0.85rem; cursor: pointer; flex-shrink: 0; }
.sc-search-box button:hover { background: var(--gold); }
.sc-disclaimer { font-size: 0.76rem; color: var(--slate-light); background: var(--ivory); border-radius: 8px; padding: 10px 14px; line-height: 1.6; margin-bottom: 1.2rem; }
.sc-result { display: none; border-radius: 12px; padding: 1.3rem 1.5rem; margin-bottom: 1rem; }
.sc-result.show { display: block; }
.sc-result.hit { background: rgba(179,65,59,0.06); border: 1.5px solid rgba(179,65,59,0.3); }
.sc-result.miss { background: rgba(31,122,77,0.06); border: 1.5px solid rgba(31,122,77,0.25); }
.sc-result-title { font-size: 0.95rem; font-weight: 800; margin-bottom: 8px; }
.sc-result.hit .sc-result-title { color: #B3413B; }
.sc-result.miss .sc-result-title { color: #1F7A4D; }
.sc-result-body { font-size: 0.85rem; color: var(--ink); line-height: 1.65; }
.sc-result-list-tag { display: inline-block; font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; background: rgba(179,65,59,0.12); color: #B3413B; padding: 4px 10px; border-radius: 20px; margin-bottom: 8px; }
.sc-result-reminder { margin-top: 10px; padding-top: 10px; border-top: 1px dashed rgba(11,24,41,0.15); font-size: 0.8rem; color: var(--slate); font-style: italic; }
.sc-examples { font-size: 0.76rem; color: var(--slate-light); margin-top: 6px; }
.sc-examples button { background: none; border: none; color: var(--gold); font-weight: 600; cursor: pointer; text-decoration: underline; font-size: 0.76rem; padding: 0 2px; }

/* GAFI jurisdictions map (by region) */
.gm-legend { display: flex; flex-wrap: wrap; gap: 14px; margin-bottom: 1.3rem; font-size: 0.78rem; color: var(--slate); }
.gm-legend span { display: inline-flex; align-items: center; gap: 6px; }
.gm-legend .dot { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
.gm-legend .dot.red { background: #B3413B; }
.gm-legend .dot.amber { background: #B8942E; }
.gm-map-wrap { background: var(--white); border: 1px solid var(--line); border-radius: 12px; padding: 1rem; margin-bottom: 1.2rem; }
.gm-map { width: 100%; height: auto; display: block; }
.gm-ocean { fill: var(--ivory-dim); }
.gm-grid line { stroke: rgba(11,24,41,0.05); stroke-width: 1; }
.gm-continents ellipse { fill: rgba(11,24,41,0.08); stroke: rgba(11,24,41,0.12); stroke-width: 1; }
.gm-marker { cursor: pointer; }
.gm-dot { transition: r 0.15s ease; }
.gm-marker.red .gm-dot { fill: #B3413B; }
.gm-marker.amber .gm-dot { fill: #B8942E; }
.gm-pulse { transform-box: fill-box; transform-origin: center; }
.gm-marker.red .gm-pulse { fill: rgba(179,65,59,0.25); animation: gmPulse 2.2s ease-out infinite; }
.gm-marker.amber .gm-pulse { fill: rgba(184,148,46,0.25); animation: gmPulse 2.2s ease-out infinite; }
.gm-marker:hover .gm-dot, .gm-marker.active .gm-dot { r: 8; }
.gm-label { font-size: 13px; font-weight: 700; fill: var(--ink); paint-order: stroke; stroke: var(--white); stroke-width: 3px; stroke-linejoin: round; pointer-events: none; }
@keyframes gmPulse { 0% { transform: scale(0.5); opacity: 0.9; } 100% { transform: scale(1.6); opacity: 0; } }
@media (max-width: 640px) { .gm-label { font-size: 16px; } }
.gm-detail { background: var(--gold-pale); border-radius: 10px; padding: 1rem 1.2rem; font-size: 0.85rem; color: var(--ink); line-height: 1.6; margin-bottom: 1rem; display: none; }
.gm-detail.show { display: block; }
.gm-detail strong { display: block; margin-bottom: 4px; font-size: 0.92rem; }
.gm-disclaimer { font-size: 0.76rem; color: var(--slate-light); background: var(--ivory); border-radius: 8px; padding: 10px 14px; line-height: 1.6; }
.gm-disclaimer a { color: var(--gold); font-weight: 700; text-decoration: none; }
.gm-disclaimer a:hover { text-decoration: underline; }

/* Interactive slide (word-reveal + citations) */
.sl-deck { background: var(--white); border: 1px solid var(--line); border-radius: 12px; padding: 1.7rem; margin-bottom: 1.5rem; }
.sl-progress { height: 4px; background: var(--ivory-dim); border-radius: 20px; overflow: hidden; margin-bottom: 1.5rem; }
.sl-progress-fill { height: 100%; width: 0%; background: linear-gradient(90deg, var(--gold), var(--gold-light)); transition: width 0.4s ease; }
.sl-viewport { position: relative; min-height: 190px; }
.sl-slide { display: none; }
.sl-slide.active { display: block; }
.sl-num { font-size: 0.68rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: var(--gold); margin-bottom: 8px; }
.sl-heading { font-family: var(--serif); font-size: 1.25rem; color: var(--ink); margin-bottom: 14px; }
.sl-text { font-size: 1.02rem; line-height: 2; color: var(--ink); }
.sl-word { display: inline-block; opacity: 0; transform: translateY(6px); animation: slWordIn 0.4s ease forwards; }
.sl-word.hi { color: var(--gold); font-weight: 700; }
@keyframes slWordIn { to { opacity: 1; transform: none; } }
.sl-citation { display: flex; gap: 10px; align-items: flex-start; margin-top: 1.3rem; padding: 12px 14px; background: var(--gold-pale); border-radius: 8px; font-size: 0.82rem; color: var(--ink); line-height: 1.55; }
.sl-citation-icon { font-size: 1.05rem; flex-shrink: 0; }
.sl-nav { display: flex; align-items: center; justify-content: space-between; margin-top: 1.5rem; gap: 10px; }
.sl-btn { padding: 9px 16px; border-radius: 20px; border: 1px solid var(--line); background: var(--white); font-size: 0.8rem; font-weight: 600; color: var(--ink); cursor: pointer; }
.sl-btn:disabled { opacity: 0.35; cursor: not-allowed; }
.sl-btn.primary { background: var(--ink); color: var(--white); border-color: var(--ink); }
.sl-dots { display: flex; gap: 6px; }
.sl-dot { width: 8px; height: 8px; border-radius: 50%; background: var(--line); cursor: pointer; border: none; padding: 0; }
.sl-dot.active { background: var(--gold); width: 20px; border-radius: 5px; }
.sl-sources { margin-top: 0.3rem; }
.sl-source-row { display: flex; gap: 10px; padding: 10px 0; border-bottom: 1px dashed var(--line); font-size: 0.82rem; color: var(--slate); line-height: 1.5; }
.sl-source-row:last-child { border-bottom: none; }
.sl-source-icon { flex-shrink: 0; }

/* Memory game */
.mg-status { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; font-size: 0.8rem; color: var(--slate); }
.mg-status button { font-size: 0.76rem; font-weight: 600; color: var(--gold); background: none; border: 1px solid var(--gold); border-radius: 20px; padding: 6px 14px; cursor: pointer; }
.mg-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
@media (max-width: 560px) { .mg-grid { grid-template-columns: repeat(3, 1fr); } }
.mg-card { aspect-ratio: 4/3; perspective: 800px; cursor: pointer; }
.mg-card-inner { position: relative; width: 100%; height: 100%; transition: transform 0.5s; transform-style: preserve-3d; }
.mg-card.flipped .mg-card-inner, .mg-card.matched .mg-card-inner { transform: rotateY(180deg); }
.mg-face { position: absolute; inset: 0; border-radius: 8px; display: flex; align-items: center; justify-content: center; text-align: center; padding: 6px; backface-visibility: hidden; font-size: 0.72rem; font-weight: 600; line-height: 1.3; }
.mg-front { background: var(--ink); color: var(--gold-light); font-size: 1.3rem; }
.mg-back { background: var(--white); border: 1.5px solid var(--gold); color: var(--ink); transform: rotateY(180deg); flex-direction: column; gap: 4px; }
.mg-icon { font-size: 1.3rem; line-height: 1; }
.mg-card.matched .mg-back { background: rgba(31,122,77,0.1); border-color: #1F7A4D; color: #1F7A4D; }
.mg-win { text-align: center; padding: 1.4rem; background: rgba(31,122,77,0.08); border: 1px solid rgba(31,122,77,0.3); border-radius: 10px; margin-top: 1rem; display: none; }
.mg-win.show { display: block; }
.mg-win h4 { color: #1F7A4D; font-size: 1rem; margin-bottom: 4px; }
.mg-win p { font-size: 0.82rem; color: var(--slate); }

/* Drag & drop matrix builder */
.dd-instructions { background: var(--gold-pale); border-radius: 8px; padding: 12px 16px; font-size: 0.82rem; color: var(--ink); margin-bottom: 1.2rem; }
.dd-pool { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 1.6rem; min-height: 46px; padding: 12px; border: 1.5px dashed var(--line); border-radius: 10px; }
.dd-chip { background: var(--white); border: 1.5px solid var(--ink); border-radius: 20px; padding: 8px 16px; font-size: 0.8rem; font-weight: 600; color: var(--ink); cursor: grab; user-select: none; transition: opacity 0.15s, transform 0.15s; }
.dd-chip:active { cursor: grabbing; }
.dd-chip.placed-correct { border-color: #1F7A4D; color: #1F7A4D; background: rgba(31,122,77,0.08); cursor: default; }
.dd-chip.placed-wrong { border-color: #B3413B; color: #B3413B; background: rgba(179,65,59,0.08); }
.dd-zones { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px; }
.dd-zone { border: 1.5px dashed var(--line); border-radius: 10px; padding: 12px; min-height: 100px; background: var(--white); transition: border-color 0.15s, background 0.15s; }
.dd-zone.dragover { border-color: var(--gold); background: var(--gold-pale); }
.dd-zone h5 { font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; color: var(--slate); margin-bottom: 8px; }
.dd-zone .dd-chip { display: block; margin-bottom: 6px; text-align: center; }
.dd-feedback { margin-top: 1rem; font-size: 0.82rem; color: var(--slate); text-align: center; }
.dd-reset { margin-top: 12px; font-size: 0.76rem; font-weight: 600; color: var(--gold); background: none; border: 1px solid var(--gold); border-radius: 20px; padding: 6px 14px; cursor: pointer; display: block; margin-left: auto; }
.course-activity-card { position: relative; background: linear-gradient(145deg,#f8f4e8,#fff); border: 1px solid #ded5bf; border-radius: 18px; padding: clamp(1rem,3vw,2rem); box-shadow: 0 14px 32px rgba(11,24,41,.08); }
.course-activity-card .ix-intro { padding: 1rem 1.2rem; border-left: 3px solid var(--gold); background: rgba(255,255,255,.7); border-radius: 0 10px 10px 0; }
.activity-question { background: var(--white); border: 1px solid #e5e1d8; border-radius: 14px; padding: 1.2rem; margin: 1rem 0; box-shadow: 0 5px 15px rgba(11,24,41,.04); }
.activity-question strong { display:block; color:var(--ink); font-size:.78rem; letter-spacing:.08em; text-transform:uppercase; margin-bottom:.55rem; }
.activity-question p { color:var(--ink); line-height:1.6; }
.activity-actions, .activity-order { display: flex; flex-wrap: wrap; gap: .65rem; margin-top: 1rem; }
.activity-actions button { min-width:120px; border:1px solid #d7d1c2; border-radius:999px; background:#fff; color:var(--ink); padding:.7rem 1rem; cursor:pointer; font-weight:700; transition:.18s ease; }
.activity-actions button:hover, .activity-actions button.active { border-color:var(--gold); background:var(--gold-pale); transform:translateY(-1px); }
.activity-order { display:grid; gap:.55rem; }
.activity-order-row { display:grid; grid-template-columns:1fr auto; align-items:center; gap:.8rem; padding:.7rem .8rem; border:1px solid #e5e1d8; border-radius:10px; background:#fff; }
.activity-order-row.moving { animation: activityMove .35s ease; border-color:var(--gold); background:var(--gold-pale); }
@keyframes activityMove { 0% { transform:translateY(0); opacity:.65; } 50% { transform:translateY(-4px); opacity:1; } 100% { transform:translateY(0); } }
.activity-order-row span { color:var(--ink); font-size:.88rem; }
.activity-order-controls { display:flex; gap:.35rem; }
.activity-order-controls button { width:32px; height:32px; border:1px solid #d7d1c2; border-radius:8px; background:#fff; color:var(--gold); cursor:pointer; font-weight:800; }
.activity-order-controls button:hover { background:var(--gold-pale); }
.activity-feedback { display: block; margin-top: .8rem; color: var(--slate); font-weight:600; }
.course-glossary { position: fixed; z-index: 1200; inset: 8vh 5vw; max-width: 700px; margin: auto; padding: 1.5rem; overflow: auto; background: var(--white); border: 1px solid var(--line); border-radius: 14px; box-shadow: 0 20px 60px rgba(0,0,0,.25); }
.course-glossary input { width: 100%; padding: .7rem; margin: .8rem 0; border: 1px solid var(--line); border-radius: 8px; }
.course-glossary article { padding: .8rem 0; border-bottom: 1px solid var(--line); }
.course-glossary article strong { color:var(--ink); }
.activity-memory-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:.65rem; margin-top:1rem; }
.memory-card { aspect-ratio:1.25; border:1px solid #d7d1c2; border-radius:12px; background:#0b1829; color:#d9bd78; display:grid; place-items:center; cursor:pointer; font-size:1.3rem; transition:.2s ease; }
.memory-card:hover { transform:translateY(-2px); box-shadow:0 8px 16px rgba(11,24,41,.16); }
.memory-card.revealed, .memory-card.matched { background:#fff8e5; color:var(--ink); border-color:var(--gold); }
.memory-card.matched { box-shadow:0 0 0 3px rgba(31,122,77,.12); }
.fillblank-list { display:grid; gap:.75rem; margin-top:1rem; }
.fillblank-item { display:flex; flex-wrap:wrap; align-items:center; gap:.45rem; color:var(--ink); line-height:1.6; }
.fillblank-item select { appearance:none; -webkit-appearance:none; min-width:125px; padding:.5rem 2rem .5rem .75rem; border:1px solid #d7d1c2; border-radius:999px; background:#fff8e5; color:var(--ink); font-weight:700; cursor:pointer; }
.fillblank-item select:focus { outline:2px solid rgba(184,154,86,.35); border-color:var(--gold); }
@media(max-width:560px){.activity-memory-grid{grid-template-columns:repeat(4,1fr);gap:.4rem}.memory-card{font-size:1rem}}
/* Ejercicios: sin zoom accidental al tocar, tarjetas que giran y pasos explicados */
.course-activity-card, .course-activity-card button { touch-action: manipulation; -webkit-tap-highlight-color: transparent; }
.course-activity-card { overflow-x: clip; }
.activity-actions button.ok { background: #E1F3EC; border-color: #0E8A5F; color: #0B6B49; }
.activity-actions button.bad { background: #FBEBE9; border-color: #C0362C; color: #9B2A22; }
.activity-order-row { align-items: center; }
.activity-order-row .o-tx { display: block; min-width: 0; }
.activity-order-row .o-tx b { display: block; font-size: .95rem; color: var(--ink); }
.activity-order-row .o-tx small { display: block; margin-top: 2px; color: var(--slate); font-size: .8rem; line-height: 1.45; font-weight: 400; }
.activity-order-row.good { border-color: #0E8A5F; background: #F1FAF6; }
.activity-order-controls button { width: 40px; height: 40px; }
.activity-order-prompt { margin-bottom: .2rem; }
.mem-bar { display: flex; align-items: center; gap: 12px; margin-top: .9rem; font-size: .88rem; font-weight: 700; color: var(--ink); }
.mem-bar .mem-reset { margin-left: auto; padding: 6px 14px; border: 1px solid #cfd8ea; border-radius: 999px; background: #fff; color: var(--ink); font-weight: 700; font-size: .82rem; cursor: pointer; touch-action: manipulation; }
.mem-front i { font-size: .66rem !important; font-weight: 800; letter-spacing: 0; opacity: 1 !important; text-align: center; padding: 0 2px; }
.mem.concept .mem-front { background: #1F4FD8; color: #fff; }
.mem.meaning .mem-front { background: #E4ECFB; color: #1F4FD8; border: 1.5px dashed #9DB5EB; }
.mem.concept .mem-back, .mem.meaning .mem-back { flex-direction: column; gap: 4px; }
.mem.wrong .mem-back { background: #FDECEC; border-color: #D64545; color: #9A2B2B; }
.mem.wrong .mem-in { animation: memShake .4s; }
@keyframes memShake { 0%,100% { translate: 0 0; } 25% { translate: -4px 0; } 75% { translate: 4px 0; } }
.mem.matched .mem-back::after { content: '✓'; position: absolute; bottom: 3px; right: 6px; color: #0E8A5F; font-weight: 800; font-size: .75rem; }
.mem .mem-back { hyphens: manual !important; overflow-wrap: anywhere !important; word-break: normal; font-size: .7rem; padding: 4px 4px 14px; }
.mem.concept .mem-back { border-color: #1F4FD8; }
.mem.meaning .mem-back { border-color: #9DB5EB; }
.activity-order-row.bad { border-color: #D64545; background: #FDF1F1; }
.activity-feedback.bad { color: #B3303A; }
.activity-feedback.ok { color: #0E8A5F; }
.mem-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .6rem; margin-top: 1rem; }
.mem { perspective: 800px; aspect-ratio: .86; border: 0; padding: 0; background: none; cursor: pointer; min-width: 0; user-select: none; -webkit-user-select: none; }
.mem-in { position: relative; display: block; width: 100%; height: 100%; transition: transform .5s cubic-bezier(.4,.2,.2,1); transform-style: preserve-3d; }
.mem.flip .mem-in, .mem.matched .mem-in { transform: rotateY(180deg); }
.mem-f { position: absolute; inset: 0; display: grid; place-items: center; border-radius: 12px; backface-visibility: hidden; -webkit-backface-visibility: hidden; overflow: hidden; }
.mem-front { background: var(--ink); color: var(--gold-light, #7FA3FF); box-shadow: 0 6px 14px rgba(11,24,41,.18); }
.mem-front i { font-style: normal; font-size: 1.6rem; font-weight: 800; opacity: .85; }
.mem-back { position: absolute; transform: rotateY(180deg); background: #fff; color: var(--ink); border: 1.5px solid var(--gold); padding: 6px; text-align: center; font-weight: 700; font-size: .72rem; line-height: 1.25; hyphens: auto; overflow-wrap: anywhere; }
.mem.matched .mem-back { background: #F1FAF6; border-color: #0E8A5F; }
@media (min-width: 640px) { .mem-back { font-size: .85rem; } .mem { aspect-ratio: 1; } }
@endsection

@section('content')
@if(isset($course) && $course->usesModernTheme())
  @include('courses._modern-theme')
@endif
<div class="lesson-progress-line"><div class="lesson-progress-fill" id="lessonProgressFill" style="width:0%" data-pct="{{ $progressPercent }}"></div></div>
<div class="lesson-drawer-backdrop" id="lessonDrawerBackdrop" onclick="lessonToggleDrawer()"></div>
<div class="wrap lesson-layout">
  <div class="lesson-main">
    <button type="button" class="lesson-drawer-toggle" onclick="lessonToggleDrawer()">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
      Contenido del curso
    </button>
    <div class="course-hero-category" style="color:var(--gold)">{{ $course->title }}</div>
    <h1>{{ $lesson->title }}</h1>

    @if($lesson->type === 'video' && $lesson->embedUrl())
      <div class="lesson-video">
        <iframe src="{{ $lesson->embedUrl() }}" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
      </div>
    @elseif($lesson->type === 'pdf' && $lesson->file_path)
      <div class="doc-badge-row"><span class="doc-badge pdf">Documento PDF</span></div>
      {{-- Visor propio (PDF.js): se ve dentro de la página también en celulares, donde el visor del navegador solo ofrece «Abrir». --}}
      <div class="pdfv" id="pdfv" data-src="{{ route('lessons.resource', $lesson) }}"><div class="pdfv-msg">Cargando documento…</div></div>
      <noscript><iframe src="{{ route('lessons.resource', $lesson) }}" class="lesson-pdf"></iframe></noscript>
      <a href="{{ route('lessons.resource', [$lesson, 'descargar' => 1]) }}" download data-no-loader class="lesson-file-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px;"><path d="M12 4v11m0 0l4-4m-4 4l-4-4M5 19h14"/></svg>
        Descargar PDF
      </a>
      <style>
        .pdfv { background: #EEF2F9; border: 1px solid var(--line); border-radius: 12px; padding: 10px; max-height: 80vh; overflow-y: auto; -webkit-overflow-scrolling: touch; }
        .pdfv-page { background: #fff; margin: 0 auto 10px; box-shadow: 0 2px 12px rgba(10,23,48,.12); width: 100%; position: relative; }
        .pdfv-page canvas { display: block; width: 100%; height: 100%; }
        .pdfv-msg { padding: 2rem 1rem; text-align: center; color: var(--slate); font-size: .9rem; }
        .pdfv-count { position: sticky; top: 0; z-index: 2; width: max-content; margin: 0 0 8px auto; padding: 3px 10px; border-radius: 999px; background: rgba(10,23,48,.78); color: #fff; font-size: .72rem; font-weight: 700; }
        @media (max-width: 960px) { .pdfv { max-height: 75vh; padding: 6px; } }
      </style>
      <script src="{{ asset('vendor/pdfjs/pdf.min.js') }}"></script>
      <script>
      (function () {
        const box = document.getElementById('pdfv'); if (!box) return;
        const url = box.dataset.src;
        const fallback = () => { box.outerHTML = '<iframe src="' + url + '" class="lesson-pdf"></iframe>'; };
        if (!window.pdfjsLib) { fallback(); return; }
        pdfjsLib.GlobalWorkerOptions.workerSrc = @json(asset('vendor/pdfjs/pdf.worker.min.js'));
        pdfjsLib.getDocument({ url: url, withCredentials: true }).promise.then(async (pdf) => {
          box.innerHTML = '';
          const count = document.createElement('div'); count.className = 'pdfv-count'; count.textContent = pdf.numPages + (pdf.numPages === 1 ? ' página' : ' páginas'); box.appendChild(count);
          const items = [];
          for (let n = 1; n <= pdf.numPages; n++) {
            const page = await pdf.getPage(n), vp = page.getViewport({ scale: 1 });
            const holder = document.createElement('div'); holder.className = 'pdfv-page'; holder.style.aspectRatio = vp.width + ' / ' + vp.height;
            box.appendChild(holder); items.push([holder, page, vp.width]);
          }
          const draw = (holder, page, w) => {
            const dpr = Math.min(window.devicePixelRatio || 1, 2), scale = (holder.clientWidth * dpr) / w;
            const view = page.getViewport({ scale: scale }), canvas = document.createElement('canvas');
            canvas.width = Math.floor(view.width); canvas.height = Math.floor(view.height);
            holder.appendChild(canvas);
            page.render({ canvasContext: canvas.getContext('2d'), viewport: view });
          };
          const io = new IntersectionObserver((entries) => entries.forEach((e) => {
            if (!e.isIntersecting) return; io.unobserve(e.target);
            const it = items.find((x) => x[0] === e.target); if (it) draw(it[0], it[1], it[2]);
          }), { rootMargin: '700px 0px' });
          items.forEach((it) => io.observe(it[0]));
        }).catch(fallback);
      })();
      </script>
    @elseif($lesson->type === 'file' && $lesson->file_path)
      @php
        $ext = strtolower(pathinfo($lesson->file_path, PATHINFO_EXTENSION));
        $docLabels = ['docx' => 'Documento Word', 'doc' => 'Documento Word', 'xlsx' => 'Hoja de cálculo Excel', 'xls' => 'Hoja de cálculo Excel', 'pptx' => 'Presentación PowerPoint', 'ppt' => 'Presentación PowerPoint', 'pdf' => 'Documento PDF'];
        $docLabel = $docLabels[$ext] ?? 'Archivo descargable';
        $officePreviewable = in_array($ext, ['docx', 'doc', 'xlsx', 'xls', 'pptx', 'ppt']);
        $fileUrl = route('lessons.resource', $lesson);
      @endphp
      <div class="doc-badge-row"><span class="doc-badge {{ $ext }}">{{ $docLabel }} · vista previa</span></div>
      @if($officePreviewable)
        <iframe src="https://view.officeapps.live.com/op/embed.aspx?src={{ urlencode($fileUrl) }}" class="lesson-pdf" loading="lazy"></iframe>
      @else
        <div class="lesson-pdf" style="display:flex;align-items:center;justify-content:center;color:var(--slate);font-size:0.85rem;">Vista previa no disponible para este tipo de archivo.</div>
      @endif
      <a href="{{ $fileUrl }}" target="_blank" class="lesson-file-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:15px;height:15px;"><path d="M12 4v11m0 0l4-4m-4 4l-4-4M5 19h14"/></svg>
        Descargar {{ $docLabel }}
      </a>
@elseif($course->isActivityProgram() && $lesson->type === 'text')
      <div class="course-activity-card" data-activity="{{ str_contains($lesson->title, 'Casación') || str_contains($lesson->module->title, 'Ficha') ? 'casacion' : 'cripto' }}">
        <p class="ix-intro">Ejercicios para repasar en pantalla. No tienen nota: cada respuesta explica el porqué.</p>
        <div class="activity-question" data-vf="0"><strong>1. Verdadero o falso</strong><p class="vf-text"></p><div class="activity-actions"><button type="button" data-v="true">Verdadero</button><button type="button" data-v="false">Falso</button></div><small class="activity-feedback"></small></div>
        <div class="activity-question" data-vf="1"><strong>2. Verdadero o falso</strong><p class="vf-text"></p><div class="activity-actions"><button type="button" data-v="true">Verdadero</button><button type="button" data-v="false">Falso</button></div><small class="activity-feedback"></small></div>
        <div class="activity-question" data-vf="2"><strong>3. Verdadero o falso</strong><p class="vf-text"></p><div class="activity-actions"><button type="button" data-v="true">Verdadero</button><button type="button" data-v="false">Falso</button></div><small class="activity-feedback"></small></div>
        <div class="activity-question"><strong>4. Ordene los pasos</strong><p class="activity-order-prompt"></p><div class="activity-order"></div><small class="activity-feedback" data-fb="order"></small></div>
        <div class="activity-question"><strong>5. Juego de memoria</strong><p>Hay <b>tarjetas azules</b> (conceptos) y <b>tarjetas claras</b> (significados). Toque una de cada color para voltearlas: si son pareja, se quedan abiertas; si no, se vuelven a tapar. Gana al descubrir todas las parejas.</p><div class="mem-bar"><span data-mem-count>Parejas 0 de 0</span><span data-mem-moves>Intentos 0</span><button type="button" class="mem-reset" data-mem-reset>Reiniciar</button></div><div class="mem-grid" data-memory></div><small class="activity-feedback" data-fb="memory"></small></div>
        <div class="activity-question"><strong>6. Complete la frase</strong><p>Elija la palabra correcta en cada afirmación.</p><div class="fillblank-list" data-fillblank></div><small class="activity-feedback" data-fb="fill"></small></div>
        <button type="button" class="btn btn-gold" onclick="openCourseGlossary()">Abrir glosario</button>
        <div class="course-glossary" id="courseGlossary" hidden><button type="button" onclick="closeCourseGlossary()" class="modal-close">×</button><h3>Glosario</h3><input id="glossarySearch" placeholder="Buscar término..."><div id="glossaryItems"></div></div>
      </div>
      <script>
      (() => {
        const card = document.querySelector('.course-activity-card');
        const kind = card.dataset.activity;
        const DATA = {
          casacion: {
            vf: [
              ['La prueba por indicios debe valorarse en conjunto y no de forma aislada.', true, 'Los indicios se refuerzan entre sí. Analizarlos uno por uno para descartarlos fue el error que anuló las absoluciones.'],
              ['Basta con que el acusado no pueda justificar su patrimonio para condenarlo por lavado de activos.', false, 'El desbalance patrimonial es un indicio, no una prueba suficiente: se valora con otros indicios y con la explicación de la defensa.'],
              ['La defensa puede ofrecer una explicación alternativa que el tribunal debe examinar.', true, 'Es la contraprueba. Si el tribunal no la examina, la motivación queda incompleta.'],
            ],
            prompt: 'Así razona un tribunal cuando no hay prueba directa. Ordene los tres pasos, desde el dato del que se parte hasta lo que se concluye.',
            order: [
              ['Hecho base o indicio', 'El dato acreditado con prueba del que se parte. Por ejemplo: compras de inmuebles sin ingresos lícitos.'],
              ['Máxima de experiencia', 'La regla de la lógica o de la experiencia que conecta ese dato con la conclusión.'],
              ['Hecho presunto', 'Lo que se concluye: que los bienes vienen de una actividad ilícita y que los acusados lo sabían o podían presumirlo.'],
            ],
            why: 'Primero va el dato probado, después la regla que lo conecta y al final la conclusión. Sin un indicio probado no hay inferencia que valga.',
            pairs: [['Indicio', 'Hecho probado'], ['UIF', 'Inteligencia financiera'], ['Motivación', 'Razones de la decisión'], ['Contraprueba', 'Explicación de la defensa']],
            fill: [['La prueba por indicios es una pauta jurídica de _____.', ['valoración', 'variación', 'vegetación'], 'valoración'], ['La premisa menor contiene el hecho _____.', ['base', 'básico', 'bajo'], 'base'], ['La máxima de experiencia enlaza el indicio con el hecho _____.', ['presunto', 'presencial', 'personal'], 'presunto'], ['La sentencia debe tener una motivación _____.', ['suficiente', 'superficial', 'secreta'], 'suficiente']],
          },
          cripto: {
            vf: [
              ['La exposición a mixers y a fondos vinculados a extorsión aumenta el riesgo de la billetera.', true, 'El semáforo mide con quién tuvo contacto la billetera: esos contactos son de riesgo alto.'],
              ['Un puntaje alto de riesgo acredita por sí solo el origen ilícito de los fondos.', false, 'El puntaje mide exposición, no culpa. Hay que corroborarlo con datos del PSAV y otros indicios.'],
              ['«Sin atribuir» significa que los fondos son lícitos.', false, 'Significa que la identidad no está determinada: es información insuficiente, no una conclusión.'],
            ],
            prompt: 'Ordene los pasos para analizar el reporte de una billetera, del primero al último.',
            order: [
              ['Verificar entradas y salidas', 'Confirmar cuánto entró, cuánto salió y cuánto quedó en la billetera.'],
              ['Clasificar contrapartes', 'Ver con quién se movió el dinero: casas de cambio, mezcladores, apuestas, compra entre personas.'],
              ['Valorar el patrón temporal', 'Fijarse en la rapidez y el fraccionamiento de los movimientos.'],
              ['Proponer la ruta de investigación', 'Decidir a qué plataforma pedir datos y qué medida evaluar.'],
            ],
            why: 'Primero se confirma la base (los montos), luego se clasifica a quién tocó el dinero, después se mira el comportamiento en el tiempo y recién se propone qué hacer.',
            pairs: [['W-001', 'Billetera del caso'], ['Mixer', 'Mezcla fondos'], ['PSAV', 'Plataforma que identifica'], ['ROS', 'Reporte reservado']],
            fill: [['La billetera W-001 concentra fondos de múltiples _____.', ['contrapartes', 'frutas', 'frases'], 'contrapartes'], ['El análisis de la cadena permite reconstruir la ruta de los _____.', ['fondos', 'folios', 'formatos'], 'fondos'], ['Un mixer dificulta la _____.', ['trazabilidad', 'tramitación', 'traducción'], 'trazabilidad'], ['La atribución de una dirección requiere _____.', ['corroboración', 'decoración', 'fricción'], 'corroboración']],
          },
        }[kind];
        const shuffle = (a) => [...a].sort(() => Math.random() - .5);
        const fb = (name) => card.querySelector(`[data-fb="${name}"]`);

        // 1-3. Verdadero o falso, con la explicación
        card.querySelectorAll('[data-vf]').forEach((q) => {
          const [text, answer, why] = DATA.vf[+q.dataset.vf];
          q.querySelector('.vf-text').textContent = text;
          const out = q.querySelector('.activity-feedback');
          q.querySelectorAll('button').forEach((b) => b.addEventListener('click', () => {
            const ok = (b.dataset.v === 'true') === answer;
            q.querySelectorAll('button').forEach((x) => x.classList.remove('ok', 'bad'));
            b.classList.add(ok ? 'ok' : 'bad');
            out.textContent = (ok ? 'Correcto. ' : 'No es así. ') + why;
          }));
        });

        // 4. Ordenar los pasos, con una explicación de cada uno
        const orderBox = card.querySelector('.activity-order');
        card.querySelector('.activity-order-prompt').textContent = DATA.prompt;
        const expected = DATA.order.map((o) => o[0]);
        let shuffled = shuffle(DATA.order);
        while (DATA.order.length > 1 && shuffled.map((o) => o[0]).join('|') === expected.join('|')) shuffled = shuffle(DATA.order);
        const rows = shuffled.map(([t, d]) => {
          const row = document.createElement('div'); row.className = 'activity-order-row'; row.dataset.t = t;
          row.innerHTML = `<span class="o-tx"><b>${t}</b><small>${d}</small></span><span class="activity-order-controls"><button type="button" aria-label="Subir">↑</button><button type="button" aria-label="Bajar">↓</button></span>`;
          return row;
        });
        const check = () => {
          const got = [...orderBox.children].map((r) => r.dataset.t);
          const ok = got.join('|') === expected.join('|');
          const msg = fb('order');
          msg.textContent = ok ? 'Orden correcto. ' + DATA.why : 'Todavía no está en el orden correcto. Mueva los pasos con las flechas; se pondrán en verde cuando acierte.';
          msg.classList.toggle('ok', ok); msg.classList.toggle('bad', !ok);
          [...orderBox.children].forEach((r) => { r.classList.toggle('good', ok); r.classList.toggle('bad', !ok); });
        };
        const move = (row, dir) => {
          const sib = dir < 0 ? row.previousElementSibling : row.nextElementSibling; if (!sib) return;
          dir < 0 ? orderBox.insertBefore(row, sib) : orderBox.insertBefore(sib, row);
          row.classList.remove('moving'); void row.offsetWidth; row.classList.add('moving'); check();
        };
        rows.forEach((row) => { const [up, down] = row.querySelectorAll('button'); up.onclick = () => move(row, -1); down.onclick = () => move(row, 1); orderBox.appendChild(row); });
        check();

        // 5. Juego de memoria: conceptos (azul) y significados (claro)
        const grid = card.querySelector('[data-memory]');
        const cnt = card.querySelector('[data-mem-count]'), mv = card.querySelector('[data-mem-moves]');
        let open = [], matched = 0, moves = 0, lock = false;
        const paint = () => { cnt.textContent = `Parejas ${matched} de ${DATA.pairs.length}`; mv.textContent = `Intentos ${moves}`; };
        const say = (t, cls) => { const m = fb('memory'); m.textContent = t; m.classList.remove('ok', 'bad'); if (cls) m.classList.add(cls); };
        const build = () => {
          grid.innerHTML = ''; open = []; matched = 0; moves = 0; lock = false; paint(); say('Toque una tarjeta azul y una clara.');
          shuffle(DATA.pairs.flatMap(([a, b], pair) => [{ t: a, pair, kind: 'concept' }, { t: b, pair, kind: 'meaning' }])).forEach((it) => {
            const b = document.createElement('button'); b.type = 'button'; b.className = 'mem ' + it.kind; b.dataset.pair = it.pair; b.dataset.kind = it.kind;
            b.setAttribute('aria-label', it.kind === 'concept' ? 'Tarjeta de concepto' : 'Tarjeta de significado');
            b.innerHTML = `<span class="mem-in"><span class="mem-f mem-front"><i>${it.kind === 'concept' ? 'Concepto' : 'Significado'}</i></span><span class="mem-f mem-back"><span style="${it.t.split(' ').some((w) => w.length > 9) ? 'font-size:.58rem' : ''}">${it.t}</span></span></span>`;
            b.addEventListener('click', () => {
              if (lock || b.classList.contains('flip') || b.classList.contains('matched')) return;
              b.classList.add('flip'); open.push(b);
              if (open.length < 2) { say('Ahora busque la tarjeta que le corresponde.'); return; }
              moves++;
              const [x, y] = open;
              if (x.dataset.pair === y.dataset.pair && x.dataset.kind !== y.dataset.kind) {
                open.forEach((c) => c.classList.add('matched')); open = []; matched++; paint();
                if (matched === DATA.pairs.length) say(`¡Completado! Lo logró en ${moves} intentos.`, 'ok'); else say('¡Pareja correcta!', 'ok');
              } else {
                paint(); lock = true; x.classList.add('wrong'); y.classList.add('wrong');
                say(x.dataset.kind === y.dataset.kind ? 'Necesita una tarjeta azul y una clara.' : 'No son pareja. Se taparán de nuevo.', 'bad');
                setTimeout(() => { open.forEach((c) => c.classList.remove('flip', 'wrong')); open = []; lock = false; }, 1000);
              }
            });
            grid.appendChild(b);
          });
        };
        card.querySelector('[data-mem-reset]').addEventListener('click', build);
        build();

        // 6. Completar la frase
        const fill = card.querySelector('[data-fillblank]');
        DATA.fill.forEach(([text, options, answer]) => {
          const row = document.createElement('label'); row.className = 'fillblank-item';
          const select = document.createElement('select');
          select.innerHTML = '<option value="">Elija...</option>' + shuffle(options).map((o) => `<option value="${o}">${o}</option>`).join('');
          select.onchange = () => {
            row.classList.toggle('correct', select.value === answer);
            const sels = [...fill.querySelectorAll('select')];
            if (sels.every((x) => x.value)) fb('fill').textContent = sels.every((x) => x.closest('label').classList.contains('correct')) ? 'Todas correctas.' : 'Revise las que no están en verde.';
          };
          row.append(text.replace('_____', ' '), select); fill.appendChild(row);
        });
      })();
      </script>
      <script>
      (() => { const terms = [
        ['SPLAFT','Sistema de prevención y gestión del riesgo de lavado de activos y financiamiento del terrorismo.'],['RO','Reporte de Operaciones: comunicación objetiva y periódica de operaciones sujetas a registro.'],['ROS','Reporte de Operación Sospechosa remitido a la UIF ante una sospecha razonable.'],['OC','Oficial de Cumplimiento, responsable de la gestión del sistema de prevención.'],['IIF','Informe de Inteligencia Financiera elaborado por la UIF.'],['UIF-Perú','Unidad de Inteligencia Financiera adscrita a la SBS.'],['Sujeto obligado','Persona o entidad que debe aplicar medidas de prevención y reporte.'],['Debida diligencia','Procedimientos para conocer y verificar al cliente y sus operaciones.'],['KYC','Know Your Customer: conocimiento y verificación del cliente.'],['KYB','Know Your Business: conocimiento y verificación de la empresa.'],['Beneficiario final','Persona natural que posee o controla finalmente una estructura.'],['Operación inusual','Operación que no guarda relación con el perfil conocido del cliente.'],['Operación sospechosa','Operación inusual con indicios de vinculación a LA/FT.'],['Señal de alerta','Hecho o patrón que requiere análisis reforzado.'],['Perfil de riesgo','Valoración del riesgo inherente de un cliente o relación.'],['Riesgo inherente','Riesgo existente antes de aplicar controles.'],['Riesgo residual','Riesgo que permanece después de los controles.'],['Enfoque basado en riesgo','Priorización de controles según nivel de exposición.'],['Matriz de riesgo','Herramienta para identificar, medir y tratar riesgos.'],['Debida diligencia simplificada','Controles proporcionales para riesgos bajos.'],['Debida diligencia reforzada','Controles adicionales para riesgos altos.'],['PEP','Persona expuesta políticamente por su función pública o vínculo.'],['Lista de sanciones','Registro de personas o entidades sujetas a restricciones.'],['Secreto bancario','Reserva legal sobre información financiera, levantable según ley.'],['Reserva de identidad','Prohibición de revelar al cliente el reporte realizado.'],['Tipología','Patrón recurrente utilizado para lavar activos.'],['Colocación','Ingreso inicial de fondos ilícitos al sistema económico.'],['Estratificación','Movimientos destinados a dificultar el rastreo.'],['Integración','Reingreso de activos con apariencia de licitud.'],['Delito fuente','Actividad criminal que genera los fondos ilícitos.'],['Autolavado','Lavado realizado por quien cometió el delito fuente.'],['Conversión','Transformación de dinero o bienes de origen ilícito.'],['Transferencia','Traslado de activos para ocultar o distanciar su origen.'],['Tenencia','Posesión o conservación de bienes de origen ilícito.'],['Ocultamiento','Acción dirigida a esconder la procedencia o titularidad.'],['Prueba indiciaria','Inferencia basada en hechos acreditados y una regla lógica.'],['Hecho base','Dato probado que sirve como punto de partida.'],['Máxima de experiencia','Regla lógica o general que conecta el indicio.'],['Contraprueba','Evidencia que puede desvirtuar una inferencia.'],['Motivación','Explicación racional, suficiente y verificable de una decisión.'],['Blockchain','Registro distribuido e inmutable de transacciones.'],['Activo virtual','Representación digital de valor transferible o almacenable.'],['PSAV','Proveedor de Servicios de Activos Virtuales.'],['Wallet custodial','Billetera cuyas claves controla un proveedor.'],['Wallet no custodial','Billetera cuyas claves controla directamente el usuario.'],['Mixer','Servicio que mezcla fondos para dificultar la trazabilidad.'],['Chain analysis','Análisis de movimientos y vínculos en una blockchain.'],['Travel Rule','Regla de transmisión de datos entre PSAV.'],['P2P','Intercambio directo entre personas o contrapartes.'],['Puente entre cadenas','Servicio que traslada valor entre redes blockchain.'],['Cadena de custodia digital','Registro que protege integridad y autenticidad de evidencia digital.']
      ]; const box = document.getElementById('courseGlossary'); window.openCourseGlossary = () => { box.hidden = false; const render = (query='') => { document.getElementById('glossaryItems').innerHTML = terms.filter(t => t[0].toLowerCase().includes(query.toLowerCase())).map(t => `<article><strong>${t[0]}</strong><p>${t[1]}</p></article>`).join(''); }; render(); document.getElementById('glossarySearch').oninput = event => render(event.target.value); }; })();
      </script>
    @elseif($lesson->type === 'text')
      <div class="lesson-text-content">{{ $lesson->content }}</div>
    @elseif(in_array($lesson->type, ['interactive', 'glossary', 'memory']) && $lesson->content)
      @php $ix = json_decode($lesson->content, true) ?: []; @endphp

      @if($lesson->type === 'interactive' && ($ix['kind'] ?? null) === 'screening_search')
        @if(!empty($ix['intro']))<p class="ix-intro">{{ $ix['intro'] }}</p>@endif
        <div class="sc-disclaimer">⚠️ {{ $ix['disclaimer'] ?? 'Este buscador consulta una base de práctica con nombres ilustrativos, no la lista oficial en tiempo real. Para una consulta real, usa los buscadores oficiales de la lección "Herramienta".' }}</div>
        <div class="sc-search-box">
          <input type="text" id="scInput" placeholder="Escribe un nombre completo…" autocomplete="off">
          <button type="button" id="scBtn">Buscar</button>
        </div>
        @if(!empty($ix['examples']))
          <div class="sc-examples">Prueba con:
            @foreach($ix['examples'] as $ex)
              <button type="button" class="sc-example-btn" data-name="{{ $ex }}">{{ $ex }}</button>@if(!$loop->last),@endif
            @endforeach
          </div>
        @endif
        <div class="sc-result" id="scResult"></div>
        <script id="scData" type="application/json">{!! json_encode($ix['dataset'] ?? []) !!}</script>

      @elseif($lesson->type === 'interactive' && ($ix['kind'] ?? null) === 'tool_links')
        @if(!empty($ix['intro']))<p class="ix-intro">{{ $ix['intro'] }}</p>@endif
        <div class="tl-grid">
          @foreach($ix['tools'] ?? [] as $tool)
            <a href="{{ $tool['url'] ?? '#' }}" target="_blank" rel="noopener" class="tl-card {{ $tool['color'] ?? 'gold' }}">
              <span class="tl-icon">{{ $tool['icon'] ?? '🔎' }}</span>
              <div class="tl-body">
                <h4>{{ $tool['title'] ?? '' }}</h4>
                <p>{{ $tool['desc'] ?? '' }}</p>
              </div>
              <span class="tl-cta">Abrir ↗</span>
            </a>
          @endforeach
        </div>

      @elseif($lesson->type === 'interactive' && ($ix['kind'] ?? null) === 'cards')
        @if(!empty($ix['intro']))<p class="ix-intro">{{ $ix['intro'] }}</p>@endif
        <div class="ix-card-grid" id="ixCardGrid" data-course="{{ $course->id }}">
          @foreach($ix['cards'] ?? [] as $c)
            <div class="ix-card" data-sector="{{ $c['sectorKey'] ?? '' }}">
              @if(!empty($c['sectorKey']))<span class="ix-card-mine-ribbon" style="display:none;">★ TU SECTOR</span>@endif
              <span class="icon icon-emoji">{{ $c['icon'] ?? '📌' }}</span>
              @if(!empty($c['tag']))<span class="tag {{ $c['color'] ?? 'gold' }}">{{ $c['tag'] }}</span>@endif
              <h4>{{ $c['title'] ?? '' }}</h4>
              <p>{{ $c['body'] ?? '' }}</p>
            </div>
          @endforeach
        </div>
        @if(!empty($ix['sources']))
          <div class="sl-sources">
            <div class="rdp-block-title" style="margin:0 0 0.6rem;">Fuentes normativas de referencia</div>
            @foreach($ix['sources'] as $src)
              <div class="sl-source-row">
                <span class="sl-source-icon">⚖️</span>
                <div>
                  <strong>{{ $src['label'] ?? '' }}</strong>
                  @if(!empty($src['url']))
                    <a href="{{ $src['url'] }}" target="_blank" rel="noopener">↗</a>
                  @endif
                  · {{ $src['desc'] ?? '' }}
                </div>
              </div>
            @endforeach
          </div>
        @endif

      @elseif($lesson->type === 'interactive' && ($ix['kind'] ?? null) === 'formulas')
        @if(!empty($ix['intro']))<p class="ix-intro">{{ $ix['intro'] }}</p>@endif
        <div class="ix-formula-row">
          @foreach($ix['formulas'] ?? [] as $f)
            <div class="ix-formula-box">
              <div class="lbl">{{ $f['label'] ?? '' }}</div>
              <div class="eq">{{ $f['eq'] ?? '' }}</div>
              <div class="note">{{ $f['note'] ?? '' }}</div>
            </div>
          @endforeach
        </div>
        @if(!empty($ix['escala']))
          <div class="ix-table-wrap">
            <table class="ix-table">
              <thead><tr><th>Nivel</th><th>Punt.</th><th>Probabilidad (P)</th><th>Impacto (I)</th><th>Eficacia de Controles (EC)</th></tr></thead>
              <tbody>
                @foreach($ix['escala'] as $row)
                  <tr class="level-{{ \Illuminate\Support\Str::slug($row['nivel'] ?? '') }}"><td class="lvl-pill">{{ $row['nivel'] ?? '' }}</td><td>{{ $row['punt'] ?? '' }}</td><td>{{ $row['p'] ?? '' }}</td><td>{{ $row['i'] ?? '' }}</td><td>{{ $row['ec'] ?? '' }}</td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
        @if(!empty($ix['rangos']))
          <div class="ix-table-wrap">
            <table class="ix-table">
              <thead><tr><th>Rango de RR</th><th>Nivel</th><th>Plan de acción</th></tr></thead>
              <tbody>
                @foreach($ix['rangos'] as $row)
                  <tr class="level-{{ \Illuminate\Support\Str::slug($row['nivel'] ?? '') }}"><td>{{ $row['rango'] ?? '' }}</td><td class="lvl-pill">{{ $row['nivel'] ?? '' }}</td><td>{{ $row['plan'] ?? '' }}</td></tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
        @if(!empty($ix['ejemplo']['pasos']))
          <div class="ix-example">
            <h4>{{ $ix['ejemplo']['titulo'] ?? 'Ejemplo de cálculo' }}</h4>
            @foreach($ix['ejemplo']['pasos'] as $i => $step)
              <div class="ix-step"><span class="num">{{ $i + 1 }}</span><span class="txt">{{ $step['txt'] ?? '' }}</span><span class="val">{{ $step['val'] ?? '' }}</span></div>
            @endforeach
          </div>
        @endif

      @elseif($lesson->type === 'interactive' && ($ix['kind'] ?? null) === 'slide')
        @if(!empty($ix['intro']))<p class="ix-intro">{{ $ix['intro'] }}</p>@endif
        <div class="sl-deck" id="slDeck" data-next-url="{{ $nextLesson ? route('lessons.show', $nextLesson) : route('courses.show', $course) }}">
          <div class="sl-progress"><div class="sl-progress-fill" id="slProgressFill"></div></div>
          <div class="sl-viewport" id="slViewport">
            @foreach($ix['slides'] ?? [] as $i => $s)
              <div class="sl-slide {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}">
                <div class="sl-num">{{ $i + 1 }} / {{ count($ix['slides']) }}</div>
                @if(!empty($s['heading']))<h3 class="sl-heading">{{ $s['heading'] }}</h3>@endif
                <p class="sl-text" data-words="{{ $s['text'] ?? '' }}" data-highlight='{{ json_encode($s['highlight'] ?? []) }}'></p>
                @if(!empty($s['citation']))
                  <div class="sl-citation">
                    <span class="sl-citation-icon">📜</span>
                    <div>
                      <strong>{{ $s['citation']['label'] ?? '' }}</strong>
                      @if(!empty($s['citation']['url']))
                        <a href="{{ $s['citation']['url'] }}" target="_blank" rel="noopener">Ver fuente oficial <span class="sl-source-link-icon">↗</span></a>
                      @endif
                      <br>{{ $s['citation']['note'] ?? '' }}
                    </div>
                  </div>
                @endif
              </div>
            @endforeach
          </div>
          <div class="sl-nav">
            <button type="button" id="slPrev" class="sl-btn" disabled>← Anterior</button>
            <div class="sl-dots" id="slDots">
              @foreach($ix['slides'] ?? [] as $i => $s)<button type="button" class="sl-dot {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}"></button>@endforeach
            </div>
            <button type="button" id="slNext" class="sl-btn primary">Siguiente →</button>
          </div>
        </div>
        @if(!empty($ix['sources']))
          <div class="sl-sources">
            <div class="rdp-block-title" style="margin:0 0 0.6rem;">Fuentes normativas de referencia</div>
            @foreach($ix['sources'] as $src)
              <div class="sl-source-row">
                <span class="sl-source-icon">⚖️</span>
                <div>
                  <strong>{{ $src['label'] ?? '' }}</strong>
                  @if(!empty($src['url']))
                    <a href="{{ $src['url'] }}" target="_blank" rel="noopener">↗</a>
                  @endif
                  · {{ $src['desc'] ?? '' }}
                </div>
              </div>
            @endforeach
          </div>
        @endif

      @elseif($lesson->type === 'interactive' && ($ix['kind'] ?? null) === 'gafi_map')
        @if(!empty($ix['intro']))<p class="ix-intro">{{ $ix['intro'] }}</p>@endif
        <div class="gm-legend">
          <span><span class="dot red"></span> High-Risk Jurisdictions subject to a Call for Action</span>
          <span><span class="dot amber"></span> Jurisdictions under Increased Monitoring</span>
        </div>
        <div class="gm-map-wrap">
          <svg class="gm-map" viewBox="0 0 900 400" xmlns="http://www.w3.org/2000/svg">
            <rect x="0" y="0" width="900" height="400" rx="14" class="gm-ocean"/>
            <g class="gm-grid">
              @for($i = 0; $i <= 900; $i += 45)<line x1="{{ $i }}" y1="0" x2="{{ $i }}" y2="400"/>@endfor
              @for($i = 0; $i <= 400; $i += 40)<line x1="0" y1="{{ $i }}" x2="900" y2="{{ $i }}"/>@endfor
            </g>
            <g class="gm-continents">
              <ellipse cx="140" cy="140" rx="100" ry="90"/>
              <ellipse cx="185" cy="205" rx="45" ry="35"/>
              <ellipse cx="195" cy="320" rx="65" ry="85"/>
              <ellipse cx="500" cy="90" rx="70" ry="45"/>
              <ellipse cx="545" cy="160" rx="45" ry="35"/>
              <ellipse cx="470" cy="260" rx="95" ry="105"/>
              <ellipse cx="680" cy="140" rx="140" ry="90"/>
              <ellipse cx="800" cy="320" rx="60" ry="50"/>
            </g>
            @foreach($ix['countries'] ?? [] as $i => $c)
              <g class="gm-marker {{ $c['status'] ?? 'amber' }}" data-idx="{{ $i }}" transform="translate({{ $c['x'] ?? 0 }},{{ $c['y'] ?? 0 }})">
                <circle class="gm-pulse" r="14"/>
                <circle class="gm-dot" r="6"/>
                <text class="gm-label" x="10" y="4">{{ $c['name'] ?? '' }}</text>
              </g>
            @endforeach
          </svg>
        </div>
        <div class="gm-detail" id="gmDetail"></div>
        <div class="gm-disclaimer">⚠️ {{ $ix['disclaimer'] ?? 'El GAFI actualiza estas listas varias veces al año. Este mapa es ilustrativo; consulta siempre el listado oficial vigente.' }}
          @if(!empty($ix['officialUrl']))
            <a href="{{ $ix['officialUrl'] }}" target="_blank" rel="noopener">Ver listado oficial del GAFI ↗</a>
          @endif
        </div>
        <script id="gmData" type="application/json">{!! json_encode($ix['countries'] ?? []) !!}</script>

      @elseif($lesson->type === 'interactive' && ($ix['kind'] ?? null) === 'balance')
        @if(!empty($ix['intro']))<p class="ix-intro">{{ $ix['intro'] }}</p>@endif
        <div class="ix-bars" id="ixBars">
          @foreach($ix['bars'] ?? [] as $b)
            @php $pct = ($b['total'] ?? 0) > 0 ? round((($b['count'] ?? 0) / $b['total']) * 100) : 0; @endphp
            <div class="ix-bar-row">
              <span class="ix-bar-label">{{ $b['label'] ?? '' }}</span>
              <div class="ix-bar-track"><div class="ix-bar-fill {{ $b['color'] ?? 'gold' }}" data-pct="{{ $pct }}" style="width:0%;">{{ $b['count'] ?? 0 }}</div></div>
              <span>{{ $pct }}%</span>
            </div>
          @endforeach
        </div>
        @if(!empty($ix['note']))<p class="ix-intro">{{ $ix['note'] }}</p>@endif

      @elseif($lesson->type === 'interactive' && ($ix['kind'] ?? null) === 'matrix_builder')
        @if(!empty($ix['intro']))<div class="dd-instructions">{{ $ix['intro'] }}</div>@endif
        <div class="dd-pool" id="ddPool">
          @foreach($ix['items'] ?? [] as $item)
            <div class="dd-chip" draggable="true" data-item="{{ $item['id'] }}" data-category="{{ $item['category'] }}" data-hint="{{ $item['hint'] ?? '' }}">{{ $item['label'] }}</div>
          @endforeach
        </div>
        <div class="dd-zones" id="ddZones">
          @foreach($ix['categories'] ?? [] as $cat)
            <div class="dd-zone" data-category="{{ $cat['id'] }}"><h5>{{ $cat['label'] }}</h5></div>
          @endforeach
        </div>
        <div class="dd-feedback" id="ddFeedback">Arrastra cada tarjeta a la categoría correcta.</div>
        <button type="button" class="dd-reset" id="ddReset">Reiniciar actividad</button>

      @elseif($lesson->type === 'glossary')
        @if(!empty($ix['intro']))<p class="ix-intro">{{ $ix['intro'] }}</p>@endif
        <input type="text" class="gl-search" id="glSearch" placeholder="Buscar un término...">
        <div class="gl-grid" id="glGrid">
          @foreach($ix['terms'] ?? [] as $i => $t)
            <div class="gl-term-card" data-idx="{{ $i }}" data-search="{{ \Illuminate\Support\Str::lower(($t['term'] ?? '').' '.($t['short'] ?? '')) }}" onclick="glOpen({{ $i }})">
              <span class="icon">{{ $t['icon'] ?? '🔎' }}</span>
              <div class="t">{{ $t['term'] ?? '' }}</div>
              <div class="s">{{ $t['short'] ?? '' }}</div>
            </div>
          @endforeach
        </div>
        <script type="application/json" id="glData">{!! json_encode($ix['terms'] ?? []) !!}</script>

      @elseif($lesson->type === 'memory')
        @if(!empty($ix['instructions']))<p class="ix-intro">{{ $ix['instructions'] }}</p>@endif
        <div class="mg-status"><span id="mgMoves">Movimientos: 0</span><button type="button" id="mgReset">Reiniciar juego</button></div>
        <div class="mg-grid" id="mgGrid"></div>
        <div class="mg-win" id="mgWin"><h4>¡Completado!</h4><p id="mgWinText"></p></div>
        <script type="application/json" id="mgData">{!! json_encode($ix['pairs'] ?? []) !!}</script>
      @endif
    @endif

    <div class="lesson-nav">
      <div>
        @if($previousLesson)
          <a href="{{ route('lessons.show', $previousLesson) }}" class="btn btn-outline-dark" style="border:1px solid var(--line);padding:10px 18px;border-radius:4px;">← Anterior</a>
        @endif
      </div>
      @if($nextLesson)
        <a href="{{ route('lessons.show', $nextLesson) }}" class="btn btn-gold">Siguiente lección →</a>
      @else
        <a href="{{ route('courses.show', $course) }}" class="btn btn-gold">Volver al curso</a>
      @endif
    </div>
    <div class="lesson-auto-complete" id="lessonAutoComplete" style="display:none;">✓ Lección completada automáticamente</div>
  </div>

  <div class="lesson-sidebar" id="lessonSidebar">
    @php
      $totalLessonsAll = $course->modules->sum(fn ($m) => $m->lessons->count());
      $doneLessonsAll = $completedLessonIds->count();
      $resources = $course->modules->flatMap->lessons->filter(fn ($l) => in_array($l->type, ['pdf', 'file'], true) && $l->file_path);
      $lessonIconSvg = [
        'video' => '<path d="M8 5v14l11-7z"/>',
        'pdf' => '<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" fill="none" stroke="currentColor"/><path d="M14 2v6h6" fill="none" stroke="currentColor"/>',
        'file' => '<path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" fill="none" stroke="currentColor"/><path d="M14 2v6h6" fill="none" stroke="currentColor"/>',
        'text' => '<path d="M4 19.5A2.5 2.5 0 016.5 17H20" fill="none" stroke="currentColor"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" fill="none" stroke="currentColor"/>',
        'interactive' => '<path d="M12 2L2 7l10 5 10-5-10-5z" fill="none" stroke="currentColor"/><path d="M2 17l10 5 10-5" fill="none" stroke="currentColor"/><path d="M2 12l10 5 10-5" fill="none" stroke="currentColor"/>',
        'glossary' => '<path d="M4 19.5A2.5 2.5 0 016.5 17H20" fill="none" stroke="currentColor"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z" fill="none" stroke="currentColor"/><circle cx="12" cy="11" r="2.4" fill="none" stroke="currentColor"/>',
        'memory' => '<rect x="3" y="3" width="8" height="8" rx="1.2" fill="none" stroke="currentColor"/><rect x="13" y="3" width="8" height="8" rx="1.2" fill="none" stroke="currentColor"/><rect x="3" y="13" width="8" height="8" rx="1.2" fill="none" stroke="currentColor"/><rect x="13" y="13" width="8" height="8" rx="1.2" fill="none" stroke="currentColor"/>',
      ];
    @endphp
    <div class="rdp-panel-head">
      <div class="rdp-sh-title">{{ $course->title }}</div>
      <div class="rdp-sh-stat">{{ $course->modules->count() }} módulos &middot; {{ $totalLessonsAll }} lecciones</div>
      <div class="rdp-progress-label"><span>Tu progreso</span><span>{{ $progressPercent }}%</span></div>
      <div class="rdp-progress-track"><div class="rdp-progress-fill" style="width:{{ $progressPercent }}%"></div></div>
      <div class="rdp-progress-sub">{{ $doneLessonsAll }} de {{ $totalLessonsAll }} lecciones completadas</div>
    </div>

    <div class="rdp-tabs">
      <button type="button" class="rdp-tab active" data-tab="contenido" onclick="rdpTab('contenido')">Contenido</button>
      <button type="button" class="rdp-tab" data-tab="actividades" onclick="rdpTab('actividades')">Actividades</button>
      <button type="button" class="rdp-tab" data-tab="apuntes" onclick="rdpTab('apuntes')">Apuntes</button>
    </div>

    <div class="rdp-tabpanel active" data-panel="contenido">
      @foreach($course->modules as $module)
        @php $moduleHasCurrent = $module->lessons->contains('id', $lesson->id); @endphp
        <details class="rdp-module" {{ $moduleHasCurrent ? 'open' : '' }}>
          <summary>
            <span class="rdp-module-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/></svg></span>
            <span class="rdp-module-head-text">
              <div class="t">{{ $module->title }}</div>
              <div class="c">{{ $module->lessons->count() }} {{ $module->lessons->count() === 1 ? 'contenido' : 'contenidos' }}</div>
            </span>
            <svg class="rdp-module-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
          </summary>
          <div class="rdp-module-body">
            @foreach($module->lessons as $l)
              @php $lDone = $completedLessonIds->contains($l->id); $lCurrent = $l->id === $lesson->id; @endphp
              <a href="{{ route('lessons.show', $l) }}" class="rdp-lesson-link {{ $lCurrent ? 'current' : '' }} {{ $lDone ? 'done' : '' }}">
                <span class="rdp-lesson-icon">
                  @if($lDone)
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 13l4 4L19 7"/></svg>
                  @else
                    {!! '<svg viewBox="0 0 24 24">' . ($lessonIconSvg[$l->type] ?? $lessonIconSvg['text']) . '</svg>' !!}
                  @endif
                </span>
                <span class="rdp-lesson-body">
                  <span class="rdp-lesson-title">{{ $l->title }}</span>
                  @if($l->duration_minutes)<span class="rdp-lesson-sub">{{ $l->duration_minutes }} min</span>@endif
                </span>
              </a>
            @endforeach
          </div>
        </details>
      @endforeach

      <div class="rdp-block-title">Recursos</div>
      @forelse($resources as $r)
        <div class="rdp-resource-card">
          <div class="rdp-resource-icon">{!! '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">' . ($lessonIconSvg[$r->type] ?? $lessonIconSvg['file']) . '</svg>' !!}</div>
          <div class="rdp-resource-info">
            <div class="t">{{ $r->title }}</div>
            <div class="m">{{ $r->typeLabel() }}</div>
          </div>
          <a href="{{ asset('storage/'.$r->file_path) }}" target="_blank" class="rdp-resource-dl" title="Descargar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 4v11m0 0l4-4m-4 4l-4-4M5 19h14"/></svg>
          </a>
        </div>
      @empty
        <div class="rdp-resource-empty">Todavía no hay recursos descargables en este curso.</div>
      @endforelse
    </div>

    <div class="rdp-tabpanel" data-panel="actividades">
      @if($course->exam)
        <a href="{{ route('exams.show', $course) }}" class="rdp-extra-link">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4M11 11l-7 7"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h11"/></svg>
          <span>{{ $course->exam->title }}</span>
        </a>
        <p style="font-size:0.8rem;color:var(--slate);margin-top:8px;">Responde las preguntas del curso y conoce tu puntaje al instante.</p>
      @else
        <div class="rdp-resource-empty">La autoevaluación de este curso está en preparación.</div>
      @endif

      <div class="rdp-block-title">Soporte</div>
      <a href="{{ route('panel.questions.index') }}" class="rdp-extra-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 01-.9 3.8 8.5 8.5 0 01-7.6 4.7 8.38 8.38 0 01-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 01-.9-3.8 8.5 8.5 0 014.7-7.6 8.38 8.38 0 013.8-.9h.5a8.48 8.48 0 018 8v.5z"/></svg>
        <span>Preguntas y dudas</span>
      </a>
    </div>

    <div class="rdp-tabpanel" data-panel="apuntes">
      <div class="rdp-notes-title">Apuntes: {{ $lesson->title }}</div>
      <div class="rdp-notes-toolbar">
        <button type="button" onclick="document.execCommand('bold')" title="Negrita"><strong>B</strong></button>
        <button type="button" onclick="document.execCommand('italic')" title="Cursiva"><em>I</em></button>
        <button type="button" onclick="document.execCommand('underline')" title="Subrayado"><u>U</u></button>
        <button type="button" onclick="document.execCommand('insertUnorderedList')" title="Lista">&bull;</button>
      </div>
      <div class="rdp-notes-box" id="rdpNotesBox" contenteditable="true" data-placeholder="Escribe tus apuntes sobre esta lección...">{!! ($myNotes[$lesson->id] ?? '') !!}</div>
      <div class="rdp-notes-status" id="rdpNotesStatus">&nbsp;</div>
    </div>

    @if($course->exam)
      <div class="rdp-cert-box">
        @if($certificate)
          <a href="{{ route('certificates.download', $certificate) }}" class="rdp-cert-status rdp-cert-done">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="5"/><path d="M8.5 12.5L7 21l5-2.5L17 21l-1.5-8.5"/></svg>
            Evaluación disponible
          </a>
        @elseif($pendingCertificate)
          <div class="rdp-cert-status rdp-cert-locked">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg>
            Evaluación en proceso
          </div>
        @else
          <a href="{{ route('exams.show', $course) }}" class="rdp-cert-status rdp-cert-ready rdp-cert-pulse">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="5"/><path d="M8.5 12.5L7 21l5-2.5L17 21l-1.5-8.5"/></svg>
            Rendir evaluación
          </a>
          @if($progressPercent < 100)
            <div class="rdp-cert-hint">Responde la evaluación final cuando hayas revisado las dos actividades.</div>
          @endif
        @endif
        @if($course->slug === 'listas-internacionales-ft-fpadm')
          <button type="button" class="rdp-change-sector" onclick="abrirModalCambiarSector()">Cambiar sector</button>
        @endif
      </div>
    @endif
  </div>
</div>

@if($course->exam && !$certificate && !$pendingCertificate)
  <a href="{{ route('exams.show', $course) }}" class="floating-quiz-cta" id="floatingQuizCta" data-course="{{ $course->id }}">
    <span class="fqc-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M9 11l3 3L22 4M11 11l-7 7"/><path d="M21 12v7a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h11"/></svg></span>
    <span class="fqc-text">Rendir evaluación<small>Responde la evaluación final del curso</small></span>
    <button type="button" class="floating-quiz-close" id="floatingQuizClose" onclick="event.preventDefault(); event.stopPropagation(); fqcDismiss();">&times;</button>
  </a>
@endif

<div class="modal-overlay" id="modalBloqueo">
  <div class="modal-backdrop" onclick="cerrarModalesLeccion()"></div>
  <div class="modal-box" style="max-width:420px;text-align:center;">
    <button class="modal-close" onclick="cerrarModalesLeccion()">&times;</button>
    <h3>Completa el curso primero</h3>
    <p class="modal-text">Debes finalizar todas las lecciones del curso para poder acceder a tu certificación.</p>
  </div>
</div>

@if(($course->certificate_type ?? 'gratuita') === 'opcional')
<div class="modal-overlay" id="modalCompra">
  <div class="modal-backdrop" onclick="cerrarModalesLeccion()"></div>
  <div class="modal-box" style="max-width:440px;text-align:center;">
    <button class="modal-close" onclick="cerrarModalesLeccion()">&times;</button>
    <h3>Certificación opcional</h3>
    <p class="modal-sub">{{ $course->title }}</p>
    <div class="modal-price">S/ {{ number_format($course->certificate_price ?? 0, 2) }} <span>/ certificado</span></div>
    <p class="modal-text">Esta certificación tiene un costo adicional. Coordina tu pago escribiéndonos por WhatsApp y te habilitaremos el examen para obtenerla.</p>
    <a href="https://wa.me/51969754983?text={{ urlencode('Hola, deseo adquirir la certificación opcional del curso "'.$course->title.'".') }}" target="_blank" class="btn-whatsapp">
      <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
      Comprar a través de WhatsApp
    </a>
    <a href="{{ route('exams.show', $course) }}" class="modal-text" style="display:block;margin-top:14px;color:var(--gold);font-weight:600;text-decoration:underline;">Ya realicé el pago, continuar con el examen</a>
  </div>
</div>
@endif

@if($course->slug === 'listas-internacionales-ft-fpadm')
<div class="modal-overlay" id="modalCambiarSector">
  <div class="modal-backdrop" onclick="cerrarModalesLeccion()"></div>
  <div class="modal-box" style="max-width:440px;text-align:center;">
    <button class="modal-close" onclick="cerrarModalesLeccion()">&times;</button>
    <h3>Cambiar de sector</h3>
    <p class="modal-sub">{{ $course->title }}</p>
    <div class="modal-price">S/ 10.00 <span>/ cambio de sector</span></div>
    <p class="modal-text">Cambiar el sector adapta de nuevo todos los casos prácticos del curso. Coordina el cambio escribiéndonos por WhatsApp.</p>
    <a href="https://wa.me/51969754983?text={{ urlencode('Hola, deseo cambiar el sector de sujeto obligado en el curso "'.$course->title.'".') }}" target="_blank" class="btn-whatsapp">
      <svg viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
      Coordinar por WhatsApp
    </a>
  </div>
</div>
@endif

@if($lesson->type === 'glossary')
<div class="modal-overlay" id="modalGlosario">
  <div class="modal-backdrop" onclick="cerrarModalesLeccion()"></div>
  <div class="modal-box gl-list-modal">
    <button class="modal-close" onclick="cerrarModalesLeccion()">&times;</button>
    <h3>Glosario del curso</h3>
    <p class="modal-sub">Todos los términos clave, en un solo lugar.</p>
    <div class="gl-list" id="glList">
      @foreach($ix['terms'] ?? [] as $i => $t)
        <div class="gl-list-item" id="glItem-{{ $i }}">
          <div class="gl-list-head">
            <span class="gl-list-icon">{{ $t['icon'] ?? '🔎' }}</span>
            <div>
              <div class="gl-list-term">{{ $t['term'] ?? '' }}</div>
              <div class="gl-list-short">{{ $t['short'] ?? '' }}</div>
            </div>
          </div>
          <p class="gl-list-def">{{ $t['definition'] ?? '' }}</p>
          @if(!empty($t['confuse']))
            <div class="gl-confuse"><strong>⚠️ No confundir con:</strong> {{ $t['confuse'] }}</div>
          @endif
        </div>
      @endforeach
    </div>
  </div>
</div>
@endif
@endsection

@section('scripts')
<script>
function abrirModalCompra() { document.getElementById('modalCompra')?.classList.add('active'); }
function abrirModalCambiarSector() { document.getElementById('modalCambiarSector')?.classList.add('active'); }
function abrirModalBloqueo() { document.getElementById('modalBloqueo')?.classList.add('active'); }
function cerrarModalesLeccion() { document.querySelectorAll('.modal-overlay').forEach(m => m.classList.remove('active')); }
document.addEventListener('keydown', e => { if (e.key === 'Escape') { cerrarModalesLeccion(); window.glClose?.(); } });

(function () {
  const cta = document.getElementById('floatingQuizCta');
  if (!cta) return;
  const key = 'rc_quiz_cta_dismissed_' + cta.dataset.course;
  if (sessionStorage.getItem(key) === '1') { cta.style.display = 'none'; }
  window.fqcDismiss = function () {
    sessionStorage.setItem(key, '1');
    cta.style.display = 'none';
  };
})();

function lessonToggleDrawer() {
  document.getElementById('lessonSidebar')?.classList.toggle('open');
  document.getElementById('lessonDrawerBackdrop')?.classList.toggle('open');
}

function rdpTab(name) {
  document.querySelectorAll('.rdp-tab').forEach(t => t.classList.toggle('active', t.dataset.tab === name));
  document.querySelectorAll('.rdp-tabpanel').forEach(p => p.classList.toggle('active', p.dataset.panel === name));
}

(function rdpNotes() {
  const box = document.getElementById('rdpNotesBox');
  const status = document.getElementById('rdpNotesStatus');
  if (!box) return;
  let timer;
  box.addEventListener('input', () => {
    status.textContent = 'Guardando...';
    clearTimeout(timer);
    timer = setTimeout(async () => {
      try {
        await fetch('{{ route("lessons.notes.store", $lesson) }}', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
          body: JSON.stringify({ content: box.innerHTML })
        });
        status.textContent = 'Apuntes guardados.';
      } catch (e) {
        status.textContent = 'No se pudo guardar. Revisa tu conexión.';
      }
    }, 900);
  });
})();

/* ---- Automatic lesson completion ---- */
(function () {
  @if(!$isCompleted)
    fetch('{{ route("lessons.complete", $lesson) }}', {
      method: 'POST',
      headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
      keepalive: true,
    }).then(() => {
      const toast = document.getElementById('lessonAutoComplete');
      if (toast) toast.classList.add('show');
    }).catch(() => {});
  @endif
})();

/* ---- Top progress line ---- */
(function () {
  const fill = document.getElementById('lessonProgressFill');
  if (!fill) return;
  setTimeout(() => { fill.style.width = fill.dataset.pct + '%'; }, 150);
})();

/* ---- Subject-type selector (dropdown) ---- */
(function () {
  const metaEl = document.getElementById('ssMeta');
  const select = document.getElementById('ssSelect');
  const saveBtn = document.getElementById('ssSave');
  if (!metaEl || !select || !saveBtn) return;

  const meta = JSON.parse(metaEl.textContent || '{}');
  const storageKey = 'rc_subject_' + meta.courseId;
  const sectors = meta.sectors || [];

  const current = localStorage.getItem(storageKey);
  if (current) select.value = current;

  saveBtn.addEventListener('click', () => {
    const value = select.value;
    if (!value) return;
    localStorage.setItem(storageKey, value);
    const found = sectors.find(s => s.value === value);
    document.getElementById('ssConfirmLabel').textContent = found ? found.label : value;
    document.getElementById('ssConfirm').style.display = 'flex';
  });
})();

/* ---- Highlight cards matching the saved subject type ---- */
(function () {
  const grid = document.getElementById('ixCardGrid');
  if (!grid) return;
  const courseId = grid.dataset.course;
  const selected = localStorage.getItem('rc_subject_' + courseId);
  if (!selected) return;

  const cards = Array.from(grid.querySelectorAll('.ix-card[data-sector]')).filter(c => c.dataset.sector);
  if (!cards.length) return;

  const mine = cards.filter(c => c.dataset.sector === selected);
  if (!mine.length) return;

  mine.forEach(c => {
    c.classList.add('ix-card-mine');
    const ribbon = c.querySelector('.ix-card-mine-ribbon');
    if (ribbon) ribbon.style.display = 'inline-block';
    grid.insertBefore(c, grid.firstChild);
  });

  const banner = document.createElement('div');
  banner.className = 'ix-sector-banner';
  banner.innerHTML = '⭐ Se destacó el caso adaptado a <strong>tu sector</strong> según tu selección.';
  grid.parentElement.insertBefore(banner, grid);
})();

/* ---- Screening search (practice tool) ---- */
(function () {
  const dataEl = document.getElementById('scData');
  const input = document.getElementById('scInput');
  const btn = document.getElementById('scBtn');
  const resultBox = document.getElementById('scResult');
  if (!dataEl || !input || !btn || !resultBox) return;

  const dataset = JSON.parse(dataEl.textContent || '[]');

  function normalize(s) {
    return (s || '').toString().toLowerCase()
      .normalize('NFD').replace(/[̀-ͯ]/g, '')
      .replace(/[^a-z0-9\s]/g, '').trim();
  }

  function wordOverlap(a, b) {
    const wa = normalize(a).split(/\s+/).filter(Boolean);
    const wb = normalize(b).split(/\s+/).filter(Boolean);
    if (!wa.length || !wb.length) return 0;
    let matches = 0;
    wa.forEach(w => { if (w.length > 1 && wb.includes(w)) matches++; });
    return matches;
  }

  function search() {
    const query = input.value.trim();
    if (!query) return;

    let best = null;
    let bestScore = 0;

    dataset.forEach(entry => {
      const candidates = [entry.name, ...(entry.aliases || [])];
      candidates.forEach(c => {
        const score = wordOverlap(query, c);
        if (score > bestScore) { bestScore = score; best = entry; }
      });
    });

    resultBox.classList.remove('hit', 'miss');
    resultBox.classList.add('show');

    if (best && bestScore >= 2) {
      resultBox.classList.add('hit');
      resultBox.innerHTML =
        '<div class="sc-result-list-tag">' + (best.list || 'Lista de interés') + '</div>' +
        '<div class="sc-result-title">⚠️ Coincidencia potencial encontrada</div>' +
        '<div class="sc-result-body">"' + query + '" coincide parcialmente con <strong>' + best.name + '</strong>, registrado en: ' + (best.list || '') + '.' +
        (best.note ? ' ' + best.note : '') +
        '<div class="sc-result-reminder">Recuerda: una coincidencia de nombre NO confirma identidad. Verifica fecha de nacimiento, documento y nacionalidad, y escala al Oficial de Cumplimiento sin informar al cliente.</div></div>';
    } else {
      resultBox.classList.add('miss');
      resultBox.innerHTML =
        '<div class="sc-result-title">✅ Sin coincidencias en la base de práctica</div>' +
        '<div class="sc-result-body">"' + query + '" no coincide con ningún registro de esta base ilustrativa.' +
        '<div class="sc-result-reminder">Esto no reemplaza una verificación real: para un caso real, usa siempre los buscadores oficiales.</div></div>';
    }
  }

  btn.addEventListener('click', search);
  input.addEventListener('keydown', e => { if (e.key === 'Enter') search(); });
  document.querySelectorAll('.sc-example-btn').forEach(b => {
    b.addEventListener('click', () => { input.value = b.dataset.name; search(); });
  });
})();

/* ---- GAFI jurisdictions map (interactive SVG) ---- */
(function () {
  const dataEl = document.getElementById('gmData');
  const detail = document.getElementById('gmDetail');
  if (!dataEl || !detail) return;
  const countries = JSON.parse(dataEl.textContent || '[]');

  document.querySelectorAll('.gm-marker').forEach(marker => {
    marker.addEventListener('click', () => {
      const data = countries[marker.dataset.idx];
      if (!data) return;
      document.querySelectorAll('.gm-marker').forEach(m => m.classList.remove('active'));
      marker.classList.add('active');
      const statusLabel = data.status === 'red' ? 'High-Risk Jurisdiction subject to a Call for Action' : 'Jurisdiction under Increased Monitoring';
      detail.innerHTML = '<strong>' + (data.name || '') + ': ' + statusLabel + '</strong>' + (data.note || 'Recuerda: esto es un factor de riesgo del país, no una designación de sanciones sobre una persona.');
      detail.classList.add('show');
    });
  });
})();

/* ---- Balance bars animation ---- */
(function () {
  const bars = document.querySelectorAll('#ixBars .ix-bar-fill');
  if (!bars.length) return;
  setTimeout(() => bars.forEach(b => { b.style.width = b.dataset.pct + '%'; }), 150);
})();

/* ---- Interactive glossary (centered modal, list format) ---- */
(function () {
  const grid = document.getElementById('glGrid');
  if (!grid) return;

  window.glOpen = function (idx) {
    document.getElementById('modalGlosario')?.classList.add('active');
    document.querySelectorAll('#glList .gl-list-item').forEach(el => el.classList.remove('flash'));
    const item = document.getElementById('glItem-' + idx);
    if (item) {
      setTimeout(() => {
        item.scrollIntoView({ block: 'start' });
        item.classList.add('flash');
      }, 60);
    }
  };

  const search = document.getElementById('glSearch');
  if (search) {
    search.addEventListener('input', () => {
      const q = search.value.trim().toLowerCase();
      document.querySelectorAll('#glGrid .gl-term-card').forEach(card => {
        card.style.display = card.dataset.search.includes(q) ? '' : 'none';
      });
    });
  }
})();

/* ---- Interactive slide deck (word-by-word reveal) ---- */
(function () {
  const deck = document.getElementById('slDeck');
  if (!deck) return;
  const slides = Array.from(deck.querySelectorAll('.sl-slide'));
  const dots = Array.from(deck.querySelectorAll('.sl-dot'));
  const prevBtn = document.getElementById('slPrev');
  const nextBtn = document.getElementById('slNext');
  const fill = document.getElementById('slProgressFill');
  let current = 0;

  function renderWords(slide) {
    const p = slide.querySelector('.sl-text');
    if (!p || p.dataset.rendered) return;
    const text = p.dataset.words || '';
    let highlights = [];
    try { highlights = JSON.parse(p.dataset.highlight || '[]'); } catch (e) {}
    const words = text.split(/\s+/);
    p.innerHTML = words.map((w, i) => {
      const clean = w.replace(/[.,;:()"“”]/g, '');
      const isHi = highlights.some(h => clean.toLowerCase() === h.toLowerCase());
      return '<span class="sl-word' + (isHi ? ' hi' : '') + '" style="animation-delay:' + (i * 0.045) + 's">' + w + '</span>';
    }).join(' ');
    p.dataset.rendered = '1';
  }

  function show(i) {
    slides.forEach((s, idx) => s.classList.toggle('active', idx === i));
    dots.forEach((d, idx) => d.classList.toggle('active', idx === i));
    prevBtn.disabled = i === 0;
    nextBtn.textContent = i === slides.length - 1 ? 'Continuar →' : 'Siguiente →';
    fill.style.width = ((i + 1) / slides.length * 100) + '%';
    renderWords(slides[i]);
    current = i;
  }

  prevBtn.addEventListener('click', () => { if (current > 0) show(current - 1); });
  nextBtn.addEventListener('click', () => {
    if (current < slides.length - 1) {
      show(current + 1);
    } else {
      const url = deck.dataset.nextUrl;
      if (url) window.location.href = url;
    }
  });
  dots.forEach(d => d.addEventListener('click', () => show(parseInt(d.dataset.index, 10))));

  show(0);
})();

/* ---- Memory match game ---- */
(function () {
  const dataEl = document.getElementById('mgData');
  const grid = document.getElementById('mgGrid');
  if (!dataEl || !grid) return;
  const pairs = JSON.parse(dataEl.textContent || '[]');

  let cards = [];
  let flipped = [];
  let matched = 0;
  let moves = 0;
  let lock = false;

  function shuffle(arr) {
    for (let i = arr.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      [arr[i], arr[j]] = [arr[j], arr[i]];
    }
    return arr;
  }

  function build() {
    grid.innerHTML = '';
    flipped = []; matched = 0; moves = 0; lock = false;
    document.getElementById('mgMoves').textContent = 'Movimientos: 0';
    document.getElementById('mgWin').classList.remove('show');

    cards = [];
    pairs.forEach((p, i) => {
      cards.push({ pairId: i, text: p.a, icon: p.icon || '🔹', key: 'a' });
      cards.push({ pairId: i, text: p.b, icon: p.icon || '🔹', key: 'b' });
    });
    shuffle(cards);

    cards.forEach((c, i) => {
      const el = document.createElement('div');
      el.className = 'mg-card';
      el.dataset.index = i;
      el.innerHTML = '<div class="mg-card-inner"><div class="mg-face mg-front">❔</div><div class="mg-face mg-back"><span class="mg-icon">' + c.icon + '</span>' + c.text + '</div></div>';
      el.addEventListener('click', () => flip(i, el));
      grid.appendChild(el);
    });
  }

  function flip(i, el) {
    if (lock || el.classList.contains('flipped') || el.classList.contains('matched')) return;
    el.classList.add('flipped');
    flipped.push({ i, el });
    if (flipped.length === 2) {
      moves++;
      document.getElementById('mgMoves').textContent = 'Movimientos: ' + moves;
      const [f1, f2] = flipped;
      if (cards[f1.i].pairId === cards[f2.i].pairId) {
        f1.el.classList.add('matched');
        f2.el.classList.add('matched');
        flipped = [];
        matched++;
        if (matched === pairs.length) {
          setTimeout(() => {
            document.getElementById('mgWinText').textContent = 'Lo lograste en ' + moves + ' movimientos.';
            document.getElementById('mgWin').classList.add('show');
          }, 400);
        }
      } else {
        lock = true;
        setTimeout(() => {
          f1.el.classList.remove('flipped');
          f2.el.classList.remove('flipped');
          flipped = [];
          lock = false;
        }, 900);
      }
    }
  }

  document.getElementById('mgReset')?.addEventListener('click', build);
  build();
})();

/* ---- Drag & drop matrix classification ---- */
(function () {
  const pool = document.getElementById('ddPool');
  const zonesWrap = document.getElementById('ddZones');
  if (!pool || !zonesWrap) return;

  let dragged = null;

  function attachChip(chip) {
    chip.addEventListener('dragstart', () => { dragged = chip; setTimeout(() => chip.style.opacity = '0.4', 0); });
    chip.addEventListener('dragend', () => { chip.style.opacity = '1'; });
  }
  pool.querySelectorAll('.dd-chip').forEach(attachChip);

  zonesWrap.querySelectorAll('.dd-zone').forEach(zone => {
    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
    zone.addEventListener('drop', e => {
      e.preventDefault();
      zone.classList.remove('dragover');
      if (!dragged || dragged.classList.contains('placed-correct')) return;

      const correct = dragged.dataset.category === zone.dataset.category;
      zone.appendChild(dragged);
      dragged.setAttribute('draggable', correct ? 'false' : 'true');
      dragged.classList.remove('placed-wrong');
      dragged.classList.toggle('placed-correct', correct);
      if (!correct) dragged.classList.add('placed-wrong');

      const feedback = document.getElementById('ddFeedback');
      if (correct) {
        feedback.textContent = '✓ Correcto: ' + (dragged.dataset.hint || '');
      } else {
        feedback.textContent = '✗ Esa no es su categoría. Vuelve a intentarlo.';
      }

      const total = pool.parentElement.querySelectorAll('.dd-chip').length;
      const correctCount = zonesWrap.querySelectorAll('.dd-chip.placed-correct').length;
      if (correctCount === total) {
        feedback.textContent = '🎉 ¡Completaste la clasificación! Todas las tarjetas están en su categoría correcta.';
      }
    });
  });

  document.getElementById('ddReset')?.addEventListener('click', () => {
    document.querySelectorAll('.dd-zone .dd-chip, #ddPool .dd-chip').forEach(chip => {
      chip.classList.remove('placed-correct', 'placed-wrong');
      chip.setAttribute('draggable', 'true');
      pool.appendChild(chip);
    });
    document.getElementById('ddFeedback').textContent = 'Arrastra cada tarjeta a la categoría correcta.';
  });
})();
</script>
@endsection
