@extends('layouts.mahasell')

@section('title', $product->name . ' - Mahasell')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Breadcrumb -->
    <nav class="text-xs text-slate-500 mb-4 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-blue-600 font-medium">Beranda</a>
        <span>/</span>
        <span class="text-slate-700 font-semibold">{{ $product->category->name }}</span>
        <span>/</span>
        <span class="text-slate-400 truncate">{{ $product->name }}</span>
    </nav>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            
            <!-- KOLOM KIRI (5 KOLOM): GALERI FOTO PRODUK -->
            <div class="lg:col-span-5 bg-slate-100 p-6 flex flex-col justify-between">
                <div class="aspect-square rounded-2xl overflow-hidden bg-white border border-slate-200 shadow-inner relative">
                    <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/600x600?text=' . urlencode($product->name) }}" 
                        alt="{{ $product->name }}" class="w-full h-full object-cover">

                    @if($product->store->is_danusan)
                        <span class="absolute top-3 left-3 bg-amber-400 text-slate-900 text-xs font-extrabold px-3 py-1 rounded-full shadow">
                            🎓 Lapak Danusan
                        </span>
                    @endif
                </div>

                <!-- Peta Mini & Koneksi Langsung Google Maps -->
                <div class="mt-4 bg-white p-4 rounded-2xl border border-slate-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-[11px] font-bold text-slate-400 uppercase">Area Penjual</p>
                            <p class="text-sm font-bold text-slate-800">📍 {{ $product->store->area_name }}</p>
                        </div>
                        <a href="https://www.google.com/maps?q={{ $product->store->latitude }},{{ $product->store->longitude }}" 
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 text-xs font-bold px-3.5 py-2 rounded-xl transition">
                            🗺️ Buka Google Maps &nearr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN (7 KOLOM): DETAIL PRODUK, CHAT PENJUAL & ORDER -->
            <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between">
                <div>
                    <!-- Badge Kategori & Kondisi + Tombol Favorit -->
                    <div class="flex justify-between items-start gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold px-3 py-1 rounded-full">
                                {{ $product->category->name }}
                            </span>
                            <span class="bg-slate-100 text-slate-700 text-xs font-bold px-3 py-1 rounded-full uppercase">
                                Kondisi: {{ $product->condition }}
                            </span>
                        </div>

                        @auth
                            @php
                                $isFavorited = auth()->user()->favorites->contains($product->id);
                            @endphp
                            <form action="{{ route('favorites.toggle', $product) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 rounded-xl border text-xs font-bold transition {{ $isFavorited ? 'bg-red-50 border-red-200 text-red-600' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                                    {{ $isFavorited ? '❤️ Tersimpan' : '🤍 Favorit' }}
                                </button>
                            </form>
                        @endauth
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3 leading-tight">{{ $product->name }}</h1>
                    
                    <div class="mt-3 flex items-baseline gap-3">
                        <p class="text-3xl sm:text-4xl font-extrabold text-emerald-600">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">
                            Stok: <strong>{{ $product->stock }}</strong>
                        </span>
                    </div>

                    <!-- Info Metode Pembayaran yang Didukung Toko -->
                    <div class="mt-4 p-3.5 rounded-2xl bg-indigo-50/70 border border-indigo-100 text-xs">
                        <p class="font-bold text-indigo-900">💳 Sistem Pembayaran Toko Ini:</p>
                        @if($product->store->payment_method_type === 'prepaid_only')
                            <p class="text-indigo-700 mt-0.5">🔒 <strong>Wajib Bayar di Muka (Escrow/Rekber)</strong> — Dana ditahan sistem sampai barang diterima & dikonfirmasi.</p>
                        @elseif($product->store->payment_method_type === 'cod_only')
                            <p class="text-indigo-700 mt-0.5">💵 <strong>Bayar Tunai Saat COD</strong> — Pembayaran langsung ke penjual saat bertemu.</p>
                        @else
                            <p class="text-indigo-700 mt-0.5">✨ <strong>Fleksibel</strong> — Mendukung Bayar Tunai saat COD maupun Bayar Online (Escrow/QRIS/Transfer).</p>
                        @endif
                    </div>

                    @if($product->store->is_danusan && $product->store->danusan_purpose)
                        <div class="mt-3 bg-amber-50 border border-amber-200 p-3.5 rounded-2xl text-xs text-amber-900">
                            <strong>🎯 Tujuan Danusan:</strong> {{ $product->store->danusan_purpose }}
                        </div>
                    @endif

                    <!-- Deskripsi -->
                    <div class="mt-5 pt-5 border-t border-slate-100">
                        <h3 class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-2">Deskripsi Lengkap</h3>
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                    </div>

                    <!-- Kartu Profil Penjual + Tombol Chat Penjual -->
                    <div class="mt-6 bg-slate-50 p-4 rounded-2xl border border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-xl bg-blue-600 text-white font-extrabold flex items-center justify-center text-lg">
                                {{ strtoupper(substr($product->store->name, 0, 1)) }}
                            </div>
                            <div>
                                <a href="{{ route('stores.show', $product->store->slug) }}" class="font-extrabold text-slate-900 hover:text-blue-600 text-sm">
                                    {{ $product->store->name }}
                                </a>
                                <p class="text-xs text-slate-500">
                                    ⭐ {{ $product->store->reviews->count() ? number_format($product->store->reviews->avg('rating'), 1) : 'Baru' }} • 📍 {{ $product->store->area_name }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            @auth
                                @if(auth()->id() !== $product->store->user_id)
                                    <form action="{{ route('chat.start', $product) }}" method="POST" class="flex-1 sm:flex-initial">
                                        @csrf
                                        <button type="submit" class="w-full bg-white hover:bg-blue-50 text-blue-600 border border-blue-300 px-3.5 py-2 rounded-xl text-xs font-bold transition shadow-sm">
                                            💬 Chat Penjual
                                        </button>
                                    </form>
                                @endif
                            @endauth
                            <a href="{{ route('stores.show', $product->store->slug) }}" class="flex-1 sm:flex-initial text-center bg-slate-900 hover:bg-slate-800 text-white px-3.5 py-2 rounded-xl text-xs font-bold transition">
                                Kunjungi Toko
                            </a>
                        </div>
                    </div>
                </div>

                <!-- FORM PENGAJUAN ORDER & PILIHAN METODE BAYAR -->
                <div class="mt-6 pt-5 border-t border-slate-200">
                    @auth
                        @if(auth()->id() === $product->store->user_id)
                            <div class="bg-blue-50 text-blue-800 text-xs p-3.5 rounded-xl text-center font-bold">
                                Ini adalah produk dari toko Anda sendiri.
                            </div>
                        @elseif($product->stock < 1 || $product->status !== 'active')
                            <button disabled class="w-full bg-slate-300 text-slate-600 font-bold py-3.5 rounded-2xl cursor-not-allowed text-sm">
                                Stok Habis / Tidak Tersedia
                            </button>
                        @else
                            <form action="{{ route('orders.store', $product) }}" method="POST" class="space-y-3">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Jumlah Beli</label>
                                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" required
                                            class="w-full rounded-xl border-slate-300 text-center font-bold py-2.5 text-sm">
                                    </div>

                                    <div class="sm:col-span-2">
                                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Pilih Metode Pembayaran</label>
                                        <select name="selected_payment_method" required class="w-full rounded-xl border-slate-300 text-sm py-2.5 font-semibold">
                                            @if($product->store->payment_method_type === 'prepaid_only')
                                                <option value="prepaid_escrow">🔒 Bayar di Muka via Sistem (Escrow/Rekber)</option>
                                            @elseif($product->store->payment_method_type === 'cod_only')
                                                <option value="cod_cash">💵 Bayar Tunai Langsung Saat COD</option>
                                            @else
                                                <option value="cod_cash">💵 Bayar Tunai Langsung Saat COD</option>
                                                <option value="prepaid_escrow">🔒 Bayar Online di Muka (Escrow/Rekber)</option>
                                            @endif
                                        </select>
                                    </div>
                                </div>

                                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-extrabold py-3.5 px-6 rounded-2xl shadow-md transition text-sm">
                                    🤝 Ajukan Pesanan COD Sekarang
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-3.5 rounded-2xl text-sm">
                            Masuk untuk Chat Penjual & Ajukan COD
                        </a>
                    @endauth
                </div>
            </div>

        </div>
    </div>
</div>
@endsection