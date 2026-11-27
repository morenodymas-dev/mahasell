@extends('layouts.mahasell')

@section('title', 'Detail & Pengaturan Profil - Mahasell')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- KARTU DETAIL PROFIL SAAT INI -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b pb-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white font-extrabold text-2xl flex items-center justify-center shadow">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900">Detail Profil Pengguna</h1>
                    <p class="text-xs text-slate-500">Informasi kontak ini digunakan untuk keperluan koordinasi transaksi COD.</p>
                </div>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-blue-50 text-blue-700 border border-blue-200">
                Role: {{ $user->role }}
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4 text-sm">
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100">
                <p class="text-[11px] font-bold text-slate-400 uppercase">Nama Lengkap</p>
                <p class="font-bold text-slate-900 mt-0.5">{{ $user->name }}</p>
            </div>
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100">
                <p class="text-[11px] font-bold text-slate-400 uppercase">Alamat Email</p>
                <p class="font-bold text-slate-900 mt-0.5">{{ $user->email }}</p>
            </div>
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-100">
                <p class="text-[11px] font-bold text-slate-400 uppercase">Nomor HP / WhatsApp</p>
                <p class="font-bold text-slate-900 mt-0.5">{{ $user->phone ?? 'Belum diisi' }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- FORM 1: UPDATE DATA DIRI (NAMA, EMAIL, NO HP) -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h2 class="text-base font-extrabold text-slate-900 mb-1">✏️ Update Data Diri</h2>
            <p class="text-xs text-slate-500 mb-4">Perbarui nama, email, atau nomor HP aktif Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-xl border-slate-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-xl border-slate-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890"
                        class="w-full rounded-xl border-slate-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-sm shadow-sm transition">
                    Simpan Perubahan Profil
                </button>
            </form>
        </div>

        <!-- FORM 2: UPDATE PASSWORD -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h2 class="text-base font-extrabold text-slate-900 mb-1">🔒 Ganti Password</h2>
            <p class="text-xs text-slate-500 mb-4">Gunakan password minimal 8 karakter untuk keamanan akun.</p>

            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Saat Ini *</label>
                    <input type="password" name="current_password" required autocomplete="current-password"
                        class="w-full rounded-xl border-slate-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('current_password', 'updatePassword')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru *</label>
                    <input type="password" name="password" required autocomplete="new-password"
                        class="w-full rounded-xl border-slate-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                    @error('password', 'updatePassword')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Password Baru *</label>
                    <input type="password" name="password_confirmation" required autocomplete="new-password"
                        class="w-full rounded-xl border-slate-300 text-sm focus:ring-blue-500 focus:border-blue-500">
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 rounded-xl text-sm shadow-sm transition">
                    Update Password
                </button>
            </form>
        </div>

    </div>
</div>
@endsection