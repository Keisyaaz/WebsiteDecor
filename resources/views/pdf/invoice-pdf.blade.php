<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $order->id }}</title>
    <style>
        body { font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif; color: #555; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); font-size: 16px; line-height: 24px; }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .invoice-box table td { padding: 5px; vertical-align: top; }
        .invoice-box table tr td:nth-child(2) { text-align: right; }
        .invoice-box table tr.top table td { padding-bottom: 20px; }
        .invoice-box table tr.top table td.title { font-size: 45px; line-height: 45px; color: #333; }
        .invoice-box table tr.information table td { padding-bottom: 40px; }
        .invoice-box table tr.heading td { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
        .invoice-box table tr.details td { padding-bottom: 20px; }
        .invoice-box table tr.item td { border-bottom: 1px solid #eee; }
        .invoice-box table tr.item.last td { border-bottom: none; }
        .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; }
        .text-right { text-align: right !important; }
        .text-center { text-align: center !important; }
        .mt-4 { margin-top: 20px; }
        .badge { padding: 5px 10px; color: #fff; border-radius: 4px; font-size: 12px; font-weight: bold; }
        .bg-primary { background-color: #B5733A; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table cellpadding="0" cellspacing="0">
            <tr class="top">
                <td colspan="2">
                    <table>
                        <tr>
                            <td class="title" style="color: #B5733A; font-weight: bold;">
                                DECOR
                            </td>
                            <td>
                                Invoice #: {{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}<br>
                                Date: {{ $order->created_at->format('M d, Y') }}<br>
                                Status: <span style="text-transform: uppercase;">{{ $order->status }}</span>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="information">
                <td colspan="2">
                    <table>
                        <tr>
                            <td>
                                <strong>Billed To:</strong><br>
                                {{ $order->shipping_recipient ?? ($order->customer->user->full_name ?? 'Customer') }}<br>
                                {{ $order->customer->user->email ?? '' }}<br>
                                {{ $order->shipping_address ?? 'Alamat tidak tersedia' }}, {{ $order->shipping_city ?? '' }}<br>
                                Telp: {{ $order->shipping_phone ?? '-' }}
                            </td>
                            <td>
                                <strong>Order Information:</strong><br>
                                Courier: {{ strtoupper($order->shipping_courier) }}<br>
                                Tracking: {{ $order->tracking_number ?? '-' }}<br>
                                Payment: {{ strtoupper($order->payment_method) }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>

            <tr class="heading">
                <td>Item</td>
                <td class="text-right">Price</td>
            </tr>

            @foreach($order->orderItems as $item)
            <tr class="item {{ $loop->last ? 'last' : '' }}">
                <td>
                    {{ $item->product->name }}<br>
                    <small>Qty: {{ $item->quantity }}</small>
                </td>
                <td class="text-right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
            </tr>
            @endforeach

            <tr class="total">
                <td></td>
                <td class="text-right">{{ $isMultiSellerOrder ? 'Total Bagian Toko' : 'Total' }}: Rp {{ number_format($isMultiSellerOrder ? $order->orderItems->sum(fn($item) => (float) $item->price * (int) $item->quantity) : $order->total_price, 0, ',', '.') }}</td>
            </tr>
        </table>

        @if($isMultiSellerOrder)
        <div class="mt-4" style="background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E; padding: 10px; font-size: 12px; border-radius: 6px;">
            Pesanan lama ini berisi produk dari beberapa toko. Invoice ini hanya mencakup produk toko Anda.
        </div>
        @endif
        
        <div class="mt-4" style="text-align: center; color: #777; font-size: 12px; margin-top: 50px;">
            Thank you for shopping at Decor!<br>
            If you have any questions concerning this invoice, please contact our support.
        </div>
    </div>
</body>
</html>