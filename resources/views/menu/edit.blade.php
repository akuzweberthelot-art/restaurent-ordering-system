@extends('layouts.admin')

@section('title', 'Edit Menu Item - Restaurant Management')
@section('page-title', 'Edit Menu Item')

@section('content')
<div class="card" style="max-width:500px;">
    <div class="card-header">
        <h3>Edit: {{ $menuItem->item_name }}</h3>
    </div>
    <div class="card-body">
        <form action="{{ route('menu.update', $menuItem) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label for="item_name">Item Name</label>
                <input type="text" name="item_name" id="item_name" class="form-control" value="{{ old('item_name', $menuItem->item_name) }}" required>
            </div>
            <div class="form-group">
                <label for="price">Price (RWF)</label>
                <input type="number" name="price" id="price" class="form-control" step="0.01" min="0" value="{{ old('price', $menuItem->price) }}" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update Item</button>
                <a href="{{ route('menu.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
