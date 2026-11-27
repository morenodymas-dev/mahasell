@extends('layouts.mahasell')

@section('title', 'Edit Pengguna (Admin) - Mahasell')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
    <div class="flex justify-between items-center border-b pb-3 mb-4">
        <h1 class="text-lg font-extrabold text-slate-900">✏️ Edit Data Pengguna</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-xs text-blue-600 hover:underline font-bold">&larr; Batal</a>
    </div>

    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-4 text-sm">
        @csrf @method('PUT')
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border-slate-300">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border-slate-300">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor HP / WhatsApp</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-xl border-slate-300">
        </div>
        <div>
            <label class="block text-xs font-bold text-slate-700 mb-1">Status Akun</label>
            <select name="status" class="w-full rounded-xl border-slate-300">
                <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="suspended" {{ $user->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
        </div>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl">Simpan Perubahan Pengguna</button>
    </form>
</div>
@endsection