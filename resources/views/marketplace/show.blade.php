@extends('layouts.mahasell')

@section('title', $product->name . ' - Mahasell')

@section('content')
@php
    $slides = $product->allImageUrls();
@endphp

<div class="max-w-6xl mx-auto space-y-8">

    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-orange-600 bg-white px-4 py-2 rounded-full border border-slate-200 shadow-sm transition">
        <span>←</span>
        <span>Kembali ke Katalog</span>
    </a>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-5 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8">

        <!-- KIRI: CAROUSEL / SLIDER FOTO PRODUK OTOMATIS -->
        <div class="lg:col-span-6 space-y-3">
            <div class="relative aspect-square rounded-3xl overflow-hidden bg-slate-100 border border-slate-200 group" id="product-carousel">
                @foreach($slides as $idx => $url)
                    <img src="{{ $url }}" alt="{{ $product->name }} - Foto {{ $idx + 1 }}"
                         class="carousel-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-500 {{ $idx === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}"
                         data-index="{{ $idx }}">
                @endforeach

                @if(count($slides) > 1)
                    <!-- Badge Nomor Slide -->
                    <span id="carousel-counter" class="absolute top-3.5 right-3.5 z-20 px-3 py-1 rounded-full bg-black/55 backdrop-blur text-white text-xs font-extrabold">
                        1 / {{ count($slides) }}
                    </span>

                    <!-- Tombol Panah Kiri & Kanan -->
                    <button type="button" onclick="prevSlide()"
                            class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/85 hover:bg-white text-slate-900 font-black shadow-md flex items-center justify-center opacity-80 group-hover:opacity-100 transition cursor-pointer">
                        ‹
                    </button>
                    <button type="button" onclick="nextSlide()"
                            class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-white/85 hover:bg-white text-slate-900 font-black shadow-md flex items-center justify-center opacity-80 group-hover:opacity-100 transition cursor-pointer">
                        ›
                    </button>

                    <!-- Indikator Titik (Dots) -->
                    <div class="absolute bottom-3.5 left-1/2 -translate-x-1/2 z-20 flex items-center gap-1.5 bg-black/35 backdrop-blur px-3 py-1.5 rounded-full">
                        @foreach($slides as $idx => $url)
                            <button type="button" onclick="goToSlide({{ $idx }})"
                                    class="carousel-dot h-2 rounded-full transition-all cursor-pointer {{ $idx === 0 ? 'w-5 bg-orange-400' : 'w-2 bg-white/75 hover:bg-white' }}"
                                    data-index="{{ $idx }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Deretan Thumbnail Klik di Bawah -->
            @if(count($slides) > 1)
                <div class="grid grid-cols-5 sm:grid-cols-6 gap-2.5">
                    @foreach($slides as $idx => $url)
                        <button type="button" onclick="goToSlide({{ $idx }})"
                                class="carousel-thumb aspect-square rounded-2xl overflow-hidden border-2 transition cursor-pointer {{ $idx === 0 ? 'border-orange-500 ring-2 ring-orange-200' : 'border-slate-200 opacity-70 hover:opacity-100' }}"
                                data-index="{{ $idx }}">
                            <img src="{{ $url }}" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- KANAN: DETAIL PRODUK & TOMBOL ORDER COD -->
        <div class="lg:col-span-6 flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full bg-orange-100 text-orange-700 text-xs font-extrabold">
                        {{ $product->category?->name ?? 'Umum' }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold capitalize">
                        {{ $product->condition === 'bekas' ? 'Preloved / Bekas' : ($product->condition === 'preorder' ? 'Pre-Order' : 'Baru') }}
                    </span>
                    @if($product->store?->is_danusan)
                        <span class="px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-xs font-extrabold">
                            🎓 Lapak Danusan
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 leading-tight">{{ $product->name }}</h1>

                <div class="flex items-baseline justify-between border-y border-slate-100 py-4">
                    <p class="text-3xl font-black text-orange-600">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <span class="text-xs font-bold {{ $product->stock > 0 ? 'text-emerald-600 bg-emerald-50' : 'text-rose-600 bg-rose-50' }} px-3 py-1 rounded-full">
                        {{ $product->stock > 0 ? "Stok tersedia: {$product->stock}" : 'Stok Habis' }}
                    </span>
                </div>

                <!-- Kartu Profil Penjual / Lapak -->
                @if($product->store)
                    @php
                        $pStoreAvg = null;
                        $pStoreCount = 0;
                        if (\Illuminate\Support\Facades\Schema::hasTable('reviews')) {
                            $revQ = \Illuminate\Support\Facades\DB::table('reviews');
                            if (\Illuminate\Support\Facades\Schema::hasColumn('reviews', 'store_id')) {
                                $revQ->where('store_id', $product->store_id);
                            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('reviews', 'product_id')) {
                                $sProdIds = \Illuminate\Support\Facades\DB::table('products')->where('store_id', $product->store_id)->pluck('id');
                                $revQ->whereIn('product_id', $sProdIds);
                            } elseif (\Illuminate\Support\Facades\Schema::hasColumn('reviews', 'order_id') && \Illuminate\Support\Facades\Schema::hasColumn('orders', 'store_id')) {
                                $sOrdIds = \Illuminate\Support\Facades\DB::table('orders')->where('store_id', $product->store_id)->pluck('id');
                                $revQ->whereIn('order_id', $sOrdIds);
                            }
                            $pStoreCount = (clone $revQ)->count();
                            $pStoreAvg = $pStoreCount > 0 ? (clone $revQ)->avg('rating') : null;
                        }
                    @endphp
                    <a href="{{ route('stores.show', $product->store->slug) }}"
                       class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 hover:bg-orange-50/60 border border-slate-200/80 transition">
                        <div class="flex items-center gap-3">
                            @if($product->store->logo)
                                <img src="{{ asset('storage/' . $product->store->logo) }}" class="w-12 h-12 rounded-2xl object-cover border bg-white">
                            @else
                                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-orange-500 to-pink-600 text-white font-black text-lg flex items-center justify-center">
                                    {{ strtoupper(substr($product->store->name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <p class="text-sm font-extrabold text-slate-900">{{ $product->store->name }}</p>
                                    @if($pStoreAvg)
                                        <span class="inline-flex items-center gap-1 text-[11px] font-extrabold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full border border-amber-200">
                                            ⭐ {{ number_format($pStoreAvg, 1) }} ({{ $pStoreCount }})
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500 mt-0.5">📍 {{ $product->store->area_name }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-orange-600 shrink-0">Kunjungi Lapak →</span>
                    </a>
                @endif

                <div class="space-y-1.5 pt-2">
                    <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Deskripsi Produk</h2>
                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                </div>
            </div>

            <!-- Form Checkout COD -->
            <div class="pt-4 border-t border-slate-100">
                @auth
                    @if(auth()->id() === $product->store?->user_id)
                        <a href="{{ route('seller.products.edit', $product->id) }}"
                           class="block w-full text-center py-3.5 rounded-2xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-extrabold transition">
                            ✏️ Edit Produk Ini
                        </a>
                    @elseif($product->stock > 0)
                        <form action="{{ route('orders.store', $product->id) }}" method="POST" class="space-y-3">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Jumlah Beli</label>
                                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" required
                                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-bold">
                                </div>
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Titik Ketemuan COD Kampus *</label>
                                    <input type="text" name="meeting_point" required placeholder="Contoh: Perpustakaan Pusat / Kantin Sapta"
                                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
                                </div>
                            </div>
                            <button type="submit"
                                    class="w-full py-3.5 rounded-2xl bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white text-sm font-extrabold shadow-lg transition cursor-pointer">
                                🤝 Ajukan Pesanan COD Sekarang
                            </button>
                        </form>
                    @else
                        <button disabled class="w-full py-3.5 rounded-2xl bg-slate-200 text-slate-500 text-sm font-extrabold cursor-not-allowed">
                            Stok Habis
                        </button>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="block w-full text-center py-3.5 rounded-2xl bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white text-sm font-extrabold shadow-lg transition">
                        🔑 Masuk untuk Pesan COD
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const thumbs = document.querySelectorAll('.carousel-thumb');
    const counter = document.getElementById('carousel-counter');
    let currentSlide = 0;
    let autoSlideTimer = null;

    function goToSlide(index) {
        if (slides.length <= 1) return;
        currentSlide = (index + slides.length) % slides.length;

        slides.forEach((s, i) => {
            if (i === currentSlide) {
                s.classList.remove('opacity-0', 'z-0', 'pointer-events-none');
                s.classList.add('opacity-100', 'z-10');
            } else {
                s.classList.add('opacity-0', 'z-0', 'pointer-events-none');
                s.classList.remove('opacity-100', 'z-10');
            }
        });

        dots.forEach((d, i) => {
            d.className = i === currentSlide
                ? 'carousel-dot h-2 w-5 rounded-full bg-orange-400 transition-all cursor-pointer'
                : 'carousel-dot h-2 w-2 rounded-full bg-white/75 hover:bg-white transition-all cursor-pointer';
        });

        thumbs.forEach((t, i) => {
            t.className = i === currentSlide
                ? 'carousel-thumb aspect-square rounded-2xl overflow-hidden border-2 border-orange-500 ring-2 ring-orange-200 transition cursor-pointer'
                : 'carousel-thumb aspect-square rounded-2xl overflow-hidden border-2 border-slate-200 opacity-70 hover:opacity-100 transition cursor-pointer';
        });

        if (counter) {
            counter.textContent = `${currentSlide + 1} / ${slides.length}`;
        }
    }

    function nextSlide() {
        goToSlide(currentSlide + 1);
    }

    function prevSlide() {
        goToSlide(currentSlide - 1);
    }

    function startAutoSlide() {
        if (slides.length <= 1) return;
        stopAutoSlide();
        autoSlideTimer = setInterval(nextSlide, 3500);
    }

    function stopAutoSlide() {
        if (autoSlideTimer) clearInterval(autoSlideTimer);
    }

    const carouselBox = document.getElementById('product-carousel');
    if (carouselBox && slides.length > 1) {
        startAutoSlide();
        carouselBox.addEventListener('mouseenter', stopAutoSlide);
        carouselBox.addEventListener('mouseleave', startAutoSlide);
    }
</script>
@endpush