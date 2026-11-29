@extends('layouts.mahasell')

@section('title', 'Transaksi ' . $order->order_number . ' - Mahasell')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- KOLOM KIRI & TENGAH (2 KOLOM): DETAIL TRANSAKSI COD & GOOGLE MAPS -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- 1. RINGKASAN ORDER & TOMBOL CETAK PDF -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex flex-wrap justify-between items-start gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="text-xs font-mono text-slate-400">{{ $order->order_number }}</span>
                    <h1 class="text-xl font-extrabold text-slate-900">
                        Transaksi COD dengan {{ $isBuyer ? $order->store->name : $order->buyer->name }}
                    </h1>
                    <p class="text-xs text-emerald-700 font-semibold mt-0.5">
                        🤝 Sistem COD (Pembayaran tunai langsung saat bertemu)
                    </p>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase bg-blue-100 text-blue-800">
                        {{ str_replace('_', ' ', $order->status) }}
                    </span>
                    <a href="{{ route('export.order.pdf', $order) }}" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-sm transition">
                        📄 Cetak Nota COD (PDF)
                    </a>
                </div>
            </div>

            <!-- Item Produk -->
            @foreach($order->items as $item)
            <div class="py-3.5 flex justify-between items-center border-b border-slate-100 text-sm">
                <div>
                    <p class="font-bold text-slate-900">{{ $item->product_name_snapshot }}</p>
                    <p class="text-xs text-slate-500">{{ $item->quantity }} x Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</p>
                </div>
                <p class="font-bold text-slate-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</p>
            </div>
            @endforeach

            <div class="pt-3.5 flex justify-between items-center font-extrabold text-base">
                <span>Total Bayar Tunai Saat COD</span>
                <span class="text-emerald-600 text-xl">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>

            <!-- AKSI TAHAP 1: PENJUAL TERIMA / TOLAK -->
            @if($order->status === 'pending')
                <div class="mt-5 bg-amber-50 p-4 rounded-2xl border border-amber-200">
                    @if($isSeller)
                        <p class="text-sm font-bold text-amber-900 mb-3">Pesanan COD baru masuk! Konfirmasi ketersediaan barang:</p>
                        <div class="flex gap-3">
                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="accepted">
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm">
                                    ✅ Terima Pesanan
                                </button>
                            </form>
                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm">
                                    ❌ Tolak
                                </button>
                            </form>
                        </div>
                    @else
                        <p class="text-xs font-semibold text-amber-800">⏳ Menunggu penjual menerima pesanan COD Anda...</p>
                    @endif
                </div>
            @endif

            <!-- AKSI TAHAP 2: KESEPAKATAN TITIK TEMU COD & GOOGLE MAPS EMBED -->
            @if(in_array($order->status, ['accepted', 'cod_proposed', 'cod_agreed', 'completed_pending_confirmation', 'completed']))
                <div class="mt-6">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-sm font-extrabold text-slate-900">📍 Titik & Jadwal Pertemuan COD</h3>
                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $order->store->latitude }},{{ $order->store->longitude }}" target="_blank"
                           class="text-xs text-blue-600 hover:underline font-bold">
                            🗺️ Area Toko di Google Maps &nearr;
                        </a>
                    </div>
                    
                    @foreach($order->codLocations as $loc)
                    <div class="p-4 rounded-2xl border mb-3 space-y-3 {{ $loc->status === 'agreed' ? 'bg-emerald-50 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                        <div class="flex flex-wrap justify-between items-start gap-2">
                            <div>
                                <p class="font-extrabold text-sm text-slate-900">{{ $loc->location_name }}</p>
                                <p class="text-xs text-slate-600 mt-0.5">🕒 {{ \Carbon\Carbon::parse($loc->meeting_time)->format('d M Y, H:i') }} WIB</p>
                                @if($loc->notes)
                                    <p class="text-xs text-slate-500 mt-0.5">Patokan: {{ $loc->notes }}</p>
                                @endif
                                <span class="text-[11px] text-slate-400">Diusulkan oleh: {{ $loc->proposer->name }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($loc->latitude && $loc->longitude)
                                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $loc->latitude }},{{ $loc->longitude }}" target="_blank"
                                       class="bg-white border border-blue-200 text-blue-700 px-3 py-1.5 rounded-xl text-xs font-bold hover:bg-blue-50">
                                        🗺️ Rute Google Maps &nearr;
                                    </a>
                                @endif

                                @if($loc->status === 'agreed')
                                    <span class="bg-emerald-600 text-white text-xs font-extrabold px-3 py-1.5 rounded-xl">DISEPAKATI</span>
                                @elseif($loc->proposed_by !== auth()->id() && $order->status === 'cod_proposed')
                                    <form action="{{ route('cod.agree', $loc) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3.5 py-1.5 rounded-xl shadow-sm">
                                            Setujui Titik Ini
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-amber-600 font-bold">Menunggu persetujuan</span>
                                @endif
                            </div>
                        </div>

                        @if($loc->latitude && $loc->longitude)
                            <div class="rounded-xl overflow-hidden border border-slate-200">
                                <iframe src="https://maps.google.com/maps?q={{ $loc->latitude }},{{ $loc->longitude }}&z=16&output=embed"
                                    class="w-full h-36 border-0" loading="lazy"></iframe>
                            </div>
                        @endif
                    </div>
                    @endforeach

                    @if(in_array($order->status, ['accepted', 'cod_proposed']))
                    <form action="{{ route('orders.proposeCod', $order) }}" method="POST" class="mt-3 bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-3">
                        @csrf
                        <div class="flex justify-between items-center">
                            <p class="text-xs font-extrabold text-slate-700 uppercase">Usulkan Titik Temu COD (Google Maps)</p>
                            <button type="button" id="btn-cod-gps" class="bg-blue-600 text-white text-[11px] font-bold px-2.5 py-1 rounded-lg">
                                📍 Pakai GPS Saya
                            </button>
                        </div>

                        <div class="rounded-xl overflow-hidden border border-slate-300">
                            <iframe id="cod-gmaps-preview"
                                src="https://maps.google.com/maps?q={{ $order->store->latitude }},{{ $order->store->longitude }}&z=15&output=embed"
                                class="w-full h-40 border-0" loading="lazy"></iframe>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="latitude" id="cod-lat" value="{{ $order->store->latitude }}" required class="rounded-xl border-slate-300 text-xs">
                            <input type="text" name="longitude" id="cod-lng" value="{{ $order->store->longitude }}" required class="rounded-xl border-slate-300 text-xs">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="location_name" required placeholder="Nama tempat publik (misal: Gerbang Utama Kampus)" class="rounded-xl border-slate-300 text-sm">
                            <input type="datetime-local" name="meeting_time" required class="rounded-xl border-slate-300 text-sm">
                        </div>
                        <input type="text" name="notes" placeholder="Patokan tambahan (opsional)" class="w-full rounded-xl border-slate-300 text-sm">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow-sm">
                            Kirim Usulan Lokasi COD
                        </button>
                    </form>
                    @endif
                </div>
            @endif

            <!-- AKSI TAHAP 3: KONFIRMASI SELESAI COD (2 BELAH PIHAK) -->
            @if(in_array($order->status, ['cod_agreed', 'completed_pending_confirmation', 'completed']))
                <div class="mt-6 bg-emerald-50 border border-emerald-200 p-4 rounded-2xl space-y-2.5">
                    <h4 class="font-extrabold text-sm text-emerald-950">🤝 Penyelesaian Transaksi COD</h4>
                    <p class="text-xs text-emerald-800">
                        Status Konfirmasi: Pembeli ({{ $order->buyer_confirmed ? '✅ Sudah' : '⏳ Belum' }}) | Penjual ({{ $order->seller_confirmed ? '✅ Sudah' : '⏳ Belum' }})
                    </p>

                    @if(in_array($order->status, ['cod_agreed', 'completed_pending_confirmation']))
                        @if(($isBuyer && !$order->buyer_confirmed) || ($isSeller && !$order->seller_confirmed))
                            <form action="{{ route('orders.confirm', $order) }}" method="POST" class="pt-1">
                                @csrf
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold px-4 py-2.5 rounded-xl text-xs shadow">
                                    ✅ Konfirmasi Barang & Uang Tunai Sudah Diterima
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            @endif

            <!-- AKSI TAHAP 4: ULASAN PEMBELI -->
            @if($order->status === 'completed' && $isBuyer)
                <div class="mt-6 bg-amber-50 border border-amber-200 p-4 rounded-2xl">
                    @if($order->review)
                        <p class="text-sm font-extrabold text-amber-900">Ulasan Anda: ⭐ {{ $order->review->rating }}/5</p>
                        <p class="text-xs text-slate-700 mt-1">"{{ $order->review->comment }}"</p>
                    @else
                        <form action="{{ route('reviews.store', $order) }}" method="POST" class="space-y-2.5">
                            @csrf
                            <p class="text-sm font-extrabold text-amber-900">Beri Rating & Ulasan untuk Penjual</p>
                           <div class="relative inline-block w-full sm:w-auto">
                                <select name="rating" required
                                        class="appearance-none w-full sm:w-64 rounded-full border border-amber-300 bg-white pl-4 pr-10 py-2 text-xs sm:text-sm font-bold text-slate-800 shadow-sm focus:border-amber-500 focus:outline-none cursor-pointer">
                                    <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Baik)</option>
                                    <option value="4">⭐⭐⭐⭐ (4 - Baik)</option>
                                    <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                                    <option value="2">⭐⭐ (2 - Kurang)</option>
                                    <option value="1">⭐ (1 - Sangat Buruk)</option>
                                </select>
                                <span class="pointer-events-none absolute inset-y-0 right-3.5 flex items-center text-slate-500 text-xs">▼</span>
                            </div>
                            <input type="text" name="comment" placeholder="Tulis pengalaman transaksi COD Anda..." class="w-full rounded-xl border-slate-300 text-sm">
                            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-4 py-2 rounded-xl text-xs">Kirim Ulasan</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <!-- LAPOR SENGKETA -->
        @if(!in_array($order->status, ['rejected', 'cancelled']))
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200" x-data="{ openReport: false }">
            <div class="flex justify-between items-center">
                <span class="text-xs text-slate-500">Terjadi kendala saat COD (no-show / barang tidak sesuai)?</span>
                <div class="space-x-3">
                    @if(in_array($order->status, ['pending', 'accepted', 'cod_proposed']))
                        <form action="{{ route('orders.updateStatus', $order) }}" method="POST" class="inline" onsubmit="return confirm('Batalkan pesanan ini?')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="cancelled">
                            <input type="hidden" name="cancel_reason" value="Dibatalkan oleh pengguna">
                            <button type="submit" class="text-xs text-slate-600 hover:underline font-semibold">Batalkan Pesanan</button>
                        </form>
                    @endif
                    <button @click="openReport = !openReport" class="text-xs text-red-600 font-extrabold hover:underline">
                        🚨 Laporkan Masalah
                    </button>
                </div>
            </div>

            <form x-show="openReport" action="{{ route('orders.report', $order) }}" method="POST" class="mt-4 pt-4 border-t space-y-3">
                @csrf
                <select name="reason" required class="w-full rounded-xl border-slate-300 text-sm">
                    <option value="No-Show (Tidak datang saat COD)">No-Show (Tidak datang saat COD)</option>
                    <option value="Barang tidak sesuai deskripsi">Barang tidak sesuai deskripsi</option>
                    <option value="Indikasi penipuan">Indikasi penipuan</option>
                </select>
                <textarea name="description" rows="2" required placeholder="Jelaskan kronologi kejadian..." class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                <button type="submit" class="bg-red-600 text-white font-bold px-4 py-2 rounded-xl text-xs">Kirim Laporan ke Admin</button>
            </form>
        </div>
        @endif
    </div>

    <!-- KOLOM KANAN: CHAT INTERNAL TRANSAKSI -->
    <div class="lg:col-span-1 bg-white rounded-2xl shadow-sm border border-slate-200 flex flex-col h-[640px]">
        <div class="p-4 border-b bg-slate-50 rounded-t-2xl">
            <h3 class="font-extrabold text-sm text-slate-900">💬 Chat Koordinasi COD</h3>
            <p class="text-[11px] text-slate-500">Diskusikan detail waktu & titik temu COD di sini.</p>
        </div>

        <div class="flex-1 p-4 overflow-y-auto space-y-3 bg-slate-50/50">
            @forelse($order->messages as $msg)
                <div class="flex flex-col {{ $msg->sender_id === auth()->id() ? 'items-end' : 'items-start' }}">
                    <span class="text-[10px] text-slate-400 mb-0.5">{{ $msg->sender->name }} • {{ $msg->created_at->format('H:i') }}</span>
                    <div class="px-3.5 py-2 rounded-2xl text-sm max-w-[85%] shadow-sm {{ $msg->sender_id === auth()->id() ? 'bg-blue-600 text-white rounded-br-none' : 'bg-white border border-slate-200 text-slate-800 rounded-bl-none' }}">
                        {{ $msg->message }}
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center mt-10">Mulai koordinasi waktu & titik COD di sini.</p>
            @endforelse
        </div>

        <form action="{{ route('chat.store', $order) }}" method="POST" class="p-3 border-t flex gap-2">
            @csrf
            <input type="text" name="message" required placeholder="Tulis pesan..." class="flex-1 rounded-xl border-slate-300 text-sm">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-xl text-sm">
                Kirim
            </button>
        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const latInput = document.getElementById('cod-lat');
        const lngInput = document.getElementById('cod-lng');
        const iframe = document.getElementById('cod-gmaps-preview');
        const gpsBtn = document.getElementById('btn-cod-gps');

        if (latInput && lngInput && iframe) {
            const refreshCodMap = () => {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                if (!isNaN(lat) && !isNaN(lng)) {
                    iframe.src = `https://maps.google.com/maps?q=${lat},${lng}&z=15&output=embed`;
                }
            };
            latInput.addEventListener('change', refreshCodMap);
            lngInput.addEventListener('change', refreshCodMap);

            if (gpsBtn) {
                gpsBtn.addEventListener('click', function () {
                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(function (pos) {
                            latInput.value = pos.coords.latitude.toFixed(6);
                            lngInput.value = pos.coords.longitude.toFixed(6);
                            refreshCodMap();
                        });
                    }
                });
            }
        }
    });
</script>
@endpush