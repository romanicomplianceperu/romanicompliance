{{-- Iconos de línea del sitio público. Uso: @include('site.partials.icon', ['name' => 'shield']) --}}
<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($name)
  @case('shield')<path d="M12 3l7.5 3v5.5c0 4.6-3.2 8.2-7.5 9.5-4.3-1.3-7.5-4.9-7.5-9.5V6L12 3z"/><path d="M9 12l2.2 2.2L15.5 10"/>@break
  @case('snow')<rect x="4" y="3.5" width="16" height="17" rx="2.5"/><path d="M12 8v8M8.5 10l7 4M15.5 10l-7 4"/>@break
  @case('coin')<circle cx="12" cy="12" r="8.5"/><path d="M9.5 8.5h4a2 2 0 010 4h-4m0 0h4.5a2 2 0 010 4h-4.5m0-8v8m1.5-9.5v1.5m0 8v1.5"/>@break
  @case('doc')<path d="M7 3h7l4 4v14H7z"/><path d="M14 3v4h4M10 12h5M10 15.5h5"/>@break
  @case('scale')<path d="M12 4v16M7 20h10M5 7h14"/><path d="M5 7l-2.5 6a3 3 0 005 0L5 7zM19 7l-2.5 6a3 3 0 005 0L19 7z"/>@break
  @case('house')<path d="M4 20V10l8-6 8 6v10"/><path d="M9.5 20v-6h5v6M3 20h18"/>@break
  @case('cap')<path d="M3 9l9-4 9 4-9 4-9-4z"/><path d="M7 11v4c0 1.4 2.2 2.5 5 2.5s5-1.1 5-2.5v-4M21 9v5"/>@break
  @case('arrow')<path d="M5 12h14M13 6l6 6-6 6"/>@break
  @case('check')<path d="M5 12.5l4.5 4.5L19 7.5"/>@break
  @case('plus')<path d="M12 5v14M5 12h14"/>@break
  @case('chat')<path d="M4 5h16v11H9l-5 4z"/>@break
  @case('mail')<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3.5 6.5l8.5 6 8.5-6"/>@break
  @case('alert')<path d="M12 3.5l9.5 16.5h-19L12 3.5z"/><path d="M12 10v4.5M12 17.5h.01"/>@break
  @case('search')<circle cx="11" cy="11" r="6.5"/><path d="M20 20l-4.2-4.2"/>@break
  @case('book')<path d="M5 4.5A1.5 1.5 0 016.5 3H19v15H6.5A1.5 1.5 0 005 19.5v-15z"/><path d="M5 19.5A1.5 1.5 0 006.5 21H19"/><path d="M9 7.5h6M9 11h6"/>@break
  @case('clock')<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>@break
  @case('user-plus')<circle cx="10" cy="8" r="3.5"/><path d="M3.5 20c.4-3.6 3.2-5.5 6.5-5.5s6.1 1.9 6.5 5.5M19 7v6M16 10h6"/>@break
  @case('users')<circle cx="9" cy="8.5" r="3.2"/><path d="M3 19.5c.4-3.3 2.9-5 6-5s5.6 1.7 6 5"/><circle cx="17" cy="9.5" r="2.5"/><path d="M17 14.5c2.2.1 3.7 1.4 4 4"/>@break
  @case('video')<rect x="3" y="6" width="13" height="12" rx="2.5"/><path d="M16 10.5l5-3v9l-5-3"/>@break
  @case('list')<path d="M9 6.5h11M9 12h11M9 17.5h11"/><path d="M4 6.5l1 1 2-2M4 12l1 1 2-2M4 17.5l1 1 2-2"/>@break
  @case('clipboard')<rect x="5" y="4.5" width="14" height="16.5" rx="2"/><path d="M9 4.5h6v2.5H9zM9 13l2.2 2.2L15.5 11"/>@break
  @case('qr')<rect x="4" y="4" width="6" height="6" rx="1"/><rect x="14" y="4" width="6" height="6" rx="1"/><rect x="4" y="14" width="6" height="6" rx="1"/><path d="M14 14h2.5v2.5M20 14v.01M14 20h2.5M20 17.5V20h-2"/>@break
  @case('download')<path d="M12 4v11M7.5 11l4.5 4.5 4.5-4.5M5 20h14"/>@break
  @case('infinity')<path d="M12 12c-1.6-2.4-3.2-3.5-5-3.5a3.5 3.5 0 000 7c1.8 0 3.4-1.1 5-3.5zm0 0c1.6 2.4 3.2 3.5 5 3.5a3.5 3.5 0 000-7c-1.8 0-3.4 1.1-5 3.5z"/>@break
  @case('laptop')<rect x="5" y="5" width="14" height="10" rx="1.8"/><path d="M3 19h18"/>@break
  @case('screen')<rect x="3.5" y="4.5" width="17" height="11.5" rx="2"/><path d="M9 20h6M12 16v4"/>@break
  @case('gavel')<path d="M13 5.5l5.5 5.5M10.5 8l5.5 5.5M8 10.5l-3.8 3.8a1.6 1.6 0 000 2.3l.9.9a1.6 1.6 0 002.3 0L11.2 13.7M5 20.5h8"/>@break
  @case('award')<circle cx="12" cy="9" r="5.5"/><path d="M9 14l-1.5 6.5 4.5-2.5 4.5 2.5L15 14"/>@break
  @case('phone')<path d="M6.5 4h3l1.5 4-2 1.5a11 11 0 005.5 5.5L16 13l4 1.5v3a2 2 0 01-2 2A14 14 0 014.5 6a2 2 0 012-2z"/>@break
  @case('linkedin')<rect x="3.5" y="3.5" width="17" height="17" rx="3"/><path d="M8 10.5V16M8 8v.01M11.5 16v-5.5M11.5 13c0-1.7 1-2.5 2.2-2.5s2.3.8 2.3 2.5v3"/>@break
  @case('play')<path d="M8 5.5v13l11-6.5z"/>@break
  @case('chev-l')<path d="M15 5l-7 7 7 7"/>@break
  @case('chev-r')<path d="M9 5l7 7-7 7"/>@break
  @default<circle cx="12" cy="12" r="8"/>
@endswitch
</svg>
