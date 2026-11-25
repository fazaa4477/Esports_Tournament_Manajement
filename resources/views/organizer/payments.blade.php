@extends('layouts.organizer')

@section('title', 'Verifikasi Pembayaran — Organizer Panel')
@section('page_title', 'Verifikasi Pembayaran Manual')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-black uppercase text-[#F8FAFC]">Antrean Pembayaran</h2>
                <p class="text-xs text-[#94A3B8]">Daftar bukti transfer QRIS pendaftaran tim yang perlu diverifikasi.</p>
            </div>
            <span class="text-xs text-emerald-400 font-mono px-3 py-1.5 rounded-xl bg-[#111C32] border border-[#1E2D4A]">
                Logika Verifikasi &amp; Slot Locking Aktif pada Tahap 5
            </span>
        </div>

        @if ($registrations->isNotEmpty())
            <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] overflow-hidden shadow-xl">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#111C32] text-[#94A3B8] uppercase text-[10px] font-black border-b border-[#1E2D4A]">
                            <tr>
                                <th class="p-4">Invoice</th>
                                <th class="p-4">Turnamen</th>
                                <th class="p-4">Tim</th>
                                <th class="p-4">Nominal</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#1E2D4A]">
                            @foreach ($registrations as $reg)
                                @php
                                    $badge = match($reg->status) {
                                        'verified' => 'bg-emerald-950 text-emerald-400 border-emerald-500/30',
                                        'pending' => 'bg-amber-950 text-amber-300 border-amber-500/30',
                                        'rejected' => 'bg-rose-950 text-rose-300 border-rose-500/30',
                                        default => 'bg-slate-800 text-slate-300 border-slate-700',
                                    };
                                @endphp
                                <tr class="hover:bg-[#111C32]/50 mt-transition">
                                    <td class="p-4 font-mono font-bold text-[#38BDF8]">{{ $reg->invoice_code }}</td>
                                    <td class="p-4 font-bold text-[#F8FAFC]">{{ $reg->tournament?->title }}</td>
                                    <td class="p-4 text-[#F8FAFC]">{{ $reg->team?->name }}</td>
                                    <td class="p-4 font-mono text-amber-400 font-bold">
                                        {{ $reg->amount_paid > 0 ? 'Rp ' . number_format($reg->amount_paid, 0, ',', '.') : 'Gratis' }}
                                    </td>
                                    <td class="p-4">
                                        <span class="px-2.5 py-1 rounded text-[10px] font-black uppercase border {{ $badge }}">
                                            {{ $reg->status }}
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        @if ($reg->proof_path)
                                            <a href="{{ asset('storage/' . $reg->proof_path) }}" target="_blank" class="text-[#38BDF8] underline">
                                                Lihat
                                            </a>
                                        @else
                                            <span class="text-slate-500 italic">Belum ada</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $registrations->links() }}</div>
        @else
            <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-12 text-center max-w-lg mx-auto">
                <div class="h-14 w-14 rounded-2xl bg-[#111C32] border border-[#1E2D4A] text-emerald-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="shield-check" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#F8FAFC]">Belum Ada Pembayaran Masuk</h3>
                <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                    Semua pembayaran QRIS dan bukti transfer yang diunggah oleh Captain akan terdata di sini untuk diverifikasi atau ditolak.
                </p>
            </div>
        @endif
    </div>
@endsection
