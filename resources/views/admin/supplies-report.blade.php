@extends('layouts.app')

@section('title', 'Supplies Report')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Office Supplies Report</h1>
        <a href="{{ route('admin.supplies-report', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.supplies-report') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <select name="stock_level" class="form-select">
                            <option value="">All Stock Levels</option>
                            <option value="normal" {{ request('stock_level') == 'normal' ? 'selected' : '' }}>Normal</option>
                            <option value="low" {{ request('stock_level') == 'low' ? 'selected' : '' }}>Low Stock</option>
                            <option value="out" {{ request('stock_level') == 'out' ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Total Items</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $supplies->total() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Low Stock</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $supplies->filter(function($s) { return $s->available_stock <= $s->minimum_stock; })->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card danger h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Out of Stock</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $supplies->where('available_stock', '<=', 0)->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Supplies Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Office Supplies List</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Item Code</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Unit</th>
                            <th>Available Stock</th>
                            <th>Min Stock</th>
                            <th>Unit Cost</th>
                            <th>Total Value</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($supplies as $supply)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $supply->item_code }}</span></td>
                                <td class="fw-bold">{{ $supply->name }}</td>
                                <td>{{ $supply->category->name }}</td>
                                <td>{{ $supply->unit }}</td>
                                <td class="fw-bold">{{ $supply->available_stock }}</td>
                                <td>{{ $supply->minimum_stock }}</td>
                                <td>₱{{ number_format($supply->unit_cost ?? 0, 2) }}</td>
                                <td>₱{{ number_format($supply->total_value ?? 0, 2) }}</td>
                                <td>
                                    @php
                                        $stockStatus = $supply->available_stock <= 0 ? 'out_of_stock' : ($supply->available_stock <= $supply->minimum_stock ? 'low_stock' : 'available');
                                    @endphp
                                    <span class="badge bg-{{ $stockStatus === 'available' ? 'success' : ($stockStatus === 'low_stock' ? 'warning' : 'danger') }}">
                                        {{ ucfirst(str_replace('_', ' ', $stockStatus)) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $supplies->firstItem() ?? 0 }} to {{ $supplies->lastItem() ?? 0 }} of {{ $supplies->total() }} entries
                </div>
                {{ $supplies->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
