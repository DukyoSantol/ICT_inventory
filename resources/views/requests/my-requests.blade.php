@extends('layouts.app')

@section('title', 'My Requests')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Requests</h1>
        <a href="{{ route('requests.create-my') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Request
        </a>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Pending</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $stats['pending'] ?? 0 }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-clock"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Approved</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $stats['approved'] ?? 0 }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card danger h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Rejected</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $stats['rejected'] ?? 0 }}</div>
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
                            <div class="text-uppercase mb-1">Total Requests</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $stats['total'] ?? 0 }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-clipboard-list"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">My Request History ({{ $requests->total() }})</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Request ID</th>
                            <th>Item Name</th>
                            <th>Type</th>
                            <th>Requested</th>
                            <th>Approved</th>
                            <th>Status</th>
                            <th>Date Requested</th>
                            <th>Processed By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $request)
                            <tr>
                                <td><span class="badge bg-secondary">#{{ str_pad($request->id, 5, '0', STR_PAD_LEFT) }}</span></td>
                                <td>
                                    <div class="fw-bold">{{ $request->item_name }}</div>
                                    <small class="text-muted">{{ Str::limit($request->reason, 50) }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $request->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                        {{ ucfirst(str_replace('_', ' ', $request->item_type)) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $request->quantity_requested }}</span>
                                    @if($request->item_type === 'office_supply')
                                        <small class="text-muted"> {{ $request->item->unit }}</small>
                                    @endif
                                </td>
                                <td>
                                    @if($request->quantity_approved)
                                        <span class="badge bg-success">{{ $request->quantity_approved }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $request->status === 'approved' ? 'success' : ($request->status === 'rejected' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($request->status) }}
                                    </span>
                                </td>
                                <td>{{ $request->created_at->format('M d, Y H:i') }}</td>
                                <td>
                                    @if($request->approved_by)
                                        {{ $request->approvedBy->name }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('requests.show', $request) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($request->status === 'pending')
                                        <form action="{{ route('requests.destroy', $request) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this request?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel Request">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                        @endif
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
                    Showing {{ $requests->firstItem() }} to {{ $requests->lastItem() }} of {{ $requests->total() }} entries
                </div>
                {{ $requests->links() }}
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('requests.create-my') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Request ICT Equipment
                        </a>
                        <a href="{{ route('requests.create-my') }}" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Request Office Supplies
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Request Guidelines</h6>
                </div>
                <div class="card-body">
                    <ul class="small">
                        <li>All requests are subject to approval by the Supply Officer</li>
                        <li>Provide clear justification for your request</li>
                        <li>Check availability before requesting items</li>
                        <li>Pending requests can be cancelled if needed</li>
                        <li>Approved items will be assigned to you automatically</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
