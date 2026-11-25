@extends('layouts.public')

@section('title', 'Status Pembayaran Saya — MyTournament')

@section('content')
    @include('captain.partials.subnav', ['title' => 'Status Pembayaran & Invoice'])

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <!-- Status Guide Legend (Golrox clean card) -->
        <div class="mb-8 p-4 rounded-2xl border border-slate-200 bg-white flex flex-wrap items-center justify-between gap-4 text-xs shadow-sm">
            <span class="font-bold text-slate-700 flex items-center gap-1.5">
                <i data-lucide="info" class="w-4 h-4 text-[#1769AA]"></i>
                Panduan Status Pembayaran:
            </span>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200 text-[10px] font-bold uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    Belum Bayar
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                    Menunggu Verifikasi
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                    Terverifikasi
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                    Ditolak
                </span>
            </div>
        </div>

        @if ($registrations->isNotEmpty())
            <div class="space-y-5">
                @foreach ($registrations as $reg)
                    @php
                        $badge = match($reg->status) {
                            'verified' => [
                                'label' => 'Terverifikasi',
                                'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                'dot' => 'bg-emerald-500',
                            ],
                            'pending' => [
                                'label' => 'Menunggu Verifikasi',
                                'class' => 'bg-amber-50 text-amber-800 border-amber-200',
                                'dot' => 'bg-amber-500 animate-pulse',
                            ],
                            'rejected' => [
                                'label' => 'Ditolak',
                                'class' => 'bg-rose-50 text-rose-800 border-rose-200',
                                'dot' => 'bg-rose-500',
                            ],
                            default => [
                                'label' => 'Belum Bayar',
                                'class' => 'bg-slate-100 text-slate-800 border-slate-200',
                                'dot' => 'bg-slate-400',
                            ],
                        };
                    @endphp

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-100">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-wider text-[#1769AA]">
                                    Invoice Registrasi
                                </span>
                                <h3 class="text-base sm:text-lg font-black uppercase text-[#111827]">
                                    {{ $reg->tournament?->title }}
                                </h3>
                                <p class="text-xs text-slate-500">
                                    Tim: <strong class="text-[#111827]">{{ $reg->team?->name }} [{{ $reg->team?->tag }}]</strong> &bull;
                                    Game: {{ $reg->tournament?->game?->name }}
                                </p>
                            </div>

                            <div>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-black uppercase tracking-wider border {{ $badge['class'] }}">
                                    <span class="w-2 h-2 rounded-full {{ $badge['dot'] }}"></span>
                                    {{ $badge['label'] }}
                                </span>
                            </div>
                        </div>

                        <!-- Invoice Details Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Kode Invoice</span>
                                <span class="text-xs font-mono font-extrabold text-[#1769AA] select-all">
                                    {{ $reg->invoice_code }}
                                </span>
                            </div>

                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Nominal Biaya</span>
                                <span class="text-sm font-mono font-black text-amber-600">
                                    {{ $reg->amount_paid > 0 ? 'Rp ' . number_format($reg->amount_paid, 0, ',', '.') : 'Gratis' }}
                                </span>
                            </div>

                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Tanggal Dibuat</span>
                                <span class="text-xs font-bold text-[#111827]">
                                    {{ $reg->created_at ? $reg->created_at->format('d M Y H:i') : '-' }}
                                </span>
                            </div>

                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100">
                                <span class="text-[10px] font-bold uppercase text-slate-400 block">Status Bukti</span>
                                <span class="text-xs font-bold {{ $reg->proof_path ? 'text-emerald-700' : 'text-slate-500' }}">
                                    {{ $reg->proof_path ? 'Sudah Diunggah' : 'Belum Ada Bukti' }}
                                </span>
                            </div>
                        </div>

                        <!-- Rejection Note Alert if Rejected -->
                        @if ($reg->status === 'rejected' && $reg->rejection_note)
                            <div class="p-4 rounded-xl border border-rose-200 bg-rose-50 text-xs text-rose-800 space-y-1">
                                <div class="flex items-center gap-1.5 font-bold uppercase text-rose-700">
                                    <i data-lucide="alert-octagon" class="w-4 h-4"></i>
                                    <span>Catatan Penolakan dari Organizer:</span>
                                </div>
                                <p class="leading-relaxed pl-5 text-slate-700">{{ $reg->rejection_note }}</p>
                            </div>
                        @endif

                        <!-- Footer Info Row -->
                        <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-2 text-slate-600">
                                <i data-lucide="shield" class="w-4 h-4 text-[#1769AA]"></i>
                                <span>Penyelenggara: <strong class="text-[#111827]">{{ $reg->tournament?->organizer?->name ?? 'Organizer' }}</strong></span>
                            </div>

                            <div>
                                @if ($reg->proof_path)
                                    <a href="{{ asset('storage/' . $reg->proof_path) }}"
                                       target="_blank"
                                       class="text-xs font-bold text-[#1769AA] hover:underline flex items-center gap-1">
                                        <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                                        <span>Buka Bukti Transfer</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <!-- Clean Empty State -->
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-emerald-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="receipt" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Tagihan Pembayaran</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Tagihan invoice dan status verifikasi pembayaran akan muncul di sini setelah kamu mendaftarkan tim ke turnamen.
                </p>
                <div class="mt-5">
                    <a href="{{ route('tournaments.index') }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-5 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-sm">
                        <i data-lucide="trophy" class="w-4 h-4"></i>
                        <span>Pilih Turnamen Terbuka</span>
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection
