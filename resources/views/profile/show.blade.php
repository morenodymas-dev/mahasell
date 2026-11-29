@extends('layouts.mahasell')

@section('title', 'Profil Saya - Mahasell')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <!-- KARTU UTAMA PROFIL -->
    <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 overflow-hidden">
        
        <!-- Banner / Cover Background -->
        <div class="relative z-0 h-36 sm:h-44 bg-gradient-to-r from-orange-500 via-pink-500 to-purple-700">
            @if(auth()->user()->cover)
                <img src="{{ asset('storage/' . auth()->user()->cover) }}" alt="Cover Profil" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/10"></div>
            @endif

            <!-- Tombol Ganti Cover Cepat di Pojok Kanan Atas -->
           
        </div>

        <!-- Info Avatar & Nama (Ditambah relative z-10 agar tidak tertimpa banner) -->
        <div class="relative z-10 px-5 sm:px-8 pb-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 -mt-12 sm:-mt-14">
                <div class="flex flex-col sm:flex-row sm:items-end gap-3.5 sm:gap-4">
                    <!-- Avatar User -->
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-white p-1.5 shadow-md shrink-0">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" class="w-full h-full rounded-2xl object-cover">
                        @else
                            <div class="w-full h-full rounded-2xl bg-gradient-to-tr from-orange-500 to-purple-600 text-white font-black text-3xl flex items-center justify-center">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <!-- Nama & Role (Berada bersih di area putih bawah banner) -->
                    <div class="sm:pb-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-lg sm:text-2xl font-black text-slate-900 leading-tight">{{ auth()->user()->name }}</h1>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider {{ auth()->user()->role === 'super_admin' ? 'bg-purple-100 text-purple-700' : 'bg-orange-100 text-orange-700' }}">
                                {{ auth()->user()->role === 'super_admin' ? '🛡️ Super Admin' : '🎓 Mahasiswa' }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Bergabung sejak {{ auth()->user()->created_at->translatedFormat('F Y') }}</p>
                    </div>
                </div>

                <!-- Tombol Aksi Profesional -->
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('profile.edit') }}"
                       class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold shadow-sm transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <span>Edit Profil</span>
                    </a>
                    
                </div>
            </div>

            <!-- Statistik Ringkas -->
            <div class="grid grid-cols-3 gap-3 mt-6 pt-5 border-t border-slate-100 text-center">
                <a href="{{ route('orders.buyer') }}" class="p-3 rounded-2xl bg-slate-50 hover:bg-orange-50/70 transition">
                    <div class="text-lg sm:text-xl font-black text-slate-900">{{ auth()->user()->orders()->count() }}</div>
                    <div class="text-[11px] font-semibold text-slate-500">Pesanan COD</div>
                </a>
                <a href="{{ route('favorites.index') }}" class="p-3 rounded-2xl bg-slate-50 hover:bg-orange-50/70 transition">
                    <div class="text-lg sm:text-xl font-black text-slate-900">{{ auth()->user()->favorites()->count() }}</div>
                    <div class="text-[11px] font-semibold text-slate-500">Favorit</div>
                </a>
                <a href="{{ route('seller.store.index') }}" class="p-3 rounded-2xl bg-slate-50 hover:bg-orange-50/70 transition">
                    <div class="text-lg sm:text-xl font-black text-slate-900">{{ auth()->user()->store ? auth()->user()->store->products()->count() : 0 }}</div>
                    <div class="text-[11px] font-semibold text-slate-500">Produk Dijual</div>
                </a>
            </div>

            <!-- Menu Navigasi Cepat Gaya Marketplace -->
            <div class="mt-6 space-y-2.5">
                @if(auth()->user()->role === 'super_admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between p-3.5 rounded-2xl bg-purple-50 hover:bg-purple-100 border border-purple-200 text-purple-900 transition">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-purple-600 text-white flex items-center justify-center text-sm">🛡️</span>
                            <div>
                                <p class="text-xs font-extrabold">Panel Super Admin</p>
                                <p class="text-[11px] text-purple-700">Kelola user, moderasi produk & laporan</p>
                            </div>
                        </div>
                        <span class="text-purple-600 font-bold">→</span>
                    </a>
                @endif

                <a href="{{ route('seller.store.index') }}" class="flex items-center justify-between p-3.5 rounded-2xl bg-orange-50/70 hover:bg-orange-100/70 border border-orange-200/80 transition">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-gradient-to-tr from-orange-500 to-pink-600 text-white flex items-center justify-center text-sm">🏪</span>
                        <div>
                            <p class="text-xs font-extrabold text-slate-900">{{ auth()->user()->store ? 'Lapak: ' . auth()->user()->store->name : 'Buka Lapak Sekarang' }}</p>
                            <p class="text-[11px] text-slate-500">Kelola produk, lokasi COD & statistik penjualan</p>
                        </div>
                    </div>
                    <span class="text-orange-600 font-bold">→</span>
                </a>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-1">
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70">
                        <p class="text-[10px] font-bold uppercase text-slate-400">Email Terdaftar</p>
                        <p class="text-xs font-bold text-slate-800 mt-0.5 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/70 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-bold uppercase text-slate-400">WhatsApp COD</p>
                            <p class="text-xs font-bold {{ auth()->user()->phone ? 'text-slate-800' : 'text-amber-600' }} mt-0.5">
                                {{ auth()->user()->phone ?? 'Belum diisi' }}
                            </p>
                        </div>
                        @if(!auth()->user()->phone)
                            <a href="{{ route('profile.edit') }}" class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-[11px] font-bold">Isi</a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Tombol Keluar Akun -->
            <div class="mt-6 pt-4 border-t border-slate-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" onclick="return confirm('Yakin ingin keluar dari akun Mahasell?')"
                            class="w-full py-2.5 px-4 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs flex items-center justify-center gap-2 transition cursor-pointer">
                        <span></span>
                        <span>logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection