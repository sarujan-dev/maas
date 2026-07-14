<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Vendor;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function ordersReport(Request $request)
    {
        $from = $request->from ?? now()->startOfMonth()->format('Y-m-d');
        $to   = $request->to   ?? now()->format('Y-m-d');

        $orders = Order::with(['user', 'vendor'])
            ->whereBetween('created_at', [$from, $to . ' 23:59:59'])
            ->latest()
            ->get();

        $stats = [
            'total'     => $orders->count(),
            'pending'   => $orders->where('status', 'pending')->count(),
            'accepted'  => $orders->where('status', 'accepted')->count(),
            'delivered' => $orders->where('status', 'delivered')->count(),
            'cancelled' => $orders->where('status', 'cancelled')->count(),
            'revenue'   => $orders->where('status', 'delivered')->sum('total_amount'),
        ];

        $pdf = Pdf::loadView('admin.reports.orders', compact('orders', 'stats', 'from', 'to'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('orders-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function vendorsReport()
    {
        $vendors = Vendor::with(['user', 'category', 'orders'])
            ->get()
            ->map(function ($vendor) {
                $vendor->total_orders     = $vendor->orders->count();
                $vendor->delivered_orders = $vendor->orders->where('status', 'delivered')->count();
                $vendor->total_earned     = $vendor->orders->where('status', 'delivered')->sum('total_amount');
                $vendor->avg_rating       = round($vendor->averageRating(), 1);
                $vendor->total_ratings    = $vendor->totalRatings();
                return $vendor;
            });

        $stats = [
            'total'    => $vendors->count(),
            'approved' => $vendors->where('status', 'approved')->count(),
            'pending'  => $vendors->where('status', 'pending')->count(),
            'rejected' => $vendors->where('status', 'rejected')->count(),
            'online'   => $vendors->where('is_online', true)->count(),
            'revenue'  => $vendors->sum('total_earned'),
        ];

        $pdf = Pdf::loadView('admin.reports.vendors', compact('vendors', 'stats'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('vendors-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function usersReport()
    {
        $users = User::with('orders')
            ->where('role', 'user')
            ->get()
            ->map(function ($user) {
                $user->total_orders     = $user->orders->count();
                $user->delivered_orders = $user->orders->where('status', 'delivered')->count();
                $user->total_spent      = $user->orders->where('status', 'delivered')->sum('total_amount');
                return $user;
            });

        $stats = [
            'total'         => $users->count(),
            'active'        => $users->where('total_orders', '>', 0)->count(),
            'total_orders'  => $users->sum('total_orders'),
            'total_revenue' => $users->sum('total_spent'),
        ];

        $pdf = Pdf::loadView('admin.reports.users', compact('users', 'stats'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('users-report-' . now()->format('Y-m-d') . '.pdf');
    }
}
