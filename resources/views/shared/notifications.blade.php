@extends('layouts.public')
@section('title','Notifikasi — MyTournament')
@section('content')<main class="mx-auto max-w-4xl space-y-3 px-4 py-10"><h1 class="text-2xl font-black">Notifikasi</h1>
@forelse($items as $item)<a href="{{ route($role.'.notifications.open',$item->id) }}" class="block rounded-xl border p-4 {{ $item->read_at?'bg-white':'bg-blue-50' }}"><b>{{ ucfirst(str_replace('_',' ',$item->data['event']??'Pembaruan')) }}</b><p>{{ $item->data['tournament']??'' }} · {{ $item->data['invoice_code']??'' }}</p>@if(!empty($item->data['reason']))<p>Alasan: {{ $item->data['reason'] }}</p>@endif<span class="text-xs">{{ $item->read_at?'Sudah dibaca':'Belum dibaca' }}</span></a>@empty<p>Belum ada notifikasi.</p>@endforelse{{ $items->links() }}</main>@endsection
