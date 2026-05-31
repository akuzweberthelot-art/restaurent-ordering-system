@extends('layouts.admin')

@section('title', 'Daily Revenue - Restaurant Management')
@section('page-title', 'Daily Revenue Report')

@section('content')
<div class="card" style="max-width:500px;">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.daily-revenue') }}" style="display:flex;gap:10px;align-items:end;">
            <div class="form-group" style="margin:0;flex:1;">
                <label for="date">Select Date</label>
                <input type="date" name="date" id="date" class="form-control" value="{{ $date }}">
            </div>
            <button type="submit" class="btn btn-primary">View</button>
        </form>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">RWF</div>
        <div class="stat-value">RWF {{ number_format($totalRevenue, 0) }}</div>
        <div class="stat-label">Total Revenue for {{ $date }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">#</div>
        <div class="stat-value">{{ $ordersCount }}</div>
        <div class="stat-label">Orders on {{ $date }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Top Selling Items ({{ $date }})</h3>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Quantity Sold</th>
                    <th>Total Sales (RWF)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topItems as $item)
                    <tr>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->total_qty }}</td>
                        <td>{{ number_format($item->total_sales, 0) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center" style="padding:30px;color:#888;">No sales for this date.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
