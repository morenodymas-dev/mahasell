@extends('layouts.mahasell')

@section('title', 'Mahasell - Marketplace Lokal & COD Kampus Se-Indonesia')

@section('content')
<!-- HERO & FILTER LOKASI DINAMIS -->
<div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-2xl p-6 sm:p-8 text-white mb-6 shadow-md">
    <div class="max-w-3xl">
        <span class="bg-white/20 text-xs font-semibold px-3 py-1 rounded-full">Marketplace Komunitas & COD Lokal</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">Temukan Barang & Danusan di Sekitarmu</h1>
        <p class="text-sm text-blue-100 mt-1">Aktifkan lokasi untuk menyaring penjual terdekat di kota atau kampusmu secara otomatis.</p>
    </div>

    <!-- Form Filter & Radius -->
    <form action="{{ route('home') }}" method="GET" id="filter-form" class="mt-5 bg-white p-4 rounded-xl text-gray-800 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
        <input type="hidden" name="lat" id="filter-lat" value="{{ $lat }}">
        <input type="hidden" name="lng" id="filter-lng" value="{{ $lng }}">

        <div>
            <label class="block text-[11px] font-bold text-gray-500 uppercase">Kata Kunci / Wilayah</label>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Risol, kalkulator, Dramaga..."
                class="w-full rounded-lg border-gray-300 text-sm mt-1">
        </div>

        <div>
            <label class="block text-[11px] font-bold text-gray-500 uppercase">Kategori</label>
            <select name="category" class="w-full rounded-lg border-gray-300 text-sm mt-1">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-bold text-gray-500 uppercase">Radius Jarak</label>
            <select name="radius" id="filter-radius" class="w-full rounded-lg border-gray-300 text-sm mt-1">
                <option value="">Semua Jarak (Nasional)</option>
                <option value="1" {{ $radius == '1' ? 'selected' : '' }}>Maksimal 1 km</option>
                <option value="3" {{ $radius == '3' ? 'selected' : '' }}>Maksimal 3 km</option>
                <option value="5" {{ $radius == '5' ? 'selected' : '' }}>Maksimal 5 km</option>
                <option value="10" {{ $radius == '10' ? 'selected' : '' }}>Maksimal 10 km</option>
                <option value="20" {{ $radius == '20' ? 'selected' : '' }}>Maksimal 20 km</option>
            </select>
        </div>

        <div>
            <label class="block text-[11px] font-bold text-gray-500 uppercase">Kondisi / Tipe</label>
            <select name="condition" class="w-full rounded-lg border-gray-300 text-sm mt-1">
                <option value="">Semua Kondisi</option>
                <option value="baru" {{ request('condition') == 'baru' ? 'selected' : '' }}>Baru</option>
                <option value="bekas" {{ request('condition') == 'bekas' ? 'selected' : '' }}>Bekas / Preloved</option>
                <option value="preorder" {{ request('condition') == 'preorder' ? 'selected' : '' }}>Pre-Order</option>
            </select>
        </div>

        <div class="flex flex-col justify-end gap-1.5">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-sm">
                Terapkan Filter
            </button>
            <button type="button" id="btn-detect-location" class="w-full bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-semibold py-1.5 rounded-lg text-xs">
                {{ $lat ? '📍 Lokasi Aktif (Perbarui)' : '📍 Urutkan Terdekat (GPS)' }}
            </button>
        </div>
    </form>

    <!-- Quick Filter Danusan & Reset -->
    <div class="mt-3 flex flex-wrap items-center gap-3 text-xs">
        <a href="{{ route('home', array_merge(request()->except('danusan'), ['danusan' => request('danusan') ? null : 1])) }}" 
           class="px-3 py-1 rounded-full font-semibold transition {{ request('danusan') ? 'bg-amber-400 text-gray-900' : 'bg-white/20 hover:bg-white/30 text-white' }}">
            🎓 Khusus Lapak Danusan Kampus
        </a>
        @if(request()->hasAny(['q', 'category', 'radius', 'condition', 'danusan', 'lat']))
            <a href="{{ route('home') }}" class="text-blue-200 hover:text-white underline">Reset Semua Filter</a>
        @endif
    </div>
</div>

<!-- GRID PRODUK -->
<div class="flex justify-between items-center mb-4">
    <h2 class="text-lg font-bold text-gray-900">
        {{ $lat ? 'Produk Terdekat dari Lokasimu' : 'Katalog Produk Terbaru' }}
    </h2>
    <span class="text-xs text-gray-500">Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk</span>
</div>

@if($products->isEmpty())
    <div class="bg-white rounded-xl p-12 text-center border border-gray-200">
        <p class="text-gray-600 font-semibold">Tidak ada produk yang cocok dengan filter atau radius ini.</p>
        <p class="text-xs text-gray-400 mt-1">Coba perbesar radius jarak (misal 10 km / 20 km) atau reset filter pencarian.</p>
    </div>
@else
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($products as $product)
        <a href="{{ route('products.show', $product->slug) }}" class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:shadow-md transition flex flex-col">
            <div class="relative aspect-square bg-gray-100">
                <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/400x400?text=' . urlencode($product->name) }}" 
                    alt="{{ $product->name }}" class="w-full h-full object-cover">
                
                <!-- Badge Kondisi -->
                <span class="absolute top-2 left-2 bg-black/70 text-white text-[10px] font-semibold px-2 py-0.5 rounded uppercase">
                    {{ $product->condition }}
                </span>

                <!-- Badge Danusan -->
                @if($product->store->is_danusan)
                    <span class="absolute top-2 right-2 bg-amber-400 text-gray-900 text-[10px] font-bold px-2 py-0.5 rounded shadow">
                        DANUSAN
                    </span>
                @endif
            </div>

            <div class="p-3.5 flex-1 flex flex-col justify-between">
                <div>
                    <p class="text-[11px] text-blue-600 font-semibold">{{ $product->category->name }}</p>
                    <h3 class="font-bold text-gray-900 text-sm line-clamp-2 mt-0.5">{{ $product->name }}</h3>
                    <p class="text-base font-extrabold text-emerald-600 mt-1.5">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                </div>

                <div class="mt-3 pt-2.5 border-t border-gray-100 text-[11px] text-gray-500 space-y-0.5">
                    <p class="font-medium text-gray-700 truncate">🏪 {{ $product->store->name }}</p>
                    <div class="flex justify-between items-center">
                        <span class="truncate">📍 {{ $product->store->area_name }}</span>
                        @if(isset($product->distance))
                            <span class="font-bold text-blue-600 shrink-0 ml-1">{{ round($product->distance, 1) }} km</span>
                        @endif
                    </div>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endif
@endsection

@push('scripts')
<script>
    document.getElementById('btn-detect-location').addEventListener('click', function () {
        if (navigator.geolocation) {
            this.innerText = 'Mendeteksi GPS...';
            navigator.geolocation.getCurrentPosition(function (pos) {
                document.getElementById('filter-lat').value = pos.coords.latitude;
                document.getElementById('filter-lng').value = pos.coords.longitude;
                document.getElementById('filter-form').submit();
            }, function () {
                alert('Akses lokasi ditolak browser. Pastikan izin lokasi diaktifkan.');
                document.getElementById('btn-detect-location').innerText = '📍 Urutkan Terdekat (GPS)';
            });
        } else {
            alert('Browser Anda tidak mendukung Geolocation.');
        }
    });
</script>
@endpush