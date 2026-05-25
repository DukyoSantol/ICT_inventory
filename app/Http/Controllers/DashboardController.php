<?php

namespace App\Http\Controllers;

use App\Models\HrEmployee;
use App\Models\IctEquipment;
use App\Models\OfficeSupply;
use App\Models\AssignedItem;
use App\Models\ItemRequest;
use App\Models\StockLog;
use App\Helpers\CollectionHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // Get summary statistics with fallback values
            $totalIctEquipment = IctEquipment::count() ?? 0;
            $totalOfficeSupplies = OfficeSupply::sum('quantity') ?? 0;
            $totalAvailableStock = (OfficeSupply::sum('available_stock') ?? 0) + (IctEquipment::available()->count() ?? 0);
            $totalPersonnel = HrEmployee::search(status: 'active')->count();
            
            // Low stock alerts with fallback
            $lowStockItems = OfficeSupply::lowStock()->count() ?? 0;
            $outOfStockItems = OfficeSupply::outOfStock()->count() ?? 0;
            
            // Recently issued items (last 7 days) with fallback
            $recentlyIssued = AssignedItem::with('assignedBy')
                ->where('date_assigned', '>=', Carbon::now()->subDays(7))
                ->orderBy('date_assigned', 'desc')
                ->take(10)
                ->get() ?? collect();
            
            // Pending requests with fallback
            $pendingRequests = ItemRequest::pending()->count() ?? 0;
            
            // Equipment distribution by type with fallback
            $equipmentByType = IctEquipment::select('equipment_type', DB::raw('count(*) as count'))
                ->groupBy('equipment_type')
                ->get() ?? collect();
            
            // Monthly usage statistics (last 6 months) with fallback
            $monthlyUsage = StockLog::select(
                    DB::raw('DATE_FORMAT(created_at, "%Y-%m") as month'),
                    DB::raw('SUM(CASE WHEN transaction_type = "out" THEN quantity ELSE 0 END) as total_out'),
                    DB::raw('SUM(CASE WHEN transaction_type = "in" THEN quantity ELSE 0 END) as total_in')
                )
                ->where('created_at', '>=', Carbon::now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get() ?? collect();
            
            // Personnel by division with fallback
            $personnelByDivision = HrEmployee::search(status: 'active')
                ->groupBy('division')
                ->map(fn($group) => ['division' => $group->first()->division, 'count' => $group->count()])
                ->values() ?? collect();
            
            // Top issued items this month with fallback
            $topIssuedItems = AssignedItem::select(
                    'item_type',
                    'item_id',
                    DB::raw('count(*) as issued_count'),
                    DB::raw('sum(quantity) as total_quantity')
                )
                ->with('item')
                ->where('date_assigned', '>=', Carbon::now()->startOfMonth())
                ->groupBy('item_type', 'item_id')
                ->orderBy('issued_count', 'desc')
                ->take(5)
                ->get() ?? collect();
            
            return view('dashboard.index', compact(
                'totalIctEquipment',
                'totalOfficeSupplies',
                'totalAvailableStock',
                'totalPersonnel',
                'lowStockItems',
                'outOfStockItems',
                'recentlyIssued',
                'pendingRequests',
                'equipmentByType',
                'monthlyUsage',
                'personnelByDivision',
                'topIssuedItems'
            ));
        } catch (\Exception $e) {
            // Log the error and return empty data
            \Log::error('Dashboard error: ' . $e->getMessage());
            
            return view('dashboard.index', [
                'totalIctEquipment' => 0,
                'totalOfficeSupplies' => 0,
                'totalAvailableStock' => 0,
                'totalPersonnel' => 0,
                'lowStockItems' => 0,
                'outOfStockItems' => 0,
                'recentlyIssued' => collect(),
                'pendingRequests' => 0,
                'equipmentByType' => collect(),
                'monthlyUsage' => collect(),
                'personnelByDivision' => collect(),
                'topIssuedItems' => collect()
            ]);
        }
    }

    public function getStockAlerts()
    {
        try {
            $lowStockItems = OfficeSupply::lowStock()->with('category')->get() ?? collect();
            $outOfStockItems = OfficeSupply::outOfStock()->with('category')->get() ?? collect();

            return response()->json([
                'low_stock' => $lowStockItems->map(function ($item) {
                    return [
                        'id' => $item->id ?? 0,
                        'name' => $item->name ?? 'Unknown',
                        'item_code' => $item->item_code ?? 'N/A',
                        'category' => $item->category?->name ?? 'Uncategorized',
                        'current_stock' => $item->available_stock ?? 0,
                        'minimum_stock' => $item->minimum_stock ?? 0,
                        'unit' => $item->unit ?? 'pcs',
                    ];
                }),
                'out_of_stock' => $outOfStockItems->map(function ($item) {
                    return [
                        'id' => $item->id ?? 0,
                        'name' => $item->name ?? 'Unknown',
                        'item_code' => $item->item_code ?? 'N/A',
                        'category' => $item->category?->name ?? 'Uncategorized',
                        'unit' => $item->unit ?? 'pcs',
                    ];
                })
            ]);
        } catch (\Exception $e) {
            \Log::error('Stock alerts error: ' . $e->getMessage());
            return response()->json([
                'low_stock' => [],
                'out_of_stock' => []
            ]);
        }
    }
}
