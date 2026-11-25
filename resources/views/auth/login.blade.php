@extends('layouts.public')

@section('title', 'Masuk — MyTournament')

@section('content')
    <div class="max-w-md mx-auto px-4 sm:px-6 py-14 sm:py-20">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <div class="mb-6 text-center">
                <div class="flex justify-center mb-3">
                    <x-brand-logo variant="light" :showTagline="true" size="lg" />
                </div>
                <h1 class="text-2xl font-black uppercase tracking-tight text-[#111827]">Masuk ke Akun</h1>
                <p class="mt-1 text-xs text-slate-500">
                    Gunakan email dan password Captain atau Organizer Anda.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 p-3.5 text-xs text-rose-700">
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
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#111827] mb-1.5">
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
                           class="mt-transition w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-[#111827] placeholder:text-slate-400 focus:bg-white focus:border-[#1769AA] focus:outline-none focus:ring-1 focus:ring-[#1769AA]">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#111827] mb-1.5">
                        Password
                    </label>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           autocomplete="current-password"
                           placeholder="Masukkan password"
                           class="mt-transition w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-[#111827] placeholder:text-slate-400 focus:bg-white focus:border-[#1769AA] focus:outline-none focus:ring-1 focus:ring-[#1769AA]">
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                        <input type="checkbox"
                               name="remember"
                               value="1"
                               {{ old('remember') ? 'checked' : '' }}
                               class="h-4 w-4 rounded border-slate-300 text-[#1769AA] focus:ring-[#1769AA]">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit"
                        class="mt-transition w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-4 py-3 text-xs font-black uppercase tracking-wider text-white shadow-sm active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-[#1769AA]">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-extrabold text-[#1769AA] hover:underline">
                        Daftar sebagai Captain
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
