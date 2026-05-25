@extends('layouts.app')

@section('title', $personnel->full_name . ' - Requests')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Requests - {{ $personnel->full_name }}</h1>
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
                            <div class="text-uppercase mb-1">Total Requests</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $requests->total() }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-clipboard-list"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Pending</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $requests->where('status', 'pending')->count() }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-clock"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Approved</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $requests->where('status', 'approved')->count() }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Requests</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Type</th>
                            <th>Requested</th>
                            <th>Approved</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Approved By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $request->item_name }}</div>
                                    <small class="text-muted">{{ $request->reason }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $request->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                        {{ ucfirst(str_replace('_', ' ', $request->item_type)) }}
                                    </span>
                                </td>
                                <td>{{ $request->quantity_requested }}</td>
                                <td>{{ $request->quantity_approved ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $request->status === 'approved' ? 'success' : ($request->status === 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td>{{ $request->created_at->format('M d, Y') }}</td>
                                <td>{{ $request->approvedBy?->name ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('requests.show', $request) }}" class="btn btn-sm btn-outline-primary">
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
                    Showing {{ $requests->firstItem() ?? 0 }} to {{ $requests->lastItem() ?? 0 }} of {{ $requests->total() }} entries
                </div>
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
