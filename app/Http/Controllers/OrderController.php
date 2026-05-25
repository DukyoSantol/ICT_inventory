<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Warehouse;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Http\Requests\OrderRequest;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'warehouse', 'user']);

        // Filters
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('warehouse_id')) {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereBetween('ordered_at', [$request->date_from, $request->date_to]);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($sq) use ($search) {
                        $sq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(20)->withQueryString();
        $warehouses = Warehouse::active()->get();

        return view('orders.index', compact('orders', 'warehouses'));
    }

    public function create()
    {
        $customers = Customer::active()->orderBy('name')->get();
        $warehouses = Warehouse::active()->get();
        $products = Product::active()
            ->with(['inventory', 'category'])
            ->get();

        return view('orders.create', compact('customers', 'warehouses', 'products'));
    }

    public function store(OrderRequest $request)
    {
        $validated = $request->validated();

        // Create order
        $order = Order::create([
            'customer_id' => $validated['customer_id'],
            'user_id' => auth()->id(),
            'warehouse_id' => $validated['warehouse_id'],
            'status' => Order::STATUS_PENDING,
            'type' => $validated['type'] ?? Order::TYPE_SALE,
            'notes' => $validated['notes'] ?? null,
            'ordered_at' => now(),
            'shipping_address' => $validated['shipping_address'] ?? null,
            'billing_address' => $validated['billing_address'] ?? null,
        ]);

        // Create order items
        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'product_variant_id' => $item['variant_id'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'cost_price' => $product->cost_price,
                'discount_amount' => $item['discount'] ?? 0,
                'tax_amount' => ($item['quantity'] * $item['unit_price']) * 0.10,
            ]);
        }

        // Calculate totals
        $order->calculateTotals();

        // Reserve inventory for sale orders
        if ($order->type === Order::TYPE_SALE) {
            $this->reserveInventory($order);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'warehouse', 'user', 'items.product', 'items.variant']);
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        if ($order->status !== Order::STATUS_PENDING) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Only pending orders can be edited.');
        }

        $order->load('items.product');
        $customers = Customer::active()->orderBy('name')->get();
        $warehouses = Warehouse::active()->get();

        return view('orders.edit', compact('order', 'customers', 'warehouses'));
    }

    public function update(OrderRequest $request, Order $order)
    {
        if ($order->status !== Order::STATUS_PENDING) {
            return redirect()->route('orders.show', $order)
                ->with('error', 'Only pending orders can be updated.');
        }

        $validated = $request->validated();

        $order->update($validated);
        $order->calculateTotals();

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    public function destroy(Order $order)
    {
        if ($order->status === Order::STATUS_DELIVERED) {
            return redirect()->route('orders.index')
                ->with('error', 'Cannot delete delivered orders.');
        }

        // Release reserved inventory
        if ($order->type === Order::TYPE_SALE) {
            foreach ($order->items as $item) {
                $inventory = Inventory::where('product_id', $item->product_id)
                    ->where('warehouse_id', $order->warehouse_id)
                    ->first();

                if ($inventory) {
                    $inventory->releaseStock($item->quantity);
                }
            }
        }

        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', [
                Order::STATUS_PENDING,
                Order::STATUS_PROCESSING,
                Order::STATUS_CONFIRMED,
                Order::STATUS_SHIPPED,
                Order::STATUS_DELIVERED,
                Order::STATUS_CANCELLED,
            ]),
            'notes' => 'nullable|string',
        ]);

        $newStatus = $validated['status'];
        $oldStatus = $order->status;

        // Validate status transitions
        if ($newStatus === Order::STATUS_SHIPPED) {
            $this->fulfillOrder($order);
            $order->shipped_at = now();
            $order->tracking_number = $request->input('tracking_number');
        }

        if ($newStatus === Order::STATUS_DELIVERED) {
            $order->delivered_at = now();
        }

        if ($newStatus === Order::STATUS_CANCELLED) {
            $this->cancelOrder($order);
        }

        $order->status = $newStatus;
        $order->save();

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order status updated to ' . $newStatus);
    }

    private function reserveInventory(Order $order)
    {
        foreach ($order->items as $item) {
            $inventory = Inventory::firstOrCreate(
                [
                    'product_id' => $item->product_id,
                    'warehouse_id' => $order->warehouse_id,
                ],
                ['quantity' => 0, 'quantity_reserved' => 0]
            );

            $inventory->reserveStock($item->quantity);
        }
    }

    private function fulfillOrder(Order $order)
    {
        foreach ($order->items as $item) {
            $inventory = Inventory::where('product_id', $item->product_id)
                ->where('warehouse_id', $order->warehouse_id)
                ->first();

            if ($inventory) {
                $oldQuantity = $inventory->quantity;

                // Release and deduct
                $inventory->releaseStock($item->quantity);
                $inventory->quantity -= $item->quantity;
                $inventory->save();

                // Create transaction
                InventoryTransaction::create([
                    'product_id' => $item->product_id,
                    'warehouse_id' => $order->warehouse_id,
                    'type' => InventoryTransaction::TYPE_SALE,
                    'quantity' => -$item->quantity,
                    'previous_quantity' => $oldQuantity,
                    'new_quantity' => $inventory->quantity,
                    'unit_cost' => $item->cost_price,
                    'total_cost' => $item->quantity * $item->cost_price,
                    'reference_type' => Order::class,
                    'reference_id' => $order->id,
                    'user_id' => auth()->id(),
                ]);
            }
        }
    }

    private function cancelOrder(Order $order)
    {
        // Release reserved inventory
        if ($order->type === Order::TYPE_SALE) {
            foreach ($order->items as $item) {
                $inventory = Inventory::where('product_id', $item->product_id)
                    ->where('warehouse_id', $order->warehouse_id)
                    ->first();

                if ($inventory) {
                    $inventory->releaseStock($item->quantity);
                }
            }
        }
    }
}
