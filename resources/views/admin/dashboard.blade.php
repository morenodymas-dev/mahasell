@extends('layouts.mahasell')

@section('title', 'Panel Super Admin - Mahasell')

@section('content')
<div class="space-y-6">

    <!-- HEADER PANEL ADMIN -->
    <div class="bg-white p-5 sm:p-7 rounded-3xl shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-purple-100 text-purple-700 text-[11px] font-extrabold mb-2">
                🛡️ KENDALI UTAMA SUPER ADMIN
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900">Dashboard Moderasi & Manajemen Platform</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola akun admin, mahasiswa, lapak penjual, serta katalog produk secara terpisah.</p>
        </div>
        <div class="text-xs text-slate-500 bg-slate-50 px-4 py-2.5 rounded-2xl border border-slate-200">
            💡 Klik header kolom berpanah <strong>↕</strong> untuk mengurutkan, atau centang baris untuk <strong>Print PDF / Export Excel / Hapus</strong>.
        </div>
    </div>

    <!-- 5 KARTU RINGKASAN STATISTIK -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-500">Super Admin</p>
            <p class="text-2xl font-black text-purple-700 mt-1">{{ $stats['admins'] }}</p>
            <span class="text-[11px] text-slate-400">Pengelola sistem</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-500">Mahasiswa</p>
            <p class="text-2xl font-black text-slate-900 mt-1">{{ $stats['users'] }}</p>
            <span class="text-[11px] text-slate-400">Pengguna terdaftar</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-500">Lapak / Toko</p>
            <p class="text-2xl font-black text-orange-600 mt-1">{{ $stats['stores'] }}</p>
            <span class="text-[11px] text-slate-400">Penjual aktif</span>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-500">Total Produk</p>
            <p class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['products'] }}</p>
            <span class="text-[11px] text-slate-400">Item katalog</span>
        </div>
        <div class="col-span-2 sm:col-span-1 bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-bold text-slate-500">Transaksi COD</p>
            <p class="text-2xl font-black text-blue-600 mt-1">{{ $stats['orders'] }}</p>
            <span class="text-[11px] text-slate-400">Total pesanan</span>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- GRAFIK ANALITIK PLATFORM INTERAKTIF (1 KOLOM + FILTER TAB)  -->
    <!-- ========================================================== -->
    @php
        use Illuminate\Support\Facades\DB;
        use Illuminate\Support\Facades\Schema;

        // 1. DATA HARIAN (7 Hari Terakhir)
        $dailyLabels = [];
        $dailySales = [];
        $dailyUsers = [];
        $dailyStoresProducts = [];
        $dailyReports = [];

        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $dateStr = $d->toDateString();
            $dailyLabels[] = $d->format('d M');

            $dailySales[] = Schema::hasTable('orders')
                ? (int) DB::table('orders')->where('status', 'completed')->whereDate('created_at', $dateStr)->sum('total_price')
                : 0;

            $dailyUsers[] = Schema::hasTable('users')
                ? DB::table('users')->where('role', '!=', 'super_admin')->whereDate('created_at', $dateStr)->count()
                : 0;

            $newStores = Schema::hasTable('stores') ? DB::table('stores')->whereDate('created_at', $dateStr)->count() : 0;
            $newProds = Schema::hasTable('products') ? DB::table('products')->whereDate('created_at', $dateStr)->count() : 0;
            $dailyStoresProducts[] = $newStores + $newProds;

            $dailyReports[] = Schema::hasTable('reports')
                ? DB::table('reports')->whereDate('created_at', $dateStr)->count()
                : 0;
        }

        // 2. DATA MINGGUAN (4 Minggu Terakhir)
        $weeklyLabels = [];
        $weeklySales = [];
        $weeklyUsers = [];
        $weeklyStoresProducts = [];
        $weeklyReports = [];

        for ($w = 3; $w >= 0; $w--) {
            $startW = now()->subWeeks($w)->startOfWeek();
            $endW = now()->subWeeks($w)->endOfWeek();
            $weeklyLabels[] = $startW->format('d M') . ' - ' . $endW->format('d M');

            $weeklySales[] = Schema::hasTable('orders')
                ? (int) DB::table('orders')->where('status', 'completed')->whereBetween('created_at', [$startW, $endW])->sum('total_price')
                : 0;

            $weeklyUsers[] = Schema::hasTable('users')
                ? DB::table('users')->where('role', '!=', 'super_admin')->whereBetween('created_at', [$startW, $endW])->count()
                : 0;

            $wStores = Schema::hasTable('stores') ? DB::table('stores')->whereBetween('created_at', [$startW, $endW])->count() : 0;
            $wProds = Schema::hasTable('products') ? DB::table('products')->whereBetween('created_at', [$startW, $endW])->count() : 0;
            $weeklyStoresProducts[] = $wStores + $wProds;

            $weeklyReports[] = Schema::hasTable('reports')
                ? DB::table('reports')->whereBetween('created_at', [$startW, $endW])->count()
                : 0;
        }

        // 3. DATA BULANAN (6 Bulan Terakhir)
        $monthlyLabels = [];
        $monthlySales = [];
        $monthlyUsers = [];
        $monthlyStoresProducts = [];
        $monthlyReports = [];

        for ($m = 5; $m >= 0; $m--) {
            $monthObj = now()->subMonths($m);
            $monthlyLabels[] = $monthObj->translatedFormat('M Y');

            $monthlySales[] = Schema::hasTable('orders')
                ? (int) DB::table('orders')->where('status', 'completed')->whereYear('created_at', $monthObj->year)->whereMonth('created_at', $monthObj->month)->sum('total_price')
                : 0;

            $monthlyUsers[] = Schema::hasTable('users')
                ? DB::table('users')->where('role', '!=', 'super_admin')->whereYear('created_at', $monthObj->year)->whereMonth('created_at', $monthObj->month)->count()
                : 0;

            $mStores = Schema::hasTable('stores') ? DB::table('stores')->whereYear('created_at', $monthObj->year)->whereMonth('created_at', $monthObj->month)->count() : 0;
            $mProds = Schema::hasTable('products') ? DB::table('products')->whereYear('created_at', $monthObj->year)->whereMonth('created_at', $monthObj->month)->count() : 0;
            $monthlyStoresProducts[] = $mStores + $mProds;

            $monthlyReports[] = Schema::hasTable('reports')
                ? DB::table('reports')->whereYear('created_at', $monthObj->year)->whereMonth('created_at', $monthObj->month)->count()
                : 0;
        }
    @endphp

    <div class="bg-white p-5 sm:p-7 rounded-3xl border border-slate-200/80 shadow-sm space-y-5">
        <!-- Header + Tombol Pengubah Metrik & Periode -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 border-b border-slate-100 pb-4">
            <div>
                <h2 id="admin-chart-title" class="text-base sm:text-lg font-black text-slate-900">
                    📈 Grafik Omzet & Penjualan COD
                </h2>
                <p id="admin-chart-subtitle" class="text-xs text-slate-500 mt-0.5">
                    Menampilkan tren nominal transaksi COD sukses (dalam Rupiah).
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <!-- Grup 1: Tombol Pilih Kategori Data -->
                <div class="inline-flex flex-wrap bg-slate-100 p-1 rounded-2xl gap-1">
                    <button type="button" onclick="setAdminMetric('sales')" id="btn-metric-sales"
                            class="metric-btn px-3 py-1.5 rounded-xl text-xs font-extrabold bg-gradient-to-r from-orange-500 to-pink-600 text-white shadow-sm transition cursor-pointer">
                        💰 Penjualan
                    </button>
                    <button type="button" onclick="setAdminMetric('users')" id="btn-metric-users"
                            class="metric-btn px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer">
                        👥 Pengguna Baru
                    </button>
                    <button type="button" onclick="setAdminMetric('catalog')" id="btn-metric-catalog"
                            class="metric-btn px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer">
                        🏪 Lapak & Produk
                    </button>
                    <button type="button" onclick="setAdminMetric('reports')" id="btn-metric-reports"
                            class="metric-btn px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer">
                        🚨 Laporan Masalah
                    </button>
                </div>

                <!-- Grup 2: Tombol Pilih Rentang Waktu -->
                <div class="inline-flex bg-slate-100 p-1 rounded-2xl gap-1">
                    <button type="button" onclick="setAdminPeriod('daily')" id="btn-period-daily"
                            class="period-btn px-3 py-1.5 rounded-xl text-xs font-extrabold bg-slate-900 text-white shadow-sm transition cursor-pointer">
                        Harian
                    </button>
                    <button type="button" onclick="setAdminPeriod('weekly')" id="btn-period-weekly"
                            class="period-btn px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer">
                        Mingguan
                    </button>
                    <button type="button" onclick="setAdminPeriod('monthly')" id="btn-period-monthly"
                            class="period-btn px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer">
                        Bulanan
                    </button>
                </div>
            </div>
        </div>

        <!-- Ringkasan Total Periode Aktif -->
        <div class="flex items-center justify-between bg-slate-50 px-4 py-3 rounded-2xl border border-slate-200/70">
            <span id="admin-chart-summary-label" class="text-xs font-bold text-slate-600">Total Periode Ini:</span>
            <span id="admin-chart-summary-value" class="text-base sm:text-lg font-black text-orange-600">Rp 0</span>
        </div>

        <!-- Area Canvas Grafik 1 Kolom Penuh -->
        <div class="relative h-72 w-full">
            <canvas id="adminAnalyticsChart"></canvas>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- NOTIFIKASI & TABEL LAPORAN MASALAH / SENGKETA PENGGUNA     -->
    <!-- ========================================================== -->
    @if($stats['pending_reports'] > 0)
        <div class="bg-rose-50 border-2 border-rose-300 text-rose-900 px-5 py-4 rounded-3xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
                <span class="text-2xl animate-bounce">🚨</span>
                <div>
                    <h3 class="text-sm sm:text-base font-black text-rose-900">
                        Ada {{ $stats['pending_reports'] }} Laporan Masalah Baru Menunggu Tindakan!
                    </h3>
                    <p class="text-xs text-rose-700 mt-0.5">
                        Pengguna mengirimkan laporan kendala transaksi/akun. Segera tinjau dan berikan keputusan di tabel laporan di bawah ini.
                    </p>
                </div>
            </div>
            <a href="#section-laporan" class="self-start sm:self-center px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow transition whitespace-nowrap">
                Lihat Laporan ↓
            </a>
        </div>
    @endif

    <div id="section-laporan" class="bg-white p-5 sm:p-6 rounded-3xl border border-rose-200/80 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-base sm:text-lg font-extrabold text-slate-900">🚨 Laporan Masalah & Sengketa ({{ $reports->count() }})</h2>
                    @if($stats['pending_reports'] > 0)
                        <span class="px-2.5 py-0.5 rounded-full bg-rose-600 text-white text-[10px] font-black">
                            {{ $stats['pending_reports'] }} Baru
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500">Daftar laporan yang dikirim oleh mahasiswa terkait transaksi atau pengguna lain.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 text-[11px] uppercase bg-rose-50/50">
                        <th class="py-3 pl-3">Pelapor</th>
                        <th class="py-3">Terlapor / Transaksi</th>
                        <th class="py-3">Isi Laporan</th>
                        <th class="py-3">Status</th>
                        <th class="py-3 pr-3 text-right">Tindak Lanjut Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($reports as $rep)
                    <tr class="hover:bg-rose-50/30 transition {{ $rep->status === 'pending' ? 'bg-rose-50/20' : '' }}">
                        <td class="py-3 pl-3 align-top">
                            <p class="font-bold text-slate-900">{{ $rep->reporter?->name ?? 'User #' . $rep->reporter_id }}</p>
                            <p class="text-[11px] text-slate-400">{{ $rep->created_at->format('d M Y, H:i') }}</p>
                        </td>
                        <td class="py-3 align-top">
                            <p class="font-semibold text-slate-800">{{ $rep->reportedUser?->name ?? '-' }}</p>
                            @if($rep->order_id)
                                <span class="text-[11px] text-orange-600 font-bold">Order #{{ $rep->order_id }}</span>
                            @endif
                        </td>
                        <td class="py-3 max-w-xs align-top">
                            <p class="font-bold text-slate-800">{{ $rep->reason ?? 'Laporan Masalah' }}</p>
                            <p class="text-xs text-slate-600 mt-0.5">{{ $rep->description ?? $rep->details ?? '-' }}</p>
                            @if($rep->admin_note)
                                <p class="text-[11px] text-emerald-700 font-semibold mt-1">💬 Catatan Admin: {{ $rep->admin_note }}</p>
                            @endif
                        </td>
                        <td class="py-3 align-top">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $rep->status === 'pending' ? 'bg-rose-100 text-rose-700' : ($rep->status === 'resolved' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700') }}">
                                {{ $rep->status === 'pending' ? '⏳ Menunggu' : $rep->status }}
                            </span>
                        </td>
                        <td class="py-3 pr-3 text-right align-top">
                            <div class="flex flex-col items-end gap-2">
                                @if($rep->status === 'pending')
                                    <form action="{{ route('admin.reports.resolve', $rep->id) }}" method="POST" class="inline-flex flex-col sm:flex-row items-end sm:items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="admin_note" required placeholder="Catatan keputusan..."
                                               class="rounded-lg border border-slate-300 px-2.5 py-1 text-xs w-40 focus:border-orange-500 focus:outline-none">
                                        <select name="status" class="rounded-lg border border-slate-300 px-2 py-1 text-xs font-bold">
                                            <option value="resolved">✅ Selesaikan</option>
                                            <option value="dismissed">❌ Tolak</option>
                                        </select>
                                        <button type="submit" class="px-3 py-1 rounded-lg bg-slate-900 hover:bg-orange-600 text-white text-xs font-bold cursor-pointer transition">
                                            Simpan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-bold text-slate-400">Sudah ditangani</span>
                                @endif

                                <!-- Tombol Edit & Hapus Laporan -->
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button"
                                            onclick="document.getElementById('edit-rep-{{ $rep->id }}').classList.toggle('hidden')"
                                            class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-[11px] font-bold cursor-pointer transition">
                                        ✏️ Edit
                                    </button>
                                    <button type="button"
                                            onclick="deleteSingle('{{ route('admin.reports.destroy', $rep->id) }}', 'laporan #{{ $rep->id }}')"
                                            class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[11px] font-bold cursor-pointer transition">
                                        🗑️ Hapus
                                    </button>
                                </div>

                                <!-- Form Edit Inline Laporan -->
                                <form id="edit-rep-{{ $rep->id }}"
                                      action="{{ route('admin.reports.update', $rep->id) }}"
                                      method="POST"
                                      class="hidden w-64 text-left bg-slate-50 p-3 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 mb-1">Status Laporan</label>
                                        <select name="status" class="w-full rounded-xl border border-slate-300 px-2.5 py-1.5 text-xs bg-white font-semibold">
                                            <option value="pending" {{ $rep->status === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                                            <option value="resolved" {{ $rep->status === 'resolved' ? 'selected' : '' }}>✅ Resolved</option>
                                            <option value="dismissed" {{ $rep->status === 'dismissed' ? 'selected' : '' }}>❌ Dismissed</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-slate-600 mb-1">Catatan Admin</label>
                                        <textarea name="admin_note" rows="2" placeholder="Catatan keputusan admin..."
                                                  class="w-full rounded-xl border border-slate-300 px-2.5 py-1.5 text-xs bg-white">{{ $rep->admin_note ?? '' }}</textarea>
                                    </div>
                                    <div class="flex justify-end gap-1.5 pt-1">
                                        <button type="button"
                                                onclick="document.getElementById('edit-rep-{{ $rep->id }}').classList.add('hidden')"
                                                class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer">
                                            Batal
                                        </button>
                                        <button type="submit"
                                                class="px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold cursor-pointer">
                                            Simpan
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-xs text-slate-500">Belum ada laporan masalah dari pengguna.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- TABEL 1: DAFTAR SUPER ADMIN                                -->
    <!-- ========================================================== -->
    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-purple-200/80 shadow-sm space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">🛡️ Daftar Super Admin ({{ $admins->count() }})</h2>
                <p class="text-xs text-slate-500">Akun pengelola utama yang memiliki akses penuh ke panel admin.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <div id="admin-bulk-bar" class="hidden items-center gap-1.5 bg-purple-50 border border-purple-200 px-3 py-1.5 rounded-xl">
                    <span id="admin-selected-count" class="text-xs font-extrabold text-purple-900 mr-1">0 dipilih</span>
                    <button type="button" onclick="submitBulk('admin', 'pdf')" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white text-[11px] font-bold cursor-pointer">📄 PDF</button>
                    <button type="button" onclick="submitBulk('admin', 'excel')" class="px-2.5 py-1 rounded-lg bg-emerald-700 text-white text-[11px] font-bold cursor-pointer">📊 Excel</button>
                    <button type="button" onclick="submitBulk('admin', 'delete')" class="px-2.5 py-1 rounded-lg bg-red-600 text-white text-[11px] font-bold cursor-pointer">🗑️ Hapus</button>
                </div>
                <a href="{{ route('admin.users.create', ['role' => 'super_admin']) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-extrabold shadow-sm transition">
                    <span>+ Tambah Admin</span>
                </a>
            </div>
        </div>

        <form id="admin-bulk-form" method="POST" action="{{ route('admin.users.bulk') }}">
            @csrf
            <input type="hidden" name="action" id="admin-bulk-action">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm" id="admins-table">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 text-[11px] uppercase bg-purple-50/50">
                            <th class="py-3 pl-3 w-10">
                                <input type="checkbox" onchange="toggleSelectAll(this, 'admin')" class="rounded border-slate-300 text-purple-600 cursor-pointer">
                            </th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('admins-table', 1)">Admin ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('admins-table', 2)">Email & WA ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('admins-table', 3)">Terakhir Diperbarui ↕</th>
                            <th class="py-3 pr-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($admins as $adm)
                        <tr class="admin-row hover:bg-purple-50/30 transition">
                            <td class="py-3 pl-3">
                                <input type="checkbox" name="ids[]" value="{{ $adm->id }}" onchange="updateBulkBar('admin')" class="admin-cb rounded border-slate-300 text-purple-600 cursor-pointer">
                            </td>
                            <td class="py-3" data-sort="{{ strtolower($adm->name) }}">
                                <div class="flex items-center gap-2.5">
                                    @if($adm->avatar)
                                        <img src="{{ asset('storage/' . $adm->avatar) }}" class="w-8 h-8 rounded-xl object-cover border shrink-0">
                                    @else
                                        <div class="w-8 h-8 rounded-xl bg-purple-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($adm->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $adm->name }} @if($adm->id === auth()->id()) <span class="text-[10px] text-purple-600">(Anda)</span> @endif</p>
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-purple-100 text-purple-700">SUPER ADMIN</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3" data-sort="{{ strtolower($adm->email) }}">
                                <p class="text-slate-700 font-medium">{{ $adm->email }}</p>
                                <p class="text-[11px] text-slate-400">{{ $adm->phone ?? 'WA belum diisi' }}</p>
                            </td>
                            <td class="py-3 text-xs text-slate-500" data-sort="{{ $adm->updated_at->timestamp }}">
                                {{ $adm->updated_at->format('d M Y, H:i') }}
                            </td>
                            <td class="py-3 pr-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.users.edit', $adm->id) }}" class="px-2.5 py-1 rounded-lg bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold text-xs transition">
                                        Edit Lengkap
                                    </a>
                                    @if($adm->id !== auth()->id())
                                        <button type="button" onclick="deleteSingle('{{ route('admin.users.destroy', $adm->id) }}', 'admin {{ addslashes($adm->name) }}')"
                                                class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition cursor-pointer">🗑️</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>
    </div>

    <!-- ========================================================== -->
    <!-- TABEL 2: DAFTAR PENGGUNA (MAHASISWA)                       -->
    <!-- ========================================================== -->
    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">👥 Daftar Pengguna / Mahasiswa ({{ $users->count() }})</h2>
                <p class="text-xs text-slate-500">Daftar akun mahasiswa murni (terpisah dari Super Admin).</p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div id="user-bulk-bar" class="hidden items-center gap-1.5 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-xl">
                    <span id="user-selected-count" class="text-xs font-extrabold text-slate-800 mr-1">0 dipilih</span>
                    <button type="button" onclick="submitBulk('user', 'pdf')" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white text-[11px] font-bold cursor-pointer">📄 PDF</button>
                    <button type="button" onclick="submitBulk('user', 'excel')" class="px-2.5 py-1 rounded-lg bg-emerald-700 text-white text-[11px] font-bold cursor-pointer">📊 Excel</button>
                    <button type="button" onclick="submitBulk('user', 'delete')" class="px-2.5 py-1 rounded-lg bg-red-600 text-white text-[11px] font-bold cursor-pointer">🗑️ Hapus</button>
                </div>
                <a href="{{ route('admin.users.create', ['role' => 'user']) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white text-xs font-extrabold shadow-sm transition">
                    <span>+ Buat Akun Baru</span>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 bg-slate-50 p-3 rounded-2xl border border-slate-200/80">
            <div class="sm:col-span-2">
                <input type="text" id="user-search" onkeyup="filterTable('user')" placeholder="🔍 Cari nama, email, no HP, atau nama lapak..."
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs focus:border-orange-500 focus:outline-none">
            </div>
            <div>
                <select id="user-status-filter" onchange="filterTable('user')" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:border-orange-500 focus:outline-none">
                    <option value="">Semua Status Akun</option>
                    <option value="active">Active</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
        </div>

        <form id="user-bulk-form" method="POST" action="{{ route('admin.users.bulk') }}">
            @csrf
            <input type="hidden" name="action" id="user-bulk-action">

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm" id="users-table">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 text-[11px] uppercase bg-slate-50/70">
                            <th class="py-3 pl-3 w-10">
                                <input type="checkbox" onchange="toggleSelectAll(this, 'user')" class="rounded border-slate-300 text-blue-600 cursor-pointer">
                            </th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('users-table', 1)">Pengguna ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('users-table', 2)">Email & WA ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('users-table', 3)">Lapak ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('users-table', 4)">Status ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('users-table', 5)">Bergabung ↕</th>
                            <th class="py-3 pr-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($users as $u)
                        <tr class="user-row hover:bg-slate-50/80 transition"
                            data-search="{{ strtolower($u->name . ' ' . $u->email . ' ' . ($u->phone ?? '') . ' ' . ($u->store?->name ?? '')) }}"
                            data-status="{{ strtolower($u->status ?? 'active') }}">
                            <td class="py-3 pl-3">
                                <input type="checkbox" name="ids[]" value="{{ $u->id }}" onchange="updateBulkBar('user')" class="user-cb rounded border-slate-300 text-blue-600 cursor-pointer">
                            </td>
                            <td class="py-3" data-sort="{{ strtolower($u->name) }}">
                                <div class="flex items-center gap-2.5">
                                    @if($u->avatar)
                                        <img src="{{ asset('storage/' . $u->avatar) }}" class="w-8 h-8 rounded-xl object-cover border shrink-0">
                                    @else
                                        <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-orange-500 to-purple-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <p class="font-bold text-slate-900">{{ $u->name }}</p>
                                </div>
                            </td>
                            <td class="py-3" data-sort="{{ strtolower($u->email) }}">
                                <p class="text-slate-700 font-medium">{{ $u->email }}</p>
                                <p class="text-[11px] text-slate-400">{{ $u->phone ?? 'WA belum diisi' }}</p>
                            </td>
                            <td class="py-3 text-xs font-semibold text-slate-700" data-sort="{{ strtolower($u->store?->name ?? 'zzz') }}">
                                {{ $u->store?->name ?? '-' }}
                            </td>
                            <td class="py-3" data-sort="{{ strtolower($u->status ?? 'active') }}">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ ($u->status ?? 'active') === 'suspended' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $u->status ?? 'active' }}
                                </span>
                            </td>
                            <td class="py-3 text-xs text-slate-500 whitespace-nowrap" data-sort="{{ $u->created_at->timestamp }}">
                                {{ $u->created_at->format('d M Y') }}
                            </td>
                            <td class="py-3 pr-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.users.edit', $u->id) }}" class="px-2.5 py-1 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-600 font-bold text-xs transition">
                                        Edit Lengkap
                                    </a>
                                    <button type="button" onclick="deleteSingle('{{ route('admin.users.destroy', $u->id) }}', 'pengguna {{ addslashes($u->name) }}')"
                                            class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition cursor-pointer">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="py-8 text-center text-xs text-slate-500">Belum ada pengguna mahasiswa.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>

    <!-- ========================================================== -->
    <!-- TABEL 3: DAFTAR LAPAK / TOKO                               -->
    <!-- ========================================================== -->
    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">🏪 Daftar Lapak / Toko ({{ $stores->count() }})</h2>
                <p class="text-xs text-slate-500">Kelola profil toko, area COD kampus, status aktif/suspend, dan jenis lapak.</p>
            </div>

            <div id="store-bulk-bar" class="hidden flex-wrap items-center gap-1.5 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-xl">
                <span id="store-selected-count" class="text-xs font-extrabold text-slate-800 mr-1">0 dipilih</span>
                <button type="button" onclick="submitBulk('store', 'pdf')" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white text-[11px] font-bold cursor-pointer">📄 Print PDF</button>
                <button type="button" onclick="submitBulk('store', 'excel')" class="px-2.5 py-1 rounded-lg bg-emerald-700 text-white text-[11px] font-bold cursor-pointer">📊 Export Excel</button>
                <button type="button" onclick="submitBulk('store', 'delete')" class="px-2.5 py-1 rounded-lg bg-red-600 text-white text-[11px] font-bold cursor-pointer">🗑️ Hapus Terpilih</button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 gap-2.5 bg-slate-50 p-3 rounded-2xl border border-slate-200/80">
            <div class="sm:col-span-2">
                <input type="text" id="store-search" onkeyup="filterTable('store')" placeholder="🔍 Cari nama lapak, pemilik, atau area kampus..."
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs focus:border-orange-500 focus:outline-none">
            </div>
            <div>
                <select id="store-type-filter" onchange="filterTable('store')" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:border-orange-500 focus:outline-none">
                    <option value="">Semua Jenis Lapak</option>
                    <option value="danusan">🎓 Lapak Danusan</option>
                    <option value="reguler">🏪 Lapak Reguler</option>
                </select>
            </div>
            <div>
                <select id="store-status-filter" onchange="filterTable('store')" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:border-orange-500 focus:outline-none">
                    <option value="">Semua Status Lapak</option>
                    <option value="active">Active</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
        </div>

        <form id="store-bulk-form" method="POST" action="{{ route('admin.stores.bulk') }}">
            @csrf
            <input type="hidden" name="action" id="store-bulk-action">

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm" id="stores-table">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 text-[11px] uppercase bg-slate-50/70">
                            <th class="py-3 pl-3 w-10">
                                <input type="checkbox" onchange="toggleSelectAll(this, 'store')" class="rounded border-slate-300 text-blue-600 cursor-pointer">
                            </th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('stores-table', 1)">Nama Lapak ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('stores-table', 2)">Pemilik ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('stores-table', 3)">Area COD ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('stores-table', 4)">Status ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('stores-table', 5)">Produk ↕</th>
                            <th class="py-3 pr-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($stores as $s)
                        <tr class="store-row hover:bg-slate-50/80 transition"
                            data-search="{{ strtolower($s->name . ' ' . ($s->user?->name ?? '') . ' ' . $s->area_name) }}"
                            data-type="{{ $s->is_danusan ? 'danusan' : 'reguler' }}"
                            data-status="{{ strtolower($s->status ?? 'active') }}">
                            <td class="py-3 pl-3">
                                <input type="checkbox" name="ids[]" value="{{ $s->id }}" onchange="updateBulkBar('store')" class="store-cb rounded border-slate-300 text-blue-600 cursor-pointer">
                            </td>
                            <td class="py-3" data-sort="{{ strtolower($s->name) }}">
                                <div class="flex items-center gap-2.5">
                                    @if($s->logo)
                                        <img src="{{ asset('storage/' . $s->logo) }}" class="w-9 h-9 rounded-xl object-cover border shrink-0">
                                    @else
                                        <div class="w-9 h-9 rounded-xl bg-orange-100 text-orange-600 font-black text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($s->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $s->name }}</p>
                                        @if($s->is_danusan)
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-purple-100 text-purple-700">🎓 Danusan</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-slate-100 text-slate-600">Reguler</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 text-slate-700 font-semibold" data-sort="{{ strtolower($s->user?->name ?? '') }}">
                                {{ $s->user?->name ?? '-' }}
                            </td>
                            <td class="py-3 text-xs text-slate-600" data-sort="{{ strtolower($s->area_name) }}">
                                📍 {{ $s->area_name }}
                            </td>
                            <td class="py-3" data-sort="{{ strtolower($s->status ?? 'active') }}">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ ($s->status ?? 'active') === 'suspended' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $s->status ?? 'active' }}
                                </span>
                            </td>
                            <td class="py-3 font-bold text-slate-800" data-sort="{{ $s->products->count() }}">
                                {{ $s->products->count() }} Item
                            </td>
                            <td class="py-3 pr-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.stores.edit', $s->id) }}" class="px-2.5 py-1 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-600 font-bold text-xs transition">
                                        Edit Lapak
                                    </a>
                                    <button type="button" onclick="deleteSingle('{{ route('admin.stores.destroy', $s->id) }}', 'lapak {{ addslashes($s->name) }}')"
                                            class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition cursor-pointer">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="py-8 text-center text-xs text-slate-500">Belum ada lapak terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>

    <!-- ========================================================== -->
    <!-- TABEL 4: DAFTAR & MODERASI PRODUK                          -->
    <!-- ========================================================== -->
    <div class="bg-white p-5 sm:p-6 rounded-3xl border border-slate-200 shadow-sm space-y-4">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div>
                <h2 class="text-base sm:text-lg font-extrabold text-slate-900">📦 Daftar & Moderasi Produk ({{ $products->count() }})</h2>
                <p class="text-xs text-slate-500">Filter berdasarkan kategori, kondisi barang, atau status moderasi.</p>
            </div>

            <div id="product-bulk-bar" class="hidden flex-wrap items-center gap-1.5 bg-emerald-50 border border-emerald-200 px-3 py-1.5 rounded-xl">
                <span id="product-selected-count" class="text-xs font-extrabold text-slate-800 mr-1">0 dipilih</span>
                <button type="button" onclick="submitBulk('product', 'pdf')" class="px-2.5 py-1 rounded-lg bg-rose-600 text-white text-[11px] font-bold cursor-pointer">📄 Print PDF</button>
                <button type="button" onclick="submitBulk('product', 'excel')" class="px-2.5 py-1 rounded-lg bg-emerald-700 text-white text-[11px] font-bold cursor-pointer">📊 Export Excel</button>
                <button type="button" onclick="submitBulk('product', 'delete')" class="px-2.5 py-1 rounded-lg bg-red-600 text-white text-[11px] font-bold cursor-pointer">🗑️ Hapus Terpilih</button>
            </div>
        </div>

        <!-- Pencarian & Filter Produk (Termasuk Kondisi Barang) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 bg-slate-50 p-3 rounded-2xl border border-slate-200/80">
            <div class="sm:col-span-2">
                <input type="text" id="product-search" onkeyup="filterTable('product')" placeholder="🔍 Cari nama produk atau nama lapak..."
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs focus:border-orange-500 focus:outline-none">
            </div>
            <div>
                <select id="product-category-filter" onchange="filterTable('product')" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:border-orange-500 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ strtolower($cat->name) }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select id="product-condition-filter" onchange="filterTable('product')" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:border-orange-500 focus:outline-none">
                    <option value="">Semua Kondisi</option>
                    <option value="baru">✨ Baru</option>
                    <option value="bekas">♻️ Preloved / Bekas</option>
                    <option value="preorder">⏳ Pre-Order / Danusan</option>
                </select>
            </div>
            <div>
                <select id="product-status-filter" onchange="filterTable('product')" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 focus:border-orange-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="active">Active</option>
                    <option value="sold_out">Sold Out</option>
                    <option value="rejected">Rejected / Ditangguhkan</option>
                </select>
            </div>
        </div>

        <form id="product-bulk-form" method="POST" action="{{ route('admin.products.bulk') }}">
            @csrf
            <input type="hidden" name="action" id="product-bulk-action">

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs sm:text-sm" id="products-table">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 text-[11px] uppercase bg-slate-50/70">
                            <th class="py-3 pl-3 w-10">
                                <input type="checkbox" onchange="toggleSelectAll(this, 'product')" class="rounded border-slate-300 text-blue-600 cursor-pointer">
                            </th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('products-table', 1)">Produk ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('products-table', 2)">Lapak ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('products-table', 3)">Harga & Stok ↕</th>
                            <th class="py-3 cursor-pointer select-none hover:text-slate-900" onclick="sortTable('products-table', 4)">Status ↕</th>
                            <th class="py-3 pr-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($products as $p)
                        <tr class="product-row hover:bg-slate-50/80 transition"
                            data-search="{{ strtolower($p->name . ' ' . ($p->store?->name ?? '')) }}"
                            data-category="{{ strtolower($p->category?->name ?? '') }}"
                            data-condition="{{ strtolower($p->condition) }}"
                            data-status="{{ strtolower($p->status) }}">
                            <td class="py-3 pl-3">
                                <input type="checkbox" name="ids[]" value="{{ $p->id }}" onchange="updateBulkBar('product')" class="product-cb rounded border-slate-300 text-blue-600 cursor-pointer">
                            </td>
                            <td class="py-3" data-sort="{{ strtolower($p->name) }}">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $p->image ? asset('storage/' . $p->image) : 'https://placehold.co/60x60?text=Produk' }}"
                                         class="w-10 h-10 rounded-xl object-cover border shrink-0">
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $p->name }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $p->category?->name ?? '-' }} • {{ ucfirst($p->condition) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3 text-slate-700 font-semibold" data-sort="{{ strtolower($p->store?->name ?? '') }}">
                                {{ $p->store?->name ?? '-' }}
                            </td>
                            <td class="py-3 whitespace-nowrap" data-sort="{{ (int) $p->price }}">
                                <p class="font-bold text-orange-600">Rp {{ number_format($p->price, 0, ',', '.') }}</p>
                                <p class="text-[11px] text-slate-400">Stok: {{ $p->stock }}</p>
                            </td>
                            <td class="py-3" data-sort="{{ strtolower($p->status) }}">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $p->status === 'active' ? 'bg-emerald-100 text-emerald-700' : ($p->status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-slate-200 text-slate-700') }}">
                                    {{ $p->status }}
                                </span>
                            </td>
                            <td class="py-3 pr-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.products.edit', $p->id) }}" class="px-2.5 py-1 rounded-lg bg-orange-50 hover:bg-orange-100 text-orange-600 font-bold text-xs transition">
                                        Edit Lengkap
                                    </a>
                                    <button type="button" onclick="deleteSingle('{{ route('admin.products.destroy', $p->id) }}', 'produk {{ addslashes($p->name) }}')"
                                            class="p-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 transition cursor-pointer">🗑️</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="py-8 text-center text-xs text-slate-500">Belum ada produk terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>

</div>

<form id="single-delete-form" method="POST" class="hidden">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const adminChartData = {
            labels: {
                daily: @json($dailyLabels),
                weekly: @json($weeklyLabels),
                monthly: @json($monthlyLabels)
            },
            metrics: {
                sales: {
                    title: '📈 Grafik Omzet & Penjualan COD',
                    subtitle: 'Menampilkan tren nominal transaksi COD sukses (dalam Rupiah).',
                    label: 'Omzet COD (Rp)',
                    isCurrency: true,
                    color: '#f97316',
                    bgColor: 'rgba(249, 115, 22, 0.16)',
                    daily: @json($dailySales),
                    weekly: @json($weeklySales),
                    monthly: @json($monthlySales)
                },
                users: {
                    title: '👥 Grafik Pertumbuhan Pengguna Baru',
                    subtitle: 'Jumlah akun mahasiswa baru yang mendaftar ke platform Mahasell.',
                    label: 'Pengguna Baru (Akun)',
                    isCurrency: false,
                    color: '#8b5cf6',
                    bgColor: 'rgba(139, 92, 246, 0.16)',
                    daily: @json($dailyUsers),
                    weekly: @json($weeklyUsers),
                    monthly: @json($monthlyUsers)
                },
                catalog: {
                    title: '🏪 Grafik Pertumbuhan Lapak & Produk Baru',
                    subtitle: 'Gabungan pembukaan lapak baru dan penambahan produk katalog.',
                    label: 'Lapak & Produk Baru',
                    isCurrency: false,
                    color: '#10b981',
                    bgColor: 'rgba(16, 185, 129, 0.16)',
                    daily: @json($dailyStoresProducts),
                    weekly: @json($weeklyStoresProducts),
                    monthly: @json($monthlyStoresProducts)
                },
                reports: {
                    title: '🚨 Grafik Laporan Masalah & Sengketa',
                    subtitle: 'Tren laporan kendala transaksi yang dikirimkan oleh pengguna.',
                    label: 'Laporan Masuk',
                    isCurrency: false,
                    color: '#e11d48',
                    bgColor: 'rgba(225, 29, 72, 0.16)',
                    daily: @json($dailyReports),
                    weekly: @json($weeklyReports),
                    monthly: @json($monthlyReports)
                }
            }
        };

        let currentMetric = 'sales';
        let currentPeriod = 'daily';
        let adminChartInstance = null;

        function renderAdminChart() {
            const canvas = document.getElementById('adminAnalyticsChart');
            if (!canvas || typeof Chart === 'undefined') return;

            const metricObj = adminChartData.metrics[currentMetric];
            const labels = adminChartData.labels[currentPeriod];
            const values = metricObj[currentPeriod];

            document.getElementById('admin-chart-title').textContent = metricObj.title;
            document.getElementById('admin-chart-subtitle').textContent = metricObj.subtitle;

            const totalSum = values.reduce((a, b) => a + Number(b), 0);
            const periodNames = { daily: '7 Hari Terakhir', weekly: '4 Minggu Terakhir', monthly: '6 Bulan Terakhir' };
            document.getElementById('admin-chart-summary-label').textContent = `Total ${metricObj.label} (${periodNames[currentPeriod]}):`;

            const summaryEl = document.getElementById('admin-chart-summary-value');
            summaryEl.style.color = metricObj.color;
            summaryEl.textContent = metricObj.isCurrency
                ? 'Rp ' + totalSum.toLocaleString('id-ID')
                : totalSum.toLocaleString('id-ID') + ' Data';

            if (adminChartInstance) {
                adminChartInstance.destroy();
            }

            adminChartInstance = new Chart(canvas, {
                type: currentMetric === 'sales' ? 'line' : 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: metricObj.label,
                        data: values,
                        borderColor: metricObj.color,
                        backgroundColor: currentMetric === 'sales' ? metricObj.bgColor : metricObj.color,
                        borderWidth: 3,
                        borderRadius: 10,
                        fill: currentMetric === 'sales',
                        tension: 0.35,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    const val = context.parsed.y || 0;
                                    return metricObj.isCurrency
                                        ? ' Rp ' + val.toLocaleString('id-ID')
                                        : ' ' + val.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                callback: function (value) {
                                    return metricObj.isCurrency
                                        ? 'Rp ' + value.toLocaleString('id-ID')
                                        : value;
                                }
                            }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        window.setAdminMetric = function (metric) {
            currentMetric = metric;
            document.querySelectorAll('.metric-btn').forEach(btn => {
                btn.className = 'metric-btn px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer';
            });
            const activeBtn = document.getElementById('btn-metric-' + metric);
            if (activeBtn) {
                activeBtn.className = 'metric-btn px-3 py-1.5 rounded-xl text-xs font-extrabold bg-gradient-to-r from-orange-500 to-pink-600 text-white shadow-sm transition cursor-pointer';
            }
            renderAdminChart();
        };

        window.setAdminPeriod = function (period) {
            currentPeriod = period;
            document.querySelectorAll('.period-btn').forEach(btn => {
                btn.className = 'period-btn px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 hover:text-slate-900 transition cursor-pointer';
            });
            const activeBtn = document.getElementById('btn-period-' + period);
            if (activeBtn) {
                activeBtn.className = 'period-btn px-3 py-1.5 rounded-xl text-xs font-extrabold bg-slate-900 text-white shadow-sm transition cursor-pointer';
            }
            renderAdminChart();
        };

        renderAdminChart();
    });

    function deleteSingle(url, label) {
        if (!confirm(`Hapus permanen ${label}?`)) return;
        const form = document.getElementById('single-delete-form');
        form.action = url;
        form.submit();
    }

    function toggleSelectAll(masterCb, prefix) {
        document.querySelectorAll(`.${prefix}-row`).forEach(row => {
            if (row.style.display !== 'none') {
                const cb = row.querySelector(`.${prefix}-cb`);
                if (cb) cb.checked = masterCb.checked;
            }
        });
        updateBulkBar(prefix);
    }

    function updateBulkBar(prefix) {
        const checked = document.querySelectorAll(`.${prefix}-cb:checked`);
        const bar = document.getElementById(`${prefix}-bulk-bar`);
        const count = document.getElementById(`${prefix}-selected-count`);
        if (checked.length > 0) {
            bar.classList.remove('hidden');
            bar.classList.add('flex');
            count.textContent = `${checked.length} dipilih`;
        } else {
            bar.classList.add('hidden');
            bar.classList.remove('flex');
        }
    }

    function submitBulk(prefix, action) {
        if (action === 'delete' && !confirm('Yakin hapus permanen semua data yang dipilih?')) return;
        document.getElementById(`${prefix}-bulk-action`).value = action;
        document.getElementById(`${prefix}-bulk-form`).submit();
    }

    function filterTable(prefix) {
        if (prefix === 'user') {
            const q = document.getElementById('user-search').value.toLowerCase();
            const st = document.getElementById('user-status-filter').value.toLowerCase();
            document.querySelectorAll('.user-row').forEach(r => {
                r.style.display = (r.dataset.search.includes(q) && (!st || r.dataset.status === st)) ? '' : 'none';
            });
        } else if (prefix === 'store') {
            const q = document.getElementById('store-search').value.toLowerCase();
            const tp = document.getElementById('store-type-filter').value.toLowerCase();
            const st = document.getElementById('store-status-filter').value.toLowerCase();
            document.querySelectorAll('.store-row').forEach(r => {
                r.style.display = (r.dataset.search.includes(q) && (!tp || r.dataset.type === tp) && (!st || r.dataset.status === st)) ? '' : 'none';
            });
        } else if (prefix === 'product') {
            const q = document.getElementById('product-search').value.toLowerCase();
            const cat = document.getElementById('product-category-filter').value.toLowerCase();
            const cond = document.getElementById('product-condition-filter').value.toLowerCase();
            const st = document.getElementById('product-status-filter').value.toLowerCase();
            document.querySelectorAll('.product-row').forEach(r => {
                r.style.display = (
                    r.dataset.search.includes(q) &&
                    (!cat || r.dataset.category === cat) &&
                    (!cond || r.dataset.condition === cond) &&
                    (!st || r.dataset.status === st)
                ) ? '' : 'none';
            });
        }
    }

    const sortDirections = {};
    function sortTable(tableId, colIdx) {
        const table = document.getElementById(tableId);
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr')).filter(r => r.cells.length > 1);
        const key = `${tableId}_${colIdx}`;
        sortDirections[key] = !sortDirections[key];
        const asc = sortDirections[key];

        rows.sort((a, b) => {
            const valA = a.cells[colIdx]?.dataset.sort || a.cells[colIdx]?.innerText.trim().toLowerCase() || '';
            const valB = b.cells[colIdx]?.dataset.sort || b.cells[colIdx]?.innerText.trim().toLowerCase() || '';
            const numA = parseFloat(valA);
            const numB = parseFloat(valB);
            if (!isNaN(numA) && !isNaN(numB)) {
                return asc ? numA - numB : numB - numA;
            }
            return asc ? valA.localeCompare(valB) : valB.localeCompare(valA);
        });

        rows.forEach(r => tbody.appendChild(r));
    }
</script>
@endpush