@extends('layouts.mahasell')

@section('title', 'Edit Produk (Admin) - Mahasell')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
    <div class="flex justify-between items-center border-b pb-3 mb-4">
        <h1 class="text-lg font-extrabold text-slate-900">✏️ Edit Produk (Moderasi Admin)</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-xs text-blue-600 hover:underline font-bold">&larr; Batal</a>
    </div>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-4 text-sm">
        @csrf @method('PUT')
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-xl border-slate-300">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                <select name="category_id" class="w-full rounded-xl border-slate-300">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Moderasi</label>
                <select name="status" class="w-full rounded-xl border-slate-300">
                    <option value="active" {{ $product->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="rejected" {{ $product->status === 'rejected' ? 'selected' : '' }}>Suspended (Rejected)</option>
                    <option value="sold_out" {{ $product->status === 'sold_out' ? 'selected' : '' }}>Sold Out</option>
                    <option value="archived" {{ $product->status === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-3 gap-3">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" required class="w-full rounded-xl border-slate-300">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full rounded-xl border-slate-300">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kondisi</label>
                <select name="condition" class="w-full rounded-xl border-slate-300">
                    <option value="baru" {{ $product->condition === 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="bekas" {{ $product->condition === 'bekas' ? 'selected' : '' }}>Bekas</option>
                    <option value="preorder" {{ $product->condition === 'preorder' ? 'selected' : '' }}>Pre-Order</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
            <textarea name="description" rows="4" required class="w-full rounded-xl border-slate-300">{{ old('description', $product->description) }}</textarea>
        </div>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl">Simpan Perubahan Produk</button>
    </form>
</div>
@endsection