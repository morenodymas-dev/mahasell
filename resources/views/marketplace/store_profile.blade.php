@extends('layouts.mahasell')

@section('title', $store->name . ' - Profil Toko Mahasell')

@section('content')
<div class="space-y-6">
    <!-- HEADER PROFIL TOKO -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="h-24 sm:h-32 bg-gradient-to-r from-orange-500 via-pink-500 to-purple-700"></div>
        <div class="px-5 sm:px-8 pb-6 -mt-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div class="flex items-end gap-3.5 sm:gap-4">
                <!-- PP / Logo Toko -->
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl bg-white p-1 shadow-md shrink-0">
                    @if($store->logo)
                        <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}"
                             class="w-full h-full rounded-xl object-cover">
                    @else
                        <div class="w-full h-full rounded-xl bg-gradient-to-tr from-slate-800 to-slate-900 text-white font-extrabold text-2xl sm:text-3xl flex items-center justify-center">
                            {{ strtoupper(substr($store->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
                <div class="pb-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-lg sm:text-2xl font-extrabold text-slate-900">{{ $store->name }}</h1>
                        @if($store->is_danusan)
                            <span class="bg-amber-400 text-slate-900 text-[10px] sm:text-xs font-extrabold px-2.5 py-0.5 rounded-full">🎓 DANUSAN</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        📍 <strong>{{ $store->area_name }}</strong> • Pengelola: {{ $store->user->name }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 w-full md:w-auto">
                <a href="https://www.google.com/maps?q={{ $store->latitude }},{{ $store->longitude }}" target="_blank"
                   class="bg-orange-50 hover:bg-orange-100 text-orange-700 border border-orange-200 px-3.5 py-2 rounded-xl text-xs font-bold transition">
                    🗺️ Google Maps &nearr;
                </a>
                <div class="bg-amber-50 border border-amber-200 px-3.5 py-2 rounded-xl text-center">
                    <p class="text-xs sm:text-sm font-extrabold text-amber-600">
                        ⭐ {{ $store->reviews->count() ? number_format($store->reviews->avg('rating'), 1) : 'Baru' }}
                        <span class="text-[11px] font-normal text-slate-500">({{ $store->reviews->count() }})</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="px-5 sm:px-8 pb-5 pt-3 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 text-xs text-slate-600">
            <p class="max-w-2xl">{{ $store->description ?? 'Tidak ada deskripsi toko.' }}</p>
            <span class="shrink-0 bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold px-3 py-1 rounded-full text-[11px]">
                🤝 Transaksi COD Kampus
            </span>
        </div>
    </div>

    <!-- KATALOG PRODUK TOKO -->
    <div>
        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 mb-3">🛍️ Etalase Produk ({{ $store->products->count() }})</h2>
        @if($store->products->isEmpty())
            <div class="bg-white rounded-2xl p-10 text-center border border-slate-200 text-sm text-slate-500">
                Toko ini belum memiliki produk aktif.
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                @foreach($store->products as $product)
                <a href="{{ route('products.show', $product->slug) }}" class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-md hover:border-orange-300 transition flex flex-col">
                    <div class="aspect-square bg-slate-100 relative">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/400x400?text=' . urlencode($product->name) }}" 
                            class="w-full h-full object-cover">
                        <span class="absolute top-2 left-2 bg-black/70 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">
                            {{ $product->condition }}
                        </span>
                    </div>
                    <div class="p-3 sm:p-4 flex-1 flex flex-col justify-between">
                        <h3 class="font-bold text-slate-900 text-xs sm:text-sm line-clamp-2">{{ $product->name }}</h3>
                        <p class="text-sm sm:text-base font-extrabold text-orange-600 mt-1.5">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- DAFTAR ULASAN PEMBELI -->
    <div class="bg-white rounded-3xl p-5 sm:p-8 shadow-sm border border-slate-200">
        <h2 class="text-base sm:text-lg font-extrabold text-slate-900 mb-4">⭐ Ulasan & Testimoni Pembeli ({{ $store->reviews->count() }})</h2>
        @if($store->reviews->isEmpty())
            <p class="text-xs sm:text-sm text-slate-500 py-2">Belum ada ulasan untuk toko ini.</p>
        @else
            <div class="space-y-4 divide-y divide-slate-100">
                @foreach($store->reviews as $rev)
                <div class="pt-4 first:pt-0">
                    <div class="flex justify-between items-center">
                        <p class="font-bold text-sm text-slate-900">{{ $rev->reviewer->name }}</p>
                        <span class="text-xs text-slate-400">{{ $rev->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-amber-500 text-xs mt-0.5">
                        @for($i = 1; $i <= 5; $i++) {{ $i <= $rev->rating ? '★' : '☆' }} @endfor
                        <span class="text-slate-600 font-bold ml-1">({{ $rev->rating }}/5)</span>
                    </p>
                    @if($rev->comment)
                        <p class="text-xs sm:text-sm text-slate-700 mt-1.5">{{ $rev->comment }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection