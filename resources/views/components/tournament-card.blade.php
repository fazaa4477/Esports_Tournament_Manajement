@props(['tournament'])

@php
    $statusClasses = match($tournament->status) {
        'open' => 'bg-emerald-950/80 text-emerald-400 border-emerald-500/40',
        'ongoing' => 'bg-blue-950/80 text-blue-400 border-blue-500/40',
        'closed' => 'bg-slate-800 text-slate-300 border-slate-600',
        'finished' => 'bg-purple-950/80 text-purple-300 border-purple-500/40',
        default => 'bg-slate-800 text-slate-400 border-slate-700',
    };

    $statusLabel = match($tournament->status) {
        'open' => 'Pendaftaran Dibuka',
        'ongoing' => 'Sedang Berlangsung',
        'closed' => 'Pendaftaran Ditutup',
        'finished' => 'Turnamen Selesai',
        default => ucfirst($tournament->status),
    };

    $gameScoringBadge = match($tournament->game?->scoring_type) {
        'bracket' => ['label' => 'Single Elimination', 'color' => 'bg-[#1769AA]/40 text-[#38BDF8] border-[#38BDF8]/30', 'icon' => 'swords'],
        'points' => ['label' => 'Point System', 'color' => 'bg-amber-950/40 text-amber-300 border-amber-500/30', 'icon' => 'target'],
        default => ['label' => 'Esports', 'color' => 'bg-slate-800 text-slate-300 border-slate-700', 'icon' => 'trophy'],
    };

    $filledSlots = max(0, $tournament->max_slots - $tournament->remaining_slots);
    $percentage = $tournament->max_slots > 0 ? min(100, round(($filledSlots / $tournament->max_slots) * 100)) : 0;
@endphp

<div class="mt-card-hover group relative flex flex-col rounded-2xl border border-[#1E2D4A] bg-[#17243A] overflow-hidden shadow-xl">
    <!-- Card Media / Poster Banner -->
    <div class="relative h-48 w-full bg-[#111C32] overflow-hidden flex items-center justify-center">
        @if ($tournament->poster_path && file_exists(public_path('storage/' . $tournament->poster_path)))
            <img src="{{ asset('storage/' . $tournament->poster_path) }}"
                 alt="{{ $tournament->title }}"
                 class="h-full w-full object-cover group-hover:scale-105 mt-transition">
        @else
            <!-- Geometric Esports Arena Graphic Banner -->
            <div class="absolute inset-0 bg-gradient-to-br from-[#111C32] via-[#17243A] to-[#0A1020] opacity-90"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#38BDF8_1px,transparent_1px)] [background-size:16px_16px] opacity-10"></div>
            <div class="relative z-10 flex flex-col items-center justify-center text-center p-4">
                <div class="h-12 w-12 rounded-xl bg-[#1769AA]/20 border border-[#38BDF8]/30 flex items-center justify-center text-[#38BDF8] mb-2 shadow-inner">
                    <i data-lucide="{{ $gameScoringBadge['icon'] }}" class="w-6 h-6"></i>
                </div>
                <span class="text-xs font-black uppercase tracking-wider text-[#F8FAFC]">
                    {{ $tournament->game?->name ?? 'Esports Competition' }}
                </span>
            </div>
        @endif

        <!-- Floating Status Badge -->
        <div class="absolute top-3 left-3 z-20">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-extrabold uppercase tracking-wider border {{ $statusClasses }} shadow-md">
                <span class="w-1.5 h-1.5 rounded-full {{ $tournament->status === 'open' ? 'bg-emerald-400 animate-ping' : 'bg-current' }}"></span>
                {{ $statusLabel }}
            </span>
        </div>

        <!-- Format Badge -->
        <div class="absolute top-3 right-3 z-20">
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider border {{ $gameScoringBadge['color'] }} backdrop-blur-sm">
                <i data-lucide="{{ $gameScoringBadge['icon'] }}" class="w-3 h-3"></i>
                {{ $gameScoringBadge['label'] }}
            </span>
        </div>
    </div>

    <!-- Card Content -->
    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
        <div>
            <!-- Game & Organizer Label -->
            <div class="flex items-center justify-between text-xs text-[#94A3B8] mb-1.5">
                <span class="font-bold text-[#38BDF8] flex items-center gap-1 truncate max-w-[150px]">
                    <i data-lucide="gamepad-2" class="w-3.5 h-3.5 shrink-0"></i>
                    {{ $tournament->game?->name ?? 'Game' }}
                </span>
                <span class="text-[11px] text-[#94A3B8]">
                    {{ $tournament->start_date ? $tournament->start_date->format('d M Y') : 'TBA' }}
                </span>
            </div>

            <!-- Tournament Title -->
            <h3 class="text-base font-extrabold text-[#F8FAFC] group-hover:text-[#38BDF8] mt-transition line-clamp-2 leading-snug">
                <a href="{{ route('tournaments.show', $tournament->slug) }}">
                    {{ $tournament->title }}
                </a>
            </h3>
        </div>

        <!-- Metrics Grid -->
        <div class="pt-3 border-t border-[#1E2D4A] grid grid-cols-2 gap-3 text-xs">
            <!-- Prize Pool -->
            <div class="bg-[#111C32] p-2.5 rounded-xl border border-[#1E2D4A]/60">
                <span class="text-[10px] uppercase font-bold text-[#94A3B8] block">Prize Pool</span>
                <span class="text-sm font-extrabold text-amber-400 font-mono">
                    Rp {{ number_format($tournament->prize_pool, 0, ',', '.') }}
                </span>
            </div>

            <!-- Entry Fee -->
            <div class="bg-[#111C32] p-2.5 rounded-xl border border-[#1E2D4A]/60">
                <span class="text-[10px] uppercase font-bold text-[#94A3B8] block">Biaya Registrasi</span>
                <span class="text-sm font-extrabold {{ $tournament->entry_fee > 0 ? 'text-[#F8FAFC]' : 'text-emerald-400' }} font-mono">
                    {{ $tournament->entry_fee > 0 ? 'Rp ' . number_format($tournament->entry_fee, 0, ',', '.') : 'GRATIS' }}
                </span>
            </div>
        </div>

        <!-- Slot Progress Indicator -->
        <div class="space-y-1.5">
            <div class="flex justify-between text-[11px] font-bold text-[#94A3B8]">
                <span>Sisa Slot</span>
                <span class="text-[#F8FAFC] font-mono">
                    <strong class="{{ $tournament->remaining_slots <= 2 ? 'text-rose-400' : 'text-[#38BDF8]' }}">
                        {{ $tournament->remaining_slots }}
                    </strong> / {{ $tournament->max_slots }} Tim
                </span>
            </div>
            <div class="w-full h-2 rounded-full bg-[#111C32] overflow-hidden">
                <div class="h-full bg-gradient-to-r from-[#1769AA] to-[#38BDF8] rounded-full mt-transition"
                     style="width: {{ $percentage }}%"></div>
            </div>
        </div>

        <!-- CTA Action Button -->
        <div class="pt-2">
            <a href="{{ route('tournaments.show', $tournament->slug) }}"
               class="mt-transition w-full flex items-center justify-center gap-2 rounded-xl bg-[#111C32] group-hover:bg-[#1769AA] border border-[#1E2D4A] group-hover:border-[#38BDF8] py-2.5 text-xs font-extrabold uppercase tracking-wider text-[#F8FAFC] shadow-sm">
                <span>Detail Turnamen</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-1 mt-transition"></i>
            </a>
        </div>
    </div>
</div>
