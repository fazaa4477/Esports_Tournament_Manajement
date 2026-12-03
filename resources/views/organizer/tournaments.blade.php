@extends('layouts.organizer')

@section('title', 'Turnamen Saya — Organizer Panel')
@section('page_title', 'Manajemen Turnamen Saya')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-black uppercase text-[#111827]">Daftar Turnamen</h2>
                <p class="text-xs text-slate-500">Kelola turnamen yang dibuat oleh akun Organizer Anda.</p>
            </div>
            <a href="{{ route('organizer.tournaments.create') }}" class="rounded-xl bg-[#1769AA] px-4 py-2 text-xs font-bold text-white">Buat Turnamen</a>
        </div>

        @if ($tournaments->isNotEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-extrabold border-b border-slate-200">
                            <tr>
                                <th class="p-4">Turnamen</th>
                                <th class="p-4">Game</th>
                                <th class="p-4">Prize Pool</th>
                                <th class="p-4">Slot</th>
                                <th class="p-4">Status</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($tournaments as $t)
                                <tr class="hover:bg-slate-50 mt-transition">
                                    <td class="p-4">
                                        <span class="font-extrabold text-[#111827] block">{{ $t->title }}</span>
                                        <span class="text-[10px] text-slate-400">{{ $t->slug }}</span>
                                    </td>
                                    <td class="p-4 font-bold text-[#1769AA]">{{ $t->game?->name }}</td>
                                    <td class="p-4 font-mono font-bold text-amber-600">Rp {{ number_format($t->prize_pool, 0, ',', '.') }}</td>
                                    <td class="p-4 font-mono text-[#111827]">{{ $t->remaining_slots }} / {{ $t->max_slots }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase border {{ $t->status === 'upcoming' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                            Kompetisi {{ $t->status }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase border {{ $t->registration_status === 'open' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-700 border-slate-200' }}">
                                            Pendaftaran {{ $t->registration_status }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-right">
                                        <a href="{{ route('organizer.tournaments.show', $t->id) }}" class="text-xs font-bold text-[#1769AA] hover:underline">Detail</a>
                                        <a href="{{ route('organizer.tournaments.edit', $t->id) }}" class="ml-2 text-xs font-bold text-slate-600 hover:underline">Edit</a>
                                        <form action="{{ route('organizer.tournaments.destroy', $t->id) }}" method="POST" class="ml-2 inline" onsubmit="return confirm('Hapus turnamen ini? Turnamen yang memiliki riwayat atau aktivitas tidak dapat dihapus.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $tournaments->links() }}</div>
        @else
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-amber-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="trophy" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Turnamen</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Anda belum membuat turnamen. Buat turnamen untuk mulai menerima pendaftaran.
                </p>
            </div>
        @endif
    </div>
@endsection
