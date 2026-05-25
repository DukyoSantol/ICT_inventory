@extends('layouts.app')

@section('title', 'Assignments Report')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Assignments Report</h1>
        <a href="{{ route('admin.assignments-report', array_merge(request()->all(), ['export' => 'pdf'])) }}" class="btn btn-outline-danger">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.assignments-report') }}">
                <div class="row g-3">
                    <div class="col-md-2">
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="Date From">
                    </div>
                    <div class="col-md-2">
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="Date To">
                    </div>
                    <div class="col-md-2">
                        <select name="item_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="ict_equipment" {{ request('item_type') == 'ict_equipment' ? 'selected' : '' }}>ICT Equipment</option>
                            <option value="office_supply" {{ request('item_type') == 'office_supply' ? 'selected' : '' }}>Office Supply</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                            <option value="damaged" {{ request('status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                            <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Lost</option>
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
                    <div class="text-uppercase mb-1">Total Assignments</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $assignments->total() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Currently Assigned</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $assignments->where('status', 'assigned')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Returned</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $assignments->where('status', 'returned')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card danger h-100">
                <div class="card-body">
                    <div class="text-uppercase mb-1">Damaged/Lost</div>
                    <div class="h3 mb-0 font-weight-bold">{{ $assignments->whereIn('status', ['damaged', 'lost'])->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assignments Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Assignment Records</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Personnel</th>
                            <th>Division</th>
                            <th>Item</th>
                            <th>Type</th>
                            <th>Qty</th>
                            <th>Date Assigned</th>
                            <th>Date Returned</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignments as $assignment)
                            <tr>
                                <td><span class="badge bg-secondary">#{{ $assignment->id }}</span></td>
                                <td>
                                    <div class="fw-bold">{{ optional($assignment->personnel)->full_name ?? 'Unknown' }}</div>
                                    <small class="text-muted">{{ optional($assignment->personnel)->employee_id ?? 'N/A' }}</small>
                                </td>
                                <td>{{ optional($assignment->personnel)->division ?? 'N/A' }}</td>
                                <td>{{ $assignment->item_name }}</td>
                                <td>
                                    <span class="badge bg-{{ $assignment->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                        {{ ucfirst(str_replace('_', ' ', $assignment->item_type)) }}
                                    </span>
                                </td>
                                <td>{{ $assignment->quantity }}</td>
                                <td>{{ $assignment->date_assigned?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>{{ $assignment->date_returned?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $assignment->status === 'assigned' ? 'primary' : ($assignment->status === 'returned' ? 'success' : ($assignment->status === 'damaged' ? 'warning' : 'danger')) }}">
                                        {{ ucfirst($assignment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $assignments->firstItem() ?? 0 }} to {{ $assignments->lastItem() ?? 0 }} of {{ $assignments->total() }} entries
                </div>
                {{ $assignments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
