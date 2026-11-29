<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Mahasell</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-50 flex flex-col justify-center py-8 px-4">

    <div class="max-w-md w-full mx-auto space-y-5">
        <!-- Tombol Kembali ke Beranda -->
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-orange-600 bg-white px-3.5 py-2 rounded-full border border-slate-200 shadow-sm transition">
                <span>←</span>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <!-- Kartu Login -->
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200/80 p-6 sm:p-8 space-y-6">
            <div class="text-center space-y-2">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-orange-500 via-pink-500 to-purple-600 text-white font-black text-lg flex items-center justify-center mx-auto shadow-md">
                    MS
                </div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-900">Masuk ke Mahasell</h1>
                <p class="text-xs text-slate-500">Marketplace & Danusan Mahasiswa Kampus</p>
            </div>

            <!-- Alert Notifikasi Error -->
            @if ($errors->any())
                <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1.5">
                    @foreach ($errors->all() as $error)
                        <p class="font-bold flex items-start gap-1.5">
                            <span>⚠️</span>
                            <span>{{ $error }}</span>
                        </p>
                    @endforeach
                    @if(str_contains(implode(' ', $errors->all()), 'belum terdaftar'))
                        <div class="pt-1">
                            <a href="{{ route('register') }}" class="inline-block px-3 py-1 rounded-lg bg-rose-600 text-white font-bold text-[11px] hover:bg-rose-700">
                                Buat Akun Baru Sekarang →
                            </a>
                        </div>
                    @endif
                </div>
            @endif

            @if (session('status'))
                <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-bold">
                    ✅ {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 mb-1">Email Mahasiswa / Pribadi</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@email.com"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 focus:outline-none">
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="block text-xs font-bold text-slate-700">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-[11px] font-bold text-orange-600 hover:underline">
                                Lupa password?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <input id="password" type="password" name="password" required
                               placeholder="••••••••"
                               class="w-full rounded-xl border border-slate-300 pl-3.5 pr-10 py-2.5 text-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 focus:outline-none">
                        <button type="button" onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                title="Lihat/Sembunyikan Password">
                            <svg class="w-4 h-4 eye-open" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg class="w-4 h-4 eye-closed hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center">
                    <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-orange-600 focus:ring-orange-500">
                    <label for="remember_me" class="ml-2 text-xs text-slate-600 font-medium">Ingat saya di perangkat ini</label>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-xl bg-gradient-to-r from-orange-500 to-pink-600 hover:opacity-95 text-white font-extrabold text-sm shadow-md shadow-orange-500/20 transition cursor-pointer">
                    Masuk Sekarang
                </button>
            </form>

            <!-- Ajakan Registrasi -->
            <div class="pt-4 border-t border-slate-100 text-center space-y-2">
                <p class="text-xs text-slate-500">Belum punya akun Mahasell?</p>
                <a href="{{ route('register') }}"
                   class="block w-full py-2.5 rounded-xl bg-orange-50 hover:bg-orange-100 text-orange-600 font-extrabold text-xs border border-orange-200 transition">
                    Daftar Akun Baru
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const eyeOpen = btn.querySelector('.eye-open');
            const eyeClosed = btn.querySelector('.eye-closed');
            if (input.type === 'password') {
                input.type = 'text';
                eyeOpen.classList.add('hidden');
                eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeOpen.classList.remove('hidden');
                eyeClosed.classList.add('hidden');
            }
        }
    </script>

</body>
</html>