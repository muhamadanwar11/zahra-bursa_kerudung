<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Membership;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRevenue = (int) Order::where('payment_status', 'paid')->sum('total_amount');
        $totalOrders = Order::count();
        $pendingPaymentOrders = Order::where('status', 'pending_payment')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $totalCustomers = User::where('role', 'customer')->count();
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
            'pendingPaymentOrders',
            'processingOrders',
            'shippedOrders',
            'completedOrders',
            'totalCustomers',
            'activeMembers',
            'totalProducts',
            'totalStockUnits',
            'lowStockVariants',
            'recentOrders'
        ));
    }
}
