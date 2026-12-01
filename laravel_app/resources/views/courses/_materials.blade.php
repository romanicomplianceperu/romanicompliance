@php $materialModules = $course->materialModules(); @endphp
@if($materialModules->isNotEmpty())
  <style>
    .mat-box { margin-top: 2.4rem; }
    .mat-box h3 { font-family: var(--serif); font-size: 1.25rem; color: var(--ink); margin: 0 0 .3rem; }
    .mat-box > p { color: var(--slate); font-size: .86rem; margin: 0 0 1.1rem; }
    .mat-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .8rem; }
    .mat-item { display: flex; gap: 14px; align-items: center; padding: 1rem 1.1rem; border: 1px solid var(--line); border-radius: 12px; background: var(--white); color: var(--ink); text-decoration: none; transition: border-color .2s, transform .2s, box-shadow .2s; }
    .mat-item:hover { border-color: var(--gold); transform: translateY(-2px); box-shadow: 0 10px 24px rgba(11,24,41,.08); }
    .mat-ico { width: 40px; height: 48px; flex-shrink: 0; display: block; }
    .mat-ico svg { width: 40px; height: 48px; display: block; }
    .mat-item b { display: block; font-size: .92rem; line-height: 1.3; }
    .mat-item small { color: var(--slate-light, #8a919d); font-size: .74rem; }
    @media (max-width: 700px) { .mat-grid { grid-template-columns: 1fr; } }
  </style>
  <div class="mat-box">
    @foreach($materialModules as $module)
      <h3>{{ $module->title }}</h3>
      <p>Descargue o consulte las presentaciones y guías de apoyo de las sesiones.</p>
      <div class="mat-grid">
        @foreach($module->lessons as $lesson)
          @if($lesson->file_path)
            @php
              $ext = strtolower(pathinfo($lesson->file_path, PATHINFO_EXTENSION));
              [$fiColor, $fiLabel] = match (true) {
                  $ext === 'pdf' => ['#E5483B', 'PDF'],
                  in_array($ext, ['ppt', 'pptx'], true) => ['#D9582B', 'PPT'],
                  in_array($ext, ['doc', 'docx'], true) => ['#2B6CD9', 'DOC'],
                  in_array($ext, ['xls', 'xlsx'], true) => ['#1E8E5A', 'XLS'],
                  default => ['#6B7A90', strtoupper(substr($ext, 0, 3)) ?: 'ARCH'],
              };
            @endphp
            <a class="mat-item" href="{{ route('lessons.resource', $lesson) }}" target="_blank" rel="noopener">
              <span class="mat-ico" aria-hidden="true"><svg viewBox="0 0 40 48"><path d="M4 2h22l10 10v32a2 2 0 01-2 2H4a2 2 0 01-2-2V4a2 2 0 012-2z" fill="#fff" stroke="#D5DCE8" stroke-width="1.5"/><path d="M26 2v8a2 2 0 002 2h8" fill="#EEF2F9" stroke="#D5DCE8" stroke-width="1.5"/><rect x="2" y="26" width="30" height="14" rx="2.5" fill="{{ $fiColor }}"/><text x="17" y="36.6" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="9.5" font-weight="800" fill="#fff" letter-spacing=".3">{{ $fiLabel }}</text><path d="M8 15h14M8 20h10" stroke="#C3CCDA" stroke-width="2" stroke-linecap="round"/></svg></span>
              <span><b>{{ $lesson->title }}</b><small>{{ $lesson->typeLabel() }}</small></span>
            </a>
          @endif
        @endforeach
      </div>
    @endforeach
  </div>
@endif
