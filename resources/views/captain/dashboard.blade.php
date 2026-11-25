@extends('layouts.captain')

@section('title', 'Dashboard Captain — MyTournament')
@section('page_title', 'Dashboard Captain')

@section('content')
    <div class="space-y-6">
        <!-- Greeting & User Identity Card -->
        <div class="rounded-xl border border-slate-200 bg-white p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#1769AA]">Selamat Datang</p>
                    <h2 class="mt-1 text-2xl font-bold text-[#0A192F]">Halo, {{ $user->name }}</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Anda masuk ke panel Captain MyTournament. Gunakan panel ini untuk mengelola pendaftaran tim dan pembayaran turnamen.
                    </p>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit"
                            class="mt-transition inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:border-red-300 hover:bg-red-50 hover:text-red-700 focus:outline-none focus:ring-2 focus:ring-red-400">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        Keluar
                    </button>
                </form>
            </div>

            <div class="mt-6 pt-6 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <p class="text-xs font-medium text-slate-500">Email Akun</p>
                    <p class="mt-1 text-sm font-semibold text-[#111827]">{{ $user->email }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Nomor Telepon</p>
                    <p class="mt-1 text-sm font-semibold text-[#111827]">{{ $user->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500">Role Akses</p>
                    <p class="mt-1 inline-flex items-center gap-1.5 text-sm font-semibold text-[#1769AA]">
                        <i data-lucide="shield" class="w-4 h-4"></i>
                        {{ ucfirst($user->role) }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Stage 2 Placeholder Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-6">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-lg bg-[#0A192F]/5 text-[#1769AA] flex items-center justify-center">
                        <i data-lucide="users" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-[#0A192F]">Pendaftaran Tim &amp; Turnamen</h3>
                        <p class="text-xs text-slate-500">Dijadwalkan pada Tahap 4</p>
                    </div>
                </div>
                <p class="mt-4 text-sm text-slate-600 leading-relaxed">
                    Daftar turnamen yang diikuti, form pengisian tim &amp; roster, serta riwayat pendaftaran akan ditampilkan di bagian ini setelah modul Tahap 4 diaktifkan.
                </p>
            </div>

            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-6">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-lg bg-[#0A192F]/5 text-[#1769AA] flex items-center justify-center">
                        <i data-lucide="receipt" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-[#0A192F]">Invoice &amp; Bukti Pembayaran</h3>
                        <p class="text-xs text-slate-500">Dijadwalkan pada Tahap 4 &amp; 5</p>
                    </div>
                </div>
                <p class="mt-4 text-sm text-slate-600 leading-relaxed">
                    Informasi biaya pendaftaran, QRIS penyelenggara, unggah bukti transfer, dan status verifikasi pembayaran akan tersedia di sini.
                </p>
            </div>
        </div>
    </div>
@endsection
