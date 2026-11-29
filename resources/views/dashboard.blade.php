@extends('layouts.mahasell')

@section('title', 'Dashboard - Mahasell')

@section('content')
<div class="space-y-6">
    <!-- Header Sambutan (Senada dengan Tema Utama Mahasell) -->
    <div class="bg-gradient-to-r from-orange-500 via-pink-500 to-purple-600 rounded-3xl p-6 sm:p-8 text-white shadow-md flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 relative overflow-hidden">
        <div class="relative z-10">
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Halo, {{ $user->name }}! 👋</h1>
            <p class="text-xs sm:text-sm text-orange-50/95 mt-1.5 max-w-xl">
                Pantau performa lapak, riwayat belanja COD, dan pesan masukmu dalam satu tempat.
            </p>
        </div>
        <div class="relative z-10 flex flex-wrap gap-2.5">
            <a href="{{ route('export.orders.excel') }}"
               class="bg-white/20 hover:bg-white/30 backdrop-blur border border-white/30 text-white font-bold px-4 py-2.5 rounded-2xl text-xs shadow-sm transition inline-flex items-center gap-1.5">
                <span>📊</span>
                <span>Export Riwayat</span>
            </a>
            <a href="{{ route('home') }}"
               class="bg-white text-slate-900 hover:bg-orange-50 font-extrabold px-4 py-2.5 rounded-2xl text-xs shadow-sm transition inline-flex items-center gap-1.5">
                <span>🛍️</span>
                <span>Jelajah Katalog</span>
            </a>
        </div>
    </div>

    <!-- BLOK GRAFIK & RINGKASAN BULANAN -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- SISI KIRI (4 KOLOM): RINGKASAN PENJUALAN & PEMBELIAN BULAN INI -->
        <div class="lg:col-span-4 flex flex-col justify-between gap-4">
            <!-- Penjualan Bulan Ini -->
            <div class="bg-white p-6 rounded-3xl border border-emerald-200/80 shadow-sm flex-1 flex flex-col justify-center">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold text-emerald-700 uppercase tracking-wider">📈 Penjualan Bulan Ini</span>
                    <span class="text-[11px] bg-emerald-50 text-emerald-700 font-bold px-2.5 py-0.5 rounded-full">{{ now()->translatedFormat('F Y') }}</span>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">
                    Rp {{ number_format($monthlySalesTotal, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Total nilai barang terjual dari lapakmu bulan ini.</p>
            </div>

            <!-- Pembelian / Pengeluaran Bulan Ini -->
            <div class="bg-white p-6 rounded-3xl border border-orange-200/80 shadow-sm flex-1 flex flex-col justify-center">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-extrabold text-orange-600 uppercase tracking-wider">🛒 Pembelian Bulan Ini</span>
                    <span class="text-[11px] bg-orange-50 text-orange-700 font-bold px-2.5 py-0.5 rounded-full">{{ now()->translatedFormat('F Y') }}</span>
                </div>
                <p class="text-2xl sm:text-3xl font-black text-slate-900 mt-2">
                    Rp {{ number_format($monthlyPurchaseTotal, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Total pengeluaran belanja COD kamu bulan ini.</p>
            </div>
        </div>

        <!-- SISI KANAN (8 KOLOM): GRAFIK TREN PENJUALAN VS PEMBELIAN -->
        <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">📊 Grafik Perbandingan Penjualan & Pembelian</h2>
                    <p class="text-xs text-slate-500">Tren nominal transaksi COD selama 6 bulan terakhir (dalam Rupiah).</p>
                </div>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="transactionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Kartu Pintasan Cepat -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('orders.buyer') }}" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm hover:border-orange-400 transition">
            <p class="text-xs font-semibold text-slate-500">Pesanan Pembelian</p>
            <p class="text-xl font-black text-orange-600 mt-1">{{ $buyerOrders->count() }}</p>
        </a>

        <a href="{{ route('seller.orders') }}" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm hover:border-emerald-400 transition">
            <p class="text-xs font-semibold text-slate-500">Pesanan Masuk Toko</p>
            <p class="text-xl font-black text-emerald-600 mt-1">{{ $sellerOrders->count() }}</p>
        </a>

        <a href="{{ route('chat.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm hover:border-purple-400 transition">
            <p class="text-xs font-semibold text-slate-500">Ruang Chat Aktif</p>
            <p class="text-xl font-black text-purple-600 mt-1">{{ $conversationsCount }}</p>
        </a>

        <a href="{{ route('seller.store.index') }}" class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm hover:border-pink-400 transition">
            <p class="text-xs font-semibold text-slate-500">Status Toko</p>
            <p class="text-sm font-extrabold text-slate-800 mt-2 truncate">{{ $user->store ? '🏪 ' . $user->store->name : '+ Belum Buka Toko' }}</p>
        </a>
    </div>

    <!-- Notifikasi Terbaru & Ringkasan Transaksi -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Panel Notifikasi -->
        <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-extrabold text-slate-900">🔔 Notifikasi Terbaru</h2>
                @if($unreadNotifications->count() > 0)
                    <form action="{{ route('notifications.readAll') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-xs text-orange-600 hover:underline font-semibold">Bersihkan</button>
                    </form>
                @endif
            </div>

            <div class="space-y-3">
                @forelse($unreadNotifications->take(6) as $notif)
                    <a href="{{ $notif->data['url'] ?? '#' }}" class="block p-3 rounded-2xl bg-orange-50/70 border border-orange-100 hover:bg-orange-100/70 transition">
                        <p class="text-xs font-semibold text-slate-800">{{ $notif->data['message'] ?? '' }}</p>
                        <span class="text-[10px] text-slate-500">{{ $notif->created_at->diffForHumans() }}</span>
                    </a>
                @empty
                    <p class="text-xs text-slate-400 text-center py-8">Semua notifikasi sudah terbaca.</p>
                @endforelse
            </div>
        </div>

        <!-- Ringkasan Pesanan Terbaru -->
        <div class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base font-extrabold text-slate-900">📦 Aktivitas Transaksi COD Terbaru</h2>
                <a href="{{ route('orders.buyer') }}" class="text-xs text-orange-600 hover:underline font-semibold">Semua Pesanan &rarr;</a>
            </div>

            @if($buyerOrders->isEmpty() && $sellerOrders->isEmpty())
                <p class="text-sm text-slate-400 text-center py-10">Belum ada aktivitas transaksi COD.</p>
            @else
                <div class="space-y-3">
                    @foreach($sellerOrders->take(3) as $ord)
                        <a href="{{ route('orders.show', $ord) }}" class="flex justify-between items-center p-3.5 rounded-2xl border border-emerald-200 bg-emerald-50/40 hover:bg-emerald-50 transition">
                            <div>
                                <span class="text-[10px] font-bold uppercase bg-emerald-600 text-white px-2 py-0.5 rounded">PENJUALAN</span>
                                <span class="text-xs font-mono text-slate-500 ml-1">{{ $ord->order_number }}</span>
                                <p class="font-bold text-sm text-slate-900 mt-1">{{ $ord->items->first()?->product_name_snapshot }} • Pembeli: {{ $ord->buyer->name }}</p>
                            </div>
                            <span class="text-xs font-bold uppercase px-2.5 py-1 rounded-lg bg-white border text-slate-700">{{ str_replace('_', ' ', $ord->status) }}</span>
                        </a>
                    @endforeach

                    @foreach($buyerOrders->take(3) as $ord)
                        <a href="{{ route('orders.show', $ord) }}" class="flex justify-between items-center p-3.5 rounded-2xl border border-slate-200 hover:border-orange-400 transition">
                            <div>
                                <span class="text-[10px] font-bold uppercase bg-orange-500 text-white px-2 py-0.5 rounded">PEMBELIAN</span>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('transactionChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Penjualan (Pemasukan)',
                            data: @json($salesSeries),
                            backgroundColor: 'rgba(16, 185, 129, 0.85)',
                            borderRadius: 6,
                        },
                        {
                            label: 'Pembelian (Pengeluaran)',
                            data: @json($purchaseSeries),
                            backgroundColor: 'rgba(249, 115, 22, 0.85)',
                            borderRadius: 6,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush