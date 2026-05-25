@extends('layouts.app')

@section('title', 'Assignment History')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Assignment History</h1>
        <a href="{{ route('assignments.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Active Assignments
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('assignments.history') }}">
                <div class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="search" class="form-control" placeholder="Search by personnel or item name..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Returned</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $assignments->where('status', 'returned')->count() }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-arrow-return-left"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Damaged</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $assignments->where('status', 'damaged')->count() }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card danger h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Lost</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $assignments->where('status', 'lost')->count() }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-x-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Total Records</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $assignments->total() }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-journal-text"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- History Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Closed Assignment Records</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Type</th>
                            <th>Personnel</th>
                            <th>Qty</th>
                            <th>Date Assigned</th>
                            <th>Date Returned</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignments as $assignment)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $assignment->item_name }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $assignment->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                        {{ ucfirst(str_replace('_', ' ', $assignment->item_type)) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ optional($assignment->personnel)->full_name ?? 'Unknown' }}</div>
                                    <small class="text-muted">{{ optional($assignment->personnel)->employee_id ?? 'N/A' }}</small>
                                </td>
                                <td>{{ $assignment->quantity }}</td>
                                <td>{{ $assignment->date_assigned?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>{{ $assignment->date_returned?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $assignment->status === 'returned' ? 'success' : ($assignment->status === 'damaged' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($assignment->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('assignments.show', $assignment) }}" class="btn btn-sm btn-outline-primary">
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
                    Showing {{ $assignments->firstItem() ?? 0 }} to {{ $assignments->lastItem() ?? 0 }} of {{ $assignments->total() }} entries
                </div>
                {{ $assignments->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
