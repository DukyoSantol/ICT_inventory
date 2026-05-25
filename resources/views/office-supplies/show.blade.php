@extends('layouts.app')

@section('title', $officeSupply->name . ' - Details')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Office Supply Details</h1>
        <div>
            <a href="{{ route('office-supplies.edit', $officeSupply) }}" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="{{ route('office-supplies.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Supply Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Supply Information</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="avatar-lg bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                            <i class="bi bi-box fs-2"></i>
                        </div>
                        <h4>{{ $officeSupply->name }}</h4>
                        <span class="badge bg-{{ $officeSupply->status === 'available' ? 'success' : ($officeSupply->status === 'low_stock' ? 'warning' : 'danger') }}">
                            {{ ucfirst(str_replace('_', ' ', $officeSupply->status)) }}
                        </span>
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Item Code:</td>
                            <td><span class="badge bg-secondary">{{ $officeSupply->item_code }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Category:</td>
                            <td>{{ $officeSupply->category->name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Unit:</td>
                            <td>{{ $officeSupply->unit }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Unit Cost:</td>
                            <td>₱{{ number_format($officeSupply->unit_cost ?? 0, 2) }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Location:</td>
                            <td>{{ $officeSupply->location ?? 'N/A' }}</td>
                        </tr>
                    </table>

                    @if($officeSupply->description)
                    <div class="mt-3">
                        <h6 class="text-muted">Description:</h6>
                        <p class="small">{{ $officeSupply->description }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Stock Information and History -->
        <div class="col-lg-8">
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card stat-card success h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase mb-1">Available Stock</div>
                                    <div class="h3 mb-0 font-weight-bold">{{ $officeSupply->available_stock }}</div>
                                </div>
                                <div class="h1"><i class="bi bi-box-seam"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card warning h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase mb-1">Minimum Stock</div>
                                    <div class="h3 mb-0 font-weight-bold">{{ $officeSupply->minimum_stock }}</div>
                                </div>
                                <div class="h1"><i class="bi bi-exclamation-triangle"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase mb-1">Total Quantity</div>
                                    <div class="h3 mb-0 font-weight-bold">{{ $officeSupply->quantity }}</div>
                                </div>
                                <div class="h1"><i class="bi bi-bar-chart"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Level Indicator -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Stock Level</h5>
                </div>
                <div class="card-body">
                    @php
                        $stockPercent = $officeSupply->minimum_stock > 0 
                            ? min(100, ($officeSupply->available_stock / ($officeSupply->minimum_stock * 2)) * 100) 
                            : 100;
                        $stockColor = $officeSupply->available_stock <= 0 ? 'danger' : ($officeSupply->available_stock <= $officeSupply->minimum_stock ? 'warning' : 'success');
                    @endphp
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-{{ $stockColor }}" role="progressbar" 
                             style="width: {{ $stockPercent }}%" 
                             aria-valuenow="{{ $stockPercent }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $officeSupply->available_stock }} {{ $officeSupply->unit }}
                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-2 small text-muted">
                        <span>0</span>
                        <span>Minimum: {{ $officeSupply->minimum_stock }}</span>
                        <span>Healthy Level</span>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#stock-logs" role="tab">
                                <i class="bi bi-clock-history"></i> Stock History ({{ $officeSupply->stockLogs->count() }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#assignments" role="tab">
                                <i class="bi bi-arrow-left-right"></i> Assignments ({{ $officeSupply->assignedItems->count() }})
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Stock Logs Tab -->
                        <div class="tab-pane fade show active" id="stock-logs" role="tabpanel">
                            @if($officeSupply->stockLogs->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Type</th>
                                                <th>Quantity</th>
                                                <th>Previous</th>
                                                <th>New</th>
                                                <th>Reason</th>
                                                <th>User</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($officeSupply->stockLogs->take(10) as $log)
                                                <tr>
                                                    <td>
                                                        <span class="badge bg-{{ $log->transaction_type === 'in' ? 'success' : ($log->transaction_type === 'out' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($log->transaction_type) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $log->quantity }}</td>
                                                    <td>{{ $log->previous_stock }}</td>
                                                    <td>{{ $log->new_stock }}</td>
                                                    <td>{{ $log->reason }}</td>
                                                    <td>{{ $log->user?->name ?? 'N/A' }}</td>
                                                    <td>{{ $log->created_at->format('M d, Y') }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if($officeSupply->stockLogs->count() > 10)
                                    <a href="{{ route('office-supplies.stock-history', $officeSupply) }}" class="btn btn-sm btn-outline-primary mt-2">
                                        View Full History
                                    </a>
                                @endif
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-clock-history fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No stock history available</p>
                                </div>
                            @endif
                        </div>

                        <!-- Assignments Tab -->
                        <div class="tab-pane fade" id="assignments" role="tabpanel">
                            @if($officeSupply->assignedItems->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Personnel</th>
                                                <th>Quantity</th>
                                                <th>Date Assigned</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($officeSupply->assignedItems as $assignment)
                                                <tr>
                                                    <td>{{ optional($assignment->personnel)->full_name ?? 'Unknown' }}</td>
                                                    <td>{{ $assignment->quantity }}</td>
                                                    <td>{{ $assignment->date_assigned?->format('M d, Y') ?? 'N/A' }}</td>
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
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No assignments for this supply</p>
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
