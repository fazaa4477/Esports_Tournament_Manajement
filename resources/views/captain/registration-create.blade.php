@extends('layouts.public')
@section('title','Daftarkan Tim — '.$tournament->title)
@section('content')
<main class="mx-auto max-w-4xl px-4 py-10 sm:px-6">
    <a href="{{ route('tournaments.show',$tournament->slug) }}" class="text-sm font-bold text-[#1769AA]">← Kembali ke turnamen</a>
    <header class="my-5 rounded-2xl bg-[#0A192F] p-6 text-white"><p class="text-xs font-bold uppercase text-sky-300">{{ $tournament->game?->name }}</p><h1 class="mt-1 text-2xl font-black">Daftarkan Tim · {{ $tournament->title }}</h1><p class="mt-2 text-sm text-slate-300">{{ $tournament->core_players_per_team }} pemain inti · maksimal {{ $tournament->max_substitutes_per_team }} pemain cadangan</p></header>
    @if($errors->any())<div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
    <form method="POST" action="{{ route('tournaments.register',$tournament->id) }}" class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        @csrf
        <section><h2 class="mb-4 text-sm font-black uppercase text-slate-800">Informasi Tim</h2><div class="grid gap-4 sm:grid-cols-2">
            <label class="text-sm font-semibold">Nama tim<input name="name" required maxlength="255" value="{{ old('name') }}" class="mt-1 w-full rounded-xl border-slate-300 bg-slate-50"></label>
            <label class="text-sm font-semibold">Tag tim<input name="tag" required maxlength="20" value="{{ old('tag') }}" class="mt-1 w-full rounded-xl border-slate-300 bg-slate-50"></label>
            <label class="text-sm font-semibold sm:col-span-2">Nomor kontak<input name="contact_phone" required maxlength="20" value="{{ old('contact_phone') }}" class="mt-1 w-full rounded-xl border-slate-300 bg-slate-50"></label>
        </div></section>
        <section><h2 class="mb-1 text-sm font-black uppercase text-slate-800">Pemain Inti</h2><p class="mb-4 text-xs text-slate-500">Isi tepat {{ $tournament->core_players_per_team }} orang.</p><div class="space-y-3">
            @for($i=0;$i<$tournament->core_players_per_team;$i++)
                <fieldset class="grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:grid-cols-3"><legend class="px-1 text-xs font-bold text-[#1769AA]">Pemain Inti {{ $i+1 }}</legend><input name="players[{{ $i }}][type]" type="hidden" value="starter"><label class="text-xs font-semibold">Nama<input name="players[{{ $i }}][name]" required value="{{ old("players.$i.name") }}" class="mt-1 w-full rounded-lg border-slate-300 bg-white"></label><label class="text-xs font-semibold">Nickname / ID game<input name="players[{{ $i }}][nickname]" required value="{{ old("players.$i.nickname") }}" class="mt-1 w-full rounded-lg border-slate-300 bg-white"></label><label class="text-xs font-semibold">Role<input name="players[{{ $i }}][role]" required placeholder="Contoh: Roamer, Duelist" value="{{ old("players.$i.role") }}" class="mt-1 w-full rounded-lg border-slate-300 bg-white"></label></fieldset>
            @endfor
        </div></section>
        @if($tournament->max_substitutes_per_team > 0)
        <section><div class="mb-3 flex items-center justify-between"><div><h2 class="text-sm font-black uppercase text-slate-800">Pemain Cadangan</h2><p class="text-xs text-slate-500">Opsional, maksimal {{ $tournament->max_substitutes_per_team }} orang.</p></div><button type="button" id="add-reserve" class="rounded-lg border border-[#1769AA] px-3 py-2 text-xs font-bold text-[#1769AA]">Tambah pemain</button></div><div id="reserves" class="space-y-3"></div></section>
        @endif
        <p class="rounded-xl bg-blue-50 p-4 text-sm text-blue-900">Pendaftaran berhasil akan mereservasi satu slot. Pembayaran harus diselesaikan dalam satu jam.</p>
        <button class="w-full rounded-xl bg-[#1769AA] px-5 py-3 font-bold text-white hover:bg-[#12588f]">Daftar &amp; Reservasi Slot</button>
    </form>
</main>
@if($tournament->max_substitutes_per_team > 0)
<script>
(() => { const root=document.getElementById('reserves'), button=document.getElementById('add-reserve'); let count=0; const max={{ (int)$tournament->max_substitutes_per_team }}, base={{ (int)$tournament->core_players_per_team }}; button.addEventListener('click',()=>{if(count>=max)return;const i=base+count++,box=document.createElement('fieldset');box.className='grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 sm:grid-cols-3';box.innerHTML=`<legend class="px-1 text-xs font-bold text-[#1769AA]">Cadangan ${count}</legend><input name="players[${i}][type]" type="hidden" value="reserve"><label class="text-xs font-semibold">Nama<input name="players[${i}][name]" required maxlength="255" class="mt-1 w-full rounded-lg border-slate-300 bg-white"></label><label class="text-xs font-semibold">Nickname / ID<input name="players[${i}][nickname]" required maxlength="100" class="mt-1 w-full rounded-lg border-slate-300 bg-white"></label><label class="text-xs font-semibold">Role<input name="players[${i}][role]" required maxlength="80" class="mt-1 w-full rounded-lg border-slate-300 bg-white"></label>`;root.append(box);button.disabled=count>=max;button.classList.toggle('opacity-50',button.disabled);}); })();
</script>
@endif
@endsection
