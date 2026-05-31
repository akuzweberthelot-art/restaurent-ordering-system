@extends('layouts.admin')

@section('title', 'Customers - Restaurant Management')
@section('page-title', 'Customer Management')

@section('content')
<div class="action-bar">
    <a href="{{ route('customers.create') }}" class="btn btn-primary">+ Add Customer</a>
</div>

<div class="card">
    <div class="card-header">
        <h3>All Customers</h3>
        <span>{{ $customers->count() }} customers</span>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>{{ $customer->cust_id }}</td>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>
                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline-form" onsubmit="return confirm('Delete this customer and all their orders?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center" style="padding:30px;color:#888;">No customers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
