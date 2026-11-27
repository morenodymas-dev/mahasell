@extends('layouts.mahasell')

@section('title', 'Panel Admin & Moderasi - Mahasell')

@section('content')
<div class="space-y-8">
    <!-- HEADER ADMIN -->
    <div class="bg-slate-900 text-white rounded-3xl p-6 sm:p-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 shadow-md">
        <div>
            <span class="bg-red-500/20 text-red-300 border border-red-400/30 text-xs font-bold px-3 py-1 rounded-full">Pusat Kendali & Moderasi</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">Panel Admin Mahasell</h1>
            <p class="text-xs text-slate-300 mt-1">Kelola laporan penipuan COD, moderasi produk/toko, dan manajemen pengguna.</p>
        </div>
        @if(auth()->user()->role === 'super_admin')
            <a href="{{ route('superadmin.index') }}" class="bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow transition">
                👑 Kelola Tim Admin (Super Admin)
            </a>
        @endif
    </div>

    <!-- KARTU STATISTIK -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Total Pengguna</p>
            <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['users'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Total Toko</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $stats['stores'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Total Produk</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['products'] }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500">Transaksi COD</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $stats['orders'] }}</p>
        </div>
        <div class="bg-red-50 p-5 rounded-2xl border border-red-200 shadow-sm">
            <p class="text-xs font-bold text-red-700">Laporan Pending</p>
            <p class="text-2xl font-extrabold text-red-600 mt-1">{{ $stats['pending_reports'] }}</p>
        </div>
    </div>

    <!-- 1. LAPORAN SENGKETA & PENIPUAN -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-5">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">🚨 Laporan Sengketa & Penipuan</h2>
                <p class="text-xs text-slate-500">Periksa bukti transaksi, chat negosiasi, dan bukti transfer sebelum menjatuhkan sanksi.</p>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex gap-2">
                <select name="report_status" onchange="this.form.submit()" class="rounded-xl border-slate-300 text-xs font-semibold">
                    <option value="">Semua Status Laporan</option>
                    <option value="pending" {{ request('report_status') === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                    <option value="resolved" {{ request('report_status') === 'resolved' ? 'selected' : '' }}>✅ Resolved</option>
                    <option value="dismissed" {{ request('report_status') === 'dismissed' ? 'selected' : '' }}>❌ Dismissed</option>
                </select>
            </form>
        </div>

        @if($reports->isEmpty())
            <p class="text-sm text-slate-400 text-center py-6">Tidak ada laporan sengketa pada filter ini.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($reports as $rep)
                <div class="p-5 rounded-2xl border flex flex-col justify-between {{ $rep->status === 'pending' ? 'border-red-300 bg-red-50/40' : 'border-slate-200 bg-slate-50' }}">
                    <div>
                        <div class="flex justify-between items-start gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $rep->status === 'pending' ? 'bg-red-600 text-white' : ($rep->status === 'resolved' ? 'bg-emerald-600 text-white' : 'bg-slate-400 text-white') }}">
                                {{ $rep->status }}
                            </span>
                            <span class="text-[11px] text-slate-400">{{ $rep->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        <h3 class="font-extrabold text-sm text-slate-900 mt-2">{{ $rep->reason }}</h3>
                        <div class="mt-2 text-xs space-y-1 bg-white p-3 rounded-xl border border-slate-200">
                            <p><span class="text-slate-400">Pelapor:</span> <strong>{{ $rep->reporter->name }}</strong> ({{ $rep->reporter->email }})</p>
                            <p><span class="text-slate-400">Terlapor:</span> <strong class="text-red-700">{{ $rep->reportedUser?->name ?? '-' }}</strong> ({{ $rep->reportedUser?->email ?? '-' }})</p>
                            <p class="pt-1 text-slate-700 border-t mt-1">{{ $rep->description }}</p>
                        </div>

                        @if($rep->admin_note)
                            <p class="text-xs text-emerald-700 font-bold mt-2 bg-emerald-50 p-2 rounded-lg border border-emerald-200">
                                Keputusan Admin: {{ $rep->admin_note }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-200 space-y-2.5">
                        <div class="flex flex-wrap gap-2">
                            @if($rep->order)
                                <a href="{{ route('orders.show', $rep->order) }}" target="_blank" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg">
                                    🔍 Cek Bukti Order & Chat &nearr;
                                </a>
                            @endif
                            @if($rep->reportedUser)
                                <a href="mailto:{{ $rep->reportedUser->email }}?subject=Klarifikasi%20Laporan%20Mahasell" class="bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-bold px-3 py-1.5 rounded-lg">
                                    ✉️ Email Terlapor
                                </a>
                                <form action="{{ route('admin.users.suspend', $rep->reportedUser) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold px-3 py-1.5 rounded-lg">
                                        {{ $rep->reportedUser->status === 'suspended' ? 'Aktifkan Akun' : '⛔ Suspend Terlapor' }}
                                    </button>
                                </form>
                            @endif
                        </div>

                        @if($rep->status === 'pending')
                        <form action="{{ route('admin.reports.resolve', $rep) }}" method="POST" class="flex flex-col sm:flex-row gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="rounded-lg border-slate-300 text-xs">
                                <option value="resolved">Selesai (Terbukti)</option>
                                <option value="dismissed">Tolak Laporan</option>
                            </select>
                            <input type="text" name="admin_note" required placeholder="Catatan keputusan admin..." class="flex-1 rounded-lg border-slate-300 text-xs">
                            <button type="submit" class="bg-slate-900 text-white font-bold px-3 py-1.5 rounded-lg text-xs">Simpan</button>
                        </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- 2. MODERASI PRODUK & TOKO (DIPISAHKAN & DILENGKAPI FILTER + CRUD) -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-5">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">📦 Moderasi Produk & Toko</h2>
                <p class="text-xs text-slate-500">Filter berdasarkan nama produk, toko, atau status moderasi.</p>
            </div>

            <!-- Form Filter Produk & Toko -->
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap gap-2 w-full lg:w-auto">
                <input type="text" name="prod_q" value="{{ request('prod_q') }}" placeholder="Cari nama produk / toko..." class="rounded-xl border-slate-300 text-xs">
                
                <select name="store_id" class="rounded-xl border-slate-300 text-xs">
                    <option value="">Semua Toko</option>
                    @foreach($stores as $st)
                        <option value="{{ $st->id }}" {{ request('store_id') == $st->id ? 'selected' : '' }}>🏪 {{ $st->name }}</option>
                    @endforeach
                </select>

                <select name="prod_status" class="rounded-xl border-slate-300 text-xs">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('prod_status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="rejected" {{ request('prod_status') === 'rejected' ? 'selected' : '' }}>Suspended (Rejected)</option>
                    <option value="sold_out" {{ request('prod_status') === 'sold_out' ? 'selected' : '' }}>Sold Out</option>
                </select>

                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-xl text-xs">Filter</button>
                @if(request()->hasAny(['prod_q', 'store_id', 'prod_status']))
                    <a href="{{ route('admin.dashboard') }}" class="bg-slate-100 text-slate-600 font-bold px-3 py-2 rounded-xl text-xs">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-100 text-slate-500 uppercase">
                        <th class="py-3 px-2">Produk</th>
                        <th class="py-3 px-2">Nama Toko & Wilayah</th>
                        <th class="py-3 px-2">Harga & Stok</th>
                        <th class="py-3 px-2">Status</th>
                        <th class="py-3 px-2 text-right">Aksi Moderasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $prod)
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3 px-2">
                            <div class="flex items-center gap-2.5">
                                <img src="{{ $prod->image ? asset('storage/' . $prod->image) : 'https://placehold.co/50x50?text=P' }}" class="w-10 h-10 rounded-lg object-cover border">
                                <div>
                                    <p class="font-extrabold text-slate-900">{{ $prod->name }}</p>
                                    <span class="text-[11px] text-blue-600 font-semibold">{{ $prod->category->name }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-3 px-2">
                            <span class="inline-block bg-indigo-50 text-indigo-800 font-bold px-2.5 py-1 rounded-lg">
                                🏪 {{ $prod->store->name }}
                            </span>
                            <p class="text-[11px] text-slate-500 mt-0.5">📍 {{ $prod->store->area_name }}</p>
                        </td>
                        <td class="py-3 px-2">
                            <p class="font-bold text-emerald-600">Rp {{ number_format($prod->price, 0, ',', '.') }}</p>
                            <span class="text-slate-500">Stok: {{ $prod->stock }}</span>
                        </td>
                        <td class="py-3 px-2">
                            <span class="px-2.5 py-1 rounded-full font-bold uppercase text-[10px] {{ $prod->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $prod->status === 'rejected' ? 'SUSPENDED' : $prod->status }}
                            </span>
                        </td>
                        <td class="py-3 px-2 text-right">
                            <div class="inline-flex flex-wrap justify-end gap-1.5">
                                <a href="{{ route('admin.products.show', $prod) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-2.5 py-1 rounded-lg">Detail</a>
                                <a href="{{ route('admin.products.edit', $prod) }}" class="bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold px-2.5 py-1 rounded-lg">Edit</a>
                                
                                <form action="{{ route('admin.products.toggle', $prod) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="font-bold px-2.5 py-1 rounded-lg {{ $prod->status === 'rejected' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $prod->status === 'rejected' ? 'Pulihkan' : 'Suspend' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.products.destroy', $prod) }}" method="POST" class="inline" onsubmit="return confirm('Hapus permanen produk ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 font-bold px-2.5 py-1 rounded-lg">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-6 text-center text-slate-400">Tidak ada produk yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. DAFTAR PENGGUNA (NAMA & EMAIL DIPISAH + KIRIM EMAIL + CRUD) -->
    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-200">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-5">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">👥 Daftar Pengguna Terdaftar</h2>
                <p class="text-xs text-slate-500">Kelola data pengguna, hubungi langsung via email, atau tangguhkan akun bermasalah.</p>
            </div>
            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex gap-2">
                <input type="text" name="user_q" value="{{ request('user_q') }}" placeholder="Cari nama atau email..." class="rounded-xl border-slate-300 text-xs">
                <select name="user_status" class="rounded-xl border-slate-300 text-xs">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('user_status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="suspended" {{ request('user_status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
                <button type="submit" class="bg-slate-900 text-white font-bold px-4 py-2 rounded-xl text-xs">Cari</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b-2 border-slate-100 text-slate-500 uppercase">
                        <th class="py-3 px-2">Nama Lengkap</th>
                        <th class="py-3 px-2">Alamat Email</th>
                        <th class="py-3 px-2">No. HP / Toko</th>
                        <th class="py-3 px-2">Status</th>
                        <th class="py-3 px-2 text-right">Aksi Pengguna</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $u)
                    <tr class="hover:bg-slate-50/80">
                        <td class="py-3 px-2 font-extrabold text-slate-900">
                            {{ $u->name }}
                        </td>
                        <td class="py-3 px-2">
                            <span class="font-mono text-slate-700">{{ $u->email }}</span>
                        </td>
                        <td class="py-3 px-2 text-slate-600">
                            <p>📱 {{ $u->phone ?? '-' }}</p>
                            @if($u->store)
                                <span class="text-[11px] text-emerald-700 font-semibold">🏪 {{ $u->store->name }}</span>
                            @endif
                        </td>
                        <td class="py-3 px-2">
                            <span class="px-2.5 py-1 rounded-full font-bold uppercase text-[10px] {{ $u->status === 'suspended' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $u->status }}
                            </span>
                        </td>
                        <td class="py-3 px-2 text-right">
                            <div class="inline-flex flex-wrap justify-end gap-1.5">
                                <a href="mailto:{{ $u->email }}?subject=Pemberitahuan%20dari%20Admin%20Mahasell" 
                                   class="bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 font-bold px-2.5 py-1 rounded-lg">
                                    ✉️ Kirim Email
                                </a>
                                <a href="{{ route('admin.users.show', $u) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-2.5 py-1 rounded-lg">Detail</a>
                                <a href="{{ route('admin.users.edit', $u) }}" class="bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold px-2.5 py-1 rounded-lg">Edit</a>

                                <form action="{{ route('admin.users.suspend', $u) }}" method="POST" class="inline">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="font-bold px-2.5 py-1 rounded-lg {{ $u->status === 'suspended' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $u->status === 'suspended' ? 'Aktifkan' : 'Suspend' }}
                                    </button>
                                </form>

                                <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Hapus permanen pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 font-bold px-2.5 py-1 rounded-lg">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="py-6 text-center text-slate-400">Tidak ada pengguna ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection