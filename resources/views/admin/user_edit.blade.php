@extends('layouts.mahasell')

@section('title', 'Edit Akun - Super Admin')

@section('content')
<div class="max-w-3xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-orange-600 bg-white px-4 py-2 rounded-full border border-slate-200 shadow-sm transition">
            <span>←</span>
            <span>Kembali ke Panel Admin</span>
        </a>
        <span class="text-xs font-extrabold text-purple-700 bg-purple-100 px-3 py-1 rounded-full">
            🛡️ Mode Edit Lengkap
        </span>
    </div>

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-2xl text-xs font-semibold">
            <ul class="list-disc pl-4 space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        @csrf
        @method('PUT')
        <input type="hidden" name="remove_cover" id="admin-remove-cover" value="0">
        <input type="hidden" name="remove_avatar" id="admin-remove-avatar" value="0">

        <!-- Banner Sampul -->
        <div class="relative z-0 h-36 sm:h-44 bg-gradient-to-r from-orange-500 via-pink-500 to-purple-700">
            <img id="admin-cover-preview" src="{{ $user->cover ? asset('storage/' . $user->cover) : '' }}" alt="Cover User"
                 class="w-full h-full object-cover {{ $user->cover ? '' : 'hidden' }}">

            <div class="absolute top-3.5 right-3.5 z-20 flex items-center gap-2">
                <button type="button" id="btn-admin-del-cover"
                        class="{{ $user->cover ? 'inline-flex' : 'hidden' }} items-center gap-1 px-3 py-1.5 rounded-full bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow transition cursor-pointer">
                    Hapus
                </button>
                <label for="admin-cover-input"
                       class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-black/55 hover:bg-black/75 backdrop-blur text-white text-xs font-bold border border-white/25 transition">
                    Perbarui
                </label>
            </div>
            <input type="file" id="admin-cover-input" name="cover" accept="image/*" class="hidden">
        </div>

        <div class="relative z-10 px-5 sm:px-8 pb-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 -mt-12 sm:-mt-14">
                <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                    <div class="relative w-24 h-24 sm:w-28 sm:h-28 rounded-3xl bg-white p-1.5 shadow-md shrink-0">
                        <img id="admin-avatar-preview" src="{{ $user->avatar ? asset('storage/' . $user->avatar) : '' }}" alt="Avatar"
                             class="w-full h-full rounded-2xl object-cover {{ $user->avatar ? '' : 'hidden' }}">
                        <div id="admin-avatar-fallback"
                             class="w-full h-full rounded-2xl bg-gradient-to-tr from-orange-500 to-purple-600 text-white font-black text-3xl flex items-center justify-center {{ $user->avatar ? 'hidden' : '' }}">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <label for="admin-avatar-input"
                               class="absolute -bottom-1.5 -right-1.5 cursor-pointer w-8 h-8 rounded-full bg-slate-900 hover:bg-orange-600 text-white flex items-center justify-center text-xs shadow transition"
                               title="Ganti Foto Profil">
                            📷
                        </label>
                        <input type="file" id="admin-avatar-input" name="avatar" accept="image/*" class="hidden">
                    </div>

                    <div class="sm:pb-1 space-y-1">
                        <h1 class="text-lg sm:text-2xl font-black text-slate-900">{{ $user->name }}</h1>
                        <p class="text-xs text-slate-500">ID #{{ $user->id }} • Bergabung {{ $user->created_at->translatedFormat('d F Y') }}</p>
                        <button type="button" id="btn-admin-del-avatar"
                                class="{{ $user->avatar ? 'inline-flex' : 'hidden' }} items-center gap-1 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-bold transition cursor-pointer">
                            Hapus
                        </button>
                    </div>
                </div>

                <span class="self-start sm:self-end px-3 py-1 rounded-full text-xs font-extrabold uppercase {{ $user->status === 'suspended' ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                    Status: {{ $user->status }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru (Opsional)</label>
                    <div class="relative">
                        <input type="password" id="admin-user-pass" name="password" placeholder="Kosongkan jika tidak diubah"
                               class="w-full rounded-xl border border-slate-300 pl-3.5 pr-10 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                        <button type="button" onclick="const inp=document.getElementById('admin-user-pass'); inp.type=inp.type==='password'?'text':'password';"
                                class="absolute inset-y-0 right-3 flex items-center text-slate-500 hover:text-slate-800 text-xs cursor-pointer">👁️</button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="0812xxxxxxxx"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Role Akun *</label>
                    <select name="role" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-orange-500 focus:outline-none">
                        <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>🎓 Mahasiswa (User)</option>
                        <option value="super_admin" {{ old('role', $user->role) === 'super_admin' ? 'selected' : '' }}>🛡️ Super Admin</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status Akun *</label>
                    <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-orange-500 focus:outline-none">
                        <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>✅ Active (Aktif Normal)</option>
                        <option value="suspended" {{ old('status', $user->status) === 'suspended' ? 'selected' : '' }}>⛔ Suspended (Tangguhkan Akun)</option>
                    </select>
                </div>
            </div>

            <div class="pt-3 flex items-center justify-end gap-3">
                <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white text-xs font-extrabold shadow-md transition cursor-pointer">
                    Simpan Semua Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const avInput = document.getElementById('admin-avatar-input');
    const avPrev = document.getElementById('admin-avatar-preview');
    const avFall = document.getElementById('admin-avatar-fallback');
    const btnDelAv = document.getElementById('btn-admin-del-avatar');

    avInput?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        document.getElementById('admin-remove-avatar').value = '0';
        avPrev.src = URL.createObjectURL(file);
        avPrev.classList.remove('hidden');
        avFall?.classList.add('hidden');
        btnDelAv?.classList.remove('hidden');
        btnDelAv?.classList.add('inline-flex');
    });

    btnDelAv?.addEventListener('click', function () {
        document.getElementById('admin-remove-avatar').value = '1';
        avInput.value = '';
        avPrev.classList.add('hidden');
        avFall?.classList.remove('hidden');
        this.classList.add('hidden');
        this.classList.remove('inline-flex');
    });

    const covInput = document.getElementById('admin-cover-input');
    const covPrev = document.getElementById('admin-cover-preview');
    const btnDelCov = document.getElementById('btn-admin-del-cover');

    covInput?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        document.getElementById('admin-remove-cover').value = '0';
        covPrev.src = URL.createObjectURL(file);
        covPrev.classList.remove('hidden');
        btnDelCov?.classList.remove('hidden');
        btnDelCov?.classList.add('inline-flex');
    });

    btnDelCov?.addEventListener('click', function () {
        document.getElementById('admin-remove-cover').value = '1';
        covInput.value = '';
        covPrev.classList.add('hidden');
        this.classList.add('hidden');
        this.classList.remove('inline-flex');
    });
</script>
@endpush