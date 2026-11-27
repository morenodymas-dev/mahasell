@extends('layouts.mahasell')

@section('title', 'Detail Moderasi Produk - Admin')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
    <div class="flex justify-between items-center border-b pb-3">
        <h1 class="text-lg font-extrabold text-slate-900">Detail Produk (Moderasi Admin)</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-xs text-blue-600 hover:underline font-bold">&larr; Kembali ke Panel Admin</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/400x400?text=Produk' }}" class="rounded-xl border aspect-square object-cover">
        <div class="sm:col-span-2 space-y-2 text-sm">
            <h2 class="text-xl font-extrabold text-slate-900">{{ $product->name }}</h2>
            <p class="text-emerald-600 font-extrabold text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p><strong>Kategori:</strong> {{ $product->category->name }} | <strong>Kondisi:</strong> {{ ucfirst($product->condition) }}</p>
            <p><strong>Stok:</strong> {{ $product->stock }} | <strong>Status:</strong> <span class="uppercase font-bold text-blue-600">{{ $product->status }}</span></p>
            <p><strong>Toko:</strong> {{ $product->store->name }} ({{ $product->store->area_name }})</p>
            <p><strong>Pemilik Toko:</strong> {{ $product->store->user->name }} ({{ $product->store->user->email }})</p>
            <div class="pt-2 border-t">
                <p class="text-xs font-bold text-slate-500 uppercase">Deskripsi:</p>
                <p class="text-slate-700 mt-1">{{ $product->description }}</p>
            </div>
        </div>
    </div>
</div>
@endsection