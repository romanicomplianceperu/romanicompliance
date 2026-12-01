@php $materialModules = $course->materialModules(); @endphp
@if($materialModules->isNotEmpty())
  <style>
    .mat-box { margin-top: 2.4rem; }
    .mat-box h3 { font-family: var(--serif); font-size: 1.25rem; color: var(--ink); margin: 0 0 .3rem; }
    .mat-box > p { color: var(--slate); font-size: .86rem; margin: 0 0 1.1rem; }
    .mat-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .8rem; }
    .mat-item { display: flex; gap: 14px; align-items: center; padding: 1rem 1.1rem; border: 1px solid var(--line); border-radius: 12px; background: var(--white); color: var(--ink); text-decoration: none; transition: border-color .2s, transform .2s, box-shadow .2s; }
    .mat-item:hover { border-color: var(--gold); transform: translateY(-2px); box-shadow: 0 10px 24px rgba(11,24,41,.08); }
    .mat-ico { width: 42px; height: 42px; flex-shrink: 0; border-radius: 10px; background: var(--ink); color: var(--gold-light, #d9bd78); display: grid; place-items: center; }
    .mat-ico svg { width: 21px; height: 21px; }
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
            <a class="mat-item" href="{{ route('lessons.resource', $lesson) }}" target="_blank" rel="noopener">
              <span class="mat-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M7 3h7l4 4v14H7zM14 3v4h4M10 12h5M10 16h5"/></svg></span>
              <span><b>{{ $lesson->title }}</b><small>{{ $lesson->typeLabel() }}</small></span>
            </a>
          @endif
        @endforeach
      </div>
    @endforeach
  </div>
@endif
