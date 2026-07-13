<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota #{{ $order->id }}</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 12px; width: 80mm; margin: 0 auto; padding: 10px; }
        .header { text-align: center; margin-bottom: 10px; }
        .header h1 { font-size: 16px; margin: 0; }
        .header p { margin: 2px 0; font-size: 11px; }
        hr { border: none; border-top: 1px dashed #000; margin: 8px 0; }
        table { width: 100%; font-size: 11px; }
        td { padding: 2px 0; }
        .total { font-weight: bold; font-size: 14px; }
        .footer { text-align: center; margin-top: 10px; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <p>{{ config('app.url') }}</p>
        <p>Telp: -</p>
    </div>
    <hr>
    <p><strong>No. Nota:</strong> #{{ $order->id }}</p>
    <p><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Kasir:</strong> {{ $order->createdBy->name }}</p>
    <hr>
    <p><strong>Pelanggan:</strong> {{ $order->customer->nama }}</p>
    <p><strong>No. HP:</strong> {{ $order->customer->no_hp }}</p>
    <hr>
    <table>
        <tr><td><strong>Layanan</strong></td><td style="text-align:right"><strong>{{ $order->service->nama_layanan }}</strong></td></tr>
        @if($order->jenis_layanan === 'kiloan')
            <tr><td>Berat: {{ $order->berat_aktual ?? $order->berat_input }} kg</td><td style="text-align:right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
        @else
            <tr><td>Jumlah: {{ $order->jumlah }} pcs</td><td style="text-align:right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
        @endif
        @if($order->diskon > 0)
            <tr><td>Diskon Member</td><td style="text-align:right">-Rp {{ number_format($order->diskon, 0, ',', '.') }}</td></tr>
        @endif
    </table>
    <hr>
    <div class="total" style="text-align:right">
        TOTAL: Rp {{ number_format($order->total, 0, ',', '.') }}
    </div>
    <hr>
    <p><strong>Status Pembayaran:</strong> {{ $order->status_pembayaran === 'lunas' ? 'LUNAS' : 'BELUM LUNAS' }}</p>
    <p><strong>Estimasi Selesai:</strong> {{ $order->estimasi_selesai->format('d/m/Y H:i') }}</p>
    @if($order->catatan)
        <p><strong>Catatan:</strong> {{ $order->catatan }}</p>
    @endif
    <div class="footer">
        <p>Terima kasih telah menggunakan jasa kami!</p>
        <p>Barang yang sudah dicuci tidak dapat dikembalikan</p>
    </div>
    <script>window.print();</script>
</body>
</html>
