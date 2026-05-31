@extends('layouts.admin')

@section('title', "Order #{$order->order_id} - Restaurant Management")
@section('page-title', "Order #{$order->order_id}")

@section('content')
<div class="card" style="max-width:650px;">
    <div class="card-header">
        <h3>Order Details</h3>
        <div style="display:flex;gap:8px;align-items:center;">
            {!! $order->statusBadge() !!}
            <span class="badge badge-primary">#{{ $order->order_id }}</span>
        </div>
    </div>
    <div class="card-body">
        <table>
            <tr><th style="width:120px;">Customer</th><td>{{ $order->customer?->name ?? 'Unknown' }}</td></tr>
            <tr><th>Phone</th><td>{{ $order->customer?->phone ?? 'N/A' }}</td></tr>
            <tr><th>Date</th><td>{{ $order->order_date }}</td></tr>
            <tr><th>Status</th><td>{!! $order->statusBadge() !!}</td></tr>
        </table>

        <h4 style="margin:20px 0 10px;font-size:14px;color:#555;">Items Ordered</h4>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Subtotal</th>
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
                        <td>RWF {{ number_format($detail->item?->price ?? 0, 0) }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>RWF {{ number_format($subtotal, 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" style="text-align:right;">Total:</th>
                    <th>RWF {{ number_format($grandTotal, 0) }}</th>
                </tr>
            </tfoot>
        </table>

        <h4 style="margin:20px 0 10px;font-size:14px;color:#555;">Update Status</h4>
        <form action="{{ route('orders.update-status', $order) }}" method="POST" style="display:flex;gap:10px;align-items:center;">
            @csrf @method('PATCH')
            <select name="status" class="form-control" style="width:auto;">
                @foreach(\App\Models\Order::STATUSES as $val => $label)
                    <option value="{{ $val }}" {{ $order->status == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-primary">Update Status</button>
        </form>

        <div class="mt-20" style="display:flex;gap:8px;flex-wrap:wrap;">
            <a href="{{ route('orders.invoice', $order) }}" class="btn btn-secondary" target="_blank">Print Invoice</a>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">Back to Orders</a>
            <form action="{{ route('orders.destroy', $order) }}" method="POST" class="inline-form" onsubmit="return confirm('Delete this order?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete Order</button>
            </form>
        </div>
    </div>
</div>
@endsection
