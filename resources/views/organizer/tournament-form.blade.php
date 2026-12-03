@extends('layouts.organizer')
@section('title',$tournament->exists?'Edit Turnamen':'Buat Turnamen')
@section('page_title',$tournament->exists?'Edit Turnamen':'Buat Turnamen')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $tournament->exists?route('organizer.tournaments.update',$tournament->id):route('organizer.tournaments.store') }}" class="mx-auto max-w-5xl space-y-5">
    @csrf @if($tournament->exists) @method('PUT') @endif
    @if($errors->any())<div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    @php($input='mt-1 w-full rounded-xl border-slate-300 bg-slate-50 text-sm focus:border-[#1769AA] focus:ring-[#1769AA]')
    <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7"><h2 class="text-sm font-black uppercase text-[#1769AA]">1. Informasi Turnamen</h2><div class="grid gap-4 sm:grid-cols-2">
        <label class="text-sm font-semibold sm:col-span-2">Nama turnamen<input name="title" required maxlength="255" value="{{ old('title',$tournament->title) }}" class="{{ $input }}"></label>
        <label class="text-sm font-semibold">Biaya pendaftaran<input name="entry_fee" type="number" min="0" step="1000" required value="{{ old('entry_fee',$tournament->entry_fee) }}" class="{{ $input }}"></label>
        <label class="text-sm font-semibold">Prize pool<input name="prize_pool" type="number" min="0" step="1000" required value="{{ old('prize_pool',$tournament->prize_pool) }}" class="{{ $input }}"></label>
        <label class="text-sm font-semibold">Status Kompetisi<select id="tournament-status" name="status" required class="{{ $input }}">@foreach(['upcoming','ongoing','finished'] as $status)<option value="{{ $status }}" @disabled($status==='finished' && !($canFinish ?? false) && $tournament->status!=='finished') @selected(old('status',$tournament->status?:'upcoming')===$status)>{{ ucfirst($status) }}</option>@endforeach</select><span id="ongoing-status-help" class="mt-1 hidden text-xs font-normal text-amber-700">Ongoing tersedia setelah jadwal mulai tercapai.</span><span class="mt-1 block text-xs font-normal text-slate-500">Upcoming berarti belum dimulai. @if($tournament->game?->isPoints()) Finished tersedia setelah minimal satu ronde dibuat dan seluruh ronde difinalisasi dengan hasil valid. @else Finished tersedia setelah seluruh pertandingan selesai. @endif</span></label>
        <label class="text-sm font-semibold">Status Pendaftaran<select name="registration_status" required class="{{ $input }}"><option value="open" @selected(old('registration_status',$tournament->registration_status?:'open')==='open')>Open</option><option value="closed" @selected(old('registration_status',$tournament->registration_status)==='closed')>Closed</option></select><span class="mt-1 block text-xs font-normal text-slate-500">Open menerima pendaftaran selama jadwal dan slot tersedia. Closed menghentikan pendaftaran baru tanpa mengubah status kompetisi.</span></label>
    </div></section>
    <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7"><h2 class="text-sm font-black uppercase text-[#1769AA]">2. Game dan Kapasitas Tim/Pemain</h2><div class="grid gap-4 sm:grid-cols-2">
        <label class="text-sm font-semibold sm:col-span-2">Game<select name="game_id" required class="{{ $input }}"><option value="">Pilih game</option>@foreach($games as $game)<option value="{{ $game->id }}" @selected(old('game_id',$tournament->game_id)==$game->id)>{{ $game->name }}</option>@endforeach</select></label>
        <label class="text-sm font-semibold">Maksimal jumlah tim<input name="max_slots" type="number" min="1" max="10000" required value="{{ old('max_slots',$tournament->max_slots) }}" class="{{ $input }}"></label>
        <label class="text-sm font-semibold">Pemain inti per tim<input name="core_players_per_team" type="number" min="1" max="100" required value="{{ old('core_players_per_team',$tournament->core_players_per_team) }}" class="{{ $input }}"></label>
        <label class="text-sm font-semibold">Maksimal pemain cadangan<input name="max_substitutes_per_team" type="number" min="0" max="100" required value="{{ old('max_substitutes_per_team',$tournament->max_substitutes_per_team ?? 0) }}" class="{{ $input }}"></label>
    </div></section>
    <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7"><h2 class="text-sm font-black uppercase text-[#1769AA]">3. Jadwal Turnamen dan Pendaftaran</h2><div class="grid gap-4 sm:grid-cols-2">
        <label class="text-sm font-semibold">Mulai turnamen<input name="start_date" type="datetime-local" required value="{{ old('start_date',$tournament->start_date?->format('Y-m-d\TH:i')) }}" class="{{ $input }}"></label>
        <label class="text-sm font-semibold">Open Registration<input name="open_registration_at" type="datetime-local" required value="{{ old('open_registration_at',$tournament->open_registration_at?->format('Y-m-d\TH:i')) }}" class="{{ $input }}"></label>
        <label class="text-sm font-semibold">Closed Registration<input name="close_registration_at" type="datetime-local" required value="{{ old('close_registration_at',$tournament->close_registration_at?->format('Y-m-d\TH:i')) }}" class="{{ $input }}"></label>
    </div><label class="flex items-start gap-2 text-xs text-slate-600"><input type="checkbox" name="manual_close" value="1" @checked(old('manual_close', $tournament->registration_status==='closed' && !$tournament->closed_by_capacity && !$tournament->closed_by_schedule)) class="mt-0.5 rounded border-slate-300 text-[#1769AA] focus:ring-[#1769AA]"><span>Pertahankan penutupan manual. Penutupan ini tidak akan dibuka otomatis oleh jadwal atau pengembalian slot.</span></label><p class="text-xs text-slate-500">Jadwal buka harus sebelum jadwal tutup. Sistem juga memeriksa jadwal dan kapasitas saat pendaftaran dilakukan.</p></section>
    <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7"><h2 class="text-sm font-black uppercase text-[#1769AA]">4. Poster Turnamen</h2>@if($tournament->poster_path)<img src="{{ asset('storage/'.$tournament->poster_path) }}" alt="Poster saat ini" class="max-h-48 rounded-xl">@endif<label class="block text-sm font-semibold">{{ $tournament->exists?'Ganti poster (opsional)':'Poster wajib (JPG/PNG/WebP, maksimal 5 MB)' }}<input name="poster" type="file" accept="image/jpeg,image/png,image/webp" @required(!$tournament->exists) class="{{ $input }}"></label></section>
    <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7"><h2 class="text-sm font-black uppercase text-[#1769AA]">5. Informasi Pembayaran</h2><label class="block text-sm font-semibold">{{ $tournament->exists?'Ganti QRIS (opsional)':'QRIS wajib (JPG/PNG/WebP, maksimal 5 MB)' }}<input name="qris" type="file" accept="image/jpeg,image/png,image/webp" @required(!$tournament->exists) class="{{ $input }}"></label>@if($tournament->exists && $tournament->qris_path)<p class="text-xs text-slate-500">QRIS saat ini tersimpan aman. Pilih file baru hanya jika ingin menggantinya.</p>@endif</section>
    <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7"><h2 class="text-sm font-black uppercase text-[#1769AA]">6. Deskripsi dan Catatan</h2><label class="block text-sm font-semibold">Deskripsi turnamen<textarea name="description" rows="5" required maxlength="10000" class="{{ $input }}">{{ old('description',$tournament->description) }}</textarea></label><label class="block text-sm font-semibold">Catatan Pembayaran (opsional)<textarea name="payment_notes" rows="3" maxlength="5000" class="{{ $input }}">{{ old('payment_notes',$tournament->payment_notes) }}</textarea></label></section>
    <button class="rounded-xl bg-[#1769AA] px-6 py-3 text-sm font-bold text-white hover:bg-[#12588f]">Simpan Turnamen</button>
</form>
<script>
    (() => {
        const startInput = document.querySelector('input[name="start_date"]');
        const statusSelect = document.getElementById('tournament-status');
        const ongoingOption = statusSelect?.querySelector('option[value="ongoing"]');
        const help = document.getElementById('ongoing-status-help');
        if (!startInput || !ongoingOption || !statusSelect) return;

        const syncOngoingAvailability = () => {
            const start = startInput.value ? new Date(startInput.value) : null;
            const startsInFuture = !start || start.getTime() > Date.now();
            ongoingOption.disabled = startsInFuture;
            help?.classList.toggle('hidden', !startsInFuture);
            if (startsInFuture && statusSelect.value === 'ongoing') statusSelect.value = 'upcoming';
        };

        startInput.addEventListener('input', syncOngoingAvailability);
        startInput.addEventListener('change', syncOngoingAvailability);
        syncOngoingAvailability();
    })();
</script>
@endsection
