@extends('layouts.admin')

@section('title', 'Menu Items - Restaurant Management')
@section('page-title', 'Menu Management')

@section('content')
<div class="action-bar">
    <a href="{{ route('menu.create') }}" class="btn btn-primary">+ Add Menu Item</a>
</div>

<div class="card">
    <div class="card-header">
        <h3>All Menu Items</h3>
        <span>{{ $menuItems->count() }} items</span>
    </div>
    <div class="card-body">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item Name</th>
                    <th>Price (RWF)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menuItems as $item)
                    <tr>
                        <td>{{ $item->item_id }}</td>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ number_format($item->price, 0) }}</td>
                        <td>
                            <a href="{{ route('menu.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('menu.destroy', $item) }}" method="POST" class="inline-form" onsubmit="return confirm('Delete this item?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center" style="padding:30px;color:#888;">No menu items yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
