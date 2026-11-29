<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Rekap Mahasell</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 18px; color: #0f172a; margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; text-align: left; }
        th { background-color: #f1f5f9; }
    </style>
</head>
<body>
    <h1>LAPORAN REKAPITULASI PLATFORM MAHASELL</h1>
    <p>Dicetak pada: {{ now()->format('d M Y, H:i') }} WIB</p>

    <p>
        <strong>Total Pengguna:</strong> {{ $stats['users'] }} | 
        <strong>Total Produk:</strong> {{ $stats['products'] }} | 
        <strong>Total Transaksi COD:</strong> {{ $stats['orders'] }} | 
        <strong>Total Laporan:</strong> {{ $stats['reports'] }}
    </p>

    <table>
        <thead>
            <tr>
                <th>No. Order</th>
                <th>Tanggal</th>
                <th>Pembeli</th>
                <th>Toko Penjual</th>
                <th>Total (Rp)</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $ord)
            <tr>
                <td>{{ $ord->order_number }}</td>
                <td>{{ $ord->created_at->format('d/m/Y') }}</td>
                <td>{{ $ord->buyer->name }}</td>
                <td>{{ $ord->store->name }}</td>
                <td>Rp {{ number_format($ord->total_price, 0, ',', '.') }}</td>
                <td>{{ strtoupper($ord->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>