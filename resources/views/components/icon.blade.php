@props(['name', 'size' => 22])

@php
    $paths = [
        'home' => '<path d="M3.5 10.5 12 3.5l8.5 7"/><path d="M5.5 9.5V20a1 1 0 0 0 1 1h11a1 1 0 0 0 1-1V9.5"/><path d="M9.5 21v-6.5h5V21"/>',
        'users' => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.4 2.6-5.8 6-5.8s6 2.4 6 5.8"/><path d="M16 5.2a3 3 0 0 1 0 5.6"/><path d="M17.5 14.6c2.1.6 3.5 2.6 3.5 5.4"/>',
        'deposit' => '<path d="M12 3v10"/><path d="m8 9.2 4 4 4-4"/><path d="M4 14v4.5A1.5 1.5 0 0 0 5.5 20h13a1.5 1.5 0 0 0 1.5-1.5V14"/>',
        'chart' => '<path d="M5 20v-8"/><path d="M12 20V5"/><path d="M19 20v-5"/><path d="M3 20h18"/>',
        'user' => '<circle cx="12" cy="8" r="3.6"/><path d="M5 20c0-3.6 3-6 7-6s7 2.4 7 6"/>',
        'shield' => '<path d="M12 3 5 5.8v5.4c0 4.4 2.9 7.9 7 9.8 4.1-1.9 7-5.4 7-9.8V5.8L12 3Z"/><path d="m9 12 2.2 2.2L15.2 10"/>',
        'logout' => '<path d="M14 4h4.5A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5H14"/><path d="M10 8l-4 4 4 4"/><path d="M6 12h9"/>',
        'folder' => '<path d="M3.5 7A1.5 1.5 0 0 1 5 5.5h4.2l2.3 2.5H19A1.5 1.5 0 0 1 20.500 9.500V17a1.500 1.500 0 0 1-1.500 1.500H5A1.500 1.500 0 0 1 3.500 17V7Z"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.3-4.3"/>',
        'back' => '<path d="M15 6l-6 6 6 6"/>',
        'chevron' => '<path d="M9 6l6 6-6 6"/>',
        'edit' => '<path d="M4 20h4L19 9a2 2 0 0 0 0-2.8L17.8 5a2 2 0 0 0-2.8 0L4 16v4Z"/><path d="m13.5 6.5 4 4"/>',
        'trash' => '<path d="M4 7h16"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/><path d="M6.5 7l.8 12a1 1 0 0 0 1 1h7.4a1 1 0 0 0 1-1l.8-12"/>',
        'eye' => '<path d="M2 12s3.6-6.5 10-6.5S22 12 22 12s-3.6 6.5-10 6.5S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/>',
        'eye-off' => '<path d="m4 4 16 16"/><path d="M9.9 5.7A10.6 10.6 0 0 1 12 5.5c6.4 0 10 6.5 10 6.5a17 17 0 0 1-3 3.7"/><path d="M6.3 7.2A16.5 16.5 0 0 0 2 12s3.6 6.5 10 6.500a10 10 0 0 0 4.5-1"/><path d="M9.9 10a3 3 0 0 0 4.1 4.2"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2.500v2M12 19.500v2M5.3 5.300l1.4 1.400M17.3 17.300l1.4 1.400M2.5 12h2M19.5 12h2M5.3 18.700l1.4-1.400M17.3 6.700l1.4-1.4"/>',
        'moon' => '<path d="M20 14.500A8.3 8.3 0 0 1 9.5 4a8.3 8.3 0 1 0 10.5 10.500Z"/>',
        'check' => '<path d="m5 12.5 4.5 4.500L19 7.5"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'file' => '<path d="M7 3.500h7l4.5 4.500V19A1.5 1.5 0 0 1 17 20.500H7A1.5 1.5 0 0 1 5.5 19V5A1.5 1.5 0 0 1 7 3.500Z"/><path d="M14 3.500V8h4.5"/>',
        'table' => '<rect x="3.5" y="4.5" width="17" height="15" rx="1.5"/><path d="M3.5 9.500h17M9.5 9.500v10"/>',
        'alert' => '<circle cx="12" cy="12" r="9"/><path d="M12 7.500v5.500M12 16.200v.1"/>',
    ];
@endphp

<svg {{ $attributes->merge(['class' => 'shrink-0']) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $paths[$name] ?? '' !!}</svg>
