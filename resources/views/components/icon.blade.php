@props(['name'])

<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('overview') <rect x="3.5" y="3.5" width="7" height="7" rx="1"/><rect x="13.5" y="3.5" width="7" height="7" rx="1"/><rect x="3.5" y="13.5" width="7" height="7" rx="1"/><rect x="13.5" y="13.5" width="7" height="7" rx="1"/> @break
        @case('spark') <path d="M11 3l1.9 5.1L18 10l-5.1 1.9L11 17l-1.9-5.1L4 10l5.1-1.9L11 3ZM19 13v6m-3-3h6M5 16v4m-2-2h4"/> @break
        @case('document') <path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9zm0 0v6h6M8 13h8m-8 4h6"/> @break
        @case('box') <path d="M3 7l9-4 9 4v10l-9 4-9-4zm0 0 9 4 9-4m-9 4v10M7.5 5l9 4"/> @break
        @case('tag') <path d="M3 4h8l10 10-7 7L4 11z"/><circle cx="8" cy="8" r="1"/> @break
        @case('settings') <path d="M4 6h16M4 12h16M4 18h16M8 4v4m8 2v4m-7 2v4"/> @break
        @case('activity') <path d="M3 12h4l3-7 4 14 3-7h4"/> @break
        @case('arrow') <path d="M4 12h15m-6-6 6 6-6 6"/> @break
        @case('chevron') <path d="m9 6 6 6-6 6"/> @break
        @case('down') <path d="m6 9 6 6 6-6"/> @break
        @case('panel') <rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16"/> @break
        @case('menu') <path d="M4 6h16M4 12h16M4 18h16"/> @break
        @case('screen') <rect x="3" y="4" width="18" height="13" rx="2"/><path d="M12 17v4m-4 0h8"/> @break
        @case('sun') <circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l1.5 1.5m11 11L19 19M19 5l-1.5 1.5m-11 11L5 19"/> @break
        @case('moon') <path d="M20.5 14A8.5 8.5 0 0 1 10 3.5 8.5 8.5 0 1 0 20.5 14Z"/> @break
        @case('message') <path d="M4 5h16v11H9l-5 4zM8 9h8m-8 3h5"/> @break
        @case('check') <path d="m5 12 4 4L19 6"/> @break
        @case('shield') <path d="M12 3 4 6v5c0 5 3 8 8 10 5-2 8-5 8-10V6z"/><path d="m8 12 3 3 5-6"/> @break
        @case('edit') <path d="m14 6 4 4M4 20l4-1 12-12a2.8 2.8 0 0 0-4-4L4 15z"/> @break
        @case('clock') <circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/> @break
        @case('plus') <path d="M12 5v14M5 12h14"/> @break
        @case('close') <path d="m6 6 12 12M18 6 6 18"/> @break
        @case('warning') <path d="M10.3 4.7 3 18a1.5 1.5 0 0 0 1.3 2h15.4a1.5 1.5 0 0 0 1.3-2L13.7 4.7a2 2 0 0 0-3.4 0ZM12 9v4m0 3h.01"/> @break
        @case('info') <circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/> @break
        @case('print') <path d="M6 8V3h12v5M6 17H3V9h18v8h-3M6 14h12v7H6zM7 11h.01"/> @break
        @case('search') <circle cx="10.5" cy="10.5" r="5.5"/><path d="m15 15 5 5"/> @break
        @case('filter') <path d="M3 5h18l-7 8v5l-4 2v-7z"/> @break
    @endswitch
</svg>
