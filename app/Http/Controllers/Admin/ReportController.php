<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $ordersQuery = Order::with(['user', 'items'])
            ->where('payment_status', 'paid')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        $orders = (clone $ordersQuery)->latest()->get();

        $summary = [
            'paid_orders_count' => $orders->count(),
            'gross_subtotal' => (int) $orders->sum('subtotal'),
            'total_member_discount' => (int) $orders->sum('discount_amount'),
            'total_shipping' => (int) $orders->sum('shipping_cost'),
            'net_revenue' => (int) $orders->sum('total_amount'),
        ];

        return view('admin.reports.index', compact('orders', 'summary', 'from', 'to'));
    }
}

