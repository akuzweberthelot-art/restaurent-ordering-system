<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Order #{{ $order->order_id }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Courier New', monospace; font-size: 14px; padding: 40px; max-width: 400px; margin: 0 auto; background: #fff; color: #000; }
        .header { text-align: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px dashed #333; }
        .header h1 { font-size: 20px; text-transform: uppercase; letter-spacing: 2px; }
        .header p { font-size: 12px; color: #555; margin-top: 4px; }
        .info { margin-bottom: 15px; font-size: 13px; }
        .info div { margin-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; font-size: 13px; }
        th { text-align: left; border-bottom: 1px solid #333; padding: 6px 4px; font-size: 12px; text-transform: uppercase; }
        td { padding: 6px 4px; border-bottom: 1px dotted #ccc; }
        .text-right { text-align: right; }
        .total-row td { font-weight: 700; font-size: 15px; border-top: 2px solid #333; border-bottom: 2px solid #333; padding: 8px 4px; }
        .footer { text-align: center; margin-top: 20px; padding-top: 15px; border-top: 2px dashed #333; font-size: 11px; color: #555; }
        .status { display: inline-block; padding: 4px 12px; border: 1px solid #333; font-size: 11px; letter-spacing: 1px; margin-top: 8px; }
        .no-print { text-align: center; margin-bottom: 20px; }
        .no-print button { padding: 10px 24px; font-size: 14px; cursor: pointer; background: #333; color: #fff; border: none; border-radius: 4px; }
        @media print {
            .no-print { display: none; }
            body { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Print Invoice</button>
        <br><br>
    </div>

    <div class="header">
        <h1>Restaurant MS</h1>
        <p>Kicukiro District, Rwanda</p>
        <p>Tel: 0788 000 000</p>
    </div>

    <div class="info">
        <div><strong>Invoice #:</strong> {{ $order->order_id }}</div>
        <div><strong>Date:</strong> {{ $order->order_date }}</div>
        <div><strong>Customer:</strong> {{ $order->customer?->name ?? 'Unknown' }}</div>
        <div><strong>Phone:</strong> {{ $order->customer?->phone ?? 'N/A' }}</div>
        <div><strong>Status:</strong> {{ $order->statusLabel() }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-right">Price</th>
                <th class="text-right">Qty</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($order->details as $detail)
                @php
                    $subtotal = $detail->quantity * ($detail->item?->price ?? 0);
                    $grandTotal += $subtotal;
                @endphp
                <tr>
                    <td>{{ $detail->item?->item_name ?? 'N/A' }}</td>
                    <td class="text-right">{{ number_format($detail->item?->price ?? 0, 0) }}</td>
                    <td class="text-right">{{ $detail->quantity }}</td>
                    <td class="text-right">{{ number_format($subtotal, 0) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="3" class="text-right">TOTAL (RWF):</td>
                <td class="text-right">{{ number_format($grandTotal, 0) }}</td>
            </tr>
        </tfoot>
    </table>

    <div style="text-align:center;margin-top:10px;font-size:12px;">
        <div>Items: {{ $order->details->sum('quantity') }} | Total: RWF {{ number_format($grandTotal, 0) }}</div>
        <div class="status">{{ strtoupper($order->statusLabel()) }}</div>
    </div>

    <div class="footer">
        <p>Thank you for dining with us!</p>
        <p>E-Receipt &bull; Generated on {{ now()->format('d M Y H:i') }}</p>
    </div>
</body>
</html>
