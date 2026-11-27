<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Order;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Jika Admin / Super Admin, arahkan langsung ke Panel Admin
        if (in_array($user->role, ['admin', 'super_admin'])) {
            return redirect()->route('admin.dashboard');
        }

        $buyerOrders = Order::with(['store', 'items'])
            ->where('buyer_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        $sellerOrders = collect();
        if ($user->store) {
            $sellerOrders = Order::with(['buyer', 'items'])
                ->where('store_id', $user->store->id)
                ->latest()
                ->take(5)
                ->get();
        }

        $conversationsCount = Conversation::where('buyer_id', $user->id)
            ->when($user->store, fn($q) => $q->orWhere('store_id', $user->store->id))
            ->count();

        $unreadNotifications = $user->unreadNotifications;

        return view('dashboard', compact('user', 'buyerOrders', 'sellerOrders', 'conversationsCount', 'unreadNotifications'));
    }
}