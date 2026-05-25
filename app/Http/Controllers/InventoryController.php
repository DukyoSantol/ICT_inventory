<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\InventoryTransaction;
use App\Http\Requests\InventoryAdjustmentRequest;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Inventory::with(['product', 'warehouse']);

        // Filters
        if ($request->filled('warehouse_id')) {
            $query->byWarehouse($request->warehouse_id);
        }

        if ($request->filled('product_id')) {
            $query->byProduct($request->product_id);
        }

        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'low_stock':
                    $query->LowStock();
                    break;
                case 'in_stock':
                    $query->where('quantity', '>', 0);
                    break;
                case 'out_of_stock':
                    $query->where('quantity', '<=', 0);
                    break;
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        $inventory = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $warehouses = Warehouse::active()->get();

        return view('inventory.index', compact('inventory', 'warehouses'));
    }

    public function show(Inventory $inventory)
    {
        $inventory->load(['product', 'warehouse', 'transactions.user']);

        $transactions = $inventory->transactions()
            ->with('user')
            ->recent(50)
            ->get();

        return view('inventory.show', compact('inventory', 'transactions'));
    }

    public function adjust(InventoryAdjustmentRequest $request, Inventory $inventory)
    {
        $validated = $request->validated();

        $oldQuantity = $inventory->quantity;
        $adjustment = $validated['adjustment_quantity'];
        $newQuantity = $validated['new_quantity'];

        // Update inventory
        $inventory->update([
            'quantity' => $newQuantity,
            'notes' => $validated['notes'] ?? $inventory->notes,
        ]);

        // Create transaction record
        InventoryTransaction::create([
            'product_id' => $inventory->product_id,
            'warehouse_id' => $inventory->warehouse_id,
            'type' => $adjustment > 0 ? InventoryTransaction::TYPE_ADJUSTMENT : InventoryTransaction::TYPE_ADJUSTMENT,
            'quantity' => $adjustment,
            'previous_quantity' => $oldQuantity,
            'new_quantity' => $newQuantity,
            'reason' => $validated['reason'],
            'notes' => $validated['notes'] ?? null,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('inventory.show', $inventory)
            ->with('success', 'Inventory adjusted successfully.');
    }

    public function transfer(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'to_warehouse_id' => 'required|exists:warehouses,id|different:warehouse_id',
            'quantity' => 'required|numeric|min:0.01|max:' . $inventory->quantity,
            'notes' => 'nullable|string',
        ]);

        $transferQuantity = $validated['quantity'];

        // Deduct from source
        $inventory->quantity -= $transferQuantity;
        $inventory->save();

        // Add to destination
        $destinationInventory = Inventory::firstOrCreate(
            [
                'product_id' => $inventory->product_id,
                'warehouse_id' => $validated['to_warehouse_id'],
            ],
            ['quantity' => 0]
        );
        $destinationInventory->quantity += $transferQuantity;
        $destinationInventory->save();

        // Create transaction records
        InventoryTransaction::create([
            'product_id' => $inventory->product_id,
            'warehouse_id' => $inventory->warehouse_id,
            'type' => InventoryTransaction::TYPE_TRANSFER,
            'quantity' => -$transferQuantity,
            'previous_quantity' => $inventory->quantity + $transferQuantity,
            'new_quantity' => $inventory->quantity,
            'reason' => 'Transfer to ' . $destinationInventory->warehouse->name,
            'notes' => $validated['notes'] ?? null,
            'user_id' => auth()->id(),
        ]);

        InventoryTransaction::create([
            'product_id' => $inventory->product_id,
            'warehouse_id' => $validated['to_warehouse_id'],
            'type' => InventoryTransaction::TYPE_TRANSFER,
            'quantity' => $transferQuantity,
            'previous_quantity' => $destinationInventory->quantity - $transferQuantity,
            'new_quantity' => $destinationInventory->quantity,
            'reason' => 'Transfer from ' . $inventory->warehouse->name,
            'notes' => $validated['notes'] ?? null,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('inventory.show', $inventory)
            ->with('success', 'Inventory transferred successfully.');
    }

    public function count(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'counted_quantity' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $oldQuantity = $inventory->quantity;
        $countedQuantity = $validated['counted_quantity'];
        $adjustment = $countedQuantity - $oldQuantity;

        // Update inventory
        $inventory->update([
            'quantity' => $countedQuantity,
            'last_counted_at' => now(),
            'notes' => $validated['notes'] ?? $inventory->notes,
        ]);

        // Create transaction record if there's a discrepancy
        if ($adjustment != 0) {
            InventoryTransaction::create([
                'product_id' => $inventory->product_id,
                'warehouse_id' => $inventory->warehouse_id,
                'type' => InventoryTransaction::TYPE_ADJUSTMENT,
                'quantity' => $adjustment,
                'previous_quantity' => $oldQuantity,
                'new_quantity' => $countedQuantity,
                'reason' => 'Physical count adjustment',
                'notes' => $validated['notes'] ?? null,
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->route('inventory.show', $inventory)
            ->with('success', 'Inventory count recorded successfully.');
    }

    public function history(Request $request)
    {
        $query = InventoryTransaction::with(['product', 'warehouse', 'user', 'supplier']);

        // Filters
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('warehouse_id')) {
            $query->byWarehouse($request->warehouse_id);
        }

        if ($request->filled('product_id')) {
            $query->byProduct($request->product_id);
        }

        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->byDateRange($request->date_from, $request->date_to);
        }

        $transactions = $query->orderBy('created_at', 'desc')->paginate(30)->withQueryString();
        $warehouses = Warehouse::active()->get();
        $types = InventoryTransaction::getTypes();

        return view('inventory.history', compact('transactions', 'warehouses', 'types'));
    }
}
