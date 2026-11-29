<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Otomatis logout paksa jika akun user di-suspend oleh Super Admin saat sedang login
        View::composer('*', function () {
            if (Auth::check() && Auth::user()->status === 'suspended') {
                Auth::logout();
                request()->session()->invalidate();
                request()->session()->regenerateToken();
                redirect()->route('login')->withErrors([
                    'email' => 'Akun Anda telah ditangguhkan oleh Super Admin.',
                ])->send();
                exit;
            }
        });
    }
}