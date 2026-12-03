@extends('layouts.organizer')

@section('title', 'Points System — '.$competition->title)
@section('page_title', 'Pengelolaan Points System')

@section('content')
    @php($defaults = app(\App\Services\PointsScoring::class)->defaults($competition->game))
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-[#1769AA]">{{ $competition->game->name }} · Live Standings</p>
                <h2 class="mt-1 text-xl font-black text-[#0A192F]">{{ $competition->title }}</h2>
                <p class="mt-1 text-sm text-slate-500">Atur poin turnamen dan input hasil setiap ronde.</p>
            </div>
            <a href="{{ route('tournaments.standings', $competition->slug) }}" class="rounded-xl border border-blue-200 px-4 py-2 text-xs font-bold text-[#1769AA] hover:bg-blue-50">Lihat Live Standings</a>
        </div>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-bold">Perubahan belum dapat disimpan.</p>
                <ul class="mt-1 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif
        @if ($competition->status === \App\Models\Tournament::STATUS_FINISHED)
            <div role="status" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">Turnamen sudah finished. Hasil ronde terkunci; gunakan fitur buka kembali turnamen sebelum melakukan koreksi.</div>
        @endif

        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="font-black text-[#0A192F]">Konfigurasi scoring turnamen</h3>
                    <p class="mt-1 text-xs text-slate-500">Poin rank pertama harus tetap sama dengan ambang Booyah/WWCD game.</p>
                </div>
                @if ($config->locked_at)
                    <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-900">Terkunci sejak {{ $config->locked_at->format('d M Y, H:i') }}</span>
                @else
                    <span class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-800">Dapat diubah sebelum pertandingan dimulai</span>
                @endif
            </div>

            <form method="POST" action="{{ route('organizer.tournaments.points.configuration', $competition->id) }}" class="space-y-4">
                @csrf @method('PUT')
                <fieldset @disabled($config->locked_at) class="space-y-4 disabled:opacity-75">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($defaults['placement_points'] as $rank => $defaultValue)
                            <label class="text-xs font-bold text-slate-600">Peringkat {{ $rank }} · default {{ $defaultValue }} poin
                                <input type="number" min="0" step="1" required name="placement_points[{{ $rank }}]" value="{{ old('placement_points.'.$rank, $config->placement_points[$rank] ?? $defaultValue) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800">
                            </label>
                        @endforeach
                    </div>
                    <label class="block max-w-sm text-xs font-bold text-slate-600">Poin per kill
                        <input type="number" min="0" step="1" required name="kill_point_value" value="{{ old('kill_point_value', $config->kill_point_value ?? $defaults['kill_point_value']) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-800">
                    </label>
                </fieldset>
                @unless ($config->locked_at)
                    <button class="rounded-xl bg-[#1769AA] px-5 py-2.5 text-xs font-black uppercase text-white transition hover:bg-blue-700">Simpan konfigurasi</button>
                @endunless
            </form>

            @unless ($config->locked_at)
                <form method="POST" action="{{ route('organizer.tournaments.points.lock', $competition->id) }}" onsubmit="return confirm('Konfirmasi pertandingan pertama sudah dimulai? Konfigurasi scoring akan terkunci permanen.')">
                    @csrf
                    <button class="rounded-xl border border-amber-300 bg-amber-50 px-5 py-2.5 text-xs font-black uppercase text-amber-900 transition hover:bg-amber-100">Konfirmasi pertandingan pertama dimulai</button>
                </form>
            @endunless
        </section>

        <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div><h3 class="font-black text-[#0A192F]">Hasil ronde</h3><p class="mt-1 text-xs text-slate-500">Poin placement, kill, dan total dihitung oleh server.</p></div>
                <form method="GET" action="{{ route('organizer.tournaments.points', $competition->id) }}" class="flex items-end gap-2">
                    <label class="text-xs font-bold text-slate-600">Pilih ronde
                        <select name="round" class="mt-1 block rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                            @foreach ($roundNumbers as $round)<option value="{{ $round }}" @selected((int) $round === $roundNumber)>Ronde {{ $round }}</option>@endforeach
                        </select>
                    </label>
                    <button class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50">Buka</button>
                </form>
            </div>

            @unless ($config->locked_at)
                <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">Konfirmasi bahwa pertandingan pertama dimulai untuk mengunci konfigurasi sebelum mencatat hasil ronde.</div>
            @endunless

            @if ($teams->isNotEmpty())
                @if ($currentRound?->isFinalized())
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">Ronde ini telah difinalisasi pada {{ $currentRound->finalized_at->format('d M Y, H:i') }}. Koreksi akan memperbarui Live Standings setelah disimpan.</div>
                @else
                    <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">Ronde berstatus draft. Semua tim terverifikasi harus memiliki placement unik dan jumlah kill sebelum ronde dapat difinalisasi.</div>
                @endif
                <form method="POST" action="{{ route('organizer.tournaments.points.rounds.save', [$competition->id, $roundNumber]) }}" class="space-y-4" @if($currentRound?->isFinalized()) onsubmit="return confirm('Koreksi ini akan memperbarui hasil ronde dan Live Standings. Lanjutkan?')" @endif>
                    @csrf @method('PUT')
                    <input type="hidden" name="confirm_correction" value="1">
                    <fieldset @disabled(!$config->locked_at || $competition->status === \App\Models\Tournament::STATUS_FINISHED) class="space-y-4 disabled:opacity-60">
                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full min-w-[620px] text-left text-sm">
                            <thead class="bg-slate-50 text-[10px] uppercase tracking-wide text-slate-500"><tr><th class="p-3">Tim terverifikasi</th><th class="p-3">Placement rank</th><th class="p-3">Jumlah kill</th><th class="p-3">Poin saat ini</th></tr></thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($teams as $team)
                                    @php($score = $team->roundScores->firstWhere('round_number', $roundNumber))
                                    <tr>
                                        <td class="p-3 font-bold text-slate-800"><input type="hidden" name="scores[{{ $loop->index }}][team_id]" value="{{ $team->id }}">{{ $team->name }}</td>
                                        <td class="p-3"><input type="number" min="1" max="{{ count($defaults['placement_points']) }}" name="scores[{{ $loop->index }}][placement_rank]" value="{{ old('scores.'.$loop->index.'.placement_rank', $score?->placement_rank) }}" class="w-32 rounded-lg border border-slate-300 px-3 py-2" aria-label="Placement {{ $team->name }}"></td>
                                        <td class="p-3"><input type="number" min="0" name="scores[{{ $loop->index }}][kill_count]" value="{{ old('scores.'.$loop->index.'.kill_count', $score?->kill_count) }}" class="w-32 rounded-lg border border-slate-300 px-3 py-2" aria-label="Jumlah kill {{ $team->name }}"></td>
                                        <td class="p-3 text-xs text-slate-600">{{ $score ? $score->placement_points.' placement + '.$score->kill_points.' kill = '.$score->total_round_points : 'Belum ada hasil' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="text-xs text-slate-500">Baris dengan kedua input kosong tidak mengubah hasil yang sudah tersimpan. Saat finalisasi, setiap tim wajib memiliki placement unik dan kill count yang diisi eksplisit, termasuk 0.</p>
                    @unless($competition->status === \App\Models\Tournament::STATUS_FINISHED)
                        <button class="rounded-xl bg-[#1769AA] px-5 py-2.5 text-xs font-black uppercase text-white transition hover:bg-blue-700">{{ $currentRound?->isFinalized() ? 'Simpan koreksi ronde '.$roundNumber : 'Simpan draft ronde '.$roundNumber }}</button>
                    @endunless
                    </fieldset>
                </form>
                @if (!$currentRound?->isFinalized() && $competition->status !== \App\Models\Tournament::STATUS_FINISHED)
                    <form method="POST" action="{{ route('organizer.tournaments.points.rounds.finalize', [$competition->id, $roundNumber]) }}" onsubmit="return confirm('Finalisasi ronde {{ $roundNumber }}? Semua tim terverifikasi wajib memiliki hasil valid dan standings publik akan diperbarui.')">
                        @csrf
                        <button class="rounded-xl border border-emerald-300 bg-emerald-50 px-5 py-2.5 text-xs font-black uppercase text-emerald-800 transition hover:bg-emerald-100">Finalisasi ronde {{ $roundNumber }}</button>
                    </form>
                @endif
            @else
                <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6 text-center text-sm text-slate-600">Belum ada tim dengan registrasi terverifikasi untuk dimasukkan ke hasil ronde.</div>
            @endif
        </section>
    </div>
@endsection
