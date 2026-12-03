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
                <form method="GET" data-report-export-form data-report-type="registrations" action="{{ route('organizer.reports.registrations', '__ID__') }}" class="space-y-2">
                    <label class="sr-only">Pilih turnamen</label><select data-report-tournament name="tournament" class="w-full rounded-lg border border-slate-300 px-2 py-2 text-xs" required><option value="">Pilih turnamen</option>@foreach ($tournaments as $tournament)<option value="{{ $tournament->id }}">{{ $tournament->title }}</option>@endforeach</select>
                    <button class="w-full rounded-xl bg-[#1769AA] py-2 text-[11px] font-bold text-white hover:bg-[#145b91]" @disabled($tournaments->isEmpty())>Unduh CSV Pendaftaran</button>
                </form>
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
                <form method="GET" data-report-export-form data-report-type="payments" action="{{ route('organizer.reports.payments', '__ID__') }}" class="space-y-2"><label class="sr-only">Pilih turnamen</label><select data-report-tournament name="tournament" class="w-full rounded-lg border border-slate-300 px-2 py-2 text-xs" required><option value="">Pilih turnamen</option>@foreach ($tournaments as $tournament)<option value="{{ $tournament->id }}">{{ $tournament->title }}</option>@endforeach</select><button class="w-full rounded-xl bg-[#1769AA] py-2 text-[11px] font-bold text-white hover:bg-[#145b91]" @disabled($tournaments->isEmpty())>Unduh CSV Pembayaran</button></form>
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
                <form method="GET" data-report-export-form data-report-type="matches" action="{{ route('organizer.reports.matches', '__ID__') }}" class="space-y-2"><label class="sr-only">Pilih turnamen</label><select data-report-tournament name="tournament" class="w-full rounded-lg border border-slate-300 px-2 py-2 text-xs" required><option value="">Pilih turnamen</option>@foreach ($tournaments as $tournament)<option value="{{ $tournament->id }}">{{ $tournament->title }}</option>@endforeach</select><button class="w-full rounded-xl bg-[#1769AA] py-2 text-[11px] font-bold text-white hover:bg-[#145b91]" @disabled($tournaments->isEmpty())>Unduh CSV Pertandingan</button></form>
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
                <form method="GET" data-report-export-form data-report-type="standings" action="{{ route('organizer.reports.standings', '__ID__') }}" class="space-y-2"><label class="sr-only">Pilih turnamen</label><select data-report-tournament name="tournament" class="w-full rounded-lg border border-slate-300 px-2 py-2 text-xs" required><option value="">Pilih turnamen</option>@foreach ($tournaments as $tournament)<option value="{{ $tournament->id }}">{{ $tournament->title }}</option>@endforeach</select><button class="w-full rounded-xl bg-[#1769AA] py-2 text-[11px] font-bold text-white hover:bg-[#145b91]" @disabled($tournaments->isEmpty())>Unduh CSV Klasemen</button></form>
            </div>
        </div>
    </div>
    <script>
        document.querySelectorAll('[data-report-export-form]').forEach((form) => {
            const select = form.querySelector('[data-report-tournament]');
            const base = form.action.replace(/__ID__\/[^/]+\.csv$/, '');
            form.addEventListener('submit', (event) => {
                if (!select.value) { event.preventDefault(); return; }
                form.action = base + encodeURIComponent(select.value) + '/' + form.dataset.reportType + '.csv';
            });
        });
    </script>
@endsection
