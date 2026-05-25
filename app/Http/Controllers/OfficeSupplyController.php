<?php

namespace App\Http\Controllers;

use App\Models\OfficeSupply;
use App\Models\Category;
use App\Models\StockLog;
use App\Models\AssignedItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use DB;

class OfficeSupplyController extends Controller
{
    public function index(Request $request)
    {
        $supplies = OfficeSupply::with(['category', 'createdBy'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('item_code', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->stock_level, function ($query, $level) {
                switch ($level) {
                    case 'low':
                        $query->whereRaw('available_stock <= minimum_stock');
                        break;
                    case 'out':
                        $query->where('available_stock', '<=', 0);
                        break;
                    case 'normal':
                        $query->whereRaw('available_stock > minimum_stock');
                        break;
                }
            })
            ->orderBy('name')
            ->paginate(20);

        $categories = Category::orderBy('name')->get();

        return view('office-supplies.index', compact('supplies', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('office-supplies.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_code' => 'required|string|unique:office_supplies',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
            'quantity' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $supply = OfficeSupply::create([
                'item_code' => $request->item_code,
                'name' => $request->name,
                'category_id' => $request->category_id,
                'description' => $request->description,
                'unit' => $request->unit,
                'quantity' => $request->quantity,
                'available_stock' => $request->quantity,
                'minimum_stock' => $request->minimum_stock,
                'unit_cost' => $request->unit_cost,
                'location' => $request->location,
                'notes' => $request->notes,
                'status' => $request->quantity > 0 ? 'available' : 'out_of_stock',
                'created_by' => Auth::id(),
            ]);

            // Create stock log
            StockLog::create([
                'item_id' => $supply->id,
                'item_type' => 'office_supply',
                'transaction_type' => 'in',
                'quantity' => $request->quantity,
                'previous_stock' => 0,
                'new_stock' => $request->quantity,
                'reason' => 'Initial stock',
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return redirect()->route('office-supplies.index')
                ->with('success', 'Office supply created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                ->with('error', 'Error creating office supply: ' . $e->getMessage());
        }
    }

    public function show(OfficeSupply $officeSupply)
    {
        $officeSupply->load(['category', 'createdBy', 'updatedBy', 'stockLogs.user']);
        
        return view('office-supplies.show', compact('officeSupply'));
    }

    public function edit(OfficeSupply $officeSupply)
    {
        $categories = Category::orderBy('name')->get();
        return view('office-supplies.edit', compact('officeSupply', 'categories'));
    }

    public function update(Request $request, OfficeSupply $officeSupply)
    {
        $request->validate([
            'item_code' => ['required', 'string', Rule::unique('office_supplies')->ignore($officeSupply->id)],
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'unit' => 'required|string|max:50',
            'minimum_stock' => 'required|integer|min:0',
            'unit_cost' => 'nullable|numeric|min:0',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $officeSupply->update([
            'item_code' => $request->item_code,
            'name' => $request->name,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'unit' => $request->unit,
            'minimum_stock' => $request->minimum_stock,
            'unit_cost' => $request->unit_cost,
            'location' => $request->location,
            'notes' => $request->notes,
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('office-supplies.index')
            ->with('success', 'Office supply updated successfully.');
    }

    public function destroy(OfficeSupply $officeSupply)
    {
        if ($officeSupply->assignedItems()->exists()) {
            return back()->with('error', 'Cannot delete office supply with assigned items.');
        }

        $officeSupply->delete();
        return redirect()->route('office-supplies.index')
            ->with('success', 'Office supply deleted successfully.');
    }

    public function adjustStock(Request $request, OfficeSupply $officeSupply)
    {
        $request->validate([
            'adjustment_type' => 'required|in:add,subtract,set',
            'quantity' => 'required|integer|min:0',
            'reason' => 'required|string',
        ]);

        $previousStock = $officeSupply->available_stock;
        $newStock = $previousStock;

        switch ($request->adjustment_type) {
            case 'add':
                $newStock += $request->quantity;
                $transactionType = 'in';
                break;
            case 'subtract':
                $newStock = max(0, $previousStock - $request->quantity);
                $transactionType = 'out';
                break;
            case 'set':
                $newStock = $request->quantity;
                $transactionType = 'adjustment';
                break;
        }

        DB::beginTransaction();
        try {
            // Update stock
            $officeSupply->update([
                'available_stock' => $newStock,
                'quantity' => $officeSupply->quantity + ($newStock - $previousStock),
                'status' => $newStock > 0 ? 'available' : 'out_of_stock',
                'updated_by' => Auth::id(),
            ]);

            // Create stock log
            StockLog::create([
                'item_id' => $officeSupply->id,
                'item_type' => 'office_supply',
                'transaction_type' => $transactionType,
                'quantity' => $request->adjustment_type === 'set' ? $newStock - $previousStock : $request->quantity,
                'previous_stock' => $previousStock,
                'new_stock' => $newStock,
                'reason' => $request->reason,
                'user_id' => Auth::id(),
            ]);

            DB::commit();
            return back()->with('success', 'Stock adjusted successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Error adjusting stock: ' . $e->getMessage());
        }
    }

    public function stockHistory(OfficeSupply $officeSupply)
    {
        $stockLogs = $officeSupply->stockLogs()
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('office-supplies.stock-history', compact('officeSupply', 'stockLogs'));
    }
}
