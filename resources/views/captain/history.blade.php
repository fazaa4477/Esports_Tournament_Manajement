@extends('layouts.public')

@section('title', 'Riwayat Pendaftaran Turnamen — MyTournament')

@section('content')
    @include('captain.partials.subnav', ['title' => 'Riwayat Turnamen & Kompetisi'])

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if ($history->isNotEmpty())
            <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#111C32] text-[#94A3B8] uppercase text-[10px] font-black border-b border-[#1E2D4A]">
                            <tr>
                                <th class="p-4">Turnamen</th>
                                <th class="p-4">Game</th>
                                <th class="p-4">Tim Terdaftar</th>
                                <th class="p-4">Tanggal Daftar</th>
                                <th class="p-4">Status Bayar</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1E2D4A]">
                            @foreach ($history as $item)
                                @php
                                    $reg = $item->registration;
                                    $statusBadge = match($reg?->status) {
                                        'verified' => ['text' => 'Terverifikasi', 'class' => 'text-emerald-400 bg-emerald-950/60 border-emerald-500/30'],
                                        'pending' => ['text' => 'Pending', 'class' => 'text-amber-400 bg-amber-950/60 border-amber-500/30'],
                                        'rejected' => ['text' => 'Ditolak', 'class' => 'text-rose-400 bg-rose-950/60 border-rose-500/30'],
                                        default => ['text' => 'Unpaid', 'class' => 'text-slate-400 bg-slate-800 border-slate-700'],
                                    };
                                @endphp
                                <tr class="hover:bg-[#111C32]/50 mt-transition">
                                    <td class="p-4">
                                        <span class="font-extrabold text-[#F8FAFC] block">{{ $item->tournament?->title }}</span>
                                        <span class="text-[10px] text-[#94A3B8]">Status: {{ ucfirst($item->tournament?->status) }}</span>
                                    </td>
                                    <td class="p-4 font-bold text-[#38BDF8]">
                                        {{ $item->tournament?->game?->name }}
                                    </td>
                                    <td class="p-4">
                                        <span class="font-extrabold text-[#F8FAFC]">{{ $item->name }}</span>
                                        <span class="text-[10px] text-[#38BDF8] font-mono ml-1">[{{ $item->tag }}]</span>
                                    </td>
                                    <td class="p-4 text-[#94A3B8]">
                                        {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                                    </td>
                                    <td class="p-4">
                                        <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase border {{ $statusBadge['class'] }}">
                                            {{ $statusBadge['text'] }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('tournaments.show', $item->tournament?->slug ?? '#') }}"
                                           class="inline-flex items-center gap-1 text-xs font-bold text-[#38BDF8] hover:underline">
                                            <span>Detail</span>
                                            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-12 text-center max-w-lg mx-auto">
                <div class="h-14 w-14 rounded-2xl bg-[#111C32] border border-[#1E2D4A] text-amber-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="history" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#F8FAFC]">Belum Ada Riwayat Turnamen</h3>
                <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                    Riwayat pendaftaran turnamen yang kamu ikuti akan tercatat rapi di sini.
                </p>
                <div class="mt-5">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-md shadow-[#1769AA]/30">
                        <i data-lucide="trophy" class="w-4 h-4"></i>
                        <span>Cari Turnamen Pertama Kamu</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
