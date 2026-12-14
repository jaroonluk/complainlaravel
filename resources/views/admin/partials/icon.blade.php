@php
    $paths = [
        'home' => '<path d="M4 10.5 12 4l8 6.5"/><path d="M6.5 9.8V20h11V9.8"/><path d="M10 20v-6h4v6"/>',
        'inbox' => '<path d="M4 13h4l2 3h4l2-3h4"/><path d="M5 13 7 5h10l2 8v6H5z"/>',
        'message' => '<path d="M5 6h14v9H8l-3 3z"/>',
        'users' => '<path d="M9 11a3 3 0 1 0-3-3 3 3 0 0 0 3 3z"/><path d="M16 11a2.5 2.5 0 1 0-2.5-2.5A2.5 2.5 0 0 0 16 11z"/><path d="M4 19c.5-2.4 2.4-3.5 5-3.5s4.5 1.1 5 3.5"/><path d="M14 15.6c1.6-.3 3.2.2 4.2 1.6"/>',
        'seat' => '<circle cx="12" cy="8" r="3"/><path d="M6 19v-1a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v1"/>',
        'tag' => '<path d="M4 12 12 4h7v7l-8 8z"/><circle cx="16.5" cy="7.5" r="1"/>',
        'clock' => '<circle cx="12" cy="12" r="8"/><path d="M12 8v5l3 2"/>',
        'logout' => '<path d="M10 7V5H5v14h5v-2"/><path d="M10 12h9"/><path d="M16 8l4 4-4 4"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'pencil' => '<path d="M4 20h4l11-11-4-4L4 16z"/><path d="M13 7l4 4"/>',
        'trash' => '<path d="M5 7h14"/><path d="M9 7V5h6v2"/><path d="M7 7l1 12h8l1-12"/>',
        'check' => '<path d="M5 12.5 9.5 17 19 7"/>',
        'search' => '<circle cx="11" cy="11" r="6"/><path d="M16 16l4 4"/>',
    ];
    $name = $name ?? 'home';
@endphp
<svg class="icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $paths[$name] ?? $paths['home'] !!}</svg>
