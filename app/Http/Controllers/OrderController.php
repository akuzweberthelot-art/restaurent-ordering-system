<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'details.item']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest('order_date')->latest('order_id')->paginate(15);

        return view('orders.index', [
            'orders' => $orders,
            'currentStatus' => $request->status,
        ]);
    }

    public function create()
    {
        return view('orders.create', [
            'menuItems' => MenuItem::orderBy('item_name')->get(),
            'customers' => Customer::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cust_id' => 'required|integer|exists:customers,cust_id',
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|integer|exists:menu,item_id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $order = DB::transaction(function () use ($data) {
            $order = Order::create([
                'cust_id' => $data['cust_id'],
                'order_date' => now()->toDateString(),
                'status' => Order::STATUS_PENDING,
            ]);

            foreach ($data['items'] as $item) {
                OrderDetail::create([
                    'order_id' => $order->order_id,
                    'item_id' => $item['item_id'],
                    'quantity' => $item['quantity'],
                ]);
            }

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('alert', ['type' => 'success', 'message' => "Order #{$order->order_id} created successfully."]);
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'details.item']);
        return view('orders.show', ['order' => $order]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|string|in:' . implode(',', array_keys(Order::STATUSES)),
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('alert', [
            'type' => 'success',
            'message' => "Order #{$order->order_id} status updated to " . Order::STATUSES[$data['status']] . ".",
        ]);
    }

    public function invoice(Order $order)
    {
        $order->load(['customer', 'details.item']);
        return view('orders.invoice', ['order' => $order]);
    }

    public function destroy(Order $order)
    {
        $order->details()->delete();
        $order->delete();

        return $this->respondWithAlert('success', 'Order deleted successfully.');
    }
}
