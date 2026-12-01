{{-- POS mark: a receipt inside a rounded square --}}
<svg {{ $attributes->merge(['class' => 'h-[26px] w-[26px]']) }} viewBox="0 0 26 26" aria-hidden="true" focusable="false">
    <defs>
        <linearGradient id="pos-mark" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#ff2d20"/>
            <stop offset=".55" stop-color="#e8467c"/>
            <stop offset="1" stop-color="#6366f1"/>
        </linearGradient>
    </defs>
    <rect width="26" height="26" rx="7.5" fill="url(#pos-mark)"/>
    <path d="M8.5 6.5h9v13l-1.5-1-1.5 1-1.5-1-1.5 1-1.5-1-1.5 1z" fill="none" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
    <path d="M10.8 10h4.4M10.8 13h4.4" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/>
</svg>
