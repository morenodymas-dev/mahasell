@extends('layouts.mahasell')

@section('title', 'Toko Saya & Pengaturan Pembayaran - Mahasell')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- KOLOM KIRI: PROFIL TOKO, PETA, & METODE PEMBAYARAN -->
    <div class="lg:col-span-1 bg-white p-6 rounded-2xl shadow-sm border border-slate-200 h-fit">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-extrabold text-slate-900">
                {{ $store ? 'Pengaturan Toko' : 'Buka Toko Baru' }}
            </h2>
            @if($store)
                <a href="{{ route('seller.orders') }}" class="text-xs bg-amber-100 text-amber-800 font-bold px-3 py-1.5 rounded-lg hover:bg-amber-200">
                    Pesanan Masuk &rarr;
                </a>
            @endif
        </div>

        <form action="{{ $store ? route('seller.store.update') : route('seller.store.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if($store) @method('PUT') @endif

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Toko / Lapak *</label>
                <input type="text" name="name" value="{{ old('name', $store->name ?? '') }}" required
                    placeholder="Contoh: Toko Laptop Budi / Danusan BEM"
                    class="w-full rounded-xl border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Wilayah Umum (Kecamatan/Kota) *</label>
                <input type="text" name="area_name" value="{{ old('area_name', $store->area_name ?? '') }}" required
                    placeholder="Contoh: Dramaga, Kab. Bogor"
                    class="w-full rounded-xl border-slate-300 text-sm">
            </div>

            <!-- Peta Leaflet -->
            <div>
                <div class="flex justify-between items-center mb-1">
                    <label class="block text-xs font-bold text-slate-700">Titik Lokasi Toko (Klik Peta) *</label>
                    <button type="button" id="btn-gps" class="text-[11px] text-blue-600 hover:underline font-semibold">
                        📍 Pakai GPS Saya
                    </button>
                </div>
                <div id="map" class="w-full h-44 rounded-xl border border-slate-300 mb-2"></div>
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="latitude" id="lat" value="{{ old('latitude', $store->latitude ?? '-6.5540') }}" readonly required
                        class="w-full rounded-lg border-slate-200 bg-slate-100 text-xs text-slate-600">
                    <input type="text" name="longitude" id="lng" value="{{ old('longitude', $store->longitude ?? '106.7235') }}" readonly required
                        class="w-full rounded-lg border-slate-200 bg-slate-100 text-xs text-slate-600">
                </div>
            </div>

            <!-- PILIHAN 3 METODE PEMBAYARAN -->
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-2.5">
                <label class="block text-xs font-extrabold text-slate-800 uppercase">💳 Pilihan Metode Pembayaran Toko *</label>
                
                <label class="flex items-start gap-2 p-2.5 rounded-lg border bg-white cursor-pointer hover:border-blue-400">
                    <input type="radio" name="payment_method_type" value="prepaid_only" class="mt-1 text-blue-600"
                        {{ old('payment_method_type', $store->payment_method_type ?? 'flexible') === 'prepaid_only' ? 'checked' : '' }}>
                    <div class="text-xs">
                        <p class="font-bold text-slate-900">1. Wajib Bayar Terlebih Dahulu (Escrow)</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Uang pembeli ditahan sistem dulu sampai barang diserahkan & dikonfirmasi kedua pihak. <strong>Disarankan untuk barang mewah & baru</strong> (aman dari pembegalan/penipuan).</p>
                    </div>
                </label>

                <label class="flex items-start gap-2 p-2.5 rounded-lg border bg-white cursor-pointer hover:border-blue-400">
                    <input type="radio" name="payment_method_type" value="cod_only" class="mt-1 text-blue-600"
                        {{ old('payment_method_type', $store->payment_method_type ?? 'flexible') === 'cod_only' ? 'checked' : '' }}>
                    <div class="text-xs">
                        <p class="font-bold text-slate-900">2. Bayar Saat COD (Tunai Langsung)</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Penjual langsung menerima uang tunai saat bertemu tanpa ditahan sistem. <strong>Disarankan untuk makanan & barang bekas.</strong></p>
                    </div>
                </label>

                <label class="flex items-start gap-2 p-2.5 rounded-lg border bg-white cursor-pointer hover:border-blue-400">
                    <input type="radio" name="payment_method_type" value="flexible" class="mt-1 text-blue-600"
                        {{ old('payment_method_type', $store->payment_method_type ?? 'flexible') === 'flexible' ? 'checked' : '' }}>
                    <div class="text-xs">
                        <p class="font-bold text-slate-900">3. Fleksibel (COD Tunai atau Online)</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Pembeli bebas memilih bayar langsung saat COD atau bayar online via sistem.</p>
                    </div>
                </label>
            </div>

            <!-- PENGATURAN REKENING & QRIS PENJUAL -->
            <div class="bg-blue-50/70 p-3.5 rounded-xl border border-blue-200 space-y-2.5">
                <p class="text-xs font-extrabold text-blue-900 uppercase">🏦 Rekening & QRIS Penerimaan Dana</p>
                <p class="text-[11px] text-blue-700">Diisi untuk menerima pencairan dana atau pembayaran online (QRIS sangat disarankan).</p>
                
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="bank_name" value="{{ old('bank_name', $store->bank_name ?? '') }}"
                        placeholder="Bank / E-Wallet (BCA/Dana)" class="rounded-lg border-blue-200 text-xs">
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $store->bank_account_number ?? '') }}"
                        placeholder="No. Rekening / HP" class="rounded-lg border-blue-200 text-xs">
                </div>
                <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $store->bank_account_name ?? '') }}"
                    placeholder="Atas Nama Rekening" class="w-full rounded-lg border-blue-200 text-xs">

                <div>
                    <label class="block text-[11px] font-bold text-blue-900 mb-1">Upload Gambar QRIS (Disarankan)</label>
                    <input type="file" name="qris_image" accept="image/*" class="w-full text-xs text-slate-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white">
                    @if($store && $store->qris_image)
                        <img src="{{ asset('storage/' . $store->qris_image) }}" alt="QRIS Toko" class="mt-2 h-28 rounded-lg border bg-white p-1">
                    @endif
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Toko</label>
                <textarea name="description" rows="2" placeholder="Ceritakan produk apa yang Anda jual..."
                    class="w-full rounded-xl border-slate-300 text-sm">{{ old('description', $store->description ?? '') }}</textarea>
            </div>

            <!-- Flag Lapak Danusan -->
            <div class="bg-amber-50 p-3 rounded-xl border border-amber-200" x-data="{ danusan: {{ old('is_danusan', $store->is_danusan ?? false) ? 'true' : 'false' }} }">
                <label class="flex items-center gap-2 text-xs font-bold text-amber-900 cursor-pointer">
                    <input type="checkbox" name="is_danusan" value="1" x-model="danusan" class="rounded text-amber-600">
                    Ini adalah Lapak Danusan / Organisasi Kampus
                </label>
                <div x-show="danusan" class="mt-2">
                    <input type="text" name="danusan_purpose" value="{{ old('danusan_purpose', $store->danusan_purpose ?? '') }}"
                        placeholder="Tujuan dana: misal Makrab Himpunan"
                        class="w-full rounded-lg border-amber-300 text-xs">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-sm shadow transition">
                {{ $store ? 'Simpan Pengaturan Toko' : 'Buka Toko Sekarang' }}
            </button>
        </form>
    </div>

    <!-- KOLOM KANAN: DAFTAR PRODUK TOKO -->
    <div class="lg:col-span-2">
        @if(!$store)
            <div class="bg-white p-12 rounded-2xl border border-dashed border-slate-300 text-center">
                <h3 class="text-base font-extrabold text-slate-800">Anda Belum Memiliki Toko</h3>
                <p class="text-sm text-slate-500 mt-1">Lengkapi profil toko, metode pembayaran, dan titik lokasi di sebelah kiri untuk mulai berjualan.</p>
            </div>
        @else
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Daftar Produk ({{ $products->count() }})</h2>
                        <p class="text-xs text-slate-500">Metode bayar aktif toko: <strong class="text-blue-600 uppercase">{{ str_replace('_', ' ', $store->payment_method_type) }}</strong></p>
                    </div>
                    <a href="{{ route('seller.products.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm">
                        + Tambah Produk
                    </a>
                </div>

                @if($products->isEmpty())
                    <p class="text-sm text-slate-500 py-10 text-center">Belum ada produk. Klik "+ Tambah Produk" untuk mulai berjualan.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="border-b text-slate-500 text-xs uppercase">
                                    <th class="py-2.5">Produk</th>
                                    <th class="py-2.5">Harga</th>
                                    <th class="py-2.5">Stok</th>
                                    <th class="py-2.5">Status</th>
                                    <th class="py-2.5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                @foreach($products as $product)
                                <tr>
                                    <td class="py-3 flex items-center gap-3">
                                        <img src="{{ $product->image ? asset('storage/' . $product->image) : 'https://placehold.co/60x60?text=Produk' }}" 
                                            class="w-12 h-12 rounded-xl object-cover border">
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $product->name }}</p>
                                            <span class="text-xs text-slate-500">{{ $product->category->name }} • {{ ucfirst($product->condition) }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 font-bold text-emerald-600">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="py-3">{{ $product->stock }}</td>
                                    <td class="py-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $product->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">
                                            {{ $product->status }}
                                        </span>
                                    </td>
                                    <td class="py-3 text-right space-x-2">
                                        <a href="{{ route('seller.products.edit', $product) }}" class="text-blue-600 hover:underline text-xs font-bold">Edit</a>
                                        <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline text-xs font-bold">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let initialLat = parseFloat(document.getElementById('lat').value) || -6.5540;
        let initialLng = parseFloat(document.getElementById('lng').value) || 106.7235;

        const map = L.map('map').setView([initialLat, initialLng], 14);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        let marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);

        function updateCoords(lat, lng) {
            document.getElementById('lat').value = lat.toFixed(6);
            document.getElementById('lng').value = lng.toFixed(6);
        }

        map.on('click', function (e) {
            marker.setLatLng(e.latlng);
            updateCoords(e.latlng.lat, e.latlng.lng);
        });

        marker.on('dragend', function () {
            const pos = marker.getLatLng();
            updateCoords(pos.lat, pos.lng);
        });

        document.getElementById('btn-gps').addEventListener('click', function () {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    map.setView([lat, lng], 16);
                    marker.setLatLng([lat, lng]);
                    updateCoords(lat, lng);
                }, function () {
                    alert('Izin GPS ditolak. Silakan klik manual titik lokasi Anda di peta.');
                });
            }
        });
    });
</script>
@endpush