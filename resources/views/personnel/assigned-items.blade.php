@extends('layouts.app')

@section('title', $personnel->full_name . ' - Assigned Items')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Assigned Items - {{ $personnel->full_name }}</h1>
            <p class="text-muted">{{ $personnel->employee_id }} | {{ $personnel->division }} | {{ $personnel->position }}</p>
        </div>
        <a href="{{ route('personnel.show', $personnel) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Personnel
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Total Assigned</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $assignedItems->total() }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-box-seam"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Currently Assigned</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $assignedItems->where('status', 'assigned')->count() }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Returned</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $assignedItems->where('status', 'returned')->count() }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-arrow-return-left"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assigned Items Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Assigned Items</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Date Assigned</th>
                            <th>Date Returned</th>
                            <th>Status</th>
                            <th>Assigned By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignedItems as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->item_name }}</div>
                                    @if($item->item)
                                        <small class="text-muted">{{ $item->item->brand ?? '' }} {{ $item->item->model ?? '' }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $item->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                        {{ ucfirst(str_replace('_', ' ', $item->item_type)) }}
                                    </span>
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ $item->date_assigned?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>{{ $item->date_returned?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->status === 'assigned' ? 'primary' : ($item->status === 'returned' ? 'success' : ($item->status === 'damaged' ? 'danger' : 'warning')) }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>
                                <td>{{ $item->assignedBy?->name ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('assignments.show', $item) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $assignedItems->firstItem() ?? 0 }} to {{ $assignedItems->lastItem() ?? 0 }} of {{ $assignedItems->total() }} entries
                </div>
                {{ $assignedItems->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
