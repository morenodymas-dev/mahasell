@extends('layouts.mahasell')

@section('title', 'Pesanan Masuk Toko - Mahasell')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold text-gray-900">Pesanan Masuk</h1>
        <a href="{{ route('seller.store.index') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke Toko</a>
    </div>

    @if($orders->isEmpty())
        <p class="text-sm text-gray-500 py-8 text-center">Belum ada pesanan masuk.</p>
    @else
        <div class="space-y-3">
            @foreach($orders as $order)
            <a href="{{ route('orders.show', $order) }}" class="block border border-gray-200 rounded-xl p-4 hover:border-blue-400 transition">
                <div class="flex justify-between items-center">
                    <div>
                        <span class="text-xs font-mono text-gray-500">{{ $order->order_number }} • Pembeli: {{ $order->buyer->name }}</span>
                        <h3 class="font-bold text-gray-900">{{ $order->items->first()?->product_name_snapshot }} ({{ $order->items->first()?->quantity }}x)</h3>
                    </div>
                    <div class="text-right">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-amber-100 text-amber-800">
                            {{ str_replace('_', ' ', $order->status) }}
                        </span>
                        <p class="font-extrabold text-emerald-600 mt-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    @endif
</div>
@endsection