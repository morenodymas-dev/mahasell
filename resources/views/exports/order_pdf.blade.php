<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota COD {{ $order->order_number }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #1e293b; }
        .header { border-bottom: 2px solid #2563eb; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #1e3a8a; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background-color: #f1f5f9; }
        .total { font-size: 14px; font-weight: bold; text-align: right; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="header">
        <p class="title">MAHASELL — BUKTI KESEPAKATAN TRANSAKSI COD</p>
        <p>No. Transaksi: <strong>{{ $order->order_number }}</strong> | Tanggal: {{ $order->created_at->format('d M Y, H:i') }} WIB</p>
    </div>

    <p><strong>Penjual / Lapak:</strong> {{ $order->store->name }} ({{ $order->store->user->name }} - {{ $order->store->area_name }})</p>
    <p><strong>Pembeli:</strong> {{ $order->buyer->name }} ({{ $order->buyer->email }})</p>
    <p><strong>Status Transaksi:</strong> {{ strtoupper(str_replace('_', ' ', $order->status)) }}</p>

    <table>
        <thead>
            <tr>
                <th>Nama Produk</th>
                <th>Harga Satuan</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_name_snapshot }}</td>
                <td>Rp {{ number_format($item->price_snapshot, 0, ',', '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <p class="total">Total Pembayaran Tunai Saat COD: Rp {{ number_format($order->total_price, 0, ',', '.') }}</p>

    @if($order->codLocations->isNotEmpty())
        @php $loc = $order->codLocations->last(); @endphp
        <div style="margin-top: 20px; padding: 10px; background: #f8fafc; border: 1px solid #cbd5e1;">
            <strong>Titik Pertemuan COD:</strong> {{ $loc->location_name }}<br>
            <strong>Waktu Pertemuan:</strong> {{ \Carbon\Carbon::parse($loc->meeting_time)->format('d M Y, H:i') }} WIB<br>
            <strong>Koordinat Google Maps:</strong> {{ $loc->latitude }}, {{ $loc->longitude }}
        </div>
    @endif
</body>
</html>