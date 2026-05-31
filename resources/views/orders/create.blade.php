@extends('layouts.admin')

@section('title', 'New Order - Restaurant Management')
@section('page-title', 'Create New Order')

@section('content')
<div class="card" style="max-width:700px;">
    <div class="card-header"><h3>Order Form</h3></div>
    <div class="card-body">
        <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
            @csrf

            <div class="form-group" style="max-width:400px;">
                <label for="cust_id">Customer</label>
                <select name="cust_id" id="cust_id" class="form-control" required>
                    <option value="">-- Select Customer --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->cust_id }}" {{ old('cust_id') == $customer->cust_id ? 'selected' : '' }}>
                            {{ $customer->name }} ({{ $customer->phone }})
                        </option>
                    @endforeach
                </select>
            </div>

            <h4 style="margin:20px 0 10px;font-size:14px;color:#555;">Order Items</h4>

            <div id="itemsContainer">
                <div class="item-row">
                    <select name="items[0][item_id]" class="form-control item-select" required>
                        <option value="" data-price="0">-- Select Item --</option>
                        @foreach($menuItems as $item)
                            <option value="{{ $item->item_id }}" data-price="{{ $item->price }}">{{ $item->item_name }} - RWF {{ number_format($item->price, 0) }}</option>
                        @endforeach
                    </select>
                    <label style="font-size:13px;color:#555;white-space:nowrap;">Qty:</label>
                    <input type="number" name="items[0][quantity]" class="form-control qty" value="1" min="1" required onchange="updateTotal()">
                    <span class="item-subtotal" style="font-size:14px;font-weight:600;color:#333;min-width:80px;text-align:right;">RWF 0</span>
                    <button type="button" class="remove-btn" onclick="removeItem(this)" style="display:none;">X</button>
                </div>
            </div>

            <button type="button" class="btn btn-secondary btn-sm add-item-btn" onclick="addItem()">+ Add Another Item</button>

            <div style="margin-top:20px;padding-top:15px;border-top:2px solid #333;text-align:right;font-size:18px;font-weight:700;">
                Grand Total: <span id="grandTotal">RWF 0</span>
            </div>

            <div class="form-group mt-20">
                <button type="submit" class="btn btn-success">Place Order</button>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    const prices = {
        @foreach($menuItems as $item)
            {{ $item->item_id }}: {{ $item->price }},
        @endforeach
    };
    let itemIndex = 1;

    function calcSubtotal(row) {
        const select = row.querySelector('.item-select');
        const qty = parseInt(row.querySelector('.qty').value) || 0;
        const price = prices[select.value] || 0;
        const sub = price * qty;
        row.querySelector('.item-subtotal').textContent = 'RWF ' + sub.toLocaleString();
        return sub;
    }

    function updateTotal() {
        const rows = document.querySelectorAll('.item-row');
        let total = 0;
        rows.forEach(row => { total += calcSubtotal(row); });
        document.getElementById('grandTotal').textContent = 'RWF ' + total.toLocaleString();
    }

    function removeItem(btn) {
        const row = btn.closest('.item-row');
        row.remove();
        updateTotal();
    }

    function addItem() {
        const container = document.getElementById('itemsContainer');
        const div = document.createElement('div');
        div.className = 'item-row';
        let options = '<option value="" data-price="0">-- Select Item --</option>';
        @foreach($menuItems as $item)
            options += '<option value="{{ $item->item_id }}" data-price="{{ $item->price }}">{{ $item->item_name }} - RWF {{ number_format($item->price, 0) }}</option>';
        @endforeach
        div.innerHTML = `
            <select name="items[${itemIndex}][item_id]" class="form-control item-select" required onchange="updateTotal()">${options}</select>
            <label style="font-size:13px;color:#555;white-space:nowrap;">Qty:</label>
            <input type="number" name="items[${itemIndex}][quantity]" class="form-control qty" value="1" min="1" required onchange="updateTotal()">
            <span class="item-subtotal" style="font-size:14px;font-weight:600;color:#333;min-width:80px;text-align:right;">RWF 0</span>
            <button type="button" class="remove-btn" onclick="removeItem(this)">X</button>
        `;
        container.appendChild(div);
        itemIndex++;
        updateTotal();
    }

    document.querySelectorAll('.item-select, .qty').forEach(el => {
        el.addEventListener('change', updateTotal);
    });
    updateTotal();
</script>
@endsection
