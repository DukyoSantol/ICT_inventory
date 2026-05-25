@extends('layouts.app')

@section('title', 'Employee Directory')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Employee Directory</h1>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('personnel.index') }}">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <select name="division" class="form-select">
                            <option value="">All Divisions</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division }}" {{ request('division') == $division ? 'selected' : '' }}>{{ $division }}</option>
                            @endforeach
                        </select>
                    </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="employee_type" class="form-select">
                                <option value="">All Types</option>
                                <option value="regular" {{ request('employee_type') == 'regular' ? 'selected' : '' }}>Regular</option>
                                <option value="contractual" {{ request('employee_type') == 'contractual' ? 'selected' : '' }}>Contractual</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="{{ route('personnel.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Employee Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Employees ({{ $paginated->total() }})</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Division</th>
                            <th>Position</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($paginated as $emp)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                            {{ strtoupper(substr($emp->firstname, 0, 1)) }}{{ strtoupper(substr($emp->surname, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ trim("{$emp->firstname} {$emp->middlename} {$emp->surname}") }}</div>
                                            <small class="text-muted">{{ $emp->contact ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $emp->division ?? 'N/A' }}</td>
                                <td>{{ $emp->position_title ?? 'N/A' }}</td>
                                <td>{{ $emp->email_addr ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $emp->employee_type === 'regular' ? 'primary' : 'info' }}">
                                        {{ ucfirst($emp->employee_type) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $emp->is_active ? 'success' : 'secondary' }}">
                                        {{ $emp->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('personnel.show', ['id' => $emp->id, 'type' => $emp->employee_type]) }}" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('personnel.assigned-items', ['id' => $emp->id, 'type' => $emp->employee_type]) }}" class="btn btn-sm btn-outline-info" title="View Assignments">
                                            <i class="bi bi-laptop"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-people fs-1 d-block mb-2"></i>
                                        No employees found
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $paginated->firstItem() }} to {{ $paginated->lastItem() }} of {{ $paginated->total() }} entries
                </div>
                {{ $paginated->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
