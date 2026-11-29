@extends('layouts.mahasell')

@section('title', 'Buat Akun Baru - Super Admin')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-orange-600 bg-white px-4 py-2 rounded-full border border-slate-200 shadow-sm transition">
            <span>←</span>
            <span>Kembali ke Panel Admin</span>
        </a>
        <span class="text-xs font-extrabold text-purple-700 bg-purple-100 px-3 py-1 rounded-full">
            ➕ Buat Akun Baru
        </span>
    </div>

    <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        @csrf

        <!-- Banner Sampul -->
        <div class="relative z-0 h-36 sm:h-44 bg-gradient-to-r from-orange-500 via-pink-500 to-purple-700">
            <img id="create-cover-preview" src="" alt="Preview Sampul" class="w-full h-full object-cover hidden">
            <label for="create-cover-input"
                   class="absolute top-3.5 right-3.5 z-10 cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-black/50 hover:bg-black/70 backdrop-blur text-white text-xs font-bold border border-white/25 transition">
                <span></span>
                <span>Upload Sampul</span>
            </label>
            <input type="file" id="create-cover-input" name="cover" accept="image/*" class="hidden">
        </div>

        <div class="relative z-10 px-5 sm:px-8 pb-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end gap-4 -mt-12 sm:-mt-14">
                <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-white p-1.5 shadow-md shrink-0">
                    <img id="create-avatar-preview" src="" alt="Preview Avatar" class="w-full h-full rounded-2xl object-cover hidden">
                    <div id="create-avatar-fallback" class="w-full h-full rounded-2xl bg-gradient-to-tr from-orange-500 to-purple-600 text-white font-black text-3xl flex items-center justify-center">
                        +
                    </div>
                    <label for="create-avatar-input"
                           class="absolute -bottom-1.5 -right-1.5 cursor-pointer w-8 h-8 rounded-full bg-slate-900 hover:bg-orange-600 text-white flex items-center justify-center text-xs shadow transition">
                        📷
                    </label>
                    <input type="file" id="create-avatar-input" name="avatar" accept="image/*" class="hidden">
                </div>

                <div class="sm:pb-1">
                    <h1 class="text-lg sm:text-2xl font-black text-slate-900">Registrasi Akun Baru</h1>
                    <p class="text-xs text-slate-500">Isi identitas, role, dan password awal pengguna atau admin.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama mahasiswa / admin"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@mahasell.com"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Awal *</label>
                    <div class="relative">
                        <input type="password" id="create-user-pass" name="password" required placeholder="Minimal 6 karakter"
                               class="w-full rounded-xl border border-slate-300 pl-3.5 pr-10 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                        <button type="button" onclick="const inp=document.getElementById('create-user-pass'); inp.type=inp.type==='password'?'text':'password';"
                                class="absolute inset-y-0 right-3 flex items-center text-slate-500 hover:text-slate-800 text-xs cursor-pointer">👁️</button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Role Akun *</label>
                    <select name="role" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-orange-500 focus:outline-none">
                        <option value="user" {{ $defaultRole === 'user' ? 'selected' : '' }}>🎓 Mahasiswa (User Biasa)</option>
                        <option value="super_admin" {{ $defaultRole === 'super_admin' ? 'selected' : '' }}>🛡️ Super Admin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status Akun *</label>
                    <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-orange-500 focus:outline-none">
                        <option value="active">✅ Active</option>
                        <option value="suspended">⛔ Suspended</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 flex items-center justify-end gap-3">
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white text-xs font-extrabold shadow-md transition cursor-pointer">
                    Simpan & Buat Akun
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('create-avatar-input')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const preview = document.getElementById('create-avatar-preview');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
        document.getElementById('create-avatar-fallback').classList.add('hidden');
    });
    document.getElementById('create-cover-input')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        const preview = document.getElementById('create-cover-preview');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    });
</script>
@endpush