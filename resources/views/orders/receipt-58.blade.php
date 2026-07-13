<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota #{{ $order->id }}</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 10px; width: 58mm; margin: 0 auto; padding: 5px; }
        .header { text-align: center; margin-bottom: 5px; }
        .header h1 { font-size: 13px; margin: 0; }
        .header p { margin: 1px 0; font-size: 9px; }
        hr { border: none; border-top: 1px dashed #000; margin: 4px 0; }
        table { width: 100%; font-size: 9px; }
        td { padding: 1px 0; }
        .total { font-weight: bold; font-size: 12px; }
        .footer { text-align: center; margin-top: 5px; font-size: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ config('app.name') }}</h1>
        <p>#{{ $order->id }} | {{ $order->created_at->format('d/m/Y H:i') }}</p>
    </div>
    <hr>
    <p>{{ $order->customer->nama }} | {{ $order->customer->no_hp }}</p>
    <hr>
    <table>
        <tr><td>{{ $order->service->nama_layanan }}</td></tr>
        @if($order->jenis_layanan === 'kiloan')
            <tr><td>Berat: {{ $order->berat_aktual ?? $order->berat_input }} kg</td><td style="text-align:right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
        @else
            <tr><td>Jumlah: {{ $order->jumlah }} pcs</td><td style="text-align:right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
        @endif
    </table>
    <hr>
    <div class="total" style="text-align:right">
        TOTAL: Rp {{ number_format($order->total, 0, ',', '.') }}
    </div>
    <hr>
    <p>Estimasi: {{ $order->estimasi_selesai->format('d/m H:i') }}</p>
    <p>Status: {{ strtoupper(str_replace('_', ' ', $order->status_pembayaran)) }}</p>
    <div class="footer">
        <p>Terima kasih</p>
    </div>
    <script>window.print();</script>
</body>
</html>
