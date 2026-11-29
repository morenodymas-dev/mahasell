@extends('layouts.mahasell')

@section('title', 'Edit Produk (Super Admin) - Mahasell')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-orange-600 bg-white px-4 py-2 rounded-full border border-slate-200 shadow-sm transition">
            <span>←</span>
            <span>Kembali ke Panel Admin</span>
        </a>
        <span class="text-xs font-extrabold text-purple-700 bg-purple-100 px-3 py-1 rounded-full">
            🛡️ Moderasi Produk
        </span>
    </div>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-slate-200 space-y-6">
        @csrf
        @method('PUT')
        <input type="hidden" name="remove_image" id="admin-remove-prod-img" value="0">

        <!-- Info Pemilik Lapak -->
        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 font-black flex items-center justify-center">🏪</div>
                <div>
                    <p class="text-xs font-extrabold text-slate-900">Lapak: {{ $product->store?->name ?? '-' }}</p>
                    <p class="text-[11px] text-slate-500">Pemilik: {{ $product->store?->user?->name ?? '-' }} • Area: {{ $product->store?->area_name ?? '-' }}</p>
                </div>
            </div>
            <a href="{{ route('products.show', $product->slug) }}" target="_blank" class="text-xs font-bold text-blue-600 hover:underline">
                Lihat Halaman Publik ↗
            </a>
        </div>

        <!-- Preview, Ganti & Hapus Foto Produk -->
        <div class="flex flex-col sm:flex-row items-center gap-5 p-4 rounded-2xl border border-slate-200">
            <img id="admin-prod-preview"
                 src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/150x150?text=Produk' }}"
                 alt="Foto Produk"
                 class="w-28 h-28 rounded-2xl object-cover border border-slate-200 shrink-0">
            <div class="space-y-2 flex-1 text-center sm:text-left">
                <label class="block text-xs font-extrabold text-slate-800">Foto Utama Produk</label>
                <p class="text-[11px] text-slate-500">Ganti atau hapus foto jika gambar melanggar ketentuan.</p>
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-1">
                    <label for="admin-prod-input" class="cursor-pointer px-3.5 py-2 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-600 text-xs font-bold transition">
                        Perbarui
                    </label>
                    @if($product->image)
                        <button type="button" id="btn-del-prod-img" class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                            Hapus
                        </button>
                    @endif
                    <input type="file" name="image" id="admin-prod-input" accept="image/*" class="hidden">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Produk *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select name="category_id" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Moderasi *</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-orange-500 focus:outline-none">
                    <option value="active" {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>✅ Active (Tayang di Katalog)</option>
                    <option value="sold_out" {{ old('status', $product->status) === 'sold_out' ? 'selected' : '' }}>📦 Sold Out (Terjual Habis)</option>
                    <option value="rejected" {{ old('status', $product->status) === 'rejected' ? 'selected' : '' }}>⛔ Rejected / Ditangguhkan</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga (Rp) *</label>
                <input type="number" name="price" value="{{ old('price', (int) $product->price) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Stok *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kondisi *</label>
                <select name="condition" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                    <option value="baru" {{ old('condition', $product->condition) === 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="bekas" {{ old('condition', $product->condition) === 'bekas' ? 'selected' : '' }}>Preloved / Bekas</option>
                    <option value="preorder" {{ old('condition', $product->condition) === 'preorder' ? 'selected' : '' }}>Danusan / Pre-Order</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Produk *</label>
            <textarea name="description" rows="4" required
                      class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white text-xs font-extrabold shadow-md transition cursor-pointer">
                Simpan Perubahan Produk
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const prodInp = document.getElementById('admin-prod-input');
    const prodPrev = document.getElementById('admin-prod-preview');

    prodInp?.addEventListener('change', function (e) {
        const f = e.target.files[0];
        if (!f) return;
        document.getElementById('admin-remove-prod-img').value = '0';
        prodPrev.src = URL.createObjectURL(f);
    });

    document.getElementById('btn-del-prod-img')?.addEventListener('click', function () {
        document.getElementById('admin-remove-prod-img').value = '1';
        prodInp.value = '';
        prodPrev.src = 'https://placehold.co/150x150?text=Dihapus';
        this.style.display = 'none';
    });
</script>
@endpush