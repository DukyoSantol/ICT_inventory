@extends('layouts.app')

@section('title', 'Employee Details - ' . $name)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Employee Details</h1>
        <a href="{{ route('personnel.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="row">
        <!-- Employee Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Employee Information</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                            {{ strtoupper(substr($employee->firstname, 0, 1)) }}{{ strtoupper(substr($employee->surname, 0, 1)) }}
                        </div>
                        <h4>{{ $name }}</h4>
                        <span class="badge bg-{{ $employee->is_active ? 'success' : 'secondary' }}">
                            {{ $employee->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Division:</td>
                            <td>{{ $employee->division ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Position:</td>
                            <td>{{ $employee->position_title ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email:</td>
                            <td>{{ $employee->email_addr ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Contact:</td>
                            <td>{{ $employee->contact ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Type:</td>
                            <td><span class="badge bg-{{ $employee->employee_type === 'regular' ? 'primary' : 'info' }}">{{ ucfirst($employee->employee_type) }}</span></td>
                        </tr>
                        @if($employee->date_hired)
                        <tr>
                            <td class="text-muted">Date Started:</td>
                            <td>{{ \Carbon\Carbon::parse($employee->date_hired)->format('M d, Y') }}</td>
                        </tr>
                        @endif
                    </table>

                    @if($employee->addr)
                    <div class="mt-3">
                        <h6 class="text-muted">Address:</h6>
                        <p class="small">{{ $employee->addr }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Assigned Items and Requests -->
        <div class="col-lg-8">
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card stat-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase mb-1">Equipment Assigned</div>
                                    <div class="h3 mb-0 font-weight-bold">{{ $assignedItems->where('item_type', 'ict_equipment')->where('status', 'assigned')->count() }}</div>
                                </div>
                                <div class="h1"><i class="bi bi-laptop"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card stat-card success h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase mb-1">Supplies Assigned</div>
                                    <div class="h3 mb-0 font-weight-bold">{{ $assignedItems->where('item_type', 'office_supply')->where('status', 'assigned')->sum('quantity') }}</div>
                                </div>
                                <div class="h1"><i class="bi bi-box"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#assigned-items" role="tab">
                                <i class="bi bi-laptop"></i> Assigned Items
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#requests" role="tab">
                                <i class="bi bi-clipboard-list"></i> Requests
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Assigned Items Tab -->
                        <div class="tab-pane fade show active" id="assigned-items" role="tabpanel">
                            @if($assignedItems->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Item</th>
                                                <th>Type</th>
                                                <th>Qty</th>
                                                <th>Date Assigned</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($assignedItems as $assignment)
                                                <tr>
                                                    <td>
                                                        <div class="fw-bold">{{ $assignment->item_name }}</div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $assignment->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                                            {{ ucfirst(str_replace('_', ' ', $assignment->item_type)) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $assignment->quantity }}</td>
                                                    <td>{{ $assignment->date_assigned }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $assignment->status === 'assigned' ? 'primary' : ($assignment->status === 'returned' ? 'success' : 'warning') }}">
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
                                {{ $assignedItems->links() }}
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No items assigned to this employee</p>
                                </div>
                            @endif
                        </div>

                        <!-- Requests Tab -->
                        <div class="tab-pane fade" id="requests" role="tabpanel">
                            @if($requests->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Item</th>
                                                <th>Type</th>
                                                <th>Requested</th>
                                                <th>Approved</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($requests as $req)
                                                <tr>
                                                    <td>
                                                        <div class="fw-bold">{{ $req->item_name }}</div>
                                                        <small class="text-muted">{{ $req->reason }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-{{ $req->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                                            {{ ucfirst(str_replace('_', ' ', $req->item_type)) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $req->quantity_requested }}</td>
                                                    <td>{{ $req->quantity_approved ?? 'N/A' }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $req->status === 'approved' ? 'success' : ($req->status === 'rejected' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($req->status) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $req->created_at->format('M d, Y') }}</td>
                                                    <td>
                                                        <a href="{{ route('requests.show', $req) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                {{ $requests->links() }}
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-clipboard-list fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No requests from this employee</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
