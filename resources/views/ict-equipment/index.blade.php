@extends('layouts.app')

@section('title', 'ICT Equipment Management')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>ICT Equipment Management</h1>
        <a href="{{ route('ict-equipment.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Equipment
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('ict-equipment.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Search by name, code, or serial..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="category_id" class="form-select">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="equipment_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="laptop" {{ request('equipment_type') == 'laptop' ? 'selected' : '' }}>Laptop</option>
                            <option value="desktop" {{ request('equipment_type') == 'desktop' ? 'selected' : '' }}>Desktop</option>
                            <option value="monitor" {{ request('equipment_type') == 'monitor' ? 'selected' : '' }}>Monitor</option>
                            <option value="printer" {{ request('equipment_type') == 'printer' ? 'selected' : '' }}>Printer</option>
                            <option value="scanner" {{ request('equipment_type') == 'scanner' ? 'selected' : '' }}>Scanner</option>
                            <option value="network" {{ request('equipment_type') == 'network' ? 'selected' : '' }}>Network</option>
                            <option value="storage" {{ request('equipment_type') == 'storage' ? 'selected' : '' }}>Storage</option>
                            <option value="other" {{ request('equipment_type') == 'other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>Retired</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="{{ route('ict-equipment.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Equipment Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">ICT Equipment ({{ $equipment->total() }})</h5>
            <div class="btn-group btn-group-sm">
                <a href="{{ route('ict-equipment.export') }}" class="btn btn-outline-success">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
                <a href="{{ route('ict-equipment.export.pdf') }}" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Item Code</th>
                            <th>Name</th>
                            <th>Brand/Model</th>
                            <th>Serial Number</th>
                            <th>Type / Property No.</th>
                            <th>Status</th>
                            <th>Location</th>
                            <th>Warranty</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($equipment as $item)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $item->item_code }}</span></td>
                                <td>
                                    <div class="fw-bold">{{ $item->name }}</div>
                                    @if($item->description)
                                        <small class="text-muted">{{ Str::limit($item->description, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $item->brand }}</div>
                                    <small class="text-muted">{{ $item->model }}</small>
                                </td>
                                <td><code>{{ $item->serial_number }}</code></td>
                                <td>
                                    <div class="mb-1">
                                        <span class="badge bg-info text-capitalize">{{ $item->equipment_type }}</span>
                                    </div>
                                    <div>
                                        <small class="text-muted">Prop: </small><code class="small">{{ $item->property_number }}</code>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $item->status === 'available' ? 'success' : ($item->status === 'assigned' ? 'primary' : ($item->status === 'maintenance' ? 'warning' : 'danger')) }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>{{ $item->location }}</td>
                                <td>
                                    @if($item->warranty_expiry)
                                        <div class="small">
                                            {{ $item->warranty_expiry->format('M d, Y') }}
                                            @if($item->is_warranty_expired)
                                                <span class="badge bg-danger">Expired</span>
                                            @elseif($item->is_warranty_expiring_soon)
                                                <span class="badge bg-warning">Expiring Soon</span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('ict-equipment.show', $item) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('ict-equipment.edit', $item) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if($item->status === 'available')
                                        <a href="{{ route('assignments.create', ['item_type' => 'ict_equipment', 'item_id' => $item->id]) }}" class="btn btn-sm btn-outline-success" title="Assign">
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                        @endif
                                        <form action="{{ route('ict-equipment.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this equipment?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $equipment->firstItem() }} to {{ $equipment->lastItem() }} of {{ $equipment->total() }} entries
                </div>
                {{ $equipment->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
