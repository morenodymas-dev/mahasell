<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mahasell - Marketplace Kampus & Danusan')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 text-slate-800 antialiased pb-24 md:pb-10">

    <!-- TOP NAVBAR (Desktop & Mobile) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between gap-2.5 sm:gap-4">
            
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-gradient-to-tr from-orange-500 via-pink-500 to-purple-600 text-white font-black text-xs sm:text-sm flex items-center justify-center shadow-sm">
                    MS
                </div>
                <span class="font-extrabold text-base sm:text-lg tracking-tight text-slate-900">Mahasell</span>
            </a>

            <!-- Search Bar Tengah -->
            <form action="{{ route('home') }}" method="GET" class="flex-1 max-w-xl">
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-slate-400 pointer-events-none">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z"/>
                        </svg>
                    </span>
                    <input type="text" name="q" value="{{ request('q') }}"
                           placeholder="Cari laptop, buku, danusan..."
                           class="w-full pl-9 pr-3 py-1.5 sm:py-2 bg-slate-100 hover:bg-slate-200/70 focus:bg-white rounded-full border border-transparent focus:border-orange-500 focus:outline-none text-xs sm:text-sm transition">
                </div>
            </form>

            <!-- Menu Kanan (Desktop) -->
            <div class="hidden md:flex items-center gap-1.5 shrink-0">
                @auth
                    <a href="{{ route('favorites.index') }}" title="Favorit"
                       class="w-9 h-9 rounded-full flex items-center justify-center text-slate-600 hover:bg-orange-50 hover:text-orange-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </a>

                    <a href="{{ route('chat.index') }}" title="Chat COD"
                       class="w-9 h-9 rounded-full flex items-center justify-center text-slate-600 hover:bg-orange-50 hover:text-orange-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                        </svg>
                    </a>

                    <a href="{{ route('orders.buyer') }}" title="Pesanan Saya"
                       class="w-9 h-9 rounded-full flex items-center justify-center text-slate-600 hover:bg-orange-50 hover:text-orange-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </a>

                    <a href="{{ route('seller.store.index') }}"
                       class="ml-1 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-orange-50 text-orange-600 hover:bg-orange-100 font-bold text-xs transition">
                        <span>🏪</span>
                        <span>Lapak Saya</span>
                    </a>

                    @if(auth()->user()->role === 'super_admin')
                        @php
                            $pendingReportCount = \Illuminate\Support\Facades\Schema::hasTable('reports')
                                ? \Illuminate\Support\Facades\DB::table('reports')->where('status', 'pending')->count()
                                : 0;
                        @endphp
                        <a href="{{ route('admin.dashboard') }}"
                           class="relative inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-purple-600 hover:bg-purple-700 text-white text-xs font-extrabold shadow-sm transition">
                            <span>🛡️ Panel Admin</span>
                            @if($pendingReportCount > 0)
                                <span class="px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-black animate-pulse">
                                    {{ $pendingReportCount }}
                                </span>
                            @endif
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-extrabold shadow-sm transition">
                            <span>📊 Dashboard</span>
                        </a>
                    @endif

                    <!-- Avatar PP User + Dropdown Logout -->
                    <div class="relative ml-1" id="user-menu-wrapper">
                        <button type="button" onclick="document.getElementById('user-dropdown').classList.toggle('hidden')"
                                class="inline-flex items-center gap-2 pl-1.5 pr-3 py-1 rounded-full border border-slate-200 hover:border-orange-300 bg-white transition cursor-pointer">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="PP" class="w-7 h-7 rounded-full object-cover shrink-0">
                            @else
                                <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-orange-500 to-purple-600 text-white font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="text-xs font-bold text-slate-700 max-w-[85px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Menu Dropdown -->
                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-lg border border-slate-200 py-1.5 z-50 text-xs font-semibold">
                            @if(auth()->user()->role === 'super_admin')
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-purple-700 hover:bg-purple-50 font-bold transition">
                                    <span>🛡️</span>
                                    <span>Panel Super Admin</span>
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2.5 text-slate-800 hover:bg-orange-50 hover:text-orange-600 font-bold transition">
                                    <span>📊</span>
                                    <span>Dashboard Saya</span>
                                </a>
                            @endif
                            <a href="{{ route('profile.show') }}" class="flex items-center gap-2 px-4 py-2.5 text-slate-700 hover:bg-orange-50 hover:text-orange-600 transition">
                                <span>👤</span>
                                <span>Profil Saya</span>
                            </a>
                            <a href="{{ route('orders.buyer') }}" class="flex items-center gap-2 px-4 py-2.5 text-slate-700 hover:bg-orange-50 hover:text-orange-600 transition">
                                <span>🛍️</span>
                                <span>Pesanan Saya</span>
                            </a>
                            <div class="my-1 border-t border-slate-100"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2.5 text-rose-600 hover:bg-rose-50 font-bold transition cursor-pointer">
                                    <span>🚪</span>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 hover:text-orange-600 px-3 py-2">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white text-xs font-bold px-4 py-2 rounded-full shadow-sm transition">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Menu Kanan Singkat di HP -->
            <div class="flex md:hidden items-center gap-1.5 shrink-0">
                @guest
                    <a href="{{ route('login') }}" class="bg-orange-500 text-white text-xs font-bold px-3 py-1.5 rounded-full">Masuk</a>
                @else
                    <a href="{{ auth()->user()->role === 'super_admin' ? route('admin.dashboard') : route('dashboard') }}"
                       class="px-2.5 py-1 rounded-full bg-slate-900 text-white text-[10px] font-bold">
                        {{ auth()->user()->role === 'super_admin' ? 'Admin' : 'Dashboard' }}
                    </a>
                    <a href="{{ route('orders.buyer') }}" title="Pesanan Saya" class="w-8 h-8 rounded-full flex items-center justify-center text-slate-600 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </a>
                @endguest
            </div>
        </div>
    </header>

    <!-- FLASH NOTIFICATIONS -->
    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pt-4">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center justify-between shadow-sm">
                    <span>✅ {{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 font-bold ml-4">✕</button>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-xs font-semibold flex items-center justify-between shadow-sm">
                    <span>⚠️ {{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-rose-600 font-bold ml-4">✕</button>
                </div>
            @endif
        </div>
    @endif

    <!-- KONTEN UTAMA -->
    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 sm:py-7">
        @yield('content')
    </main>

    <!-- BOTTOM NAVIGATION BAR KHUSUS MOBILE -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white/95 backdrop-blur border-t border-slate-200 shadow-[0_-4px_20px_rgba(0,0,0,0.06)]">
        <div class="grid grid-cols-5 h-16 items-center text-[10px] font-bold">
            <!-- 1. Explore -->
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('home') ? 'text-orange-600' : 'text-slate-400 hover:text-slate-700' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Explore</span>
            </a>

            <!-- 2. Favorit -->
            <a href="{{ auth()->check() ? route('favorites.index') : route('login') }}" class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('favorites.*') ? 'text-orange-600' : 'text-slate-400 hover:text-slate-700' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                <span>Favorit</span>
            </a>

            <!-- 3. Tombol Tengah (+ Jual) -->
            <div class="flex flex-col items-center justify-center -mt-4">
                <a href="{{ auth()->check() ? route('seller.store.index') : route('login') }}"
                   class="w-11 h-11 rounded-full bg-gradient-to-tr from-orange-500 to-pink-600 text-white flex items-center justify-center shadow-md shadow-orange-500/30 border-4 border-white active:scale-95 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                    </svg>
                </a>
                <span class="text-slate-600 mt-0.5">Jual</span>
            </div>

            <!-- 4. Chats -->
            <a href="{{ auth()->check() ? route('chat.index') : route('login') }}" class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('chat.*') ? 'text-orange-600' : 'text-slate-400 hover:text-slate-700' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                </svg>
                <span>Chats</span>
            </a>

            <!-- 5. Profile -->
            <a href="{{ auth()->check() ? route('profile.show') : route('login') }}" class="flex flex-col items-center justify-center gap-0.5 {{ request()->routeIs('profile.*') ? 'text-orange-600' : 'text-slate-400 hover:text-slate-700' }}">
                @if(auth()->check() && auth()->user()->avatar)
                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="PP" class="w-5 h-5 rounded-full object-cover ring-1 ring-orange-500">
                @else
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                @endif
                <span>Profil</span>
            </a>
        </div>
    </nav>

    <script>
        document.addEventListener('click', function (e) {
            const wrapper = document.getElementById('user-menu-wrapper');
            const dropdown = document.getElementById('user-dropdown');
            if (wrapper && dropdown && !wrapper.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

    @stack('scripts')
</body>
</html>