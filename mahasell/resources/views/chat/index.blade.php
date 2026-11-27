@extends('layouts.mahasell')

@section('title', 'Kotak Pesan & Chat - Mahasell')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <h1 class="text-xl font-extrabold text-slate-900 mb-1">💬 Kotak Pesan (Pra-Order)</h1>
    <p class="text-xs text-slate-500 mb-5">Diskusikan kondisi barang dan kesiapan COD sebelum mengajukan pesanan.</p>

    @if($conversations->isEmpty())
        <p class="text-sm text-slate-400 text-center py-10">Belum ada percakapan. Klik tombol "Chat Penjual" di halaman produk untuk memulai.</p>
    @else
        <div class="divide-y divide-slate-100">
            @foreach($conversations as $conv)
                @php
                    $isBuyer = $conv->buyer_id === auth()->id();
                    $opponentName = $isBuyer ? $conv->store->name : $conv->buyer->name;
                    $lastMsg = $conv->messages->first();
                @endphp
                <a href="{{ route('chat.show', $conv) }}" class="py-4 flex justify-between items-center hover:bg-slate-50 px-3 rounded-xl transition">
                    <div>
                        <span class="text-[10px] font-bold uppercase px-2 py-0.5 rounded {{ $isBuyer ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">
                            {{ $isBuyer ? 'Chat ke Toko' : 'Chat Pembeli' }}
                        </span>
                        <h3 class="font-bold text-slate-900 text-sm mt-1">{{ $opponentName }}</h3>
                        <p class="text-xs text-slate-500 truncate max-w-md mt-0.5">
                            {{ $lastMsg ? $lastMsg->message : 'Belum ada pesan...' }}
                        </p>
                    </div>
                    <span class="text-xs text-blue-600 font-bold">Buka &rarr;</span>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection