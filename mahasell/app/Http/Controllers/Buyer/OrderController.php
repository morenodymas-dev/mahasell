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

        // Validasi kesesuaian metode bayar dengan aturan toko
        $storeMethod = $product->store->payment_method_type;
        if ($storeMethod === 'prepaid_only' && $request->selected_payment_method !== 'prepaid_escrow') {
            return back()->with('error', 'Toko ini mewajibkan pembayaran di muka (Escrow).');
        }
        if ($storeMethod === 'cod_only' && $request->selected_payment_method !== 'cod_cash') {
            return back()->with('error', 'Toko ini hanya menerima pembayaran tunai saat COD.');
        }

        $order = $this->orderService->createOrder(
            auth()->id(),
            $product,
            $request->quantity,
            $request->selected_payment_method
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

    // Pembeli upload bukti pembayaran di muka (Escrow)
    public function uploadPaymentProof(Request $request, Order $order)
    {
        if ($order->buyer_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $path = $request->file('payment_proof')->store('payment_proofs', 'public');

        $order->update([
            'payment_proof' => $path,
            'payment_status' => 'held_in_escrow', // Dana tercatat masuk & ditahan sistem
        ]);

        $this->orderService->logStatusChange($order, auth()->id(), $order->status, $order->status, 'Pembeli mengunggah bukti pembayaran Escrow. Dana ditahan sistem.');

        $order->store->user->notify(new OrderStatusNotification(
            $order,
            "💰 Pembeli telah membayar Order {$order->order_number}. Dana ditahan sistem (Escrow), silakan lanjutkan COD!"
        ));

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Dana kini ditahan aman di sistem sampai barang diterima.');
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

        return back()->with('success', 'Usulan titik temu COD berhasil dikirim!');
    }

    public function agreeCod(CodLocation $codLocation)
    {
        $order = $codLocation->order;
        $codLocation->update(['status' => 'agreed']);
        $oldStatus = $order->status;
        $order->update(['status' => 'cod_agreed']);
        $this->orderService->logStatusChange($order, auth()->id(), $oldStatus, 'cod_agreed', 'Titik COD disepakati: ' . $codLocation->location_name);

        return back()->with('success', 'Titik temu COD telah disepakati!');
    }

    // Konfirmasi selesai + upload tanda bukti serah terima barang (wajib untuk Escrow)
    public function confirmComplete(Request $request, Order $order)
    {
        $isBuyer = $order->buyer_id === auth()->id();
        $isSeller = $order->store->user_id === auth()->id();

        if (!$isBuyer && !$isSeller) {
            abort(403);
        }

        // Jika metode bayar adalah Escrow (bayar di muka), wajib upload foto bukti serah terima barang
        if ($order->selected_payment_method === 'prepaid_escrow') {
            $request->validate([
                'handover_proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            ], [
                'handover_proof.required' => 'Untuk transaksi Escrow, wajib mengunggah foto tanda bukti serah terima barang!',
            ]);

            $proofPath = $request->file('handover_proof')->store('handover_proofs', 'public');

            if ($isBuyer) {
                $order->handover_proof_buyer = $proofPath;
            } else {
                $order->handover_proof_seller = $proofPath;
            }
        }

        if ($isBuyer) {
            $order->buyer_confirmed = true;
        } else {
            $order->seller_confirmed = true;
        }

        $oldStatus = $order->status;

        if ($order->buyer_confirmed && $order->seller_confirmed) {
            $order->status = 'completed';
            if ($order->selected_payment_method === 'prepaid_escrow') {
                $order->payment_status = 'released_to_seller';
            }
            $this->orderService->logStatusChange($order, auth()->id(), $oldStatus, 'completed', 'Transaksi selesai & dikonfirmasi kedua pihak.');
        } else {
            $order->status = 'completed_pending_confirmation';
            $this->orderService->logStatusChange($order, auth()->id(), $oldStatus, 'completed_pending_confirmation', 'Menunggu konfirmasi pihak lawan.');
        }

        $order->save();

        return back()->with('success', 'Konfirmasi & tanda bukti serah terima berhasil dicatat!');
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

        return back()->with('success', 'Laporan sengketa telah dikirim ke Admin beserta bukti transaksi.');
    }
}