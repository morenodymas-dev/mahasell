@extends('layouts.mahasell')

@section('title', $store->name . ' - Profil Toko Mahasell')

@section('content')
<div class="space-y-8">
    <!-- HEADER PROFIL TOKO -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="h-28 bg-gradient-to-r from-blue-600 via-indigo-600 to-slate-900"></div>
        <div class="px-6 sm:px-8 pb-6 -mt-10 flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div class="flex flex-col sm:flex-row items-start sm:items-end gap-4">
                <div class="w-20 h-20 rounded-2xl bg-white p-1.5 shadow-md">
                    <div class="w-full h-full rounded-xl bg-slate-900 text-white font-extrabold text-3xl flex items-center justify-center">
                        {{ strtoupper(substr($store->name, 0, 1)) }}
                    </div>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-extrabold text-slate-900">{{ $store->name }}</h1>
                        @if($store->is_danusan)
                            <span class="bg-amber-400 text-slate-900 text-xs font-extrabold px-2.5 py-0.5 rounded-full">🎓 DANUSAN</span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        📍 <strong>{{ $store->area_name }}</strong> • Pengelola: {{ $store->user->name }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <a href="https://www.google.com/maps?q={{ $store->latitude }},{{ $store->longitude }}" target="_blank"
                   class="bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-4 py-2.5 rounded-xl text-xs font-bold transition">
                    🗺️ Lihat Area di Google Maps &nearr;
                </a>
                <div class="bg-amber-50 border border-amber-200 px-4 py-2 rounded-xl text-center">
                    <p class="text-sm font-extrabold text-amber-600">
                        ⭐ {{ $store->reviews->count() ? number_format($store->reviews->avg('rating'), 1) : 'Baru' }}
                        <span class="text-xs font-normal text-slate-500">({{ $store->reviews->count() }} ulasan)</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="px-6 sm:px-8 pb-6 pt-2 border-t border-slate-100 flex flex-col sm:flex-row justify-between gap-4 text-xs text-slate-600">
            <p class="max-w-2xl">{{ $store->description ?? 'Tidak ada deskripsi toko.' }}</p>
            <div class="shrink-0">
                <span class="font-bold text-slate-700">Metode Bayar:</span>
                <span class="bg-indigo-50 text-indigo-700 font-bold px-2.5 py-1 rounded-lg uppercase">
                    {{ str_replace('_', ' ', $store->payment_method_type) }}
                </span>
            </div>
        </div>
    </div>

    <!-- KATALOG PRODUK TOKO -->
    <div>
        <h2 class="text-lg font-extrabold text-slate-900 mb-4">🛍️ Etalase Produk ({{ $store->products->count() }})</h2>
        @if($store->products->isEmpty())
            <div class="bg-white rounded-2xl p-10 text-center border border-slate-200 text-sm text-slate-500">
                Toko ini belum memiliki produk aktif.
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($store->products as $product)
                <a href="{{ route('products.show', $product->slug) }}" class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-md hover:border-blue-300 transition flex flex-col">
                    <div class="aspect-square bg-slate-100 relative">
                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/400x400?text=' . urlencode($product->name) }}" 
                            class="w-full h-full object-cover">
                        <span class="absolute top-2 left-2 bg-black/70 text-white text-[10px] font-bold px-2 py-0.5 rounded uppercase">
                            {{ $product->condition }}
                        </span>
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <h3 class="font-bold text-slate-900 text-sm line-clamp-2">{{ $product->name }}</h3>
                        <p class="text-base font-extrabold text-emerald-600 mt-2">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- DAFTAR ULASAN PEMBELI -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-slate-200">
        <h2 class="text-lg font-extrabold text-slate-900 mb-4">⭐ Ulasan & Testimoni Pembeli ({{ $store->reviews->count() }})</h2>
        @if($store->reviews->isEmpty())
            <p class="text-sm text-slate-500 py-4">Belum ada ulasan untuk toko ini.</p>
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
                        <p class="text-sm text-slate-700 mt-1.5">{{ $rev->comment }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection