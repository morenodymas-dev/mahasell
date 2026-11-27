@extends('layouts.mahasell')

@section('title', 'Pesanan Saya - Mahasell')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <h1 class="text-xl font-bold text-gray-900 mb-4">Pesanan COD Saya</h1>

    @if($orders->isEmpty())
        <p class="text-sm text-gray-500 py-8 text-center">Anda belum pernah mengajukan pesanan COD.</p>
    @else
        <div class="space-y-3">
            @foreach($orders as $order)
            <a href="{{ route('orders.show', $order) }}" class="block border border-gray-200 rounded-xl p-4 hover:border-blue-400 transition">
                <div class="flex justify-between items-center">
                    <div>
                        <span class="text-xs font-mono text-gray-500">{{ $order->order_number }}</span>
                        <h3 class="font-bold text-gray-900">🏪 {{ $order->store->name }}</h3>
                        <p class="text-xs text-gray-600 mt-0.5">
                            {{ $order->items->first()?->product_name_snapshot }} ({{ $order->items->first()?->quantity }}x)
                        </p>
                    </div>
                    <div class="text-right">
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-blue-100 text-blue-800">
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