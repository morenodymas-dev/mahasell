@extends('layouts.mahasell')

@section('title', 'Mahasell - Marketplace Kampus & Danusan')

@section('content')
<div class="space-y-5 sm:space-y-7">

    <!-- HERO BANNER GRADIEN (Compact di HP, Lega di Desktop) -->
    <section class="relative overflow-hidden rounded-2xl sm:rounded-3xl bg-gradient-to-br from-orange-500 via-pink-500 to-purple-700 p-5 sm:p-9 text-white shadow-md">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-7 space-y-2.5 sm:space-y-4">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/20 backdrop-blur text-[10px] sm:text-xs font-bold">
                    🎓 Marketplace Eksklusif Mahasiswa
                </span>
                <h1 class="text-2xl sm:text-4xl lg:text-5xl font-black leading-tight tracking-tight">
                    Your Campus<br>Marketplace.
                </h1>
                <p class="text-xs sm:text-sm text-white/90 max-w-lg leading-relaxed">
                    Jual beli barang preloved kuliah, elektronik, buku, hingga danusan organisasi secara COD langsung di area kampus.
                </p>
                <div class="pt-1 flex flex-wrap items-center gap-2.5">
                    <a href="#katalog" class="inline-flex items-center gap-1.5 bg-white text-slate-900 hover:bg-orange-50 font-extrabold text-xs sm:text-sm px-4 py-2.5 rounded-xl shadow-sm transition">
                        Mulai Belanja <span>→</span>
                    </a>
                    <a href="{{ auth()->check() ? route('seller.store.index') : route('register') }}"
                       class="inline-flex items-center gap-1.5 bg-white/20 hover:bg-white/30 backdrop-blur text-white font-bold text-xs sm:text-sm px-4 py-2.5 rounded-xl border border-white/30 transition">
                        + Buka Lapak
                    </a>
                </div>
            </div>

            <!-- 3 Kartu Statistik (Tampil di Tablet & Desktop) -->
            <div class="hidden sm:grid lg:col-span-5 grid-cols-2 gap-3">
                <div class="bg-white rounded-2xl p-4 text-slate-900 shadow-sm">
                    <div class="w-8 h-8 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center font-bold mb-1.5">🛍️</div>
                    <div class="text-xl font-black">{{ $products->total() }}+</div>
                    <div class="text-xs font-semibold text-slate-500">Produk Aktif</div>
                </div>

                <div class="bg-white rounded-2xl p-4 text-slate-900 shadow-sm">
                    <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center font-bold mb-1.5">👥</div>
                    <div class="text-xl font-black">{{ \App\Models\User::count() }}+</div>
                    <div class="text-xs font-semibold text-slate-500">Mahasiswa</div>
                </div>

                <div class="col-span-2 bg-white rounded-2xl p-4 text-slate-900 shadow-sm flex items-center gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg shrink-0">🤝</div>
                    <div>
                        <div class="text-sm font-black">100% COD Kampus Aman</div>
                        <div class="text-xs text-slate-500">Ketemuan langsung di titik kampus, cek barang baru bayar.</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FILTER KATEGORI PILLS & AKSI CEPAT (Horizontal Scroll di HP) -->
    <section id="katalog" class="space-y-3">
        <div class="flex items-center justify-between gap-2">
            <h2 class="text-base sm:text-xl font-extrabold text-slate-900">Jelajahi Produk</h2>
            <div class="flex items-center gap-2">
                <button type="button" id="btn-nearby"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-[11px] font-bold border transition {{ ($lat && $lng) ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200 hover:border-orange-300' }}">
                    📍 {{ ($lat && $lng) ? 'Terdekat Aktif' : 'Terdekat' }}
                </button>
                @if(request()->anyFilled(['q', 'category', 'condition', 'danusan', 'lat']))
                    <a href="{{ route('home') }}" class="text-[11px] font-bold text-rose-600 hover:underline px-1">Reset ✕</a>
                @endif
            </div>
        </div>

        <!-- Deretan Chip Kategori & Danusan -->
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
            <a href="{{ route('home', request()->except(['category', 'danusan', 'page'])) }}"
               class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ (!request('category') && !request('danusan')) ? 'bg-orange-500 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-orange-300' }}">
                Semua
            </a>
            <a href="{{ route('home', array_merge(request()->except('page'), ['danusan' => request('danusan') ? null : 1])) }}"
               class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ request('danusan') ? 'bg-purple-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-purple-300' }}">
                🎓 Danus Saya
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('home', array_merge(request()->except('page'), ['category' => $cat->id])) }}"
                   class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ request('category') == $cat->id ? 'bg-orange-500 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:border-orange-300' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </section>

    <!-- GRID PRODUK COMPACT & RESPONSIF (2 Kolom di HP, 4 Tablet, 6 Desktop) -->
    <section>
        @if($products->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-2.5 sm:gap-4">
                @foreach($products as $product)
                    <a href="{{ route('products.show', $product->slug) }}"
                       class="group bg-white rounded-xl sm:rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                        
                        <!-- Thumbnail Lebih Compact di HP -->
                        <div class="relative h-36 sm:h-auto sm:aspect-square bg-slate-100 overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-300 text-2xl font-black">📦</div>
                            @endif

                            <div class="absolute top-1.5 left-1.5">
                                @if($product->condition === 'baru')
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-emerald-500 text-white">Baru</span>
                                @elseif($product->condition === 'preorder')
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-purple-600 text-white">Danusan</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-indigo-500 text-white">Preloved</span>
                                @endif
                            </div>

                            @if(isset($product->distance))
                                <span class="absolute bottom-1.5 right-1.5 px-1.5 py-0.5 rounded-md text-[9px] font-bold bg-black/70 text-white">
                                    {{ number_format($product->distance, 1) }} km
                                </span>
                            @endif
                        </div>

                        <!-- Detail Kartu Compact -->
                        <div class="p-2 sm:p-3 flex-1 flex flex-col justify-between space-y-1">
                            <div>
                                <h3 class="text-[11px] sm:text-xs font-bold text-slate-800 line-clamp-2 group-hover:text-orange-600 leading-tight">
                                    {{ $product->name }}
                                </h3>
                                <p class="text-xs sm:text-sm font-black text-orange-600 mt-1">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="pt-1 border-t border-slate-100 flex items-center justify-between gap-1 text-[9px] sm:text-[10px] text-slate-500">
                                <span class="truncate font-semibold">🏪 {{ $product->store->name ?? 'Lapak' }}</span>
                                <span class="shrink-0 truncate max-w-[60px]">📍 {{ explode(',', $product->store->area_name ?? '')[0] }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center space-y-2.5">
                <div class="text-3xl">🔍</div>
                <h3 class="text-sm sm:text-base font-extrabold text-slate-800">Belum ada produk yang cocok</h3>
                <p class="text-xs text-slate-500">Coba kata kunci lain atau tampilkan semua kategori produk.</p>
                <a href="{{ route('home') }}" class="inline-block mt-1 px-4 py-2 rounded-full bg-orange-500 text-white text-xs font-bold">
                    Reset Pencarian
                </a>
            </div>
        @endif
    </section>

</div>
@endsection

@push('scripts')
<script>
    document.getElementById('btn-nearby')?.addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('Browser tidak mendukung GPS.');
            return;
        }
        this.innerText = 'Mencari...';
        navigator.geolocation.getCurrentPosition((pos) => {
            const url = new URL(window.location.href);
            url.searchParams.set('lat', pos.coords.latitude.toFixed(6));
            url.searchParams.set('lng', pos.coords.longitude.toFixed(6));
            window.location.href = url.toString();
        }, () => {
            alert('Izin lokasi ditolak. Pastikan akses lewat HTTPS.');
            this.innerText = '📍 Terdekat';
        });
    });
</script>
@endpush