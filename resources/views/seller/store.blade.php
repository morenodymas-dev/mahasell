@extends('layouts.mahasell')

@section('title', 'Toko Saya - Mahasell')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        #store-map {
            height: 240px;
            width: 100%;
            z-index: 10;
        }
        .leaflet-container img {
            max-width: none !important;
        }
    </style>
@endpush

@section('content')
<div class="space-y-6">

    @if($store && ($store->status ?? 'active') === 'suspended')
        <div class="bg-rose-50 border-2 border-rose-300 text-rose-800 px-5 py-4 rounded-3xl shadow-sm flex items-start gap-3">
            <span class="text-2xl">⛔</span>
            <div>
                <h3 class="text-sm sm:text-base font-black text-rose-900">Lapak Anda Tersuspend Untuk Sementara Waktu</h3>
                <p class="text-xs text-rose-700 mt-0.5">
                    Super Admin menangguhkan sementara aktivitas lapak <strong>{{ $store->name }}</strong>. Produk Anda disembunyikan dari katalog publik dan penambahan produk baru dinonaktifkan sementara.
                </p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KOLOM KIRI: PROFIL TOKO & PETA INTERAKTIF -->
        <div class="lg:col-span-1 bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200 h-fit">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">
                    {{ $store ? 'Pengaturan Toko' : 'Buka Toko Baru' }}
                </h2>
                @if($store)
                    <a href="{{ route('seller.orders') }}" class="text-xs bg-orange-100 text-orange-700 font-bold px-3 py-1.5 rounded-xl hover:bg-orange-200 transition">
                        Pesanan Masuk &rarr;
                    </a>
                @endif
            </div>

            <form action="{{ $store ? route('seller.store.update') : route('seller.store.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @if($store) @method('PUT') @endif

                <!-- Foto Profil / Logo Toko -->
                <div class="flex items-center gap-3.5 p-3 bg-slate-50 rounded-2xl border border-slate-200">
                    <div class="w-16 h-16 rounded-2xl bg-white border border-slate-200 overflow-hidden shrink-0 flex items-center justify-center shadow-sm">
                        @if($store && $store->logo)
                            <img id="logo-preview" src="{{ asset('storage/' . $store->logo) }}" alt="Logo Toko" class="w-full h-full object-cover">
                        @else
                            <img id="logo-preview" src="" alt="Preview" class="w-full h-full object-cover hidden">
                            <span id="logo-placeholder" class="text-xl font-black text-slate-400">
                                {{ $store ? strtoupper(substr($store->name, 0, 1)) : '🏪' }}
                            </span>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <label class="block text-xs font-bold text-slate-800 mb-1">Foto Profil Toko</label>
                        <input type="file" name="logo" id="logo-input" accept="image/*"
                               class="block w-full text-[11px] text-slate-500 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100 cursor-pointer">
                        <p class="text-[10px] text-slate-400 mt-1">JPG, PNG, WEBP maks. 2MB.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Toko / Lapak *</label>
                    <input type="text" name="name" value="{{ old('name', $store->name ?? '') }}" required
                        placeholder="Contoh: Lapak Buku Budi / Danusan BEM"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Wilayah Umum (Area Kampus/Kota) *</label>
                    <input type="text" name="area_name" value="{{ old('area_name', $store->area_name ?? '') }}" required
                        placeholder="Contoh: Dramaga, Kab. Bogor"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <!-- Leaflet Interactive Map + Tombol GPS -->
                <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-200 space-y-2.5">
                    <div class="flex justify-between items-center gap-2">
                        <label class="block text-xs font-extrabold text-slate-800">🗺️ Titik Lokasi Toko *</label>
                        <button type="button" id="btn-gps" class="bg-orange-500 hover:bg-orange-600 text-white text-[11px] px-2.5 py-1 rounded-lg font-bold shadow-sm transition shrink-0">
                            📍 Ambil GPS Saya
                        </button>
                    </div>

                    @php
                        $initLat = old('latitude', $store->latitude ?? '-6.554000');
                        $initLng = old('longitude', $store->longitude ?? '106.723500');
                    @endphp

                    <div class="rounded-xl overflow-hidden border border-slate-300 bg-white">
                        <div id="store-map"></div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-[10px] font-bold text-slate-500">Latitude</label>
                            <input type="text" name="latitude" id="lat" value="{{ $initLat }}" required
                                class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs text-slate-700 bg-white">
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-slate-500">Longitude</label>
                            <input type="text" name="longitude" id="lng" value="{{ $initLng }}" required
                                class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs text-slate-700 bg-white">
                        </div>
                    </div>
                    <p class="text-[10px] text-slate-500">
                        <strong>Klik peta</strong> atau <strong>geser pin biru</strong> untuk menentukan lokasi COD toko kamu.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Toko</label>
                    <textarea name="description" rows="3" placeholder="Ceritakan produk apa yang Anda jual..."
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-orange-500 focus:outline-none">{{ old('description', $store->description ?? '') }}</textarea>
                </div>

                <!-- Flag Lapak Danusan -->
                <div class="bg-amber-50 p-3 rounded-xl border border-amber-200">
                    <label class="flex items-center gap-2 text-xs font-bold text-amber-900 cursor-pointer">
                        <input type="checkbox" name="is_danusan" id="danusan-toggle" value="1"
                               {{ old('is_danusan', $store->is_danusan ?? false) ? 'checked' : '' }}
                               class="rounded text-orange-600">
                        Ini adalah Lapak Danusan / Organisasi Kampus
                    </label>
                    <div id="danusan-purpose-box" class="mt-2 {{ old('is_danusan', $store->is_danusan ?? false) ? '' : 'hidden' }}">
                        <input type="text" name="danusan_purpose" value="{{ old('danusan_purpose', $store->danusan_purpose ?? '') }}"
                            placeholder="Tujuan dana: misal Makrab Himpunan"
                            class="w-full rounded-lg border border-amber-300 px-2.5 py-1.5 text-xs bg-white">
                    </div>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white font-bold py-2.5 rounded-xl text-sm shadow transition">
                    {{ $store ? 'Simpan Perubahan Toko' : 'Buka Toko Sekarang' }}
                </button>
            </form>
        </div>

        <!-- KOLOM KANAN: RATING, STATISTIK PENJUALAN & DAFTAR PRODUK TOKO -->
        <div class="lg:col-span-2 space-y-6">
            @if(!$store)
                <div class="bg-white p-12 rounded-2xl border border-dashed border-slate-300 text-center">
                    <h3 class="text-base font-extrabold text-slate-800">Anda Belum Memiliki Toko</h3>
                    <p class="text-sm text-slate-500 mt-1">Lengkapi profil toko dan titik lokasi pada peta di sebelah kiri untuk mulai berjualan.</p>
                </div>
            @else
               <!-- PENILAIAN & RATING LAPAK -->
                @php
                    $storeReviews = collect();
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
                        $storeReviews = $revQuery->orderByDesc('created_at')->get();
                    }
                    $storeAvgRating = $storeReviews->count() > 0 ? round($storeReviews->avg('rating'), 1) : 0;
                @endphp
                <div class="bg-amber-50 border border-amber-200 rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-bold text-amber-800">⭐ Penilaian & Rating Lapak</p>
                        <p class="text-xl sm:text-2xl font-black text-slate-900 mt-0.5">
                            {{ $storeReviews->count() > 0 ? $storeAvgRating . ' / 5.0' : 'Belum ada rating' }}
                        </p>
                        <p class="text-[11px] text-slate-600">Dari {{ $storeReviews->count() }} ulasan transaksi COD</p>
                    </div>
                    <a href="{{ route('stores.show', $store->slug) }}" class="px-3.5 py-2 rounded-xl bg-white hover:bg-amber-100 border border-amber-300 text-xs font-extrabold text-amber-900 transition shrink-0">
                        Lihat Semua Ulasan →
                    </a>
                </div>

                <!-- STATISTIK & GRAFIK PENJUALAN TOKO -->
                @php
                    $storeOrders = \App\Models\Order::where('store_id', $store->id)->get();
                    $completedOrders = $storeOrders->where('status', 'completed');
                    $totalRevenue = $completedOrders->sum('total_price');
                    $pendingCount = $storeOrders->whereIn('status', ['pending', 'confirmed', 'ready_for_cod'])->count();

                    // Data Grafik 7 Hari Terakhir
                    $chartLabels = [];
                    $chartValues = [];
                    for ($i = 6; $i >= 0; $i--) {
                        $date = now()->subDays($i);
                        $chartLabels[] = $date->format('d M');
                        $chartValues[] = \App\Models\Order::where('store_id', $store->id)
                            ->where('status', 'completed')
                            ->whereDate('created_at', $date->toDateString())
                            ->sum('total_price');
                    }
                @endphp

                <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200 space-y-5">
                    <div class="flex items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">📊 Performa & Omzet Lapak</h2>
                            <p class="text-xs text-slate-500">Ringkasan transaksi COD sukses 7 hari terakhir.</p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold shrink-0">
                            {{ $completedOrders->count() }} Transaksi Selesai
                        </span>
                    </div>

                    <!-- 3 Kartu Angka -->
                    <div class="grid grid-cols-3 gap-3">
                        <div class="p-3.5 rounded-2xl bg-gradient-to-br from-orange-50 to-amber-50 border border-orange-100">
                            <p class="text-[10px] sm:text-xs font-bold text-orange-700">Total Omzet</p>
                            <p class="text-sm sm:text-lg font-black text-slate-900 mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[10px] sm:text-xs font-bold text-slate-500">Perlu Diproses</p>
                            <p class="text-sm sm:text-lg font-black text-amber-600 mt-1">{{ $pendingCount }} Pesanan</p>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                            <p class="text-[10px] sm:text-xs font-bold text-slate-500">Produk Aktif</p>
                            <p class="text-sm sm:text-lg font-black text-slate-900 mt-1">{{ $products->where('status', 'active')->count() }} Item</p>
                        </div>
                    </div>

                    <!-- Canvas Grafik Chart.js -->
                    <div class="h-48 w-full">
                        <canvas id="sellerSalesChart"></canvas>
                    </div>
                </div>

                <!-- ETALASE PRODUK TOKO -->
                <div class="bg-white p-5 sm:p-6 rounded-2xl shadow-sm border border-slate-200">
                    <div class="flex flex-wrap justify-between items-center gap-3 mb-4">
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-slate-900">Etalase Produk ({{ $products->count() }})</h2>
                            <p class="text-xs text-slate-500">Semua transaksi menggunakan sistem COD (Bayar Tunai di Tempat).</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('stores.show', $store->slug) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-3.5 py-2.5 rounded-xl transition">
                                Lihat Toko Publik
                            </a>
                            <a href="{{ route('seller.products.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition">
                                + Tambah Produk
                            </a>
                        </div>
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
                                                class="w-12 h-12 rounded-xl object-cover border shrink-0">
                                            <div>
                                                <p class="font-bold text-slate-900">{{ $product->name }}</p>
                                                <span class="text-xs text-slate-500">{{ $product->category->name }} • {{ ucfirst($product->condition) }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3 font-bold text-orange-600 whitespace-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                        <td class="py-3">{{ $product->stock }}</td>
                                        <td class="py-3">
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $product->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">
                                                {{ $product->status }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-right space-x-2 whitespace-nowrap">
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

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik Omzet COD 7 Hari Terakhir
    const salesCtx = document.getElementById('sellerSalesChart');
    if (salesCtx) {
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: @json($chartLabels ?? []),
                datasets: [{
                    label: 'Omzet COD (Rp)',
                    data: @json($chartValues ?? []),
                    borderColor: '#f97316',
                    backgroundColor: 'rgba(249, 115, 22, 0.12)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, ticks: { font: { size: 10 } } },
                    x: { ticks: { font: { size: 10 } }, grid: { display: false } }
                }
            }
        });
    }

    // Live preview PP Toko
    document.getElementById('logo-input')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const preview = document.getElementById('logo-preview');
        const placeholder = document.getElementById('logo-placeholder');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        if (placeholder) placeholder.classList.add('hidden');
    });

    // Toggle input tujuan danusan
    document.getElementById('danusan-toggle')?.addEventListener('change', function () {
        document.getElementById('danusan-purpose-box').classList.toggle('hidden', !this.checked);
    });

    document.addEventListener('DOMContentLoaded', function () {
        const latInput = document.getElementById('lat');
        const lngInput = document.getElementById('lng');
        const btnGps = document.getElementById('btn-gps');

        let initLat = parseFloat(latInput.value) || -6.554000;
        let initLng = parseFloat(lngInput.value) || 106.723500;

        const map = L.map('store-map').setView([initLat, initLng], 15);
        setTimeout(() => map.invalidateSize(), 300);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);

        function updateCoords(lat, lng, moveMap = false) {
            const fixedLat = parseFloat(lat).toFixed(6);
            const fixedLng = parseFloat(lng).toFixed(6);
            latInput.value = fixedLat;
            lngInput.value = fixedLng;
            marker.setLatLng([fixedLat, fixedLng]);
            if (moveMap) {
                map.setView([fixedLat, fixedLng], 16);
            }
        }

        marker.on('dragend', function (e) {
            const pos = e.target.getLatLng();
            updateCoords(pos.lat, pos.lng, false);
        });

        map.on('click', function (e) {
            updateCoords(e.latlng.lat, e.latlng.lng, false);
        });

        latInput.addEventListener('change', () => updateCoords(latInput.value, lngInput.value, true));
        lngInput.addEventListener('change', () => updateCoords(latInput.value, lngInput.value, true));

        btnGps.addEventListener('click', function () {
            if (!navigator.geolocation) {
                alert('Browser kamu tidak mendukung fitur GPS.');
                return;
            }
            const originalText = btnGps.innerText;
            btnGps.innerText = 'Mencari GPS...';
            btnGps.disabled = true;

            navigator.geolocation.getCurrentPosition(function (position) {
                updateCoords(position.coords.latitude, position.coords.longitude, true);
                btnGps.innerText = originalText;
                btnGps.disabled = false;
            }, function () {
                alert('Akses GPS ditolak. Pastikan website dibuka lewat HTTPS atau geser pin di peta secara manual.');
                btnGps.innerText = originalText;
                btnGps.disabled = false;
            }, { enableHighAccuracy: true });
        });
    });
</script>
@endpush