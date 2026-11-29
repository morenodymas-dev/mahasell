@extends('layouts.mahasell')

@section('title', 'Keamanan Akun - Mahasell')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    <!-- Navigasi Tab Profil -->
    <div class="flex items-center gap-2 bg-white p-1.5 rounded-2xl border border-slate-200 shadow-sm text-xs font-bold">
        <a href="{{ route('profile.show') }}" class="flex-1 text-center py-2 rounded-xl text-slate-600 hover:bg-slate-100 transition">
            👤 Detail Profil
        </a>
        <a href="{{ route('profile.edit') }}" class="flex-1 text-center py-2 rounded-xl text-slate-600 hover:bg-slate-100 transition">
            ✏️ Edit Profil
        </a>
        <a href="{{ route('profile.security') }}" class="flex-1 text-center py-2 rounded-xl bg-slate-900 text-white shadow-sm">
            🔒 Keamanan Akun
        </a>
    </div>

    <!-- Card 1: Ubah Email Login -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-slate-200">
        <h2 class="text-base font-extrabold text-slate-900">📧 Alamat Email Login</h2>
        <p class="text-xs text-slate-500 mt-0.5 mb-4">Email ini digunakan untuk masuk ke akun Mahasell dan menerima notifikasi.</p>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')
            <input type="hidden" name="name" value="{{ $user->name }}">

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full rounded-xl border-slate-300 text-sm">
                @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow-sm transition">
                Perbarui Email
            </button>
        </form>
    </div>

    <!-- Card 2: Ganti Password -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-slate-200">
        <h2 class="text-base font-extrabold text-slate-900">🔑 Ganti Password</h2>
        <p class="text-xs text-slate-500 mt-0.5 mb-4">Gunakan kombinasi minimal 8 karakter untuk menjaga keamanan akun.</p>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password Saat Ini *</label>
                <input type="password" name="current_password" required autocomplete="current-password"
                    class="w-full rounded-xl border-slate-300 text-sm">
                @if($errors->updatePassword->has('current_password'))
                    <p class="text-xs text-red-600 mt-1">{{ $errors->updatePassword->first('current_password') }}</p>
                @endif
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru *</label>
                <input type="password" name="password" required autocomplete="new-password"
                    class="w-full rounded-xl border-slate-300 text-sm">
                @if($errors->updatePassword->has('password'))
                    <p class="text-xs text-red-600 mt-1">{{ $errors->updatePassword->first('password') }}</p>
                @endif
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Password Baru *</label>
                <input type="password" name="password_confirmation" required autocomplete="new-password"
                    class="w-full rounded-xl border-slate-300 text-sm">
                @if($errors->updatePassword->has('password_confirmation'))
                    <p class="text-xs text-red-600 mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                @endif
            </div>

            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow-sm transition">
                Update Password
            </button>
        </form>
    </div>

</div>
@endsection