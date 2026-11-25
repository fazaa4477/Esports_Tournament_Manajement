@props([
    'variant' => 'light',
    'showTagline' => false,
    'size' => 'md',
])

@php
    $textColor = $variant === 'dark' ? 'text-white' : 'text-[#0A192F]';
    $accentColor = 'text-[#1769AA]';
    $taglineColor = $variant === 'dark' ? 'text-slate-300' : 'text-[#64748B]';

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

<div {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <img src="{{ asset('images/mytournament-logo.png') }}" alt="MyTournament" class="{{ $iconSize }} shrink-0 object-contain">
    <div class="leading-tight">
        <span class="block {{ $titleSize }} font-extrabold tracking-tight {{ $textColor }} uppercase font-sans">
            MY<span class="{{ $accentColor }}">TOURNAMENT</span>
        </span>
        @if ($showTagline)
            <span class="block text-[10px] font-bold tracking-wider uppercase {{ $taglineColor }}">
                Your Arena. Your Tournament.
            </span>
        @endif
    </div>
</div>
