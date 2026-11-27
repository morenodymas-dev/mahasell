@extends('layouts.mahasell')

@section('title', 'Ruang Chat - Mahasell')

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm border border-slate-200 flex flex-col h-[620px]">
    <!-- Header Chat -->
    <div class="p-4 border-b bg-slate-50 rounded-t-2xl flex justify-between items-center">
        <div>
            <a href="{{ route('chat.index') }}" class="text-xs text-blue-600 hover:underline font-semibold">&larr; Semua Chat</a>
            <h1 class="font-extrabold text-base text-slate-900 mt-0.5">
                💬 {{ $isBuyer ? $conversation->store->name : $conversation->buyer->name }}
            </h1>
        </div>
        @if($conversation->product)
            <a href="{{ route('products.show', $conversation->product->slug) }}" class="bg-white border border-slate-200 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-700 hover:border-blue-400">
                📦 {{ Str::limit($conversation->product->name, 22) }}
            </a>
        @endif
    </div>

    <!-- Isi Pesan -->
    <div class="flex-1 p-4 overflow-y-auto space-y-3 bg-slate-50/40">
        @forelse($conversation->messages as $msg)
            <div class="flex flex-col {{ $msg->sender_id === auth()->id() ? 'items-end' : 'items-start' }}">
                <span class="text-[10px] text-slate-400 mb-0.5">{{ $msg->sender->name }} • {{ $msg->created_at->format('H:i') }}</span>
                <div class="px-4 py-2.5 rounded-2xl text-sm max-w-[80%] shadow-sm {{ $msg->sender_id === auth()->id() ? 'bg-blue-600 text-white rounded-br-none' : 'bg-white border border-slate-200 text-slate-800 rounded-bl-none' }}">
                    {{ $msg->message }}
                </div>
            </div>
        @empty
            <p class="text-xs text-slate-400 text-center mt-12">Tanyakan ketersediaan barang, kondisi, atau titik temu COD di sini.</p>
        @endforelse
    </div>

    <!-- Input Kirim Pesan -->
    <form action="{{ route('chat.send', $conversation) }}" method="POST" class="p-3.5 border-t bg-white rounded-b-2xl flex gap-2">
        @csrf
        <input type="text" name="message" required placeholder="Ketik pesan ke {{ $isBuyer ? 'penjual' : 'pembeli' }}..." class="flex-1 rounded-xl border-slate-300 text-sm">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-sm shadow-sm">
            Kirim
        </button>
    </form>
</div>
@endsection