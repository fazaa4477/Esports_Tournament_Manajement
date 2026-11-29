@extends('layouts.organizer')

@section('title', 'Verifikasi Pembayaran — Organizer Panel')
@section('page_title', 'Verifikasi Pembayaran Manual')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-black uppercase text-[#111827]">Antrean Pembayaran</h2>
                <p class="text-xs text-slate-500">Daftar bukti transfer QRIS pendaftaran tim yang perlu diverifikasi.</p>
            </div>
        </div>

        @if ($registrations->isNotEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-extrabold border-b border-slate-200">
                            <tr>
                                <th class="p-4">Invoice</th>
                                <th class="p-4">Turnamen</th>
                                <th class="p-4">Tim</th>
                                <th class="p-4">Nominal</th>
                                <th class="p-4">Status</th>
                                <th class="p-4">Bukti</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($registrations as $reg)
                                @php
                                    $tournament = $reg->tournament;
                                    $verificationAvailable = $tournament
                                        && ($tournament->status === \App\Models\Tournament::STATUS_OPEN
                                            || ($tournament->status === \App\Models\Tournament::STATUS_CLOSED && $tournament->closed_by_capacity))
                                        && $tournament->start_date
                                        && now()->lt($tournament->start_date);
                                    $verificationLocked = $tournament
                                        && $tournament->start_date
                                        && now()->greaterThanOrEqualTo($tournament->start_date);
                                    $badge = match($reg->status) {
                                        'verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                        'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <tr class="hover:bg-slate-50 mt-transition">
                                    <td class="p-4 font-mono font-bold text-[#1769AA]">{{ $reg->invoice_code }}</td>
                                    <td class="p-4 font-bold text-[#111827]">{{ $reg->tournament?->title }}</td>
                                    <td class="p-4 text-[#111827]">{{ $reg->team?->name }}</td>
                                    <td class="p-4 font-mono text-amber-600 font-bold">
                                        {{ $reg->amount_paid > 0 ? 'Rp ' . number_format($reg->amount_paid, 0, ',', '.') : 'Gratis' }}
                                    </td>
                                    <td class="p-4">
                                        <span class="px-2.5 py-1 rounded text-[10px] font-black uppercase border {{ $badge }}">
                                            {{ $reg->status }}
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        @if ($reg->proof_path)
                                            <a href="{{ route('organizer.registrations.proof',$reg) }}" target="_blank" class="text-[#1769AA] underline font-bold">
                                                Lihat Bukti
                                            </a>
                                        @else
                                            <span class="text-slate-400 italic">Belum ada</span>
                                        @endif
                                        @if($verificationAvailable && $reg->status==='pending')
                                            <form method="POST" action="{{ route('organizer.registrations.approve',$reg->id) }}" class="mt-2" onsubmit="return confirm('Setujui pembayaran dan pertahankan slot terreservasi?')">@csrf<button class="text-emerald-700 underline">Setujui</button></form>
                                            <form method="POST" action="{{ route('organizer.registrations.reject',$reg->id) }}" class="mt-1 flex gap-1" onsubmit="if(!this.reason.value.trim()){const reason=prompt('Masukkan alasan penolakan (wajib):');if(reason===null)return false;this.reason.value=reason.trim()}return Boolean(this.reason.value.trim())&&confirm('Tolak pembayaran dan kembalikan slot?')">@csrf<input name="reason" maxlength="1000" placeholder="Alasan wajib" class="w-32 rounded border text-xs"><button class="text-rose-700 underline">Tolak</button></form>
                                        @endif
                                        @if($verificationAvailable && $reg->status==='verified')<form method="POST" action="{{ route('organizer.registrations.cancel-verification',$reg) }}" class="mt-2" onsubmit="return confirm('Batalkan verifikasi dan kembalikan status ke pending?')">@csrf<button class="text-amber-700 underline">Batalkan Verifikasi</button></form>@endif
                                        @if($verificationLocked || ($tournament && in_array($tournament->status, ['ongoing', 'finished'], true)))
                                            <p class="mt-2 max-w-xs rounded-lg border border-amber-200 bg-amber-50 p-2 text-[11px] leading-relaxed text-amber-900">
                                                <span class="font-bold">Verifikasi Pembayaran Dikunci</span><br>
                                                Turnamen telah dimulai. Approve, Reject, dan Cancel Verification tidak dapat dilakukan lagi.<br>
                                                Jadwal mulai: {{ $tournament->start_date?->format('d M Y, H:i') ?? '—' }}.
                                                @if($tournament->status !== 'finished')<span class="mt-1 block text-amber-800">Jika jadwal tertunda, perbarui jadwal mulai lalu buka kembali turnamen. Mengubah status menjadi open saja tidak cukup jika waktu mulai masih di masa lalu.</span>@endif
                                            </p>
                                        @elseif($tournament && $tournament->status !== \App\Models\Tournament::STATUS_OPEN && in_array($reg->status, ['pending', 'verified'], true))
                                            <p class="mt-2 text-[11px] text-slate-500">Aksi verifikasi tersedia kembali setelah turnamen dibuka dan jadwal mulai masih di masa mendatang.</p>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>{{ $registrations->links() }}</div>
        @else
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center max-w-lg mx-auto shadow-sm">
                <div class="h-14 w-14 rounded-2xl bg-slate-100 text-emerald-600 flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="shield-check" class="w-7 h-7"></i>
                </div>
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Pembayaran Masuk</h3>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                    Semua pembayaran QRIS dan bukti transfer yang diunggah oleh Captain akan terdata di sini untuk diverifikasi atau ditolak.
                </p>
            </div>
        @endif
    </div>
@endsection
