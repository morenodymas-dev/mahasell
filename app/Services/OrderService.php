<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Notifications\OrderStatusNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderService
{
    public function createOrder(int $buyerId, Product $product, int $quantity): Order
    {
        return DB::transaction(function () use ($buyerId, $product, $quantity) {
            $subtotal = $product->price * $quantity;

            $order = Order::create([
                'order_number' => 'MHS-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                'buyer_id' => $buyerId,
                'store_id' => $product->store_id,
                'total_price' => $subtotal,
                'status' => 'pending',
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name_snapshot' => $product->name,
                'price_snapshot' => $product->price,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ]);

            $product->decrement('stock', $quantity);
            if ($product->fresh()->stock <= 0) {
                $product->update(['status' => 'sold_out']);
            }

            $this->logStatusChange($order, $buyerId, null, 'pending', 'Pesanan COD diajukan oleh pembeli.');

            // Kirim notifikasi ke penjual
            $product->store->user->notify(new OrderStatusNotification(
                $order,
                "📦 Pesanan COD baru ({$order->order_number}) untuk produk {$product->name}!"
            ));

            return $order;
        });
    }

    public function logStatusChange(Order $order, int $userId, ?string $oldStatus, string $newStatus, ?string $notes = null): void
    {
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'changed_by' => $userId,
            'old_status' => $oldStatus,
            'new_status' => $newStatus,
            'notes' => $notes,
        ]);
    }
}