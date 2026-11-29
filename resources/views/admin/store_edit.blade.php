@extends('layouts.mahasell')

@section('title', 'Edit Lapak (Super Admin) - Mahasell')

@section('content')
<div class="max-w-2xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-orange-600 bg-white px-4 py-2 rounded-full border border-slate-200 shadow-sm transition">
            <span>←</span>
            <span>Kembali ke Panel Admin</span>
        </a>
        <span class="text-xs font-extrabold text-orange-700 bg-orange-100 px-3 py-1 rounded-full">
            🏪 Kelola Lapak Penjual
        </span>
    </div>

    <form action="{{ route('admin.stores.update', $store->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-slate-200 space-y-5">
        @csrf
        @method('PUT')
        <input type="hidden" name="remove_logo" id="admin-remove-logo" value="0">

        <div class="flex flex-col sm:flex-row items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200">
            <img id="admin-store-logo-preview" src="{{ $store->logo ? asset('storage/' . $store->logo) : '' }}"
                 class="w-20 h-20 rounded-2xl object-cover border bg-white {{ $store->logo ? '' : 'hidden' }}">
            <div id="admin-store-logo-fallback" class="w-20 h-20 rounded-2xl bg-orange-100 text-orange-600 font-black text-2xl flex items-center justify-center {{ $store->logo ? 'hidden' : '' }}">
                {{ strtoupper(substr($store->name, 0, 1)) }}
            </div>

            <div class="space-y-2 flex-1 text-center sm:text-left">
                <p class="text-xs font-extrabold text-slate-800">Logo / Foto Profil Lapak</p>
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                    <label for="admin-store-logo-input" class="cursor-pointer px-3.5 py-1.5 rounded-xl bg-white border border-slate-300 text-xs font-bold text-slate-700 hover:bg-orange-50 transition">
                        Perbarui
                    </label>
                    @if($store->logo)
                        <button type="button" id="btn-del-store-logo" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition cursor-pointer">
                            Hapus
                        </button>
                    @endif
                    <input type="file" id="admin-store-logo-input" name="logo" accept="image/*" class="hidden">
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lapak *</label>
                <input type="text" name="name" value="{{ old('name', $store->name) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Status Lapak *</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-orange-500 focus:outline-none">
                    <option value="active" {{ old('status', $store->status ?? 'active') === 'active' ? 'selected' : '' }}>✅ Active (Lapak Aktif)</option>
                    <option value="suspended" {{ old('status', $store->status ?? 'active') === 'suspended' ? 'selected' : '' }}>⛔ Suspended (Tangguhkan Lapak)</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Area Kampus / Wilayah COD *</label>
            <input type="text" name="area_name" value="{{ old('area_name', $store->area_name) }}" required
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">
        </div>

        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lapak</label>
            <textarea name="description" rows="3" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:outline-none">{{ old('description', $store->description) }}</textarea>
        </div>

        <div class="p-3.5 rounded-2xl bg-purple-50 border border-purple-200 space-y-2">
            <label class="flex items-center gap-2 text-xs font-bold text-purple-900 cursor-pointer">
                <input type="checkbox" name="is_danusan" value="1" {{ old('is_danusan', $store->is_danusan) ? 'checked' : '' }} class="rounded text-purple-600">
                Lapak Danusan / Organisasi Kampus
            </label>
            <input type="text" name="danusan_purpose" value="{{ old('danusan_purpose', $store->danusan_purpose) }}" placeholder="Tujuan dana kegiatan..."
                   class="w-full rounded-xl border border-purple-200 bg-white px-3 py-2 text-xs">
        </div>

        <div class="pt-2 flex items-center justify-end gap-3">
            <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-orange-500 to-pink-600 text-white text-xs font-extrabold shadow-md cursor-pointer">
                Simpan Perubahan Lapak
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const logoInp = document.getElementById('admin-store-logo-input');
    const logoPrev = document.getElementById('admin-store-logo-preview');
    const logoFall = document.getElementById('admin-store-logo-fallback');

    logoInp?.addEventListener('change', function (e) {
        const f = e.target.files[0];
        if (!f) return;
        document.getElementById('admin-remove-logo').value = '0';
        logoPrev.src = URL.createObjectURL(f);
        logoPrev.classList.remove('hidden');
        logoFall?.classList.add('hidden');
    });

    document.getElementById('btn-del-store-logo')?.addEventListener('click', function () {
        document.getElementById('admin-remove-logo').value = '1';
        logoInp.value = '';
        logoPrev.classList.add('hidden');
        logoFall?.classList.remove('hidden');
        this.style.display = 'none';
    });
</script>
@endpush