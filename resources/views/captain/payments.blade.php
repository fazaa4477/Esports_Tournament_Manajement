@extends('layouts.public')

@section('title', 'Status Pembayaran Saya — MyTournament')

@section('content')
    @include('captain.partials.subnav', ['title' => 'Status Pembayaran & Invoice'])

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Status Guide Legend -->
        <div class="mb-8 p-4 rounded-xl border border-[#1E2D4A] bg-[#111C32] flex flex-wrap items-center justify-between gap-4 text-xs">
            <span class="font-bold text-[#94A3B8] flex items-center gap-1.5">
                <i data-lucide="info" class="w-4 h-4 text-[#38BDF8]"></i>
                Status Verifikasi:
            </span>
            <div class="flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-slate-800 text-slate-300 border border-slate-600 text-[10px] font-bold uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    Belum Bayar
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-amber-950/80 text-amber-300 border border-amber-500/40 text-[10px] font-bold uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                    Menunggu Verifikasi
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-emerald-950/80 text-emerald-400 border border-emerald-500/40 text-[10px] font-bold uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Terverifikasi
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-rose-950/80 text-rose-300 border border-rose-500/40 text-[10px] font-bold uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span>
                    Ditolak
                </span>
            </div>
        </div>

        @if ($registrations->isNotEmpty())
            <div class="space-y-6">
                @foreach ($registrations as $reg)
                    @php
                        $badge = match($reg->status) {
                            'verified' => [
                                'label' => 'Terverifikasi',
                                'class' => 'bg-emerald-950/80 text-emerald-400 border-emerald-500/40',
                                'dot' => 'bg-emerald-400',
                            ],
                            'pending' => [
                                'label' => 'Menunggu Verifikasi',
                                'class' => 'bg-amber-950/80 text-amber-300 border-amber-500/40',
                                'dot' => 'bg-amber-400 animate-pulse',
                            ],
                            'rejected' => [
                                'label' => 'Ditolak',
                                'class' => 'bg-rose-950/80 text-rose-300 border-rose-500/40',
                                'dot' => 'bg-rose-400',
                            ],
                            default => [
                                'label' => 'Belum Bayar',
                                'class' => 'bg-slate-800 text-slate-300 border-slate-600',
                                'dot' => 'bg-slate-400',
                            ],
                        };
                    @endphp

                    <div class="rounded-2xl border border-[#1E2D4A] bg-[#17243A] p-6 shadow-xl space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#1E2D4A]">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-[#38BDF8]">
                                    Invoice Pendaftaran
                                </span>
                                <h3 class="text-base sm:text-lg font-black uppercase text-[#F8FAFC]">
                                    {{ $reg->tournament?->title }}
                                </h3>
                                <p class="text-xs text-[#94A3B8]">
                                    Tim: <strong class="text-[#F8FAFC]">{{ $reg->team?->name }} [{{ $reg->team?->tag }}]</strong> &bull;
                                    Game: {{ $reg->tournament?->game?->name }}
                                </p>
                            </div>

                            <div class="flex items-center gap-3">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-black uppercase tracking-wider border {{ $badge['class'] }}">
                                    <span class="w-2 h-2 rounded-full {{ $badge['dot'] }}"></span>
                                    {{ $badge['label'] }}
                                </span>
                            </div>
                        </div>

                        <!-- Invoice Details Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
                            <div class="p-3 rounded-xl bg-[#111C32] border border-[#1E2D4A]">
                                <span class="text-[10px] font-bold uppercase text-[#94A3B8] block">Kode Invoice</span>
                                <span class="text-xs font-mono font-extrabold text-[#38BDF8] select-all">
                                    {{ $reg->invoice_code }}
                                </span>
                            </div>

                            <div class="p-3 rounded-xl bg-[#111C32] border border-[#1E2D4A]">
                                <span class="text-[10px] font-bold uppercase text-[#94A3B8] block">Nominal Biaya</span>
                                <span class="text-sm font-mono font-black text-amber-400">
                                    {{ $reg->amount_paid > 0 ? 'Rp ' . number_format($reg->amount_paid, 0, ',', '.') : 'Gratis' }}
                                </span>
                            </div>

                            <div class="p-3 rounded-xl bg-[#111C32] border border-[#1E2D4A]">
                                <span class="text-[10px] font-bold uppercase text-[#94A3B8] block">Tanggal Dibuat</span>
                                <span class="text-xs font-bold text-[#F8FAFC]">
                                    {{ $reg->created_at ? $reg->created_at->format('d M Y H:i') : '-' }}
                                </span>
                            </div>

                            <div class="p-3 rounded-xl bg-[#111C32] border border-[#1E2D4A]">
                                <span class="text-[10px] font-bold uppercase text-[#94A3B8] block">Waktu Terverifikasi</span>
                                <span class="text-xs font-bold {{ $reg->verified_at ? 'text-emerald-400' : 'text-[#94A3B8]' }}">
                                    {{ $reg->verified_at ? $reg->verified_at->format('d M Y H:i') : 'Menunggu / Belum' }}
                                </span>
                            </div>
                        </div>

                        <!-- Rejection Note Alert if Rejected -->
                        @if ($reg->status === 'rejected' && $reg->rejection_note)
                            <div class="p-4 rounded-xl border border-rose-500/40 bg-rose-950/40 text-xs text-rose-200 space-y-1">
                                <div class="flex items-center gap-2 font-black uppercase text-rose-400">
                                    <i data-lucide="alert-octagon" class="w-4 h-4"></i>
                                    <span>Catatan Penolakan dari Organizer:</span>
                                </div>
                                <p class="leading-relaxed pl-6">{{ $reg->rejection_note }}</p>
                            </div>
                        @endif

                        <!-- Proof & Action Row -->
                        <div class="pt-3 border-t border-[#1E2D4A] flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-2 text-[#94A3B8]">
                                <i data-lucide="image" class="w-4 h-4 text-[#38BDF8]"></i>
                                <span>Bukti Transfer:</span>
                                @if ($reg->proof_path)
                                    <span class="text-emerald-400 font-bold">Sudah Diunggah</span>
                                    <a href="{{ asset('storage/' . $reg->proof_path) }}"
                                       target="_blank"
                                       class="text-[#38BDF8] underline ml-1 hover:text-white">
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="text-slate-400 italic">Belum diunggah</span>
                                @endif
                            </div>

                            <div class="flex items-center gap-3">
                                @if ($reg->status === 'unpaid' || $reg->status === 'rejected')
                                    <span class="text-[11px] text-[#94A3B8]">
                                        Modul upload bukti transfer QRIS aktif pada Tahap 4–5
                                    </span>
                                @else
                                    <span class="text-[11px] text-emerald-400 font-bold flex items-center gap-1">
                                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                        Pembayaran Aman
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="rounded-2xl border border-dashed border-[#1E2D4A] bg-[#17243A]/60 p-12 text-center max-w-lg mx-auto">
                <div class="h-14 w-14 rounded-2xl bg-[#111C32] border border-[#1E2D4A] text-emerald-400 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="receipt" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#F8FAFC]">Belum Ada Tagihan Pembayaran</h3>
                <p class="text-xs text-[#94A3B8] mt-1.5 leading-relaxed">
                    Tagihan invoice dan status verifikasi pembayaran akan muncul di sini setelah kamu mendaftarkan tim ke turnamen.
                </p>
                <div class="mt-5">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-md shadow-[#1769AA]/30">
                        <i data-lucide="trophy" class="w-4 h-4"></i>
                        <span>Pilih Turnamen Terbuka</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
