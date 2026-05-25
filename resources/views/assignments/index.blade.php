@extends('layouts.app')

@section('title', 'Item Assignments')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Item Assignments</h1>
        <a href="{{ route('assignments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Assignment
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('assignments.index') }}">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Search by item or personnel..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="item_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="ict_equipment" {{ request('item_type') == 'ict_equipment' ? 'selected' : '' }}>ICT Equipment</option>
                            <option value="office_supply" {{ request('item_type') == 'office_supply' ? 'selected' : '' }}>Office Supplies</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="assigned" {{ request('status') == 'assigned' ? 'selected' : '' }}>Assigned</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                            <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Lost</option>
                            <option value="damaged" {{ request('status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="division" class="form-select">
                            <option value="">All Divisions</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division }}" {{ request('division') == $division ? 'selected' : '' }}>{{ $division }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="{{ route('assignments.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Assignments Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Assignments ({{ $assignments->total() }})</h5>
            <div class="btn-group btn-group-sm">
                <a href="{{ route('assignments.history') }}" class="btn btn-outline-info">
                    <i class="bi bi-clock-history"></i> Assignment History
                </a>
                <a href="{{ route('assignments.index', ['export' => 'excel']) }}" class="btn btn-outline-success">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
                <a href="{{ route('assignments.index', ['export' => 'pdf']) }}" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Type</th>
                            <th>Personnel</th>
                            <th>Division</th>
                            <th>Quantity</th>
                            <th>Date Assigned</th>
                            <th>Status</th>
                            <th>Return Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assignments as $assignment)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $assignment->item_name }}</div>
                                    @if($assignment->item_type === 'ict_equipment' && $assignment->item)
                                        <small class="text-muted">
                                            {{ $assignment->item->brand }} {{ $assignment->item->model }}
                                            <br>SN: {{ $assignment->item->serial_number }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $assignment->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                        {{ ucfirst(str_replace('_', ' ', $assignment->item_type)) }}
                                    </span>
                                </td>
                                <td>
                                    @php $emp = $assignment->employee(); @endphp
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                            {{ $emp ? strtoupper(substr($emp->firstname, 0, 1) . substr($emp->surname, 0, 1)) : '?' }}
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $assignment->employee_name }}</div>
                                            <small class="text-muted">{{ $emp ? ($emp->position_title ?? '') : '' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $emp ? ($emp->division ?? '') : '' }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $assignment->quantity }}</span>
                                    @if($assignment->item_type === 'office_supply' && $assignment->item)
                                        <small class="text-muted"> {{ $assignment->item->unit }}</small>
                                    @endif
                                </td>
                                <td>{{ $assignment->date_assigned?->format('M d, Y') ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $assignment->status === 'assigned' ? 'primary' : ($assignment->status === 'returned' ? 'success' : ($assignment->status === 'damaged' ? 'warning' : 'danger')) }}">
                                        {{ ucfirst($assignment->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($assignment->date_returned)
                                        {{ $assignment->date_returned->format('M d, Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('assignments.show', $assignment) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($assignment->status === 'assigned')
                                        <a href="{{ route('assignments.return', $assignment) }}" class="btn btn-sm btn-outline-warning" title="Process Return">
                                            <i class="bi bi-arrow-left"></i>
                                        </a>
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
                    Showing {{ $assignments->firstItem() }} to {{ $assignments->lastItem() }} of {{ $assignments->total() }} entries
                </div>
                {{ $assignments->links() }}
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Currently Assigned</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $stats['assigned'] ?? 0 }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Returned</div>
                            <div class="h3 mb-0 font-weight-bold">{{ $stats['returned'] ?? 0 }}</div>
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
                            <div class="h3 mb-0 font-weight-bold">{{ $stats['damaged'] ?? 0 }}</div>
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
                            <div class="h3 mb-0 font-weight-bold">{{ $stats['lost'] ?? 0 }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-x-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
