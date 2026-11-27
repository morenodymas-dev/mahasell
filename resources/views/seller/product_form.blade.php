@extends('layouts.mahasell')

@section('title', isset($product) ? 'Edit Produk' : 'Tambah Produk Baru')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-gray-200">
    <div class="flex justify-between items-center mb-5">
        <h2 class="text-xl font-bold text-gray-900">
            {{ isset($product) ? 'Edit Produk' : 'Tambah Produk Baru' }}
        </h2>
        <a href="{{ route('seller.store.index') }}" class="text-sm text-gray-500 hover:text-gray-800">&larr; Kembali</a>
    </div>

    <form action="{{ isset($product) ? route('seller.products.update', $product) : route('seller.products.store') }}" 
          method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Produk *</label>
            <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                placeholder="Contoh: Kalkulator Casio / Risol Mayo Isi 3"
                class="w-full rounded-lg border-gray-300 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori *</label>
                <select name="category_id" required class="w-full rounded-lg border-gray-300 text-sm">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Kondisi Barang *</label>
                <select name="condition" required class="w-full rounded-lg border-gray-300 text-sm">
                    <option value="baru" {{ old('condition', $product->condition ?? '') == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="bekas" {{ old('condition', $product->condition ?? '') == 'bekas' ? 'selected' : '' }}>Bekas / Preloved</option>
                    <option value="preorder" {{ old('condition', $product->condition ?? '') == 'preorder' ? 'selected' : '' }}>Pre-Order (PO)</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Harga (Rp) *</label>
                <input type="number" name="price" value="{{ old('price', isset($product) ? (int)$product->price : '') }}" required min="500"
                    placeholder="15000" class="w-full rounded-lg border-gray-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Stok *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 1) }}" required min="0"
                    class="w-full rounded-lg border-gray-300 text-sm">
            </div>
        </div>

        @if(isset($product))
        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Status Ketersediaan</label>
            <select name="status" class="w-full rounded-lg border-gray-300 text-sm">
                <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Aktif (Tampil di Katalog)</option>
                <option value="sold_out" {{ $product->status == 'sold_out' ? 'selected' : '' }}>Stok Habis</option>
                <option value="hidden" {{ $product->status == 'hidden' ? 'selected' : '' }}>Sembunyikan Sementara</option>
            </select>
        </div>
        @endif

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Produk & Info COD *</label>
            <textarea name="description" rows="4" required placeholder="Jelaskan detail kondisi barang, kelengkapan, dan area COD yang disarankan..."
                class="w-full rounded-lg border-gray-300 text-sm">{{ old('description', $product->description ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1">Foto Produk (Max 2MB)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            @if(isset($product) && $product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="mt-2 h-24 rounded-lg border">
            @endif
        </div>

        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm">
            {{ isset($product) ? 'Simpan Perubahan' : 'Tayangkan Produk' }}
        </button>
    </form>
</div>
@endsection