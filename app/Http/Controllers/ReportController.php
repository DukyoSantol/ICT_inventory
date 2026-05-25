<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\PurchaseOrder;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function inventory(Request $request)
    {
        $query = Inventory::with(['product', 'warehouse']);

        if ($request->filled('warehouse_id')) {
            $query->byWarehouse($request->warehouse_id);
        }

        if ($request->filled('category_id')) {
            $query->whereHas('product', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            });
        }

        $inventory = $query->orderBy('quantity', 'desc')->get();

        // Summary
        $totalItems = $inventory->count();
        $totalValue = $inventory->sum(function ($item) {
            return $item->quantity * $item->product->cost_price;
        });
        $lowStockItems = $inventory->filter(fn($item) => $item->is_low_stock)->count();

        return view('reports.inventory', compact('inventory', 'totalItems', 'totalValue', 'lowStockItems'));
    }

    public function sales(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $orders = Order::where('type', Order::TYPE_SALE)
            ->whereBetween('ordered_at', [$startDate, $endDate])
            ->with('customer')
            ->orderBy('ordered_at', 'desc')
            ->get();

        // Daily sales summary
        $dailySales = Order::where('type', Order::TYPE_SALE)
            ->whereBetween('ordered_at', [$startDate, $endDate])
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->selectRaw('DATE(ordered_at) as date, COUNT(*) as orders, SUM(total_amount) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Summary
        $totalOrders = $orders->count();
        $totalRevenue = $orders->where('status', '!=', Order::STATUS_CANCELLED)->sum('total_amount');
        $totalProfit = $orders->where('status', '!=', Order::STATUS_CANCELLED)->sum(function ($order) {
            return $order->items->sum('profit');
        });

        return view('reports.sales', compact('orders', 'dailySales', 'totalOrders', 'totalRevenue', 'totalProfit', 'startDate', 'endDate'));
    }

    public function purchases(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $purchaseOrders = PurchaseOrder::whereBetween('created_at', [$startDate, $endDate])
            ->with('supplier')
            ->orderBy('created_at', 'desc')
            ->get();

        // Supplier summary
        $supplierSummary = PurchaseOrder::whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', PurchaseOrder::STATUS_CANCELLED)
            ->selectRaw('supplier_id, SUM(total_amount) as total')
            ->with('supplier')
            ->groupBy('supplier_id')
            ->get();

        // Summary
        $totalPOs = $purchaseOrders->count();
        $totalAmount = $purchaseOrders->where('status', '!=', PurchaseOrder::STATUS_CANCELLED)->sum('total_amount');
        $pendingPOs = $purchaseOrders->where('status', PurchaseOrder::STATUS_SENT)->count();

        return view('reports.purchases', compact('purchaseOrders', 'supplierSummary', 'totalPOs', 'totalAmount', 'pendingPOs', 'startDate', 'endDate'));
    }

    public function movements(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());

        $query = InventoryTransaction::with(['product', 'warehouse', 'user'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('product_id')) {
            $query->byProduct($request->product_id);
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate(50)->withQueryString();

        // Summary by type
        $summaryByType = InventoryTransaction::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('type, COUNT(*) as count, SUM(ABS(quantity)) as total_quantity')
            ->groupBy('type')
            ->get();

        $types = InventoryTransaction::getTypes();

        return view('reports.movements', compact('movements', 'summaryByType', 'types', 'startDate', 'endDate'));
    }

    public function products(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonths(6)->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        // Top selling products
        $topProducts = \App\Models\OrderItem::whereHas('order', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('ordered_at', [$startDate, $endDate])
                    ->where('status', '!=', Order::STATUS_CANCELLED);
            })
            ->selectRaw('product_id, SUM(quantity) as total_sold, SUM(total_price) as total_revenue, AVG(unit_price) as avg_price')
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->take(20)
            ->get();

        // Slow moving products (no sales in last 30 days)
        $slowMovingProducts = Product::whereDoesntHave('orderItems', function ($q) {
                $q->whereHas('order', function ($sq) {
                    $sq->where('ordered_at', '>=', now()->subDays(30));
                });
            })
            ->where('is_active', true)
            ->with('inventory')
            ->take(20)
            ->get();

        return view('reports.products', compact('topProducts', 'slowMovingProducts', 'startDate', 'endDate'));
    }

    public function export(Request $request, $type)
    {
        $format = $request->input('format', 'xlsx');

        switch ($type) {
            case 'inventory':
                return \Excel::download(new \App\Exports\InventoryExport(), "inventory_report.{$format}");
            case 'sales':
                return \Excel::download(new \App\Exports\SalesExport($request->all()), "sales_report.{$format}");
            case 'purchases':
                return \Excel::download(new \App\Exports\PurchasesExport($request->all()), "purchases_report.{$format}");
        }

        return redirect()->route('reports.index')
            ->with('error', 'Invalid report type.');
    }
}
