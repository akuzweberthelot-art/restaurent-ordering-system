@extends('layouts.admin')

@section('title', 'Restaurant Ordering Dashboard')
@section('page-title', 'Restaurant Ordering Dashboard')

@section('content')
<div class="hero-card">
    <div class="hero-image">
        <img src="{{ asset('images/d3050746a7e1965c5a438ab15a3078e8.jpg') }}" alt="Restaurant dining experience" />
    </div>
    <div class="hero-copy">
        <span class="hero-tag">Welcome to our Restaurant</span>
        <h2>Restaurant Ordering Dashboard</h2>
        <p>Manage your menu items, customers, orders, and daily operations efficiently from one unified dashboard.</p>
         <div style="display:flex;gap:12px;flex-wrap:wrap;">
             <a href="{{ route('orders.create') }}" class="btn btn-primary"><i class="fas fa-cart-plus"></i> Place New Order</a>
             <a href="{{ route('menu.create') }}" class="btn btn-secondary"><i class="fas fa-utensils"></i> Add Menu Item</a>
         </div>
    </div>
</div>
<div class="orders-section">
    <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 16px; color: #333;">
        Recent Orders
    </h3>

    <div class="orders-grid">

        @foreach (($recentOrders ?? []) as $order)

            <div class="order-card">

                <div class="order-header">
                    <span class="order-id">
                        Order #{{ $order->id }}
                    </span>

                    <span class="order-status status-{{ strtolower($order->status) }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <div class="order-details">
                    <p><strong>Customer:</strong> {{ $order->customer_name }}</p>

                    <p><strong>Items:</strong> {{ $order->item_count }} items</p>

                    <p><strong>Time:</strong> {{ $order->created_at->diffForHumans() }}</p>
                </div>

            </div>

        @endforeach

    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-utensils"></i>
        </div>
        <div class="stat-value">{{ $stats['doctors'] ?? 12 }}</div>
        <div class="stat-label">Menu Items</div>
        <a href="{{ route('menu.index') }}" class="stat-button">View Menu</a>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-value">{{ $stats['patients'] ?? 45 }}</div>
        <div class="stat-label">Total Customers</div>
        <a href="{{ route('customers.index') }}" class="stat-button">View Customers</a>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-value">{{ $stats['appointments'] ?? 28 }}</div>
        <div class="stat-label">Total Orders</div>
        <a href="{{ route('orders.index') }}" class="stat-button">View Orders</a>
    </div>
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-value">{{ $stats['appointmentsToday'] ?? 5 }}</div>
        <div class="stat-label">Today's Orders</div>
        <a href="{{ route('orders.index') }}" class="stat-button">View Today</a>
    </div>
</div>

<div style="margin-top: 40px;">
    <h3 style="font-size: 18px; font-weight: 600; margin-bottom: 16px; color: #333;">Quick Actions</h3>
     <div class="quick-actions">
         <div class="quick-card">
             <a href="{{ route('customers.create') }}" class="primary"><i class="fas fa-user-plus"></i> Add New Customer</a>
         </div>
         <div class="quick-card">
             <a href="{{ route('menu.create') }}" class="secondary"><i class="fas fa-plus-circle"></i> Add Menu Item</a>
         </div>
         <div class="quick-card">
             <a href="{{ route('orders.create') }}" class="warning"><i class="fas fa-receipt"></i> Place New Order</a>
         </div>
         <div class="quick-card">
             <a href="{{ route('reports.daily-revenue') }}" class="info"><i class="fas fa-chart-bar"></i> Daily Revenue</a>
         </div>
     </div>
</div>
@endsection
