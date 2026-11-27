@extends('layouts.mahasell')

@section('title', 'Produk Favorit Saya - Mahasell')

@section('content')
<div class="space-y-4">
    <h1 class="text-xl font-extrabold text-slate-900">❤️ Produk Favorit Saya ({{ $favorites->count() }})</h1>

    @if($favorites->isEmpty())
        <div class="bg-white p-10 rounded-2xl border border-slate-200 text-center text-sm text-slate-500">
            Belum ada produk yang disimpan ke daftar favorit.
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($favorites as $product)
            <a href="{{ route('products.show', $product->slug) }}" class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-md transition">
                <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/400x400?text=' . urlencode($product->name) }}" class="w-full aspect-square object-cover">
                <div class="p-3.5">
                    <h3 class="font-bold text-slate-900 text-sm line-clamp-2">{{ $product->name }}</h3>
                    <p class="text-base font-extrabold text-emerald-600 mt-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </a>
            @endforeach
        </div>
    @endif
</div>
@endsection