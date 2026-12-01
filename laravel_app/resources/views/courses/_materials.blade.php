@php $materialModules = $course->materialModules(); @endphp
@if($materialModules->isNotEmpty())
  <style>
    .mat-box { margin-top: 2.4rem; }
    .mat-box h3 { font-family: var(--serif); font-size: 1.25rem; color: var(--ink); margin: 0 0 .3rem; }
    .mat-box > p { color: var(--slate); font-size: .86rem; margin: 0 0 1.1rem; }
    .mat-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .8rem; }
    .mat-item { display: flex; gap: 16px; align-items: center; padding: 1.1rem 1.2rem; border: 1px solid var(--line); border-radius: 12px; background: var(--white); color: var(--ink); text-decoration: none; transition: border-color .2s, transform .2s, box-shadow .2s; }
    .mat-item:hover { border-color: var(--gold); transform: translateY(-2px); box-shadow: 0 10px 24px rgba(11,24,41,.08); }
    .mat-ico { width: 52px; height: 52px; flex-shrink: 0; display: block; background: none !important; border-radius: 0 !important; }
    .mat-ico svg { width: 52px; height: 52px; display: block; }
    .mat-tx { min-width: 0; }
    .mat-dl { display: inline-flex !important; align-items: center; gap: 6px; margin-top: 6px; color: var(--gold) !important; font-weight: 700; font-size: .8rem !important; }
    .mat-dl svg { width: 15px; height: 15px; }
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
            <a class="mat-item" href="{{ route('lessons.resource', [$lesson, 'descargar' => 1]) }}" download data-no-loader>
              <span class="mat-ico" aria-hidden="true">
                @if($ext === 'pdf')
                  <svg viewBox="0 0 512 512"><path d="M120 12h190l138 138v290a60 60 0 0 1-60 60H120a60 60 0 0 1-60-60V72a60 60 0 0 1 60-60z" fill="#E3E7EB"/><path d="M310 12l138 138H370a60 60 0 0 1-60-60z" fill="#AEB6C0"/><rect x="20" y="222" width="360" height="150" rx="16" fill="#00000014" transform="translate(0 14)"/><rect x="20" y="222" width="360" height="150" rx="16" fill="#F4574A"/><text x="200" y="330" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="112" font-weight="700" fill="#fff">PDF</text></svg>
                @elseif(in_array($ext, ['ppt', 'pptx'], true))
                  <svg viewBox="0 0 512 512"><path d="M128 0h172l148 148v300a64 64 0 0 1-64 64H128a64 64 0 0 1-64-64V64A64 64 0 0 1 128 0z" fill="#E03500"/><path d="M300 0l148 148H364a64 64 0 0 1-64-64z" fill="#EC7352"/><text x="256" y="360" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="150" font-weight="800" fill="#fff">PPT</text></svg>
                @else
                  <svg viewBox="0 0 512 512"><path d="M128 0h172l148 148v300a64 64 0 0 1-64 64H128a64 64 0 0 1-64-64V64A64 64 0 0 1 128 0z" fill="{{ $fiColor }}"/><path d="M300 0l148 148H364a64 64 0 0 1-64-64z" fill="#fff" fill-opacity=".35"/><text x="256" y="350" text-anchor="middle" font-family="Arial, Helvetica, sans-serif" font-size="130" font-weight="800" fill="#fff">{{ $fiLabel }}</text></svg>
                @endif
              </span>
              <span class="mat-tx"><b>{{ $lesson->title }}</b><small class="mat-dl"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4v11m0 0l-4-4m4 4l4-4M5 20h14"/></svg>Descargar {{ $fiLabel }}</small></span>
            </a>
          @endif
        @endforeach
      </div>
    @endforeach
  </div>
@endif
