@extends('layouts.mahasell')

@section('title', 'Detail Pengguna - Admin')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
    <div class="flex justify-between items-center border-b pb-3">
        <h1 class="text-lg font-extrabold text-slate-900">Detail Informasi Pengguna</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-xs text-blue-600 hover:underline font-bold">&larr; Kembali ke Panel Admin</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
        <div class="bg-slate-50 p-4 rounded-xl">
            <p class="text-xs text-slate-400 font-bold uppercase">Nama Lengkap</p>
            <p class="font-extrabold text-slate-900 mt-1">{{ $user->name }}</p>
        </div>
        <div class="bg-slate-50 p-4 rounded-xl">
            <p class="text-xs text-slate-400 font-bold uppercase">Email</p>
            <p class="font-bold text-slate-900 mt-1">{{ $user->email }}</p>
        </div>
        <div class="bg-slate-50 p-4 rounded-xl">
            <p class="text-xs text-slate-400 font-bold uppercase">No. HP / WhatsApp</p>
            <p class="font-bold text-slate-900 mt-1">{{ $user->phone ?? 'Belum diisi' }}</p>
        </div>
        <div class="bg-slate-50 p-4 rounded-xl">
            <p class="text-xs text-slate-400 font-bold uppercase">Status Akun</p>
            <p class="font-extrabold uppercase mt-1 {{ $user->status === 'suspended' ? 'text-red-600' : 'text-emerald-600' }}">{{ $user->status }}</p>
        </div>
    </div>

    <div class="pt-3 flex gap-3">
        <a href="mailto:{{ $user->email }}" class="bg-indigo-600 text-white text-xs font-bold px-4 py-2 rounded-xl">✉️ Kirim Email ke Pengguna</a>
        <a href="{{ route('admin.users.edit', $user) }}" class="bg-blue-600 text-white text-xs font-bold px-4 py-2 rounded-xl">✏️ Edit Data Pengguna</a>
    </div>
</div>
@endsection