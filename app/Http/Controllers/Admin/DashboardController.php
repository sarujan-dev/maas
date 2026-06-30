<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Vendor;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats
        $totalUsers     = User::where('role', 'user')->count();
        $totalVendors   = Vendor::where('status', 'approved')->count();
        $pendingVendors = Vendor::where('status', 'pending')->count();
        $totalOrders    = Order::count();
        $todayOrders    = Order::whereDate('created_at', today())->count();
        $totalRevenue   = Order::where('status', 'delivered')->sum('total_amount');
        $todayRevenue   = Order::where('status', 'delivered')
            ->whereDate('created_at', today())
            ->sum('total_amount');

        // Recent orders
        $recentOrders = Order::with(['user', 'vendor'])
            ->latest()
            ->take(5)
            ->get();

        // Recent vendors pending
        $pendingVendorsList = Vendor::with(['user', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Online vendors count
        $onlineVendors = Vendor::where('is_online', true)->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalVendors',
            'pendingVendors',
            'totalOrders',
            'todayOrders',
            'totalRevenue',
            'todayRevenue',
            'recentOrders',
            'pendingVendorsList',
            'onlineVendors'
        ));
    }
}
