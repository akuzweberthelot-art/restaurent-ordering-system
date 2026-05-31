<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dailyRevenue(Request $request)
    {
        $date = $request->query('date', now()->toDateString());

        $revenue = OrderDetail::selectRaw('SUM(order_details.quantity * menu.price) AS total_revenue')
            ->join('menu', 'order_details.item_id', '=', 'menu.item_id')
            ->join('orders', 'order_details.order_id', '=', 'orders.order_id')
            ->where('orders.order_date', $date)
            ->value('total_revenue');

        $ordersCount = Order::where('order_date', $date)->count();

        $topItems = OrderDetail::selectRaw('menu.item_name, SUM(order_details.quantity) AS total_qty, SUM(order_details.quantity * menu.price) AS total_sales')
            ->join('menu', 'order_details.item_id', '=', 'menu.item_id')
            ->join('orders', 'order_details.order_id', '=', 'orders.order_id')
            ->where('orders.order_date', $date)
            ->groupBy('menu.item_id', 'menu.item_name')
            ->orderByDesc('total_sales')
            ->get();

        return view('reports.daily-revenue', [
            'date' => $date,
            'totalRevenue' => $revenue ? (float) $revenue : 0,
            'ordersCount' => $ordersCount,
            'topItems' => $topItems,
        ]);
    }
}
