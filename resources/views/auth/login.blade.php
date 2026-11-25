@extends('layouts.public')

@section('title', 'Masuk — MyTournament')

@section('content')
    <div class="max-w-md mx-auto px-4 sm:px-6 py-14 sm:py-20">
        <div class="rounded-3xl border border-[#1E2D4A] bg-[#17243A] p-6 sm:p-8 shadow-2xl relative overflow-hidden">
            <!-- Subtle Top Accent Glow -->
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-[#1769AA] via-[#38BDF8] to-[#1769AA]"></div>

            <div class="mb-6 text-center">
                <div class="flex justify-center mb-3">
                    <x-brand-logo variant="dark" :showTagline="true" size="lg" />
                </div>
                <h1 class="text-2xl font-black uppercase tracking-tight text-[#F8FAFC]">Masuk ke Akun</h1>
                <p class="mt-1 text-xs text-[#94A3B8]">
                    Gunakan email dan password Captain atau Organizer Anda.
                </p>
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

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-black uppercase tracking-wider text-[#F8FAFC] mb-1.5">
                        Email
                    </label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="email"
                           placeholder="nama@email.com"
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
                           autocomplete="current-password"
                           placeholder="Masukkan password"
                           class="mt-transition w-full rounded-xl border border-[#1E2D4A] bg-[#111C32] px-4 py-2.5 text-xs text-[#F8FAFC] placeholder:text-[#94A3B8]/60 focus:border-[#38BDF8] focus:outline-none focus:ring-1 focus:ring-[#38BDF8]">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-xs text-[#94A3B8] cursor-pointer">
                        <input type="checkbox"
                               name="remember"
                               value="1"
                               {{ old('remember') ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-[#1E2D4A] bg-[#111C32] text-[#1769AA] focus:ring-[#38BDF8]">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit"
                        class="mt-transition w-full inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#1769AA] to-[#3B82F6] hover:brightness-110 px-4 py-3 text-xs font-black uppercase tracking-wider text-white shadow-lg shadow-[#1769AA]/40 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-[#38BDF8]">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk ke Arena</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-[#1E2D4A] text-center">
                <p class="text-xs text-[#94A3B8]">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-extrabold text-[#38BDF8] hover:underline">
                        Daftar sebagai Captain
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
