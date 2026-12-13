@props(['name'])

@php
    // One authored icon set: 24px grid, 1.75 stroke, square caps to match the binder's square corners.
    $paths = [
        'search' => '<circle cx="11" cy="11" r="6.5"/><path d="m20 20-4.2-4.2"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-left' => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
        'desk' => '<path d="M4 5h16v14H4zM4 10h16M9 10v9"/>',
        'folder' => '<path d="M3.5 6.5h6l2 2h9v10h-17z"/>',
        'people' => '<circle cx="9" cy="8.5" r="3"/><path d="M3.5 19c.6-3 2.8-4.6 5.5-4.6s4.9 1.6 5.5 4.6"/><path d="M15.5 5.8a3 3 0 0 1 0 5.4M17.5 14.6c1.6.6 2.7 2 3 4.4"/>',
        'doc' => '<path d="M6 3.5h8l4 4v13H6z"/><path d="M14 3.5v4h4M9 12.5h6M9 16h6"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
        'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'upload' => '<path d="M12 15V4M7.5 8.5 12 4l4.5 4.5M5 15v5h14v-5"/>',
        'logout' => '<path d="M14 4h5v16h-5M10 8l-4 4 4 4M6 12h10"/>',
        'user' => '<circle cx="12" cy="8.5" r="3.5"/><path d="M5 20c.8-3.6 3.6-5.5 7-5.5s6.2 1.9 7 5.5"/>',
        'refresh' => '<path d="M19 12a7 7 0 1 1-2.1-5M19 4.5V9h-4.5"/>',
        'alert' => '<path d="M12 4 21 19.5H3z"/><path d="M12 10v4.5M12 17v.5"/>',
        'calendar' => '<path d="M4 6h16v14H4zM4 10.5h16M8.5 3.5v4M15.5 3.5v4"/>',
        'chat' => '<path d="M4 5h16v11H9l-5 4z"/>',
        'pen' => '<path d="m4 20 1-4.5L15.5 5 19 8.5 8.5 19z"/><path d="m13.5 7 3.5 3.5"/>',
        'copy' => '<path d="M8 8h11v12H8z"/><path d="M5 16V4h11"/>',
        'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
        'archive' => '<path d="M3.5 5h17v4h-17zM5 9v10h14V9M10 13h4"/>',
    ];
@endphp

<svg {{ $attributes->merge(['class' => 'w-5 h-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
     stroke-width="1.75" stroke-linecap="square" stroke-linejoin="miter" aria-hidden="true" focusable="false">{!! $paths[$name] ?? '' !!}</svg>
