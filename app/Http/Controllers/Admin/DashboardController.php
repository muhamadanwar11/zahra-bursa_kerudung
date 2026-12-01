<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = (int) Order::where('payment_status', 'paid')->sum('total_amount');
        $totalOrders = Order::count();
        $pendingOrders = Order::whereIn('status', ['pending_payment', 'processing'])->count();
        $activeMembers = Membership::where('status', 'active')->count();
        $totalProducts = Product::where('is_active', true)->count();
        $totalStockUnits = (int) ProductVariant::where('is_active', true)->sum('stock');

        $lowStockVariants = ProductVariant::with('product')
            ->where('is_active', true)
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(10)
            ->get();

        $recentOrders = Order::with(['user', 'latestPayment'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'pendingOrders',
            'activeMembers',
            'totalProducts',
            'totalStockUnits',
            'lowStockVariants',
            'recentOrders'
        ));
    }
}

