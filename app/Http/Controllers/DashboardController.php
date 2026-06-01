<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_price');
        $totalUsers = User::where('role', 'client')->count();
        $lowStockProducts = Product::where('stock', '<', 20)->count();
        
        // Order stats
        $pendingOrders = Order::where('status', 'en attente de paiement')->count();
        $completedOrders = Order::where('status', 'livrée')->count();
        $inProgressOrders = Order::where('status', 'en cours de livraison')->count();
        
        // Revenue data for chart (last 7 days)
        $revenueData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $revenue = Order::whereDate('created_at', $date)->sum('total_price');
            $revenueData[] = [
                'date' => now()->subDays($i)->format('d M'),
                'revenue' => $revenue
            ];
        }
        
        // Top products
        $topProducts = Product::withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', [
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'totalOrders' => $totalOrders,
            'totalRevenue' => $totalRevenue,
            'totalUsers' => $totalUsers,
            'lowStockProducts' => $lowStockProducts,
            'pendingOrders' => $pendingOrders,
            'completedOrders' => $completedOrders,
            'inProgressOrders' => $inProgressOrders,
            'revenueData' => $revenueData,
            'topProducts' => $topProducts,
        ]);
    }
}
