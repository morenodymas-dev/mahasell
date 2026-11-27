<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mahasell - Marketplace Lokal & COD Kampus')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        #map, #cod-map { z-index: 1; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen antialiased">

    <!-- NAVBAR -->
    <nav class="bg-white/95 backdrop-blur border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center gap-3">
                
                <!-- Logo & Tombol Beranda / Dashboard -->
                <div class="flex items-center gap-4 shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <span class="bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-extrabold px-2.5 py-1 rounded-xl text-lg shadow-sm">M</span>
                        <span class="font-extrabold text-xl text-slate-900 tracking-tight">Mahasell</span>
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" 
                           class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            📊 Dashboard
                        </a>
                    @endauth
                </div>

                <!-- Search Bar -->
                <form action="{{ route('home') }}" method="GET" class="hidden md:flex flex-1 max-w-md">
                    <input type="text" name="q" value="{{ request('q') }}" 
                        placeholder="Cari barang, danusan, atau area..." 
                        class="w-full rounded-l-xl border-slate-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 rounded-r-xl text-sm font-semibold transition">
                        Cari
                    </button>
                </form>

                <!-- Menu Kanan -->
                <div class="flex items-center gap-2.5 text-sm font-medium">
                    @auth
                        @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
                            <a href="{{ route('admin.dashboard') }}" class="bg-red-50 text-red-600 border border-red-200 px-3 py-1.5 rounded-lg hover:bg-red-100 text-xs font-bold">
                                🛡️ Panel Admin
                            </a>
                        @endif

                        <!-- Tombol Chat Masuk -->
                        <a href="{{ route('chat.index') }}" title="Chat Masuk" class="relative p-2 text-slate-600 hover:text-blue-600 hover:bg-slate-100 rounded-xl transition">
                            💬
                        </a>

                        <!-- Lonceng Notifikasi (Pesanan & Chat Masuk) -->
                        @php
                            $unreadNotifs = auth()->user()->unreadNotifications;
                        @endphp
                        <div class="relative" x-data="{ openNotif: false }">
                            <button @click="openNotif = !openNotif" title="Notifikasi" class="relative p-2 text-slate-600 hover:text-blue-600 hover:bg-slate-100 rounded-xl transition">
                                🔔
                                @if($unreadNotifs->count() > 0)
                                    <span class="absolute top-1 right-1 bg-red-600 text-white text-[10px] font-extrabold w-4 h-4 rounded-full flex items-center justify-center animate-pulse">
                                        {{ $unreadNotifs->count() }}
                                    </span>
                                @endif
                            </button>

                            <div x-show="openNotif" @click.away="openNotif = false" x-transition
                                 class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">
                                <div class="px-4 py-3 bg-slate-50 border-b flex justify-between items-center">
                                    <span class="text-xs font-extrabold text-slate-800 uppercase">Notifikasi ({{ $unreadNotifs->count() }})</span>
                                    @if($unreadNotifs->count() > 0)
                                        <form action="{{ route('notifications.readAll') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="text-[11px] text-blue-600 hover:underline font-semibold">Tandai dibaca</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="max-h-64 overflow-y-auto divide-y divide-slate-100">
                                    @forelse($unreadNotifs as $notif)
                                        <a href="{{ $notif->data['url'] ?? '#' }}" class="block px-4 py-3 hover:bg-blue-50/60 transition">
                                            <p class="text-xs text-slate-800 font-medium">{{ $notif->data['message'] ?? 'Notifikasi baru' }}</p>
                                            <span class="text-[10px] text-slate-400">{{ $notif->created_at->diffForHumans() }}</span>
                                        </a>
                                    @empty
                                        <p class="text-xs text-slate-400 text-center py-6">Tidak ada notifikasi baru.</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('orders.buyer') }}" class="hidden lg:inline-block text-slate-600 hover:text-blue-600 text-xs font-semibold px-2">
                            Pesanan
                        </a>

                        <a href="{{ route('seller.store.index') }}" class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1.5 rounded-xl hover:bg-emerald-100 text-xs font-bold transition">
                            {{ auth()->user()->store ? '🏪 Toko Saya' : '+ Buka Toko' }}
                        </a>

                        <!-- Dropdown Akun -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-1.5 bg-slate-100 hover:bg-slate-200 px-3 py-1.5 rounded-xl text-slate-800 text-xs font-bold transition">
                                <span>{{ Str::limit(auth()->user()->name, 10) }}</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-200 py-1.5 z-50 text-xs">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-100 font-semibold">📊 Dashboard</a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-100">👤 Profil & No. HP</a>
                                <a href="{{ route('favorites.index') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-100">❤️ Produk Favorit</a>
                                <a href="{{ route('orders.buyer') }}" class="block px-4 py-2 text-slate-700 hover:bg-slate-100">📦 Pesanan Saya</a>
                                @if(auth()->user()->role === 'super_admin')
                                    <a href="{{ route('superadmin.index') }}" class="block px-4 py-2 text-purple-700 hover:bg-slate-100 font-semibold">👑 Kelola Admin</a>
                                @endif
                                <div class="border-t my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 font-semibold">🚪 Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-600 hover:text-blue-600 font-semibold px-2">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl font-semibold shadow-sm transition">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- ALERT NOTIFIKASI -->
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 rounded-xl mb-4 text-sm font-medium shadow-sm">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl mb-4 text-sm font-medium shadow-sm">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-xl mb-4 text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <!-- KONTEN UTAMA -->
    <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-4">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 mt-12 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center text-sm text-slate-500 gap-2">
            <p>&copy; {{ date('Y') }} <strong class="text-slate-800">Mahasell</strong> — Marketplace Lokal & COD Komunitas Kampus.</p>
            <p class="text-xs">Gunakan fitur Pembayaran Escrow untuk barang bernilai tinggi demi keamanan bersama.</p>
        </div>
    </footer>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @stack('scripts')
</body>
</html>