<div class="bg-gradient-to-r from-[#0A192F] via-[#0F2A56] to-[#0A192F] text-white py-8 border-b border-[#0F2A56]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[10px] font-extrabold uppercase tracking-widest text-[#38BDF8]">
                    Portal Peserta &bull; Captain
                </span>
                <h1 class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-white mt-1">
                    {{ $title ?? 'Manajemen Tim & Kompetisi' }}
                </h1>
                <p class="text-xs text-slate-300 mt-1">
                    Halo, <strong class="text-white">{{ auth()->user()->name }}</strong> &bull; Kelola tim, invoice pembayaran QRIS, dan pantau turnamen yang kamu ikuti.
                </p>
            </div>

            <!-- Quick Action to Tournaments -->
            <a href="{{ route('tournaments.index') }}"
               class="mt-transition self-start sm:self-auto inline-flex items-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-4 py-2 text-xs font-black uppercase tracking-wider text-white shadow-md">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Cari Turnamen</span>
            </a>
        </div>

        <!-- Captain Sub Navigation Tabs (Golrox style clean tabs) -->
        <div class="mt-6 flex items-center gap-2 overflow-x-auto pb-1 border-b border-white/10">
            <a href="{{ route('captain.teams') }}"
               class="mt-transition inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider whitespace-nowrap {{ request()->routeIs('captain.teams') ? 'bg-white text-[#0A192F] shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <i data-lucide="users" class="w-4 h-4 text-[#1769AA]"></i>
                <span>Tim &amp; Pendaftaran</span>
            </a>

            <a href="{{ route('captain.payments') }}"
               class="mt-transition inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider whitespace-nowrap {{ request()->routeIs('captain.payments') ? 'bg-white text-[#0A192F] shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <i data-lucide="receipt" class="w-4 h-4 text-emerald-600"></i>
                <span>Status Pembayaran</span>
            </a>

            <a href="{{ route('captain.history') }}"
               class="mt-transition inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider whitespace-nowrap {{ request()->routeIs('captain.history') ? 'bg-white text-[#0A192F] shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <i data-lucide="history" class="w-4 h-4 text-amber-500"></i>
                <span>Riwayat Turnamen</span>
            </a>

            <a href="{{ route('captain.announcements') }}"
               class="mt-transition inline-flex items-center gap-2 px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-wider whitespace-nowrap {{ request()->routeIs('captain.announcements') ? 'bg-white text-[#0A192F] shadow-sm' : 'text-slate-300 hover:text-white hover:bg-white/10' }}">
                <i data-lucide="megaphone" class="w-4 h-4 text-purple-400"></i>
                <span>Pengumuman</span>
            </a>
        </div>
    </div>
</div>
