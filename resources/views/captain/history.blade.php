@extends('layouts.public')

@section('title', 'Riwayat Turnamen — MyTournament')

@section('content')
    @include('captain.partials.subnav', ['title' => 'Riwayat Turnamen & Kompetisi'])

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if ($history->isNotEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-extrabold border-b border-slate-200">
                            <tr>
                                <th class="p-4">Turnamen</th>
                                <th class="p-4">Game</th>
                                <th class="p-4">Tim Terdaftar</th>
                                <th class="p-4">Tanggal Daftar</th>
                                <th class="p-4">Status Bayar</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($history as $item)
                                @php
                                    $team = $item->team;
                                    $statusBadge = match($item->status) {
                                        'verified' => ['text' => 'Terverifikasi', 'class' => 'text-emerald-700 bg-emerald-50 border-emerald-200'],
                                        'pending' => ['text' => 'Pending', 'class' => 'text-amber-700 bg-amber-50 border-amber-200'],
                                        'rejected' => ['text' => 'Ditolak', 'class' => 'text-rose-700 bg-rose-50 border-rose-200'],
                                        'expired' => ['text' => 'Kedaluwarsa', 'class' => 'text-slate-700 bg-slate-100 border-slate-300'],
                                        default => ['text' => 'Unpaid', 'class' => 'text-slate-600 bg-slate-100 border-slate-200'],
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50 mt-transition">
                                    <td class="p-4">
                                        <span class="font-extrabold text-[#111827] block">{{ $item->tournament?->title }}</span>
                                        <span class="text-[10px] text-slate-400">Status: {{ ucfirst($item->tournament?->status) }}</span>
                                    </td>
                                    <td class="p-4 font-bold text-[#1769AA]">
                                        {{ $item->tournament?->game?->name }}
                                    </td>
                                    <td class="p-4">
                                        <span class="font-extrabold text-[#111827]">{{ $team?->name }}</span>
                                        <span class="text-[10px] text-[#1769AA] font-mono ml-1">[{{ $team?->tag }}]</span>
                                    </td>
                                    <td class="p-4 text-slate-500">
                                        {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                                    </td>
                                    <td class="p-4">
                                        <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase border {{ $statusBadge['class'] }}">
                                            {{ $statusBadge['text'] }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('tournaments.show', $item->tournament?->slug ?? '#') }}"
                                           class="inline-flex items-center gap-1 text-xs font-bold text-[#1769AA] hover:underline">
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
            <!-- Clean Empty State -->
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-amber-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="history" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Riwayat Turnamen</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Riwayat pendaftaran turnamen yang kamu ikuti akan tercatat rapi di sini.
                </p>
                <div class="mt-5">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-sm">
                        <i data-lucide="trophy" class="w-4 h-4"></i>
                        <span>Cari Turnamen Pertama</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
