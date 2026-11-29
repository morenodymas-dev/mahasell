@extends('layouts.mahasell')

@section('title', $store->name . ' - Lapak Mahasell')

@section('content')
@php
    $reviews = collect();
    if (\Illuminate\Support\Facades\Schema::hasTable('reviews')) {
        $revQuery = \Illuminate\Support\Facades\DB::table('reviews');
        if (\Illuminate\Support\Facades\Schema::hasColumn('reviews', 'store_id')) {
            $revQuery->where('store_id', $store->id);
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn('reviews', 'product_id')) {
            $productIds = $store->products()->pluck('id');
            $revQuery->whereIn('product_id', $productIds);
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn('reviews', 'order_id') && \Illuminate\Support\Facades\Schema::hasColumn('orders', 'store_id')) {
            $orderIds = \Illuminate\Support\Facades\DB::table('orders')->where('store_id', $store->id)->pluck('id');
            $revQuery->whereIn('order_id', $orderIds);
        }
        $reviews = $revQuery->orderByDesc('created_at')->get();
    }

    $avgRating = $reviews->count() > 0 ? round($reviews->avg('rating'), 1) : 0;
@endphp

<div class="max-w-6xl mx-auto space-y-6">

    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-orange-600 bg-white px-4 py-2 rounded-full border border-slate-200 shadow-sm transition">
        <span>←</span>
        <span>Kembali ke Katalog</span>
    </a>

    <!-- HEADER PROFIL LAPAK -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="h-32 sm:h-44 bg-gradient-to-r from-orange-500 via-pink-500 to-purple-600 relative">
            @if($store->user?->cover)
                <img src="{{ asset('storage/' . $store->user->cover) }}" class="w-full h-full object-cover opacity-85">
            @endif
        </div>

        <div class="p-6 sm:p-8 -mt-12 sm:-mt-14 relative flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                @if($store->logo)
                    <img src="{{ asset('storage/' . $store->logo) }}" alt="{{ $store->name }}"
                         class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl object-cover border-4 border-white shadow-md bg-white">
                @else
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-gradient-to-tr from-orange-500 to-pink-600 text-white font-black text-3xl flex items-center justify-center border-4 border-white shadow-md">
                        {{ strtoupper(substr($store->name, 0, 1)) }}
                    </div>
                @endif

                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl sm:text-2xl font-black text-slate-900">{{ $store->name }}</h1>
                        @if($store->is_danusan)
                            <span class="px-3 py-0.5 rounded-full bg-purple-100 text-purple-700 text-xs font-extrabold">
                                🎓 Lapak Danusan
                            </span>
                        @endif
                    </div>
                    <p class="text-xs sm:text-sm text-slate-600">
                        📍 {{ $store->area_name }} • Pemilik: <span class="font-bold text-slate-800">{{ $store->user?->name ?? 'Mahasiswa' }}</span>
                    </p>
                    @if($store->is_danusan && $store->danusan_purpose)
                        <p class="text-xs text-purple-700 font-semibold">🎯 Tujuan Danusan: {{ $store->danusan_purpose }}</p>
                    @endif
                </div>
            </div>

            <!-- KARTU RINGKASAN PENILAIAN TOKO -->
            <div class="flex items-center gap-4 bg-amber-50/80 border border-amber-200 px-5 py-3.5 rounded-2xl">
                <div class="text-center">
                    <div class="flex items-center gap-1 text-amber-500 font-black text-xl sm:text-2xl">
                        <span>⭐</span>
                        <span class="text-slate-900">{{ $reviews->count() > 0 ? $avgRating : 'Baru' }}</span>
                        @if($reviews->count() > 0)
                            <span class="text-xs font-bold text-slate-400">/ 5.0</span>
                        @endif
                    </div>
                    <p class="text-[11px] font-bold text-slate-600">{{ $reviews->count() }} Penilaian Pembeli</p>
                </div>
                <div class="h-8 w-px bg-amber-200"></div>
                <div class="text-center">
                    <p class="text-xl sm:text-2xl font-black text-slate-900">{{ $products->count() }}</p>
                    <p class="text-[11px] font-bold text-slate-600">Produk Aktif</p>
                </div>
            </div>
        </div>
    </div>

    <!-- DAFTAR PRODUK DI LAPAK INI -->
    <div class="space-y-4">
        <h2 class="text-lg font-extrabold text-slate-900">🛍️ Etalase Produk {{ $store->name }} ({{ $products->count() }})</h2>

        @if($products->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($products as $item)
                    <a href="{{ route('products.show', $item->slug) }}"
                       class="group bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                        <div class="aspect-square bg-slate-100 relative overflow-hidden">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : 'https://placehold.co/400x400?text=Mahasell' }}"
                                 alt="{{ $item->name }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-500 text-white shadow">
                                {{ $item->condition === 'bekas' ? 'Preloved' : ($item->condition === 'preorder' ? 'Pre-Order' : 'Baru') }}
                            </span>
                        </div>
                        <div class="p-3.5 flex-1 flex flex-col justify-between space-y-2">
                            <div>
                                <p class="text-[11px] font-bold text-orange-600">{{ $item->category?->name ?? 'Umum' }}</p>
                                <h3 class="text-xs sm:text-sm font-extrabold text-slate-900 line-clamp-2 group-hover:text-orange-600 transition">{{ $item->name }}</h3>
                            </div>
                            <div class="flex items-center justify-between pt-1 border-t border-slate-100">
                                <p class="text-sm sm:text-base font-black text-slate-900">Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                <span class="text-[11px] text-slate-500 font-semibold">Stok: {{ $item->stock }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Lapak ini belum memiliki produk aktif.
            </div>
        @endif
    </div>

    <!-- ULASAN & PENILAIAN PELANGGAN -->
    <div id="ulasan" class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 space-y-5 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">⭐ Penilaian & Ulasan Pembeli ({{ $reviews->count() }})</h2>
                <p class="text-xs text-slate-500">Ulasan asli dari mahasiswa yang telah menyelesaikan transaksi COD di lapak ini.</p>
            </div>
            @if($reviews->count() > 0)
                <div class="inline-flex items-center gap-1.5 px-4 py-2 rounded-2xl bg-amber-100 text-amber-900 text-sm font-black">
                    <span>⭐ {{ $avgRating }} / 5.0</span>
                    <span class="text-xs font-semibold text-amber-700">({{ $reviews->count() }} ulasan)</span>
                </div>
            @endif
        </div>

        @if($reviews->count() > 0)
            <div class="divide-y divide-slate-100">
                @foreach($reviews as $rev)
                    @php
                        $uid = $rev->user_id ?? $rev->reviewer_id ?? $rev->buyer_id ?? null;
                        $reviewerName = $uid ? (\Illuminate\Support\Facades\DB::table('users')->where('id', $uid)->value('name') ?? 'Mahasiswa') : 'Mahasiswa';
                    @endphp
                    <div class="py-4 first:pt-0 last:pb-0 flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-extrabold text-slate-900">{{ $reviewerName }}</span>
                                <span class="text-xs text-amber-500 font-bold">
                                    {{ str_repeat('⭐', (int) $rev->rating) }}
                                </span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-700">{{ $rev->comment ?: 'Transaksi COD berjalan lancar dan memuaskan.' }}</p>
                        </div>
                        <span class="text-[11px] text-slate-400 whitespace-nowrap">
                            {{ $rev->created_at ? \Carbon\Carbon::parse($rev->created_at)->diffForHumans() : '' }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center py-6 text-xs sm:text-sm text-slate-500">Belum ada ulasan pembeli untuk lapak ini.</p>
        @endif
    </div>

</div>
@endsection