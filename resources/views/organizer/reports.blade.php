@extends('layouts.organizer')

@section('title', 'Export Laporan — Organizer Panel')
@section('page_title', 'Export Data Laporan CSV')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-black uppercase text-[#111827]">Laporan Kompetisi &amp; Keuangan</h2>
                <p class="text-xs text-slate-500">Ekspor data pendaftaran, pembayaran, pertandingan, dan klasemen dalam format CSV.</p>
            </div>
            <span class="text-xs text-emerald-700 font-mono px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200">
                Ekspor CSV Aktif pada Tahap 8
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- 1. Data Pendaftaran -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <div class="h-10 w-10 rounded-xl bg-blue-50 text-[#1769AA] flex items-center justify-center mb-3">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-black uppercase text-[#111827]">Data Pendaftaran</h3>
                    <p class="text-xs text-slate-500 mt-1">Daftar tim, captain, tag, nomor WhatsApp, dan susunan roster pemain.</p>
                </div>
                <button disabled class="w-full py-2 rounded-xl bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-400 cursor-not-allowed">
                    CSV Pendaftaran (Tahap 8)
                </button>
            </div>

            <!-- 2. Data Pembayaran -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-3">
                        <i data-lucide="credit-card" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-black uppercase text-[#111827]">Data Pembayaran</h3>
                    <p class="text-xs text-slate-500 mt-1">Kode invoice, nominal biaya, status verifikasi, dan timestamp.</p>
                </div>
                <button disabled class="w-full py-2 rounded-xl bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-400 cursor-not-allowed">
                    CSV Pembayaran (Tahap 8)
                </button>
            </div>

            <!-- 3. Data Pertandingan -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <div class="h-10 w-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-3">
                        <i data-lucide="swords" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-black uppercase text-[#111827]">Data Pertandingan</h3>
                    <p class="text-xs text-slate-500 mt-1">Skor bracket tim A vs tim B, pemenang ronde, dan jadwal match.</p>
                </div>
                <button disabled class="w-full py-2 rounded-xl bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-400 cursor-not-allowed">
                    CSV Pertandingan (Tahap 8)
                </button>
            </div>

            <!-- 4. Data Klasemen -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm flex flex-col justify-between space-y-4">
                <div>
                    <div class="h-10 w-10 rounded-xl bg-sky-50 text-[#1769AA] flex items-center justify-center mb-3">
                        <i data-lucide="list-ordered" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-sm font-black uppercase text-[#111827]">Data Klasemen</h3>
                    <p class="text-xs text-slate-500 mt-1">Placement points, kill points, WWCD / Booyah, dan total poin tim.</p>
                </div>
                <button disabled class="w-full py-2 rounded-xl bg-slate-100 border border-slate-200 text-[11px] font-bold text-slate-400 cursor-not-allowed">
                    CSV Klasemen (Tahap 8)
                </button>
            </div>
        </div>
    </div>
@endsection
