@extends('layouts.mahasell')

@section('title', 'Kelola Tim Admin (Super Admin) - Mahasell')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900">👑 Manajemen Tim Admin (Super Admin)</h1>
            <p class="text-xs text-slate-500">Tambah akun moderator baru, pantau aktivitas, atau tangguhkan akses admin.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs text-blue-600 hover:underline font-bold">&larr; Kembali ke Panel Admin</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Form Tambah Admin -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 h-fit">
            <h2 class="text-base font-extrabold text-slate-900 mb-4">+ Tambah Admin Baru</h2>
            <form action="{{ route('superadmin.store') }}" method="POST" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" required class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" required class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">No. HP</label>
                    <input type="text" name="phone" class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password *</label>
                    <input type="password" name="password" required class="w-full rounded-xl border-slate-300">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Password *</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-xl border-slate-300">
                </div>
                <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-2.5 rounded-xl shadow-sm">
                    Buat Akun Admin
                </button>
            </form>
        </div>

        <!-- Daftar Admin + CRUD Lengkap -->
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <h2 class="text-base font-extrabold text-slate-900 mb-4">Daftar Akun Admin ({{ $admins->count() }})</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b-2 border-slate-100 text-slate-500 uppercase">
                            <th class="py-2.5 px-2">Nama Admin</th>
                            <th class="py-2.5 px-2">Email</th>
                            <th class="py-2.5 px-2">Status</th>
                            <th class="py-2.5 px-2 text-right">Aksi CRUD</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($admins as $adm)
                        <tr class="hover:bg-slate-50">
                            <td class="py-3 px-2 font-extrabold text-slate-900">{{ $adm->name }}</td>
                            <td class="py-3 px-2 font-mono text-slate-600">{{ $adm->email }}</td>
                            <td class="py-3 px-2">
                                <span class="px-2.5 py-0.5 rounded-full font-bold uppercase text-[10px] {{ $adm->status === 'suspended' ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $adm->status }}
                                </span>
                            </td>
                            <td class="py-3 px-2 text-right">
                                <div class="inline-flex flex-wrap justify-end gap-1.5">
                                    <a href="{{ route('superadmin.admins.show', $adm) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-2.5 py-1 rounded-lg">Detail</a>
                                    <a href="{{ route('superadmin.admins.edit', $adm) }}" class="bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold px-2.5 py-1 rounded-lg">Edit</a>

                                    <form action="{{ route('superadmin.admins.suspend', $adm) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="font-bold px-2.5 py-1 rounded-lg {{ $adm->status === 'suspended' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">
                                            {{ $adm->status === 'suspended' ? 'Aktifkan' : 'Suspend' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('superadmin.admins.destroy', $adm) }}" method="POST" class="inline" onsubmit="return confirm('Hapus permanen akun admin ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-100 hover:bg-red-200 text-red-700 font-bold px-2.5 py-1 rounded-lg">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="py-6 text-center text-slate-400">Belum ada akun admin tambahan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection