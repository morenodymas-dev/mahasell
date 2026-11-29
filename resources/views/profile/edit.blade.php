@extends('layouts.mahasell')

@section('title', 'Edit Profil - Mahasell')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    <div class="flex items-center gap-2 bg-white p-1.5 rounded-2xl border border-slate-200 shadow-sm text-xs font-bold">
        <a href="{{ route('profile.show') }}" class="flex-1 text-center py-2 rounded-xl text-slate-600 hover:bg-slate-100 transition">👤 Detail Profil</a>
        <a href="{{ route('profile.edit') }}" class="flex-1 text-center py-2 rounded-xl bg-gradient-to-r from-orange-500 to-pink-600 text-white shadow-sm">✏️ Edit Profil</a>
        <a href="{{ route('profile.security') }}" class="flex-1 text-center py-2 rounded-xl text-slate-600 hover:bg-slate-100 transition">🔒 Keamanan Akun</a>
    </div>

    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-slate-200">
        <h2 class="text-lg font-extrabold text-slate-900">Edit Data Profil</h2>
        <p class="text-xs text-slate-500 mt-0.5 mb-6">Perbarui atau hapus foto sampul, foto profil, nama, dan nomor WhatsApp aktif.</p>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PATCH')
            <input type="hidden" name="email" value="{{ $user->email }}">
            <input type="hidden" name="remove_cover" id="remove-cover-flag" value="0">
            <input type="hidden" name="remove_avatar" id="remove-avatar-flag" value="0">

            <!-- Foto Sampul -->
            <div class="space-y-2">
                <label class="block text-xs font-extrabold text-slate-800"></label>
                <div class="relative h-32 sm:h-36 rounded-2xl overflow-hidden bg-gradient-to-r from-orange-500 via-pink-500 to-purple-700 border border-slate-200">
                    <img id="cover-preview" src="{{ $user->cover ? asset('storage/' . $user->cover) : '' }}" alt="Preview Sampul"
                         class="w-full h-full object-cover {{ $user->cover ? '' : 'hidden' }}">
                    <div class="absolute bottom-3 right-3 flex items-center gap-2">
                        @if($user->cover)
                            <button type="button" id="btn-remove-cover"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-rose-600/90 hover:bg-rose-700 text-white text-xs font-bold transition cursor-pointer">
                                Hapus
                            </button>
                        @endif
                        <label for="cover-input"
                               class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-black/55 hover:bg-black/75 backdrop-blur text-white text-xs font-bold border border-white/25 transition">
                            Perbarui
                        </label>
                    </div>
                    <input type="file" id="cover-input" name="cover" accept="image/png,image/jpeg,image/webp" class="hidden">
                </div>
                @error('cover') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Foto Profil -->
            <div class="flex flex-col sm:flex-row items-center gap-5 p-4 bg-slate-50 rounded-2xl border border-slate-200">
                <div class="relative shrink-0">
                    <img id="avatar-preview" src="{{ $user->avatar ? asset('storage/' . $user->avatar) : '' }}" alt="Preview PP"
                         class="w-24 h-24 rounded-2xl object-cover border-4 border-white shadow-md bg-white {{ $user->avatar ? '' : 'hidden' }}">
                    <div id="avatar-fallback"
                         class="w-24 h-24 rounded-2xl bg-gradient-to-tr from-orange-500 to-purple-600 text-white font-extrabold text-3xl flex items-center justify-center border-4 border-white shadow-md {{ $user->avatar ? 'hidden' : '' }}">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>

                <div class="text-center sm:text-left space-y-2 flex-1">
                    <label class="block text-xs font-extrabold text-slate-800">Foto Profil</label>
                    <p class="text-[11px] text-slate-500">Format JPG, PNG, atau WEBP (maksimal 2MB).</p>

                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 pt-1">
                        <label for="avatar-input" class="cursor-pointer bg-white hover:bg-orange-50 text-slate-800 hover:text-orange-600 border border-slate-300 font-bold text-xs px-4 py-2 rounded-xl shadow-sm transition">
                            Perbarui
                        </label>
                        @if($user->avatar)
                            <button type="button" id="btn-remove-avatar"
                                    class="bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold text-xs px-3.5 py-2 rounded-xl transition cursor-pointer">
                                Hapus
                            </button>
                        @endif
                        <input type="file" id="avatar-input" name="avatar" accept="image/png,image/jpeg,image/webp" class="hidden">
                        <span id="avatar-filename" class="text-[11px] text-slate-500 truncate max-w-[180px]"></span>
                    </div>
                    @error('avatar') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nomor HP / WhatsApp Aktif</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
                @error('phone') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="pt-2 flex items-center justify-end gap-3">
                <a href="{{ route('profile.show') }}" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-100 transition">Batal</a>
                <button type="submit" class="bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white font-bold px-6 py-2.5 rounded-xl text-xs shadow-sm transition cursor-pointer">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const avatarInput = document.getElementById('avatar-input');
    const avatarPreview = document.getElementById('avatar-preview');
    const avatarFallback = document.getElementById('avatar-fallback');
    const avatarFilename = document.getElementById('avatar-filename');

    avatarInput?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        document.getElementById('remove-avatar-flag').value = '0';
        avatarFilename.textContent = file.name;
        avatarPreview.src = URL.createObjectURL(file);
        avatarPreview.classList.remove('hidden');
        avatarFallback?.classList.add('hidden');
    });

    document.getElementById('btn-remove-avatar')?.addEventListener('click', function () {
        document.getElementById('remove-avatar-flag').value = '1';
        avatarInput.value = '';
        avatarPreview.classList.add('hidden');
        avatarFallback?.classList.remove('hidden');
        this.style.display = 'none';
    });

    const coverInput = document.getElementById('cover-input');
    const coverPreview = document.getElementById('cover-preview');

    coverInput?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (!file) return;
        document.getElementById('remove-cover-flag').value = '0';
        coverPreview.src = URL.createObjectURL(file);
        coverPreview.classList.remove('hidden');
    });

    document.getElementById('btn-remove-cover')?.addEventListener('click', function () {
        document.getElementById('remove-cover-flag').value = '1';
        coverInput.value = '';
        coverPreview.classList.add('hidden');
        this.style.display = 'none';
    });
</script>
@endpush