<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Siap Diambil - Mie Siko</title>
</head>
<body style="margin:0;padding:24px;background:#f6f3ef;color:#211d1d;font-family:Arial,sans-serif">
    <div style="max-width:600px;margin:0 auto;padding:28px;background:#fff;border:1px solid #e7dfd8;border-radius:16px">
        <p style="margin:0;color:#762b36;font-size:12px;font-weight:bold;letter-spacing:3px">MIE SIKO</p>
        <h1 style="margin:12px 0 4px;font-size:24px;color:#166534">Pesanan Anda Siap Diambil</h1>
        <p style="margin:0 0 24px;color:#746b67">Halo {{ $order->customer_name }}, pesanan Anda sudah selesai disiapkan.</p>
        <div style="padding:20px;text-align:center;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px">
            <p style="margin:0;color:#166534;font-size:13px">NOMOR ANTREAN</p>
            <p style="margin:8px 0;color:#166534;font-size:32px;font-weight:bold">{{ $order->queue_number }}</p>
            <p style="margin:0;color:#166534;font-size:14px">Silakan tunjukkan nomor ini kepada kasir saat mengambil pesanan.</p>
        </div>
        <h2 style="margin-top:24px;font-size:16px">Ringkasan pesanan</h2>
        @foreach ($order->items as $item)
            <div style="padding:10px 0;border-bottom:1px solid #f0ebe7">
                <div style="font-weight:bold">{{ $item->qty }}x {{ $item->variant->name }}</div>
                <div style="margin-top:4px;color:#746b67;font-size:13px">{{ $item->level->name }}</div>
            </div>
        @endforeach
        <p style="margin-top:20px;text-align:right;font-size:18px;font-weight:bold">Total: Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
        <p style="margin-top:28px;color:#746b67;font-size:12px">Terima kasih telah memesan di Mie Siko. Pesanan ini hanya untuk dibawa pulang (take away).</p>
    </div>
</body>
</html>
