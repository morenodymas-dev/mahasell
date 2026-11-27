<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Notifications\OrderStatusNotification;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    // Daftar semua percakapan masuk & keluar
    public function index()
    {
        $user = auth()->user();

        $conversations = Conversation::with(['buyer', 'store.user', 'product', 'messages' => fn($q) => $q->latest()])
            ->where('buyer_id', $user->id)
            ->when($user->store, fn($q) => $q->orWhere('store_id', $user->store->id))
            ->latest('updated_at')
            ->get();

        return view('chat.index', compact('conversations'));
    }

    // Mulai atau buka ruang chat dari halaman Detail Produk
    public function startFromProduct(Product $product)
    {
        if ($product->store->user_id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa mengirim chat ke toko sendiri.');
        }

        $conversation = Conversation::firstOrCreate(
            [
                'buyer_id' => auth()->id(),
                'store_id' => $product->store_id,
            ],
            [
                'product_id' => $product->id,
            ]
        );

        // Update produk terakhir yang ditanyakan
        $conversation->update(['product_id' => $product->id]);

        return redirect()->route('chat.show', $conversation);
    }

    // Tampilkan halaman ruang chat pra-order
    public function showConversation(Conversation $conversation)
    {
        $isBuyer = $conversation->buyer_id === auth()->id();
        $isSeller = $conversation->store->user_id === auth()->id();

        if (!$isBuyer && !$isSeller) {
            abort(403, 'Anda tidak memiliki akses ke percakapan ini.');
        }

        $conversation->load(['buyer', 'store.user', 'product', 'messages.sender']);

        return view('chat.show', compact('conversation', 'isBuyer'));
    }

    // Kirim pesan di ruang chat pra-order + kirim notifikasi
    public function sendMessage(Request $request, Conversation $conversation)
    {
        $isBuyer = $conversation->buyer_id === auth()->id();
        $isSeller = $conversation->store->user_id === auth()->id();

        if (!$isBuyer && !$isSeller) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => auth()->id(),
            'message' => $request->message,
        ]);

        $conversation->touch();

        // Kirim notifikasi chat masuk ke penerima
        $recipient = $isBuyer ? $conversation->store->user : $conversation->buyer;
        $recipient->notify(new OrderStatusNotification(
            $conversation,
            "💬 Pesan baru dari " . auth()->user()->name . ": \"" . \Illuminate\Support\Str::limit($request->message, 40) . "\"",
            route('chat.show', $conversation->id)
        ));

        return back();
    }

    // Kirim pesan di dalam halaman transaksi Order + kirim notifikasi
    public function store(Request $request, Order $order)
    {
        $isBuyer = $order->buyer_id === auth()->id();
        $isSeller = $order->store->user_id === auth()->id();

        if (!$isBuyer && !$isSeller) {
            abort(403);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        Message::create([
            'order_id' => $order->id,
            'sender_id' => auth()->id(),
            'message' => $request->message,
        ]);

        $recipient = $isBuyer ? $order->store->user : $order->buyer;
        $recipient->notify(new OrderStatusNotification(
            $order,
            "💬 Chat Order {$order->order_number} dari " . auth()->user()->name,
            route('orders.show', $order->id)
        ));

        return back();
    }
}