@extends('layouts.mahasell')

@section('title', 'Transaksi ' . $order->order_number . ' - Mahasell')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- KOLOM KIRI & TENGAH (2 KOLOM): DETAIL TRANSAKSI, PEMBAYARAN ESCROW/COD, & PETA -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- 1. RINGKASAN ORDER & STATUS -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="flex flex-wrap justify-between items-start gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="text-xs font-mono text-slate-400">{{ $order->order_number }}</span>
                    <h1 class="text-xl font-extrabold text-slate-900">
                        Transaksi dengan {{ $isBuyer ? $order->store->name : $order->buyer->name }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Metode Pembayaran: 
                        <span class="font-bold {{ $order->selected_payment_method === 'prepaid_escrow' ? 'text-indigo-600' : 'text-emerald-600' }}">
                            {{ $order->selected_payment_method === 'prepaid_escrow' ? '🔒 Bayar di Muka (Escrow Sistem)' : '💵 Bayar Tunai Saat COD' }}
                        </span>
                    </p>
                </div>
                <div class="text-right">
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold uppercase bg-blue-100 text-blue-800">
                        Order: {{ str_replace('_', ' ', $order->status) }}
                    </span>
                    <p class="text-[11px] font-bold mt-1.5 text-slate-600">
                        Status Dana: <span class="uppercase text-indigo-700">{{ str_replace('_', ' ', $order->payment_status) }}</span>
                    </p>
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
                <span>Total Transaksi</span>
                <span class="text-emerald-600 text-xl">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
            </div>

            <!-- BLOK KHUSUS METODE BAYAR DI MUKA (ESCROW / QRIS / TRANSFER) -->
            @if($order->selected_payment_method === 'prepaid_escrow')
                <div class="mt-5 p-4 rounded-2xl bg-indigo-50 border border-indigo-200 space-y-3">
                    <div class="flex justify-between items-center">
                        <h3 class="text-sm font-extrabold text-indigo-950">🔒 Sistem Pembayaran Escrow (Dana Ditahan Sistem)</h3>
                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-extrabold uppercase {{ $order->payment_status === 'released_to_seller' ? 'bg-emerald-600 text-white' : ($order->payment_status === 'held_in_escrow' ? 'bg-amber-400 text-slate-900' : 'bg-red-600 text-white') }}">
                            {{ str_replace('_', ' ', $order->payment_status) }}
                        </span>
                    </div>

                    <p class="text-xs text-indigo-800 leading-relaxed">
                        Pembeli wajib membayar terlebih dahulu sebelum COD. Uang ditahan sistem agar aman dari tindakan kejahatan/pembegalan, dan akan langsung cair ke penjual setelah barang diserahkan & tanda bukti diisi kedua belah pihak.
                    </p>

                    <!-- Info Rekening & QRIS Penjual -->
                    <div class="bg-white p-3.5 rounded-xl border border-indigo-100 grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                        <div class="text-xs space-y-1">
                            <p class="font-bold text-slate-500 uppercase">Tujuan Transfer / QRIS:</p>
                            <p class="font-extrabold text-slate-900 text-sm">{{ $order->store->bank_name ?? 'Rekber Mahasell' }}</p>
                            <p class="font-mono text-blue-700 font-bold">{{ $order->store->bank_account_number ?? 'QRIS Tersedia' }}</p>
                            <p class="text-slate-600">a.n. {{ $order->store->bank_account_name ?? $order->store->name }}</p>
                        </div>
                        @if($order->store->qris_image)
                            <div class="text-center">
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-1">Scan QRIS Penjual</p>
                                <img src="{{ asset('storage/' . $order->store->qris_image) }}" alt="QRIS" class="h-32 mx-auto rounded-lg border p-1">
                            </div>
                        @endif
                    </div>

                    <!-- Form Upload Bukti Transfer oleh Pembeli -->
                    @if($isBuyer && $order->payment_status === 'unpaid' && !in_array($order->status, ['rejected', 'cancelled']))
                        <form action="{{ route('orders.uploadPayment', $order) }}" method="POST" enctype="multipart/form-data" class="pt-2 flex flex-col sm:flex-row gap-2">
                            @csrf
                            <input type="file" name="payment_proof" accept="image/*" required class="flex-1 text-xs bg-white rounded-xl border border-indigo-200 p-1.5">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-4 py-2 rounded-xl text-xs shadow">
                                📤 Upload Bukti Bayar
                            </button>
                        </form>
                    @endif

                    @if($order->payment_proof)
                        <div class="pt-1">
                            <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="text-xs font-bold text-indigo-700 underline">
                                🖼️ Lihat Bukti Pembayaran Pembeli &nearr;
                            </a>
                        </div>
                    @endif
                </div>
            @else
                <div class="mt-5 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900">
                    💵 <strong>Pembayaran Tunai Saat COD:</strong> Uang diserahkan langsung kepada penjual saat bertemu tanpa ditahan sistem.
                </div>
            @endif

            <!-- AKSI TAHAP 1: PENJUAL TERIMA / TOLAK -->
            @if($order->status === 'pending')
                <div class="mt-5 bg-amber-50 p-4 rounded-2xl border border-amber-200">
                    @if($isSeller)
                        <p class="text-sm font-bold text-amber-900 mb-3">Pesanan baru masuk! Konfirmasi ketersediaan barang untuk melanjutkan COD:</p>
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
                        <p class="text-xs font-semibold text-amber-800">⏳ Menunggu penjual menerima pesanan Anda...</p>
                    @endif
                </div>
            @endif

            <!-- AKSI TAHAP 2: KESEPAKATAN TITIK TEMU COD & GOOGLE MAPS -->
            @if(in_array($order->status, ['accepted', 'cod_proposed', 'cod_agreed', 'completed_pending_confirmation', 'completed']))
                <div class="mt-6">
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-sm font-extrabold text-slate-900">📍 Titik & Jadwal Pertemuan COD</h3>
                        <a href="https://www.google.com/maps?q={{ $order->store->latitude }},{{ $order->store->longitude }}" target="_blank"
                           class="text-xs text-blue-600 hover:underline font-bold">
                            🗺️ Buka Area Toko di Google Maps &nearr;
                        </a>
                    </div>
                    
                    @foreach($order->codLocations as $loc)
                    <div class="p-4 rounded-2xl border mb-3 {{ $loc->status === 'agreed' ? 'bg-emerald-50 border-emerald-300' : 'bg-slate-50 border-slate-200' }}">
                        <div class="flex flex-wrap justify-between items-start gap-2">
                            <div>
                                <p class="font-extrabold text-sm text-slate-900">{{ $loc->location_name }}</p>
                                <p class="text-xs text-slate-600 mt-0.5">🕒 {{ \Carbon\Carbon::parse($loc->meeting_time)->format('d M Y, H:i') }} WIB</p>
                                @if($loc->notes)
                                    <p class="text-xs text-slate-500 mt-0.5">Patokan: {{ $loc->notes }}</p>
                                @endif
                                <div class="mt-2 flex items-center gap-3">
                                    <span class="text-[11px] text-slate-400">Diusulkan: {{ $loc->proposer->name }}</span>
                                    @if($loc->latitude && $loc->longitude)
                                        <a href="https://www.google.com/maps?q={{ $loc->latitude }},{{ $loc->longitude }}" target="_blank"
                                           class="inline-flex items-center gap-1 bg-white border border-blue-200 text-blue-700 px-2.5 py-1 rounded-lg text-[11px] font-bold hover:bg-blue-50">
                                            🗺️ Rute Google Maps &nearr;
                                        </a>
                                    @endif
                                </div>
                            </div>
                            <div>
                                @if($loc->status === 'agreed')
                                    <span class="bg-emerald-600 text-white text-xs font-extrabold px-3 py-1 rounded-lg">DISEPAKATI</span>
                                @elseif($loc->proposed_by !== auth()->id() && $order->status === 'cod_proposed')
                                    <form action="{{ route('cod.agree', $loc) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-sm">
                                            Setujui Titik Ini
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-amber-600 font-bold">Menunggu persetujuan</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach

                    @if(in_array($order->status, ['accepted', 'cod_proposed']))
                    <form action="{{ route('orders.proposeCod', $order) }}" method="POST" class="mt-3 bg-slate-50 p-4 rounded-2xl border border-slate-200 space-y-3">
                        @csrf
                        <p class="text-xs font-extrabold text-slate-700 uppercase">Usulkan Titik Temu COD (Klik di Peta)</p>
                        <div id="cod-map" class="w-full h-44 rounded-xl border border-slate-300"></div>
                        <input type="hidden" name="latitude" id="cod-lat" value="{{ $order->store->latitude }}">
                        <input type="hidden" name="longitude" id="cod-lng" value="{{ $order->store->longitude }}">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <input type="text" name="location_name" required placeholder="Nama tempat publik (misal: Gerbang Kampus)" class="rounded-xl border-slate-300 text-sm">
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

            <!-- AKSI TAHAP 3: TANDA BUKTI SERAH TERIMA & KONFIRMASI SELESAI (2 BELAH PIHAK) -->
            @if(in_array($order->status, ['cod_agreed', 'completed_pending_confirmation', 'completed']))
                <div class="mt-6 bg-emerald-50 border border-emerald-200 p-4 rounded-2xl space-y-3">
                    <h4 class="font-extrabold text-sm text-emerald-950">🤝 Bukti Serah Terima & Penyelesaian Transaksi</h4>
                    <p class="text-xs text-emerald-800">
                        Status Konfirmasi: Pembeli ({{ $order->buyer_confirmed ? '✅ Sudah' : '⏳ Belum' }}) | Penjual ({{ $order->seller_confirmed ? '✅ Sudah' : '⏳ Belum' }})
                    </p>

                    <!-- Tampilkan foto bukti serah terima jika sudah diupload -->
                    <div class="flex flex-wrap gap-4 text-xs">
                        @if($order->handover_proof_buyer)
                            <a href="{{ asset('storage/' . $order->handover_proof_buyer) }}" target="_blank" class="font-bold text-emerald-700 underline">📸 Bukti Terima Pembeli &nearr;</a>
                        @endif
                        @if($order->handover_proof_seller)
                            <a href="{{ asset('storage/' . $order->handover_proof_seller) }}" target="_blank" class="font-bold text-emerald-700 underline">📸 Bukti Serah Penjual &nearr;</a>
                        @endif
                    </div>

                    @if(in_array($order->status, ['cod_agreed', 'completed_pending_confirmation']))
                        @if(($isBuyer && !$order->buyer_confirmed) || ($isSeller && !$order->seller_confirmed))
                            <form action="{{ route('orders.confirm', $order) }}" method="POST" enctype="multipart/form-data" class="pt-2 space-y-2.5">
                                @csrf
                                @if($order->selected_payment_method === 'prepaid_escrow')
                                    <div>
                                        <label class="block text-xs font-bold text-emerald-900 mb-1">
                                            Upload Foto Tanda Bukti Serah Terima Barang (Wajib untuk pencairan Escrow) *
                                        </label>
                                        <input type="file" name="handover_proof" accept="image/*" required class="w-full text-xs bg-white rounded-xl border border-emerald-300 p-1.5">
                                    </div>
                                @endif
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold px-4 py-2.5 rounded-xl text-xs shadow">
                                    ✅ Konfirmasi Barang Sudah Diserahkan & Diterima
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
                            <select name="rating" class="rounded-xl border-slate-300 text-sm">
                                <option value="5">⭐⭐⭐⭐⭐ (5 - Sangat Baik)</option>
                                <option value="4">⭐⭐⭐⭐ (4 - Baik)</option>
                                <option value="3">⭐⭐⭐ (3 - Cukup)</option>
                                <option value="2">⭐⭐ (2 - Kurang)</option>
                                <option value="1">⭐ (1 - Buruk)</option>
                            </select>
                            <input type="text" name="comment" placeholder="Tulis pengalaman transaksi COD Anda..." class="w-full rounded-xl border-slate-300 text-sm">
                            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-4 py-2 rounded-xl text-xs">Kirim Ulasan</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <!-- LAPOR SENGKETA / PENIPUAN -->
        @if(!in_array($order->status, ['rejected', 'cancelled']))
        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200" x-data="{ openReport: false }">
            <div class="flex justify-between items-center">
                <span class="text-xs text-slate-500">Terjadi kendala (no-show / barang tidak sesuai)?</span>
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
                        🚨 Laporkan Masalah / Penipuan
                    </button>
                </div>
            </div>

            <form x-show="openReport" action="{{ route('orders.report', $order) }}" method="POST" class="mt-4 pt-4 border-t space-y-3">
                @csrf
                <select name="reason" required class="w-full rounded-xl border-slate-300 text-sm">
                    <option value="No-Show (Tidak datang saat COD)">No-Show (Tidak datang saat COD)</option>
                    <option value="Barang tidak sesuai deskripsi">Barang tidak sesuai deskripsi</option>
                    <option value="Indikasi penipuan / bukti transfer palsu">Indikasi penipuan / bukti transfer palsu</option>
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
            <p class="text-[11px] text-slate-500">Semua percakapan terekam otomatis sebagai bukti transaksi.</p>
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
        const codMapEl = document.getElementById('cod-map');
        if (codMapEl) {
            let lat = parseFloat(document.getElementById('cod-lat').value) || -6.5540;
            let lng = parseFloat(document.getElementById('cod-lng').value) || 106.7235;

            const map = L.map('cod-map').setView([lat, lng], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            let marker = L.marker([lat, lng], { draggable: true }).addTo(map);

            map.on('click', function (e) {
                marker.setLatLng(e.latlng);
                document.getElementById('cod-lat').value = e.latlng.lat.toFixed(6);
                document.getElementById('cod-lng').value = e.latlng.lng.toFixed(6);
            });
        }
    });
</script>
@endpush