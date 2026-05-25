<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Http\Requests\ProductRequest;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'inventory']);

        // Filters
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $isActive = $request->status === 'active';
            $query->where('is_active', $isActive);
        }

        if ($request->filled('stock_status')) {
            switch ($request->stock_status) {
                case 'in_stock':
                    $query->inStock();
                    break;
                case 'low_stock':
                    $query->LowStock();
                    break;
                case 'out_of_stock':
                    $query->outOfStock();
                    break;
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('barcode', 'like', "%{$search}%");
            });
        }

        $products = $query->orderBy('name')->paginate(20)->withQueryString();
        $categories = Category::active()->orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        $suppliers = Supplier::active()->orderBy('name')->get();

        return view('products.create', compact('categories', 'suppliers'));
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated());

        // Attach suppliers if provided
        if ($request->has('suppliers')) {
            $product->suppliers()->sync($this->formatSuppliers($request->suppliers));
        }

        // Create initial inventory for each warehouse if tracking
        if ($product->is_trackable) {
            $warehouseIds = $request->input('warehouses', []);
            foreach ($warehouseIds as $warehouseId) {
                \App\Models\Inventory::create([
                    'product_id' => $product->id,
                    'warehouse_id' => $warehouseId,
                    'quantity' => 0,
                ]);
            }
        }

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'suppliers', 'inventory.warehouse', 'variants']);

        // Get transaction history
        $transactions = $product->transactions()
            ->with(['warehouse', 'user'])
            ->recent(20)
            ->get();

        // Get order history
        $orderItems = $product->orderItems()
            ->with(['order.customer', 'order.warehouse'])
            ->latest()
            ->take(20)
            ->get();

        return view('products.show', compact('product', 'transactions', 'orderItems'));
    }

    public function edit(Product $product)
    {
        $product->load('suppliers');
        $categories = Category::active()->orderBy('name')->get();
        $suppliers = Supplier::active()->orderBy('name')->get();

        return view('products.edit', compact('product', 'categories', 'suppliers'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        // Update suppliers
        if ($request->has('suppliers')) {
            $product->suppliers()->sync($this->formatSuppliers($request->suppliers));
        }

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Check if product has inventory
        $totalStock = $product->inventory->sum('quantity');
        if ($totalStock > 0) {
            return redirect()->route('products.index')
                ->with('error', 'Cannot delete product with inventory. Please transfer or adjust stock first.');
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

    public function export(Request $request)
    {
        return Excel::download(new ProductsExport($request->all()), 'products.xlsx');
    }

    public function barcode(Product $product)
    {
        return view('products.barcode', compact('product'));
    }

    private function formatSuppliers(array $suppliers)
    {
        $formatted = [];
        foreach ($suppliers as $supplier) {
            $formatted[$supplier['id']] = [
                'supplier_sku' => $supplier['sku'] ?? null,
                'cost_price' => $supplier['cost_price'] ?? 0,
                'lead_time' => $supplier['lead_time'] ?? null,
                'is_preferred' => $supplier['is_preferred'] ?? false,
            ];
        }
        return $formatted;
    }
}
