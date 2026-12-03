@extends('layouts.organizer')

@section('title', 'Kelola Pertandingan — Organizer Panel')
@section('page_title', 'Manajemen Pertandingan')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-black uppercase text-[#111827]">Jadwal &amp; Hasil Pertandingan</h2>
                <p class="text-xs text-slate-500">Susun pertandingan single elimination dan kelola hasilnya secara manual.</p>
            </div>
        </div>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-bold">Perubahan belum dapat disimpan.</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="GET" action="{{ route('organizer.matches') }}" class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-end">
            <label class="flex-1 text-xs font-bold text-slate-600">
                Pilih turnamen bracket
                <select name="tournament_id" required class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 focus:border-[#1769AA] focus:outline-none focus:ring-2 focus:ring-blue-100">
                    <option value="">Pilih turnamen</option>
                    @foreach ($tournaments as $item)
                        <option value="{{ $item->id }}" @selected($tournament?->id === $item->id)>{{ $item->title }} · {{ $item->game?->name }}</option>
                    @endforeach
                </select>
            </label>
            <button class="rounded-xl bg-[#1769AA] px-5 py-2.5 text-xs font-black uppercase text-white transition hover:bg-blue-700">Tampilkan</button>
        </form>

        @if ($tournament)
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">{{ $tournament->game?->name }} · Single Elimination</p>
                    <h3 class="mt-1 text-lg font-black text-[#0A192F]">{{ $tournament->title }}</h3>
                </div>
                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-bold uppercase text-blue-800">Kompetisi {{ $tournament->status }}</span>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold uppercase text-emerald-800">Pendaftaran {{ $tournament->registration_status }}</span>
            </div>

            @if ($tournament->status !== \App\Models\Tournament::STATUS_FINISHED)
                <details class="group rounded-2xl border border-blue-200 bg-white shadow-sm" open>
                    <summary class="cursor-pointer list-none rounded-t-2xl bg-blue-50 px-5 py-4 text-sm font-black text-[#0A192F]">
                        <span class="mr-2 text-[#1769AA]">+</span> Buat pertandingan
                    </summary>
                    <form method="POST" action="{{ route('organizer.tournaments.matches.store', $tournament->id) }}" class="grid gap-4 p-5 md:grid-cols-2">
                        @csrf
                        <label class="text-xs font-bold text-slate-600">Nama babak
                            <input name="round_name" value="{{ old('round_name') }}" maxlength="100" required placeholder="Contoh: Quarter Final" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium text-slate-800">
                        </label>
                        <label class="text-xs font-bold text-slate-600">Nomor pertandingan
                            <input name="match_number" type="number" min="1" value="{{ old('match_number', 1) }}" required class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium text-slate-800">
                        </label>
                        <label class="text-xs font-bold text-slate-600">Jadwal (opsional)
                            <input name="scheduled_at" type="datetime-local" value="{{ old('scheduled_at') }}" class="mt-1.5 w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm font-medium text-slate-800">
                        </label>
                        <div class="hidden md:block"></div>

                        @foreach ([['A', 'team_a_id', 'team_a_source_match_id'], ['B', 'team_b_id', 'team_b_source_match_id']] as [$slot, $teamField, $sourceField])
                            <fieldset class="space-y-3 rounded-xl border border-slate-200 p-4">
                                <legend class="px-1 text-xs font-black uppercase text-[#1769AA]">Slot Team {{ $slot }}</legend>
                                <label class="block text-xs font-bold text-slate-600">Tim (boleh dikosongkan)
                                    <select name="{{ $teamField }}" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800">
                                        <option value="">Slot kosong / menunggu</option>
                                        @foreach ($teams as $team)<option value="{{ $team->id }}" @selected((string) old($teamField) === (string) $team->id)>{{ $team->name }}</option>@endforeach
                                    </select>
                                </label>
                                <label class="block text-xs font-bold text-slate-600">Sumber pemenang (opsional)
                                    <select name="{{ $sourceField }}" class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800">
                                        <option value="">Tidak ada pertandingan sumber</option>
                                        @foreach ($allMatches as $source)
                                            <option value="{{ $source->id }}" @selected((string) old($sourceField) === (string) $source->id)>{{ $source->round_name }} Match {{ $source->match_number }}{{ $source->winner ? ' · Pemenang: '.$source->winner->name : '' }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </fieldset>
                        @endforeach

                        <div class="flex items-center justify-between gap-3 md:col-span-2">
                            <p class="text-xs leading-relaxed text-slate-500">Pemenang tidak dipindahkan otomatis. Pilih pemenang sebagai peserta babak berikutnya setelah hasil pertandingan sumber selesai.</p>
                            <button class="shrink-0 rounded-xl bg-[#1769AA] px-5 py-3 text-xs font-black uppercase text-white transition hover:bg-blue-700">Simpan pertandingan</button>
                        </div>
                    </form>
                </details>
            @endif

            @if ($matches->isNotEmpty())
                <div class="space-y-6">
                    @foreach ($matches as $roundName => $roundMatches)
                        <section aria-labelledby="round-{{ \Illuminate\Support\Str::slug($roundName) }}">
                            <div class="mb-3 flex items-center gap-3">
                                <h3 id="round-{{ \Illuminate\Support\Str::slug($roundName) }}" class="text-sm font-black uppercase tracking-wide text-[#0A192F]">{{ $roundName }}</h3>
                                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-[10px] font-bold text-[#1769AA]">{{ $roundMatches->count() }} pertandingan</span>
                                <span class="h-px flex-1 bg-slate-200"></span>
                            </div>

                            <div class="grid gap-4 xl:grid-cols-2">
                                @foreach ($roundMatches as $match)
                                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                                        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-3">
                                            <p class="text-xs font-black text-[#1769AA]">Match {{ $match->match_number }}</p>
                                            <div class="flex items-center gap-2">
                                                @if ($match->scheduled_at)<span class="text-[11px] text-slate-500">{{ $match->scheduled_at->format('d M Y, H:i') }}</span>@endif
                                                <span class="rounded-full px-2.5 py-1 text-[10px] font-black uppercase {{ $match->status === \App\Models\MatchModel::STATUS_COMPLETED ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $match->status }}</span>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2 px-5 py-5 text-center">
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-extrabold {{ $match->winner_team_id === $match->team_a_id ? 'text-emerald-700' : 'text-slate-800' }}">{{ $match->teamA?->name ?? ($match->teamASourceMatch ? 'Menunggu Pemenang '.$match->teamASourceMatch->round_name.' Match '.$match->teamASourceMatch->match_number : 'Slot belum diisi') }}</p>
                                                <p class="mt-1 font-mono text-2xl font-black text-[#0A192F]">{{ $match->status === 'completed' || $match->score_a > 0 || $match->score_b > 0 ? $match->score_a : '—' }}</p>
                                            </div>
                                            <span class="text-[10px] font-black uppercase text-slate-400">VS</span>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-extrabold {{ $match->winner_team_id === $match->team_b_id ? 'text-emerald-700' : 'text-slate-800' }}">{{ $match->teamB?->name ?? ($match->teamBSourceMatch ? 'Menunggu Pemenang '.$match->teamBSourceMatch->round_name.' Match '.$match->teamBSourceMatch->match_number : 'Slot belum diisi') }}</p>
                                                <p class="mt-1 font-mono text-2xl font-black text-[#0A192F]">{{ $match->status === 'completed' || $match->score_a > 0 || $match->score_b > 0 ? $match->score_b : '—' }}</p>
                                            </div>
                                        </div>

                                        @if ($match->winner)
                                            <div class="mx-5 mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs text-emerald-900">
                                                <span class="font-black">Pemenang: {{ $match->winner->name }}</span>
                                                <span class="ml-1 text-emerald-800">· pilih tim ini secara manual pada slot pertandingan berikutnya.</span>
                                            </div>
                                        @endif

                                        @if ($match->status === 'completed' || $tournament->status !== \App\Models\Tournament::STATUS_FINISHED)
                                        <details class="border-t border-slate-100">
                                            <summary class="cursor-pointer px-5 py-3 text-xs font-bold text-[#1769AA] hover:bg-slate-50">{{ $match->status === 'completed' ? 'Koreksi skor' : 'Edit pertandingan / skor' }}</summary>
                                            @if ($match->status === 'completed')
                                                <form method="POST" action="{{ route('organizer.tournaments.matches.update', [$tournament->id, $match->id]) }}" class="grid gap-3 px-5 pb-5 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                                                    @csrf @method('PUT')
                                                    <label class="text-xs font-bold text-slate-600">Skor Team A<input type="number" name="score_a" min="0" required value="{{ $match->score_a }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
                                                    <label class="text-xs font-bold text-slate-600">Skor Team B<input type="number" name="score_b" min="0" required value="{{ $match->score_b }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
                                                    <button class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-2.5 text-xs font-black text-amber-900 hover:bg-amber-100">Simpan koreksi</button>
                                                    <p class="text-[11px] leading-relaxed text-slate-500 sm:col-span-3">Backend menolak koreksi jika hasil sudah ditempatkan pada pertandingan lain.</p>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('organizer.tournaments.matches.update', [$tournament->id, $match->id]) }}" class="grid gap-3 p-5 md:grid-cols-2">
                                                    @csrf @method('PUT')
                                                    <label class="text-xs font-bold text-slate-600">Nama babak<input name="round_name" maxlength="100" required value="{{ $match->round_name }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
                                                    <label class="text-xs font-bold text-slate-600">Nomor pertandingan<input type="number" min="1" name="match_number" required value="{{ $match->match_number }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
                                                    <label class="text-xs font-bold text-slate-600">Jadwal (opsional)<input type="datetime-local" name="scheduled_at" value="{{ $match->scheduled_at?->format('Y-m-d\\TH:i') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
                                                    <div class="hidden md:block"></div>
                                                    @foreach ([['A', 'team_a_id', 'team_a_source_match_id', $match->team_a_id, $match->team_a_source_match_id], ['B', 'team_b_id', 'team_b_source_match_id', $match->team_b_id, $match->team_b_source_match_id]] as [$slot, $teamField, $sourceField, $currentTeamId, $currentSourceId])
                                                        <fieldset class="space-y-2 rounded-xl border border-slate-200 p-3">
                                                            <legend class="px-1 text-[11px] font-black uppercase text-[#1769AA]">Slot Team {{ $slot }}</legend>
                                                            <label class="block text-xs font-bold text-slate-600">Peserta
                                                                <select name="{{ $teamField }}" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                                                    <option value="">Slot kosong</option>
                                                                    @foreach ($teams as $team)<option value="{{ $team->id }}" @selected($currentTeamId === $team->id)>{{ $team->name }}</option>@endforeach
                                                                </select>
                                                            </label>
                                                            <label class="block text-xs font-bold text-slate-600">Menunggu pemenang
                                                                <select name="{{ $sourceField }}" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                                                                    <option value="">Tanpa sumber</option>
                                                                    @foreach ($allMatches->where('id', '!=', $match->id) as $source)
                                                                        <option value="{{ $source->id }}" @selected($currentSourceId === $source->id)>{{ $source->round_name }} Match {{ $source->match_number }}{{ $source->winner ? ' · Pemenang: '.$source->winner->name : '' }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </label>
                                                        </fieldset>
                                                    @endforeach
                                                    <label class="text-xs font-bold text-slate-600">Skor Team A<input type="number" name="score_a" min="0" value="{{ $match->score_a }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
                                                    <label class="text-xs font-bold text-slate-600">Skor Team B<input type="number" name="score_b" min="0" value="{{ $match->score_b }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></label>
                                                    <button class="rounded-xl bg-slate-800 px-4 py-3 text-xs font-black uppercase text-white hover:bg-slate-700 md:col-span-2">Simpan perubahan</button>
                                                </form>

                                                <form method="POST" action="{{ route('organizer.tournaments.matches.complete', [$tournament->id, $match->id]) }}" class="grid gap-3 border-t border-slate-100 bg-slate-50 p-5 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
                                                    @csrf
                                                    <label class="text-xs font-bold text-slate-600">Skor Team A<input type="number" name="score_a" min="0" required value="{{ $match->score_a }}" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"></label>
                                                    <label class="text-xs font-bold text-slate-600">Skor Team B<input type="number" name="score_b" min="0" required value="{{ $match->score_b }}" class="mt-1 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm"></label>
                                                    <button class="rounded-lg bg-emerald-700 px-4 py-2.5 text-xs font-black text-white hover:bg-emerald-800">Selesaikan pertandingan</button>
                                                    <p class="text-[11px] text-slate-500 sm:col-span-3">Pertandingan dengan skor seri tidak dapat diselesaikan.</p>
                                                </form>
                                            @endif
                                        </details>
                                        @else
                                            <div class="border-t border-slate-100 bg-slate-50 px-5 py-3 text-xs text-slate-500">Turnamen sudah finished; pertandingan scheduled tidak dapat diubah melalui panel ini.</div>
                                        @endif
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>
            @else
                <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm">
                    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-[#1769AA]"><i data-lucide="swords" class="h-7 w-7"></i></div>
                    <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Pertandingan</h3>
                    <p class="mx-auto mt-1.5 max-w-lg text-xs leading-relaxed text-slate-500">Buat pertandingan manual di atas. Slot kosong tetap akan tampil dan dapat dihubungkan ke pertandingan sumber.</p>
                </div>
            @endif
        @elseif ($tournaments->isEmpty())
            <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm">
                <h3 class="text-base font-black uppercase text-[#111827]">Belum Ada Turnamen Bracket</h3>
                <p class="mt-1.5 text-xs text-slate-500">Buat turnamen dengan game berformat bracket untuk mengelola pertandingan.</p>
            </div>
        @else
            <div class="rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4 text-sm text-blue-900">Pilih turnamen untuk melihat atau mengelola pertandingannya.</div>
        @endif
    </div>
@endsection
