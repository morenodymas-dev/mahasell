<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Models\CodLocation;
use App\Models\Order;
use App\Models\Product;
use App\Models\Report;
use App\Notifications\OrderStatusNotification;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function buyerOrders()
    {
        $orders = Order::with(['store', 'items.product'])
            ->where('buyer_id', auth()->id())
            ->latest()
            ->get();

        return view('orders.buyer_index', compact('orders'));
    }

    public function sellerOrders()
    {
        $store = auth()->user()->store;
        if (!$store) {
            return redirect()->route('seller.store.index')->with('error', 'Anda belum memiliki toko.');
        }

        $orders = Order::with(['buyer', 'items.product'])
            ->where('store_id', $store->id)
            ->latest()
            ->get();

        return view('orders.seller_index', compact('orders'));
    }

    public function store(StoreOrderRequest $request, Product $product)
    {
        if ($product->store->user_id === auth()->id()) {
            return back()->with('error', 'Tidak bisa membeli produk sendiri.');
        }

        if ($product->stock < $request->quantity || $product->status !== 'active') {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $order = $this->orderService->createOrder(
            auth()->id(),
            $product,
            $request->quantity
        );

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan COD berhasil diajukan!');
    }

    public function show(Order $order)
    {
        $isBuyer = $order->buyer_id === auth()->id();
        $isSeller = $order->store->user_id === auth()->id();
        $isAdmin = in_array(auth()->user()->role, ['admin', 'super_admin']);

        if (!$isBuyer && !$isSeller && !$isAdmin) {
            abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
        }

        $order->load(['buyer', 'store.user', 'items.product', 'codLocations.proposer', 'messages.sender', 'review', 'histories.changer']);

        return view('orders.show', compact('order', 'isBuyer', 'isSeller'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:accepted,rejected,cancelled',
            'cancel_reason' => 'nullable|string|max:500',
        ]);

        $isBuyer = $order->buyer_id === auth()->id();
        $isSeller = $order->store->user_id === auth()->id();

        if (!$isBuyer && !$isSeller) {
            abort(403);
        }

        DB::transaction(function () use ($request, $order) {
            $oldStatus = $order->status;

            if (in_array($request->status, ['rejected', 'cancelled']) && !in_array($oldStatus, ['rejected', 'cancelled', 'completed'])) {
                foreach ($order->items as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->quantity);
                        if ($item->product->status === 'sold_out') {
                            $item->product->update(['status' => 'active']);
                        }
                    }
                }
            }

            $order->update([
                'status' => $request->status,
                'cancel_reason' => $request->cancel_reason,
            ]);

            $this->orderService->logStatusChange($order, auth()->id(), $oldStatus, $request->status, $request->cancel_reason);
        });

        $recipient = $isBuyer ? $order->store->user : $order->buyer;
        $recipient->notify(new OrderStatusNotification(
            $order,
            "📦 Status pesanan {$order->order_number} diperbarui menjadi: " . strtoupper($request->status)
        ));

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    public function proposeCod(Request $request, Order $order)
    {
        $request->validate([
            'location_name' => 'required|string|max:200',
            'meeting_time' => 'required|date',
            'notes' => 'nullable|string|max:500',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        CodLocation::create([
            'order_id' => $order->id,
            'proposed_by' => auth()->id(),
            'location_name' => $request->location_name,
            'notes' => $request->notes,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'meeting_time' => $request->meeting_time,
            'status' => 'proposed',
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => 'cod_proposed']);
        $this->orderService->logStatusChange($order, auth()->id(), $oldStatus, 'cod_proposed', 'Usulan titik COD: ' . $request->location_name);

        $recipient = ($order->buyer_id === auth()->id()) ? $order->store->user : $order->buyer;
        $recipient->notify(new OrderStatusNotification(
            $order,
            "📍 Usulan titik temu COD baru untuk {$order->order_number}: {$request->location_name}"
        ));

        return back()->with('success', 'Usulan titik temu COD berhasil dikirim!');
    }

    public function agreeCod(CodLocation $codLocation)
    {
        $order = $codLocation->order;
        $codLocation->update(['status' => 'agreed']);
        $oldStatus = $order->status;
        $order->update(['status' => 'cod_agreed']);
        $this->orderService->logStatusChange($order, auth()->id(), $oldStatus, 'cod_agreed', 'Titik COD disepakati: ' . $codLocation->location_name);

        $recipient = ($order->buyer_id === auth()->id()) ? $order->store->user : $order->buyer;
        $recipient->notify(new OrderStatusNotification(
            $order,
            "✅ Titik temu COD {$order->order_number} telah disepakati!"
        ));

        return back()->with('success', 'Titik temu COD telah disepakati!');
    }

    // Konfirmasi selesai COD oleh masing-masing pihak (tanpa upload bukti bayar)
    public function confirmComplete(Order $order)
    {
        $isBuyer = $order->buyer_id === auth()->id();
        $isSeller = $order->store->user_id === auth()->id();

        if (!$isBuyer && !$isSeller) {
            abort(403);
        }

        if ($isBuyer) {
            $order->buyer_confirmed = true;
        } else {
            $order->seller_confirmed = true;
        }

        $oldStatus = $order->status;

        if ($order->buyer_confirmed && $order->seller_confirmed) {
            $order->status = 'completed';
            $this->orderService->logStatusChange($order, auth()->id(), $oldStatus, 'completed', 'Transaksi COD selesai & dikonfirmasi kedua pihak.');
        } else {
            $order->status = 'completed_pending_confirmation';
            $this->orderService->logStatusChange($order, auth()->id(), $oldStatus, 'completed_pending_confirmation', 'Menunggu konfirmasi pihak lawan.');
        }

        $order->save();

        return back()->with('success', 'Konfirmasi penyelesaian COD berhasil dicatat!');
    }

    public function reportOrder(Request $request, Order $order)
    {
        $request->validate([
            'reason' => 'required|string|max:150',
            'description' => 'required|string|max:1000',
        ]);

        $reportedUserId = ($order->buyer_id === auth()->id()) ? $order->store->user_id : $order->buyer_id;

        Report::create([
            'reporter_id' => auth()->id(),
            'order_id' => $order->id,
            'reported_user_id' => $reportedUserId,
            'reason' => $request->reason,
            'description' => $request->description,
        ]);

        return back()->with('success', 'Laporan sengketa telah dikirim ke Admin.');
    }
}