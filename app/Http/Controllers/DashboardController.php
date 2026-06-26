<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $totalProductsCount = Product::count();
        $totalQuantity = \App\Models\Inventory::sum('quantity');
        $totalValue = DB::table('inventories')
            ->join('products', 'inventories.product_id', '=', 'products.id')
            ->sum(DB::raw('products.price * inventories.quantity'));
        $lowStockCount = \App\Models\Inventory::where('stock_status', 'low_stock')->count();
        $outOfStockCount = \App\Models\Inventory::where('stock_status', 'out_of_stock')->count();

        // Recent products added
        $recentProducts = Product::with('inventory')->latest()->take(5)->get();

        // Recent customer orders
        $recentOrders = \App\Models\Order::with('items.product')->latest()->take(5)->get();

        // Total sales from database orders
        $totalSales = \App\Models\Order::sum('grand_total');

        // Calculate daily sales for the last 7 calendar days
        $dailySales = [];
        $chartLabels = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $label = now()->subDays($i)->format('d M');
            $sum = \App\Models\Order::whereDate('created_at', $date)->sum('grand_total');
            
            $dailySales[] = (float)$sum;
            $chartLabels[] = $label;
        }

        return view('dashboard.index', compact(
            'totalProductsCount',
            'totalQuantity',
            'totalValue',
            'lowStockCount',
            'outOfStockCount',
            'recentProducts',
            'recentOrders',
            'totalSales',
            'dailySales',
            'chartLabels'
        ));
    }
}
