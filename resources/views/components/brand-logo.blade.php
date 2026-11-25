@props([
    'variant' => 'dark',
    'showTagline' => false,
    'size' => 'md',
])

@php
    $textColor = 'text-[#F8FAFC]';
    $accentColor = 'text-[#38BDF8]';
    $taglineColor = 'text-[#94A3B8]';
    
    $iconSize = match($size) {
        'sm' => 'h-7 w-7',
        'lg' => 'h-10 w-10',
        default => 'h-8 w-8',
    };
    
    $titleSize = match($size) {
        'sm' => 'text-base',
        'lg' => 'text-2xl',
        default => 'text-lg',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <!-- Gaming Esports Logo Shield -->
    <div class="{{ $iconSize }} shrink-0 relative flex items-center justify-center rounded-lg bg-gradient-to-br from-[#1769AA] to-[#0A1020] border border-[#38BDF8]/40 shadow-sm shadow-[#38BDF8]/20">
        <svg class="w-3/5 h-3/5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <path d="M12 2L3 6V11C3 16.55 6.84 21.74 12 23C17.16 21.74 21 16.55 21 11V6L12 2Z" fill="#1769AA" stroke="#38BDF8" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M7 17L12 7L17 17M9 13H15" stroke="#FFFFFF" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </div>
    <div class="leading-tight">
        <span class="block {{ $titleSize }} font-black tracking-tight {{ $textColor }} uppercase font-sans">
            MY<span class="{{ $accentColor }}">TOURNAMENT</span>
        </span>
        @if ($showTagline)
            <span class="block text-[10px] font-semibold tracking-wider uppercase {{ $taglineColor }}">
                Your Arena. Your Tournament.
            </span>
        @endif
    </div>
</div>
