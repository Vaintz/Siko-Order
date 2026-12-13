<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan Mie Siko</title>
</head>
<body style="margin:0;padding:24px;background:#f6f3ef;color:#211d1d;font-family:Arial,sans-serif">
    <div style="max-width:600px;margin:0 auto;padding:28px;background:#fff;border:1px solid #e7dfd8;border-radius:16px">
        <div style="text-align:center;margin-bottom:18px"><img src="{{ $message->embed(public_path('images/mie-siko-logo.webp')) }}" alt="Mie Siko" width="120" height="auto" style="display:block;width:120px;height:auto;margin:0 auto 10px;"><p style="margin:0;color:#762b36;font-size:12px;font-weight:bold;letter-spacing:3px">MIE SIKO</p></div>
        <h1 style="margin:12px 0 4px;font-size:24px">Pembayaran diterima</h1>
        <p style="margin:0 0 24px;color:#746b67">Terima kasih telah memesan. Berikut struk pesanan Anda.</p>
        <table style="width:100%;border-collapse:collapse;margin-bottom:20px">
            <tr><td style="padding:7px 0;color:#746b67">Nomor antrean</td><td style="padding:7px 0;text-align:right;font-weight:bold">{{ $order->queue_number }}</td></tr>
            <tr><td style="padding:7px 0;color:#746b67">Nama</td><td style="padding:7px 0;text-align:right">{{ $order->customer_name }}</td></tr>
            <tr><td style="padding:7px 0;color:#746b67">Tanggal</td><td style="padding:7px 0;text-align:right">{{ $order->queue_date->format('d/m/Y') }}</td></tr>
        </table>
        <h2 style="font-size:16px;border-bottom:1px solid #eee8e3;padding-bottom:10px">Detail pesanan</h2>
        @foreach ($order->items as $item)
            <div style="padding:10px 0;border-bottom:1px solid #f0ebe7">
                <div style="font-weight:bold">{{ $item->qty }}x {{ $item->variant->name }}</div>
                <div style="margin-top:4px;color:#746b67;font-size:13px">{{ $item->level->name }}
                    @if (is_array($item->toppings_json) && count($item->toppings_json))
                        · {{ collect($item->toppings_json)->pluck('name')->filter()->implode(', ') }}
                    @endif
                </div>
                @if ($item->notes)<div style="margin-top:4px;color:#746b67;font-size:13px">Catatan: {{ $item->notes }}</div>@endif
                <div style="margin-top:6px;text-align:right">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</div>
            </div>
        @endforeach
        <p style="margin-top:22px;text-align:right;font-size:20px;font-weight:bold">Total: Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
        <p style="margin-top:28px;color:#746b67;font-size:12px">Simpan email ini sebagai bukti transaksi. Pesanan Mie Siko hanya untuk dibawa pulang (take away).</p>
    </div>
</body>
</html>
