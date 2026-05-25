@extends('layouts.app')

@section('title', 'Inventory Report')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>ICT Equipment Inventory Report</h1>
        <div class="btn-group">
            <a href="{{ route('admin.inventory-report', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-outline-danger">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.inventory-report') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="maintenance" {{ request('status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="disposed" {{ request('status') == 'disposed' ? 'selected' : '' }}>Disposed</option>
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
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Total Equipment</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $equipment->total() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Available</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $equipment->where('status', 'available')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Assigned</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $equipment->where('status', 'assigned')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card danger h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Maintenance</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $equipment->where('status', 'maintenance')->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Equipment Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">ICT Equipment List</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Item Code</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Serial No.</th>
                            <th>Status</th>
                            <th>Assigned To</th>
                            <th>Acquisition Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($equipment as $item)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $item->item_code }}</span></td>
                                <td class="fw-bold">{{ $item->name }}</td>
                                <td>{{ $item->category->name }}</td>
                                <td>{{ ucfirst($item->equipment_type) }}</td>
                                <td>{{ $item->serial_number ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->status === 'available' ? 'success' : ($item->status === 'assigned' ? 'primary' : ($item->status === 'maintenance' ? 'warning' : 'danger')) }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($item->currentAssignment)
                                        {{ optional($item->currentAssignment?->personnel)->full_name ?? 'Not Assigned' }}
                                    @else
                                        <span class="text-muted">Not Assigned</span>
                                    @endif
                                </td>
                                <td>{{ $item->acquisition_date?->format('M d, Y') ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $equipment->firstItem() ?? 0 }} to {{ $equipment->lastItem() ?? 0 }} of {{ $equipment->total() }} entries
                </div>
                {{ $equipment->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
