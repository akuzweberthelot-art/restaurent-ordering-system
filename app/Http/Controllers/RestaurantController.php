<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RestaurantController extends Controller
{
    public function dashboard()
    {
        $today = now()->toDateString();

        $revenueToday = Order::join('order_details', 'orders.order_id', '=', 'order_details.order_id')
            ->join('menu', 'order_details.item_id', '=', 'menu.item_id')
            ->where('orders.order_date', $today)
            ->sum(DB::raw('order_details.quantity * menu.price'));

        $topItems = OrderDetail::selectRaw('menu.item_name, SUM(order_details.quantity) AS total_qty, SUM(order_details.quantity * menu.price) AS total_sales')
            ->join('menu', 'order_details.item_id', '=', 'menu.item_id')
            ->join('orders', 'order_details.order_id', '=', 'orders.order_id')
            ->where('orders.order_date', $today)
            ->groupBy('menu.item_id', 'menu.item_name')
            ->orderByDesc('total_sales')
            ->take(5)
            ->get();

        return view('restaurant.dashboard', [
            'stats' => [
                'patients' => Customer::count(),
                'doctors' => MenuItem::count(),
                'appointments' => Order::count(),
                'appointmentsToday' => Order::where('order_date', $today)->count(),
                'revenueToday' => $revenueToday,
            ],
            'orders' => Order::with(['customer', 'details.item'])
                ->latest('order_date')
                ->latest('order_id')
                ->take(10)
                ->get(),
            'topItems' => $topItems,
            'today' => $today,
        ]);
    }

    public function enter()
    {
        return view('auth.enter');
    }

    public function enterSession(Request $request)
    {
        $request->session()->regenerate();

        $user = \App\Models\User::first();

        if ($user) {
            Auth::login($user);
            $request->session()->put('entered_as_guest', true);
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['email' => 'No user available to enter as guest.']);
    }
}
