<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (in_array($user->role, ['admin', 'super_admin'])) {
            return redirect()->route('admin.dashboard');
        }

        $now = Carbon::now();

        // 1. Ringkasan Nominal Bulan Ini (Transaksi yang tidak dibatalkan/ditolak)
        $monthlyPurchaseTotal = Order::where('buyer_id', $user->id)
            ->whereNotIn('status', ['cancelled', 'rejected'])
            ->whereMonth('created_at', $now->month)
            ->whereYear('created_at', $now->year)
            ->sum('total_price');

        $monthlySalesTotal = 0;
        if ($user->store) {
            $monthlySalesTotal = Order::where('store_id', $user->store->id)
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->whereMonth('created_at', $now->month)
                ->whereYear('created_at', $now->year)
                ->sum('total_price');
        }

        // 2. Data Grafik 6 Bulan Terakhir (Penjualan vs Pembelian)
        $chartLabels = [];
        $salesSeries = [];
        $purchaseSeries = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $chartLabels[] = $date->translatedFormat('M Y');

            $purchaseSeries[] = (float) Order::where('buyer_id', $user->id)
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total_price');

            $salesSeries[] = $user->store
                ? (float) Order::where('store_id', $user->store->id)
                    ->whereNotIn('status', ['cancelled', 'rejected'])
                    ->whereMonth('created_at', $date->month)
                    ->whereYear('created_at', $date->year)
                    ->sum('total_price')
                : 0;
        }

        // 3. Riwayat Order Terbaru & Notifikasi
        $buyerOrders = Order::with(['store', 'items'])
            ->where('buyer_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $sellerOrders = $user->store
            ? Order::with(['buyer', 'items'])->where('store_id', $user->store->id)->latest()->take(5)->get()
            : collect();

        $conversationsCount = Conversation::where('buyer_id', $user->id)
            ->when($user->store, fn($q) => $q->orWhere('store_id', $user->store->id))
            ->count();

        $unreadNotifications = $user->unreadNotifications;

        return view('dashboard', compact(
            'user',
            'monthlyPurchaseTotal',
            'monthlySalesTotal',
            'chartLabels',
            'salesSeries',
            'purchaseSeries',
            'buyerOrders',
            'sellerOrders',
            'conversationsCount',
            'unreadNotifications'
        ));
    }
}