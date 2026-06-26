<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Display report details.
     */
    public function index(Request $request)
    {
        $totalProductsCount = Product::count();
        $totalQuantity = \App\Models\Inventory::sum('quantity');
        $totalValue = DB::table('inventories')
            ->join('products', 'inventories.product_id', '=', 'products.id')
            ->sum(DB::raw('products.price * inventories.quantity'));
        $lowStockCount = \App\Models\Inventory::where('stock_status', 'low_stock')->count();
        $outOfStockCount = \App\Models\Inventory::where('stock_status', 'out_of_stock')->count();

        // Total sales from database orders
        $totalSales = \App\Models\Order::sum('grand_total');

        // Get all products for selection
        $allProducts = Product::orderBy('name')->get();

        // Selected product
        $selectedProductId = $request->input('product_id');
        if (!$selectedProductId && $allProducts->isNotEmpty()) {
            $selectedProductId = $allProducts->first()->id;
        }

        $selectedProduct = null;
        $dailySales = [];
        $dailyQuantities = [];
        $chartLabels = [];

        if ($selectedProductId) {
            $selectedProduct = Product::find($selectedProductId);
            
            // Calculate daily sales and quantities of this product for the last 7 calendar days
            for ($i = 6; $i >= 0; $i--) {
                $date = now()->subDays($i)->format('Y-m-d');
                $label = now()->subDays($i)->format('d M');
                
                $salesSum = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->where('order_items.product_id', $selectedProductId)
                    ->whereDate('orders.created_at', $date)
                    ->sum('order_items.total');

                $qtySum = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->where('order_items.product_id', $selectedProductId)
                    ->whereDate('orders.created_at', $date)
                    ->sum('order_items.quantity');
                    
                $dailySales[] = (float)$salesSum;
                $dailyQuantities[] = (int)$qtySum;
                $chartLabels[] = $label;
            }
        }

        // Top products by stock value or stock quantity for Stock Level Analysis table
        $topProducts = Product::select('products.*')
            ->join('inventories', 'products.id', '=', 'inventories.product_id')
            ->orderBy('inventories.quantity', 'desc')
            ->take(5)
            ->with('inventory')
            ->get();

        return view('reports', compact(
            'totalProductsCount',
            'totalQuantity',
            'totalValue',
            'lowStockCount',
            'outOfStockCount',
            'totalSales',
            'allProducts',
            'selectedProductId',
            'selectedProduct',
            'dailySales',
            'dailyQuantities',
            'chartLabels',
            'topProducts'
        ));
    }
}
