@extends('layouts.mahasell')

@section('title', isset($product) ? 'Edit Produk - Mahasell' : 'Tambah Produk Baru - Mahasell')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('seller.store.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-orange-600 bg-white px-4 py-2 rounded-full border border-slate-200 shadow-sm transition">
            <span>←</span>
            <span>Kembali ke Kelola Toko</span>
        </a>
        <span class="text-xs font-extrabold text-orange-700 bg-orange-100 px-3 py-1 rounded-full">
            {{ isset($product) ? '✏️ Edit Produk' : '➕ Tambah Produk Baru' }}
        </span>
    </div>

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-2xl text-xs font-semibold">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($product) ? route('seller.products.update', $product->id) : route('seller.products.store') }}"
          method="POST" enctype="multipart/form-data"
          class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-slate-200 space-y-6">
        @csrf
        @if(isset($product))
            @method('PUT')
        @endif

        <!-- UPLOAD MULTI-FOTO (MAKS. 10 FOTO) -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <label class="block text-sm font-extrabold text-slate-900">Foto Produk (Maks. 10 Foto) *</label>
                    <p class="text-xs text-slate-500">Foto pertama akan menjadi foto sampul utama produk di katalog.</p>
                </div>
                <span id="photo-counter-badge" class="px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-extrabold">
                    {{ isset($product) ? $product->images->count() : 0 }} / 10 Foto
                </span>
            </div>

            <!-- Foto Lama (Saat Edit Produk) -->
            @if(isset($product) && $product->images->count() > 0)
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-3" id="existing-photos-grid">
                    @foreach($product->images as $idx => $img)
                        <div class="relative group rounded-2xl overflow-hidden border border-slate-200 aspect-square bg-slate-50" id="existing-img-{{ $img->id }}">
                            <img src="{{ asset('storage/' . $img->image_path) }}" class="w-full h-full object-cover">
                            @if($idx === 0)
                                <span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-full bg-orange-600 text-white text-[9px] font-extrabold shadow">Sampul</span>
                            @endif
                            <button type="button" onclick="markDeleteExisting({{ $img->id }})"
                                    class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center justify-center shadow cursor-pointer"
                                    title="Hapus foto ini">✕</button>
                        </div>
                    @endforeach
                </div>
                <div id="deleted-inputs-container"></div>
            @endif

            <!-- Grid Preview Foto Baru yang Dipilih -->
            <div id="new-photos-preview" class="grid grid-cols-3 sm:grid-cols-5 gap-3 empty:hidden"></div>

            <!-- Tombol Pilih Banyak Foto -->
            <label for="multi-product-images"
                   class="flex flex-col items-center justify-center gap-1.5 p-6 rounded-2xl border-2 border-dashed border-orange-300 bg-orange-50/40 hover:bg-orange-50 cursor-pointer transition text-center">
                <span class="text-2xl">📸</span>
                <span class="text-xs font-extrabold text-orange-700">Klik untuk Pilih Foto Produk (Bisa Pilih Banyak Sekaligus)</span>
                <span class="text-[11px] text-slate-500">Format JPG, PNG, WEBP • Maksimal 10 foto (maks. 3MB per foto)</span>
            </label>
            <input type="file" id="multi-product-images" name="images[]" accept="image/*" multiple class="hidden">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Produk *</label>
                <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required placeholder="Contoh: Kalkulator Scientific Casio fx-991EX Mulus"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori *</label>
                <select name="category_id" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Kondisi Barang *</label>
                <select name="condition" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                    <option value="baru" {{ old('condition', $product->condition ?? 'baru') === 'baru' ? 'selected' : '' }}>✨ Baru</option>
                    <option value="bekas" {{ old('condition', $product->condition ?? '') === 'bekas' ? 'selected' : '' }}>♻️ Preloved / Bekas</option>
                    <option value="preorder" {{ old('condition', $product->condition ?? '') === 'preorder' ? 'selected' : '' }}>⏳ Pre-Order / Danusan</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Harga (Rp) *</label>
                <input type="number" name="price" value="{{ old('price', isset($product) ? (int)$product->price : '') }}" required min="0" placeholder="15000"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Stok Tersedia *</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 1) }}" required min="0"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lengkap Produk *</label>
                <textarea name="description" rows="4" required placeholder="Jelaskan kondisi barang, kelengkapan, lokasi COD kampus, dll..."
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">{{ old('description', $product->description ?? '') }}</textarea>
            </div>
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('seller.store.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white text-xs font-extrabold shadow-md transition cursor-pointer">
                {{ isset($product) ? 'Simpan Perubahan Produk' : '🚀 Publikasikan Produk' }}
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let existingCount = {{ isset($product) ? $product->images->count() : 0 }};
    let selectedFiles = new DataTransfer();

    const fileInput = document.getElementById('multi-product-images');
    const previewContainer = document.getElementById('new-photos-preview');
    const counterBadge = document.getElementById('photo-counter-badge');

    function updateCounter() {
        const total = existingCount + selectedFiles.files.length;
        counterBadge.textContent = `${total} / 10 Foto`;
    }

    function renderNewPreviews() {
        previewContainer.innerHTML = '';
        Array.from(selectedFiles.files).forEach((file, index) => {
            const url = URL.createObjectURL(file);
            const card = document.createElement('div');
            card.className = 'relative rounded-2xl overflow-hidden border-2 border-orange-300 aspect-square bg-slate-50';
            card.innerHTML = `
                <img src="${url}" class="w-full h-full object-cover">
                ${(existingCount === 0 && index === 0) ? '<span class="absolute top-1.5 left-1.5 px-2 py-0.5 rounded-full bg-orange-600 text-white text-[9px] font-extrabold shadow">Sampul</span>' : ''}
                <button type="button" onclick="removeNewFile(${index})"
                        class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold flex items-center justify-center shadow cursor-pointer">✕</button>
            `;
            previewContainer.appendChild(card);
        });
        updateCounter();
    }

    fileInput?.addEventListener('change', function (e) {
        const maxAllowed = 10 - existingCount;
        for (const file of e.target.files) {
            if (selectedFiles.files.length >= maxAllowed) {
                alert('Maksimal total 10 foto per produk!');
                break;
            }
            selectedFiles.items.add(file);
        }
        fileInput.files = selectedFiles.files;
        renderNewPreviews();
    });

    function removeNewFile(index) {
        const updated = new DataTransfer();
        Array.from(selectedFiles.files).forEach((file, i) => {
            if (i !== index) updated.items.add(file);
        });
        selectedFiles = updated;
        fileInput.files = selectedFiles.files;
        renderNewPreviews();
    }

    function markDeleteExisting(imageId) {
        const card = document.getElementById(`existing-img-${imageId}`);
        if (card) card.remove();

        const container = document.getElementById('deleted-inputs-container');
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'delete_image_ids[]';
        hidden.value = imageId;
        container.appendChild(hidden);

        existingCount = Math.max(0, existingCount - 1);
        updateCounter();
    }
</script>
@endpush