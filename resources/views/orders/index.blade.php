@extends('layouts.admin')

@section('title', 'Orders - Restaurant Management')
@section('page-title', 'All Orders')

@section('content')
<div class="action-bar" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
    <a href="{{ route('orders.create') }}" class="btn btn-primary">+ New Order</a>
    <form method="GET" action="{{ route('orders.index') }}" style="display:flex;gap:8px;align-items:center;">
        <select name="status" class="form-control" style="width:auto;padding:6px 10px;font-size:13px;">
            <option value="">All Statuses</option>
            @foreach(\App\Models\Order::STATUSES as $val => $label)
                <option value="{{ $val }}" {{ $currentStatus == $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-sm btn-secondary">Filter</button>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <h3>Orders</h3>
        <span>{{ $orders->total() }} total</span>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php $total = $order->details->sum(fn($d) => $d->quantity * ($d->item?->price ?? 0)); @endphp
                    <tr>
                        <td>{{ $order->order_id }}</td>
                        <td>{{ $order->customer?->name ?? 'Unknown' }}</td>
                        <td>{{ $order->order_date }}</td>
                        <td>
                            @foreach($order->details as $detail)
                                <div style="font-size:12px;">{{ $detail->item?->item_name ?? 'N/A' }} x {{ $detail->quantity }}</div>
                            @endforeach
                        </td>
                        <td>RWF {{ number_format($total, 0) }}</td>
                        <td>{!! $order->statusBadge() !!}</td>
                        <td>
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-secondary">View</a>
                            <form action="{{ route('orders.destroy', $order) }}" method="POST" class="inline-form" onsubmit="return confirm('Delete this order?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center" style="padding:30px;color:#888;">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
