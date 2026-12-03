@props(['tournament', 'featured' => false])

@php
    $statusClasses = match($tournament->status) {
        'upcoming' => 'bg-blue-50 text-blue-700 border-blue-200',
        'ongoing' => 'bg-blue-50 text-blue-700 border-blue-200',
        'finished' => 'bg-purple-50 text-purple-700 border-purple-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $statusLabel = match($tournament->status) {
        'upcoming' => 'UPCOMING',
        'ongoing' => 'ONGOING',
        'finished' => 'FINISHED',
        default => strtoupper($tournament->status),
    };
    $registrationClasses = $tournament->registration_status === 'open'
        ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
        : 'bg-slate-100 text-slate-700 border-slate-200';

    $isBracket = $tournament->game?->scoring_type === 'bracket';
    $scoringBadge = $isBracket
        ? ['label' => 'BRACKET', 'class' => 'bg-[#1769AA]/10 text-[#1769AA] border-[#1769AA]/20']
        : ['label' => 'POINTS', 'class' => 'bg-amber-50 text-amber-700 border-amber-200'];

    $gameLogos = [
        'mobile-legends-bang-bang' => 'images/games/mlbb.jpg',
        'valorant' => 'images/games/valorant.jpg',
        'free-fire' => 'images/games/freefire.jpg',
        'pubg-mobile' => 'images/games/pubgm.jpg',
    ];
    $gameLogo = $tournament->game ? ($gameLogos[$tournament->game->slug] ?? null) : null;

    $filledSlots = max(0, $tournament->max_slots - $tournament->remaining_slots);
    $percentage = $tournament->max_slots > 0 ? min(100, round(($filledSlots / $tournament->max_slots) * 100)) : 0;
@endphp

<div class="mt-card-hover group relative flex flex-col rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm {{ $featured ? 'ring-2 ring-[#1769AA]/30' : '' }}">
    <!-- Poster / Visual Thumbnail (Similar to Golrox item artwork) -->
    <div class="relative h-44 w-full bg-slate-900 overflow-hidden flex items-center justify-center">
        @if ($tournament->poster_path && file_exists(public_path('storage/' . $tournament->poster_path)))
            <img src="{{ asset('storage/' . $tournament->poster_path) }}"
                 alt="{{ $tournament->title }}"
                 class="h-full w-full object-cover group-hover:scale-105 mt-transition">
        @else
            <!-- Modern Visual Esports Arena Graphic Fallback -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#0A192F] via-[#0F2A56] to-[#1769AA]"></div>
            <div class="relative z-10 flex flex-col items-center justify-center text-center p-4">
                @if ($gameLogo && file_exists(public_path($gameLogo)))
                    <div class="h-12 w-12 rounded-xl overflow-hidden mb-2 shadow-md border border-white/20">
                        <img src="{{ asset($gameLogo) }}" alt="{{ $tournament->game?->name }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <span class="text-3xl mb-1.5 filter drop-shadow">
                        {{ $isBracket ? '⚔️' : '🔥' }}
                    </span>
                @endif
                <span class="text-xs font-black uppercase tracking-wider text-white">
                    {{ $tournament->game?->name ?? 'Esports Competition' }}
                </span>
                <span class="text-[10px] text-[#38BDF8] font-bold">
                    Format: {{ $tournament->game?->team_size ?? 5 }} Pemain
                </span>
            </div>
        @endif

        <!-- Status Badges Overlay (Golrox tag style) -->
        <div class="absolute bottom-3 left-3 z-20 flex items-center gap-1.5">
            <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider border {{ $statusClasses }} shadow-sm backdrop-blur-md">
                Kompetisi {{ $statusLabel }}
            </span>
            <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider border {{ $registrationClasses }} shadow-sm backdrop-blur-md">
                Daftar {{ strtoupper($tournament->registration_status) }}
            </span>
            <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider border {{ $scoringBadge['class'] }} bg-white shadow-sm">
                {{ $scoringBadge['label'] }}
            </span>
        </div>
    </div>

    <!-- Content Area (Golrox clean card composition) -->
    <div class="p-4 flex-1 flex flex-col justify-between space-y-3.5">
        <div>
            <!-- Game Label & Start Date -->
            <div class="flex items-center justify-between text-xs text-slate-500 mb-1">
                <span class="font-bold text-[#1769AA] truncate max-w-[160px]">
                    {{ $tournament->game?->name ?? 'Game' }}
                </span>
                <span class="text-[11px] font-medium text-slate-400">
                    {{ $tournament->start_date ? $tournament->start_date->format('d M Y') : 'TBA' }}
                </span>
            </div>

            <!-- Tournament Title -->
            <h3 class="text-sm font-extrabold text-[#111827] group-hover:text-[#1769AA] mt-transition line-clamp-2 leading-snug">
                <a href="{{ route('tournaments.show', $tournament->slug) }}">
                    {{ $tournament->title }}
                </a>
            </h3>
        </div>

        <!-- Metric Details -->
        <div class="pt-2 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs">
            <div>
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Prize Pool</span>
                <span class="text-xs font-black text-amber-600 font-mono">
                    Rp {{ number_format($tournament->prize_pool, 0, ',', '.') }}
                </span>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-bold uppercase text-slate-400 block">Biaya Daftar</span>
                <span class="text-xs font-black {{ $tournament->entry_fee > 0 ? 'text-[#111827]' : 'text-emerald-600' }} font-mono">
                    {{ $tournament->entry_fee > 0 ? 'Rp ' . number_format($tournament->entry_fee, 0, ',', '.') : 'GRATIS' }}
                </span>
            </div>
        </div>

        <!-- Slot Bar (Clean & informative) -->
        <div class="space-y-1">
            <div class="flex justify-between text-[10px] font-bold text-slate-500">
                <span>Slot Tersedia</span>
                <span class="text-[#111827] font-mono">
                    <strong class="{{ $tournament->remaining_slots <= 2 ? 'text-rose-600' : 'text-[#1769AA]' }}">
                        {{ $tournament->remaining_slots }}
                    </strong> / {{ $tournament->max_slots }} Tim
                </span>
            </div>
            <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                <div class="h-full bg-gradient-to-r from-[#1769AA] to-[#3B82F6] rounded-full"
                     style="width: {{ $percentage }}%"></div>
            </div>
        </div>

        <!-- Detail / Action Button (Golrox clean button style) -->
        <div class="pt-1">
            <a href="{{ route('tournaments.show', $tournament->slug) }}"
               class="mt-transition w-full flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-[#1769AA] hover:border-[#1769AA] hover:text-white py-2 text-xs font-bold text-slate-700">
                <span>Detail Turnamen</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>
</div>
