@extends('layouts.public')

@section('title', 'Daftar Captain — MyTournament')

@section('content')
    <div class="max-w-md mx-auto px-4 sm:px-6 py-14 sm:py-20">
        <div class="rounded-3xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <div class="mb-6 text-center">
                <div class="flex justify-center mb-3">
                    <x-brand-logo variant="light" :showTagline="true" size="lg" />
                </div>
                <h1 class="text-2xl font-black uppercase tracking-tight text-[#111827]">Registrasi Captain</h1>
                <p class="mt-1 text-xs text-slate-500">
                    Buat akun Captain untuk mendaftarkan skuadmu ke turnamen resmi.
                </p>
            </div>

            <div class="mb-5 flex items-start gap-2.5 rounded-2xl border border-blue-200 bg-blue-50/70 px-3.5 py-2.5 text-xs text-[#1769AA]">
                <i data-lucide="info" class="w-4 h-4 shrink-0 mt-0.5"></i>
                <span>Pendaftaran publik otomatis terdaftar sebagai <strong>Captain</strong>. Akun Organizer dikelola secara terpisah.</span>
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

            <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#111827] mb-1.5">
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
                           class="mt-transition w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-[#111827] placeholder:text-slate-400 focus:bg-white focus:border-[#1769AA] focus:outline-none focus:ring-1 focus:ring-[#1769AA]">
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#111827] mb-1.5">
                        Email
                    </label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email"
                           placeholder="nama@email.com"
                           class="mt-transition w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-[#111827] placeholder:text-slate-400 focus:bg-white focus:border-[#1769AA] focus:outline-none focus:ring-1 focus:ring-[#1769AA]">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-[#111827] mb-1.5">
                        Nomor WhatsApp / Telepon
                    </label>
                    <input id="phone"
                           name="phone"
                           type="text"
                           value="{{ old('phone') }}"
                           required
                           autocomplete="tel"
                           placeholder="081234567890"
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
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter"
                           class="mt-transition w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-[#111827] placeholder:text-slate-400 focus:bg-white focus:border-[#1769AA] focus:outline-none focus:ring-1 focus:ring-[#1769AA]">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#111827] mb-1.5">
                        Konfirmasi Password
                    </label>
                    <input id="password_confirmation"
                           name="password_confirmation"
                           type="password"
                           required
                           autocomplete="new-password"
                           placeholder="Ulangi password"
                           class="mt-transition w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-xs text-[#111827] placeholder:text-slate-400 focus:bg-white focus:border-[#1769AA] focus:outline-none focus:ring-1 focus:ring-[#1769AA]">
                </div>

                <button type="submit"
                        class="mt-transition w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1769AA] hover:bg-[#3B82F6] px-4 py-3 text-xs font-black uppercase tracking-wider text-white shadow-sm active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-[#1769AA]">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                    <span>Buat Akun Captain</span>
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-extrabold text-[#1769AA] hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection
