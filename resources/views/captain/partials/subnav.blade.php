<div class="bg-gradient-to-b from-[#111C32] to-[#0A1020] border-b border-[#1E2D4A] py-8 sm:py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-xs font-black uppercase tracking-widest text-[#38BDF8]">
                    Portal Peserta &bull; Captain
                </span>
                <h1 class="text-2xl sm:text-3xl font-black uppercase text-[#F8FAFC] tracking-tight mt-1">
                    {{ $title ?? 'Manajemen Tim & Kompetisi' }}
                </h1>
                <p class="text-xs text-[#94A3B8] mt-1">
                    Halo, <strong class="text-[#F8FAFC]">{{ auth()->user()->name }}</strong> &bull; Kelola tim, invoice pembayaran QRIS, dan pantau turnamen yang kamu ikuti.
                </p>
            </div>

            <!-- Quick Action to Tournaments -->
            <a href="{{ route('tournaments.index') }}"
               class="mt-transition self-start sm:self-auto inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] hover:brightness-110 px-4 py-2.5 text-xs font-black uppercase tracking-wider text-white shadow-md shadow-[#1769AA]/30">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Cari Turnamen Baru</span>
            </a>
        </div>

        <!-- Captain Sub Navigation Tabs -->
        <div class="mt-6 flex items-center gap-2 overflow-x-auto pb-1 border-b border-[#1E2D4A]">
            <a href="{{ route('captain.teams') }}"
               class="mt-transition inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider whitespace-nowrap {{ request()->routeIs('captain.teams') ? 'bg-[#17243A] text-[#38BDF8] border-b-2 border-[#38BDF8]' : 'text-[#94A3B8] hover:text-[#F8FAFC] hover:bg-[#111C32]' }}">
                <i data-lucide="users" class="w-4 h-4"></i>
                <span>Tim &amp; Pendaftaran</span>
            </a>

            <a href="{{ route('captain.payments') }}"
               class="mt-transition inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider whitespace-nowrap {{ request()->routeIs('captain.payments') ? 'bg-[#17243A] text-emerald-400 border-b-2 border-emerald-400' : 'text-[#94A3B8] hover:text-[#F8FAFC] hover:bg-[#111C32]' }}">
                <i data-lucide="receipt" class="w-4 h-4"></i>
                <span>Status Pembayaran</span>
            </a>

            <a href="{{ route('captain.history') }}"
               class="mt-transition inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider whitespace-nowrap {{ request()->routeIs('captain.history') ? 'bg-[#17243A] text-amber-400 border-b-2 border-amber-400' : 'text-[#94A3B8] hover:text-[#F8FAFC] hover:bg-[#111C32]' }}">
                <i data-lucide="history" class="w-4 h-4"></i>
                <span>Riwayat Turnamen</span>
            </a>

            <a href="{{ route('captain.announcements') }}"
               class="mt-transition inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider whitespace-nowrap {{ request()->routeIs('captain.announcements') ? 'bg-[#17243A] text-purple-400 border-b-2 border-purple-400' : 'text-[#94A3B8] hover:text-[#F8FAFC] hover:bg-[#111C32]' }}">
                <i data-lucide="megaphone" class="w-4 h-4"></i>
                <span>Pengumuman</span>
            </a>
        </div>
    </div>
</div>
