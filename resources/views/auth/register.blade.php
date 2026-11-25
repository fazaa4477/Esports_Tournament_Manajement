@extends('layouts.public')

@section('title', 'Daftar Captain — MyTournament')

@section('content')
    <div class="max-w-md mx-auto px-4 sm:px-6 py-14 sm:py-20">
        <div class="rounded-3xl border border-[#1E2D4A] bg-[#17243A] p-6 sm:p-8 shadow-2xl relative overflow-hidden">
            <!-- Subtle Top Accent Glow -->
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#1769AA] via-[#38BDF8] to-[#1769AA]"></div>

            <div class="mb-6 text-center">
                <div class="flex justify-center mb-3">
                    <x-brand-logo variant="dark" :showTagline="true" size="lg" />
                </div>
                <h1 class="text-2xl font-black uppercase tracking-tight text-[#F8FAFC]">Registrasi Captain</h1>
                <p class="mt-1 text-xs text-[#94A3B8]">
                    Buat akun Captain untuk mendaftarkan skuadmu ke turnamen.
                </p>
            </div>

            <div class="mb-5 flex items-start gap-2.5 rounded-xl border border-[#38BDF8]/30 bg-[#111C32] px-3.5 py-2.5 text-xs text-[#94A3B8]">
                <i data-lucide="info" class="w-4 h-4 shrink-0 text-[#38BDF8] mt-0.5"></i>
                <span>Pendaftaran publik otomatis terdaftar sebagai <strong class="text-[#38BDF8]">Captain</strong>. Akun Organizer dikelola secara terpisah.</span>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-rose-500/40 bg-rose-950/40 p-3.5 text-xs text-rose-200">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-black uppercase tracking-wider text-[#F8FAFC] mb-1.5">
                        Nama Lengkap
                    </label>
                    <input id="name"
                           name="name"
                           type="text"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           autocomplete="name"
                           placeholder="Masukkan nama lengkap"
                           class="mt-transition w-full rounded-xl border border-[#1E2D4A] bg-[#111C32] px-4 py-2.5 text-xs text-[#F8FAFC] placeholder:text-[#94A3B8]/60 focus:border-[#38BDF8] focus:outline-none focus:ring-1 focus:ring-[#38BDF8]">
                </div>

                <div>
                    <label for="email" class="block text-xs font-black uppercase tracking-wider text-[#F8FAFC] mb-1.5">
                        Email
                    </label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           placeholder="nama@email.com"
                           class="mt-transition w-full rounded-xl border border-[#1E2D4A] bg-[#111C32] px-4 py-2.5 text-xs text-[#F8FAFC] placeholder:text-[#94A3B8]/60 focus:border-[#38BDF8] focus:outline-none focus:ring-1 focus:ring-[#38BDF8]">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-black uppercase tracking-wider text-[#F8FAFC] mb-1.5">
                        Nomor WhatsApp / Telepon
                    </label>
                    <input id="phone"
                           name="phone"
                           type="text"
                           value="{{ old('phone') }}"
                           required
                           autocomplete="tel"
                           placeholder="081234567890"
                           class="mt-transition w-full rounded-xl border border-[#1E2D4A] bg-[#111C32] px-4 py-2.5 text-xs text-[#F8FAFC] placeholder:text-[#94A3B8]/60 focus:border-[#38BDF8] focus:outline-none focus:ring-1 focus:ring-[#38BDF8]">
                </div>

                <div>
                    <label for="password" class="block text-xs font-black uppercase tracking-wider text-[#F8FAFC] mb-1.5">
                        Password
                    </label>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="mt-transition w-full rounded-xl border border-[#1E2D4A] bg-[#111C32] px-4 py-2.5 text-xs text-[#F8FAFC] placeholder:text-[#94A3B8]/60 focus:border-[#38BDF8] focus:outline-none focus:ring-1 focus:ring-[#38BDF8]">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-black uppercase tracking-wider text-[#F8FAFC] mb-1.5">
                        Konfirmasi Password
                    </label>
                    <input id="password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           autocomplete="new-password"
                           placeholder="Ulangi password"
                           class="mt-transition w-full rounded-xl border border-[#1E2D4A] bg-[#111C32] px-4 py-2.5 text-xs text-[#F8FAFC] placeholder:text-[#94A3B8]/60 focus:border-[#38BDF8] focus:outline-none focus:ring-1 focus:ring-[#38BDF8]">
                </div>

                <button type="submit"
                        class="mt-transition w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] hover:brightness-110 px-4 py-3 text-xs font-black uppercase tracking-wider text-white shadow-lg shadow-[#1769AA]/40 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-[#38BDF8]">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Buat Akun Captain</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-[#1E2D4A] text-center">
                <p class="text-xs text-[#94A3B8]">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-extrabold text-[#38BDF8] hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
