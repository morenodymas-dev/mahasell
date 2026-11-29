<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Report;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    // 1. Cetak Bukti Kesepakatan / Nota COD (PDF)
    public function orderPdf(Order $order)
    {
        $isBuyer = $order->buyer_id === auth()->id();
        $isSeller = $order->store->user_id === auth()->id();
        $isAdmin = in_array(auth()->user()->role, ['admin', 'super_admin']);

        if (!$isBuyer && !$isSeller && !$isAdmin) {
            abort(403);
        }

        $order->load(['buyer', 'store.user', 'items', 'codLocations']);

        $pdf = Pdf::loadView('exports.order_pdf', compact('order'));
        return $pdf->download("Nota-COD-{$order->order_number}.pdf");
    }

    // 2. Export Riwayat Transaksi COD User ke Excel (.xls)
    public function ordersExcel()
    {
        $user = auth()->user();
        $orders = Order::with(['buyer', 'store', 'items'])
            ->where('buyer_id', $user->id)
            ->when($user->store, fn($q) => $q->orWhere('store_id', $user->store->id))
            ->latest()
            ->get();

        $filename = 'Riwayat-Transaksi-COD-' . date('Y-m-d') . '.xls';

        return response()->streamDownload(function () use ($orders, $user) {
            echo '<table border="1">';
            echo '<tr><th>No Order</th><th>Tanggal</th><th>Jenis</th><th>Produk</th><th>Qty</th><th>Total (Rp)</th><th>Status</th></tr>';
            foreach ($orders as $ord) {
                $jenis = ($ord->buyer_id === $user->id) ? 'Pembelian' : 'Penjualan';
                $produk = $ord->items->first()?->product_name_snapshot ?? '-';
                $qty = $ord->items->first()?->quantity ?? 1;
                echo "<tr>
                    <td>{$ord->order_number}</td>
                    <td>{$ord->created_at->format('d/m/Y H:i')}</td>
                    <td>{$jenis}</td>
                    <td>{$produk}</td>
                    <td>{$qty}</td>
                    <td>{$ord->total_price}</td>
                    <td>" . strtoupper($ord->status) . "</td>
                </tr>";
            }
            echo '</table>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
        ]);
    }

    // 3. Cetak Laporan Rekap Admin (PDF)
    public function adminReportPdf()
    {
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'products' => Product::count(),
            'orders' => Order::count(),
            'reports' => Report::count(),
        ];
        $orders = Order::with(['buyer', 'store', 'items'])->latest()->take(30)->get();

        $pdf = Pdf::loadView('exports.admin_report_pdf', compact('stats', 'orders'));
        return $pdf->download('Laporan-Rekap-Mahasell-' . date('Y-m-d') . '.pdf');
    }

    // 4. Export Data Pengguna & Produk Admin ke Excel (.xls)
    public function adminDataExcel()
    {
        $users = User::with('store')->where('role', 'user')->latest()->get();
        $filename = 'Data-Pengguna-Mahasell-' . date('Y-m-d') . '.xls';

        return response()->streamDownload(function () use ($users) {
            echo '<table border="1">';
            echo '<tr><th>ID</th><th>Nama</th><th>Email</th><th>No HP</th><th>Nama Toko</th><th>Status</th><th>Tgl Daftar</th></tr>';
            foreach ($users as $u) {
                $toko = $u->store?->name ?? '-';
                echo "<tr>
                    <td>{$u->id}</td>
                    <td>{$u->name}</td>
                    <td>{$u->email}</td>
                    <td>" . ($u->phone ?? '-') . "</td>
                    <td>{$toko}</td>
                    <td>" . strtoupper($u->status) . "</td>
                    <td>{$u->created_at->format('d/m/Y')}</td>
                </tr>";
            }
            echo '</table>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel',
        ]);
    }
}