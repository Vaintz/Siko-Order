<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Bill {{ $order->queue_number }}</title><style>
@page{size:80mm auto;margin:3mm}*{box-sizing:border-box}body{margin:0;background:#fff;color:#000;font:12px/1.4 Arial,sans-serif}.toolbar{padding:12px;text-align:center}.toolbar button{padding:10px 18px}.sheet{width:74mm;margin:12px auto}.receipt{padding:2mm 0 5mm;border-bottom:1px dashed #000;break-inside:avoid}.center{text-align:center}.logo{display:block;width:30mm;height:auto;margin:0 auto 5px;filter:grayscale(1) contrast(3)}.queue{font-size:27px;font-weight:900;margin:7px 0}.item,.total{display:flex;justify-content:space-between;gap:8px;margin:7px 0}.note{font-weight:bold;margin:3px 0 8px}.payment-alert{margin:10px 0;padding:10px 8px;text-align:center;border:2px solid #b45309;background:#fffbeb;color:#92400e;font-weight:900}.payment-alert .headline{font-size:18px;letter-spacing:1px}.payment-alert .sub{margin-top:4px;font-size:10px;font-weight:700}.payment-online{border:2px solid #047857;background:#ecfdf5;color:#065f46}.payment-paid{border:2px solid #047857;background:#ecfdf5;color:#065f46}.kitchen-item{font-size:14px;margin:9px 0}.kitchen .queue{font-size:34px}.cut{border-top:2px dashed #000;margin:7mm 0;padding-top:5mm;text-align:center;font-size:10px;letter-spacing:2px}@media print{.toolbar{display:none}.sheet{width:auto;margin:0}.receipt{page-break-inside:avoid}}
</style></head><body><div class="toolbar">
    <label>Ukuran kertas <select id="paper-size" onchange="setPaper(this.value)"><option value="80">80 mm</option><option value="58">58 mm</option></select></label>
    <button onclick="window.print()">Cetak / Simpan PDF</button>
</div><main class="sheet"><div class="receipt">
    <div class="center"><img src="{{ asset('images/mie-siko-logo.webp') }}" alt="Mie Siko" class="logo"><strong>MIE SIKO</strong><div>BUKTI PEMESANAN TAKE AWAY</div></div>
    <hr>
    <div class="center queue">{{ $order->queue_number }}</div>
    <div>Tanggal: {{ $order->created_at->format('d/m/Y H:i') }}</div>
    <div>Pelanggan: {{ $order->customer_name }}</div>
    <div>Kasir: {{ $order->user?->name ?? 'Belum ditetapkan' }}</div>
    <hr>
    @foreach ($order->items as $item)
        <div class="item"><div><strong>{{ $item->qty }}x {{ $item->variant->name }}</strong><br>{{ $item->level->name }}@if (is_array($item->toppings_json) && count($item->toppings_json)) · {{ collect($item->toppings_json)->pluck('name')->filter()->implode(', ') }}@endif</div><strong>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</strong></div>
        @if ($item->notes)<div class="note">Catatan: {{ $item->notes }}</div>@endif
    @endforeach
    <hr>
    <div class="total"><strong>TOTAL BAYAR</strong><strong>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</strong></div>
    @if ($order->payment_method === 'cash_kasir' && $order->payment_status !== 'paid')
        <div class="payment-alert"><div class="headline">TAGIH PEMBAYARAN</div><div class="sub">BELUM DIBAYAR · BAYAR DI KASIR SAAT PENGAMBILAN</div><div class="sub">JANGAN SERAHKAN PESANAN SEBELUM PEMBAYARAN DITERIMA</div></div>
    @elseif ($order->payment_method === 'qris_app')
        <div class="payment-alert payment-online"><div class="headline">QRIS ONLINE</div><div class="sub">{{ $order->payment_status === 'paid' ? 'PEMBAYARAN SUDAH LUNAS' : 'MENUNGGU PEMBAYARAN ONLINE' }}</div></div>
    @else
        <div class="payment-alert payment-paid"><div class="headline">PEMBAYARAN LUNAS</div><div class="sub">METODE: {{ $order->payment_method === 'qris_kasir' ? 'QRIS KASIR' : 'TUNAI KASIR' }}</div></div>
    @endif
    <div>Metode: {{ ['cash_kasir' => 'Bayar di Kasir', 'qris_kasir' => 'QRIS Kasir', 'qris_app' => 'QRIS Online'][$order->payment_method] ?? $order->payment_method }}</div>
    <div>Status: {{ $order->payment_status === 'paid' ? 'LUNAS' : 'BELUM LUNAS' }}</div>
</div></main><script>
function setPaper(width) {
    let style = document.getElementById('paper-dimensions');
    if (!style) { style = document.createElement('style'); style.id = 'paper-dimensions'; document.head.appendChild(style); }
    style.textContent = width === '58' ? '@page{size:58mm auto;margin:2mm}.sheet{width:54mm}' : '@page{size:80mm auto;margin:3mm}.sheet{width:74mm}';
}
window.addEventListener('load',()=>setPaper('80'));
</script></body></html>