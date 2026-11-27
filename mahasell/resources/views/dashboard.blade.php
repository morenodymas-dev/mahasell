@extends('layouts.mahasell')

@section('title', 'Dashboard Pengguna - Mahasell')

@section('content')
<div class="space-y-6">
    <!-- Header Sambutan -->
    <div class="bg-gradient-to-r from-slate-900 via-blue-900 to-indigo-900 rounded-2xl p-6 sm:p-8 text-white shadow-md flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <span class="bg-white/15 text-xs font-semibold px-3 py-1 rounded-full">Dashboard Akun Mahasell</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">Halo, {{ $user->name }}! 👋</h1>
            <p class="text-sm text-blue-200 mt-1">Kelola pesanan COD, pesan masuk, dan lapak jualanmu dari satu tempat.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('home') }}" class="bg-white text-slate-900 hover:bg-blue-50 font-bold px-4 py-2.5 rounded-xl text-xs shadow transition">
                🛍️ Jelajah Katalog
            </a>
            <a href="{{ route('seller.store.index') }}" class="bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-4 py-2.5 rounded-xl text-xs shadow transition">
                {{ $user->store ? '🏪 Kelola Toko Saya' : '+ Buka Toko' }}
            </a>
        </div>
    </div>

    <!-- Kartu Statistik Cepat -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('orders.buyer') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-blue-400 transition">
            <p class="text-xs font-semibold text-slate-500">Pesanan Pembelian</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $buyerOrders->count() }}</p>
            <span class="text-[11px] text-slate-400 mt-1 inline-block">Lihat riwayat beli &rarr;</span>
        </a>

        <a href="{{ route('seller.orders') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-emerald-400 transition">
            <p class="text-xs font-semibold text-slate-500">Pesanan Masuk Toko</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $sellerOrders->count() }}</p>
            <span class="text-[11px] text-slate-400 mt-1 inline-block">Kelola order masuk &rarr;</span>
        </a>

        <a href="{{ route('chat.index') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:border-indigo-400 transition">
            <p class="text-xs font-semibold text-slate-500">Ruang Chat Aktif</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $conversationsCount }}</p>
            <span class="text-[11px] text-slate-400 mt-1 inline-block">Buka kotak pesan &rarr;</span>
        </a>

        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Notifikasi Belum Dibaca</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $unreadNotifications->count() }}</p>
            <span class="text-[11px] text-slate-400 mt-1 inline-block">Cek lonceng di atas</span>
        </div>
    </div>

    <!-- Notifikasi Terbaru & Ringkasan Transaksi -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Panel Notifikasi Pesanan & Chat -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-extrabold text-slate-900">🔔 Notifikasi Terbaru</h2>
                @if($unreadNotifications->count() > 0)
                    <form action="{{ route('notifications.readAll') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs text-blue-600 hover:underline font-semibold">Bersihkan</button>
                    </form>
                @endif
            </div>

            <div class="space-y-3">
                @forelse($unreadNotifications->take(6) as $notif)
                    <a href="{{ $notif->data['url'] ?? '#' }}" class="block p-3 rounded-xl bg-blue-50/70 border border-blue-100 hover:bg-blue-100/70 transition">
                        <p class="text-xs font-semibold text-slate-800">{{ $notif->data['message'] ?? '' }}</p>
                        <span class="text-[10px] text-slate-500">{{ $notif->created_at->diffForHumans() }}</span>
                    </a>
                @empty
                    <p class="text-xs text-slate-400 text-center py-8">Semua notifikasi sudah terbaca.</p>
                @endforelse
            </div>
        </div>

        <!-- Ringkasan Pesanan Terbaru -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-extrabold text-slate-900">📦 Aktivitas Transaksi COD Terbaru</h2>
                <a href="{{ route('orders.buyer') }}" class="text-xs text-blue-600 hover:underline font-semibold">Semua Pesanan &rarr;</a>
            </div>

            @if($buyerOrders->isEmpty() && $sellerOrders->isEmpty())
                <p class="text-sm text-slate-400 text-center py-10">Belum ada aktivitas transaksi COD.</p>
            @else
                <div class="space-y-3">
                    @foreach($sellerOrders->take(3) as $ord)
                        <a href="{{ route('orders.show', $ord) }}" class="flex justify-between items-center p-3.5 rounded-xl border border-emerald-200 bg-emerald-50/40 hover:bg-emerald-50 transition">
                            <div>
                                <span class="text-[10px] font-bold uppercase bg-emerald-600 text-white px-2 py-0.5 rounded">PENJUALAN</span>
                                <span class="text-xs font-mono text-slate-500 ml-1">{{ $ord->order_number }}</span>
                                <p class="font-bold text-sm text-slate-900 mt-1">{{ $ord->items->first()?->product_name_snapshot }} • Pembeli: {{ $ord->buyer->name }}</p>
                            </div>
                            <span class="text-xs font-bold uppercase px-2.5 py-1 rounded-lg bg-white border text-slate-700">{{ str_replace('_', ' ', $ord->status) }}</span>
                        </a>
                    @endforeach

                    @foreach($buyerOrders->take(3) as $ord)
                        <a href="{{ route('orders.show', $ord) }}" class="flex justify-between items-center p-3.5 rounded-xl border border-slate-200 hover:border-blue-400 transition">
                            <div>
                                <span class="text-[10px] font-bold uppercase bg-blue-600 text-white px-2 py-0.5 rounded">PEMBELIAN</span>
                                <span class="text-xs font-mono text-slate-500 ml-1">{{ $ord->order_number }}</span>
                                <p class="font-bold text-sm text-slate-900 mt-1">{{ $ord->items->first()?->product_name_snapshot }} • Toko: {{ $ord->store->name }}</p>
                            </div>
                            <span class="text-xs font-bold uppercase px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">{{ str_replace('_', ' ', $ord->status) }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

    </div>
</div>
@endsection