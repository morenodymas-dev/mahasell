@extends('layouts.mahasell')

@section('title', 'Super Admin - Kelola Tim Admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-extrabold text-gray-900">👑 Manajemen Super Admin</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-blue-600 hover:underline">&larr; Kembali ke Panel Moderasi</a>
    </div>

    <!-- Form Tambah Admin Baru -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h2 class="text-base font-bold text-gray-900 mb-3">Tambah Akun Admin Operasional</h2>
        <form action="{{ route('superadmin.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            @csrf
            <input type="text" name="name" required placeholder="Nama Admin" class="rounded-lg border-gray-300 text-sm">
            <input type="email" name="email" required placeholder="Email Admin" class="rounded-lg border-gray-300 text-sm">
            <input type="password" name="password" required placeholder="Password (min 8 karakter)" class="rounded-lg border-gray-300 text-sm">
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-lg text-sm py-2">
                + Buat Admin
            </button>
        </form>
    </div>

    <!-- Daftar Admin & Super Admin -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h2 class="text-base font-bold text-gray-900 mb-3">Daftar Pengelola Platform</h2>
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="border-b text-xs text-gray-500 uppercase">
                    <th class="py-2">Nama</th>
                    <th class="py-2">Email</th>
                    <th class="py-2">Role</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($admins as $adm)
                <tr>
                    <td class="py-3 font-semibold">{{ $adm->name }}</td>
                    <td class="py-3 text-gray-600">{{ $adm->email }}</td>
                    <td class="py-3">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase {{ $adm->role === 'super_admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $adm->role }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection