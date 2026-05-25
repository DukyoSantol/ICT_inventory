@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">ICT Equipment Master List - 2026</h4>
                    <div>
                        <a href="{{ route('ict-equipment.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add Equipment
                        </a>
                        <a href="{{ route('ict-equipment.export') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel"></i> Export Excel
                        </a>
                        <a href="{{ route('ict-equipment.export.pdf') }}" class="btn btn-danger btn-sm">
                            <i class="fas fa-file-pdf"></i> Export PDF
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" placeholder="Search by article, brand, serial..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="equipment_type" class="form-select">
                                <option value="">All Types</option>
                                <option value="laptop" {{ request('equipment_type') == 'laptop' ? 'selected' : '' }}>Laptop</option>
                                <option value="desktop" {{ request('equipment_type') == 'desktop' ? 'selected' : '' }}>Desktop</option>
                                <option value="monitor" {{ request('equipment_type') == 'monitor' ? 'selected' : '' }}>Monitor</option>
                                <option value="printer" {{ request('equipment_type') == 'printer' ? 'selected' : '' }}>Printer</option>
                                <option value="scanner" {{ request('equipment_type') == 'scanner' ? 'selected' : '' }}>Scanner</option>
                                <option value="network" {{ request('equipment_type') == 'network' ? 'selected' : '' }}>Network</option>
                                <option value="storage" {{ request('equipment_type') == 'storage' ? 'selected' : '' }}>Storage</option>
                                <option value="other" {{ request('equipment_type') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                @foreach($statuses as $status)
                                    <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>
                    </form>

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Article</th>
                                    <th>Expense Classification</th>
                                    <th>Serial Number</th>
                                    <th>Unit Classification</th>
                                    <th>Brand/Model</th>
                                    <th>Mains Specifications</th>
                                    <th>Acquisition Cost</th>
                                    <th>Acquisition Date</th>
                                    <th>Property No.</th>
                                    <th>Remarks</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($equipment as $item)
                                <tr>
                                    <td>{{ ($equipment->currentPage() - 1) * $equipment->perPage() + $loop->iteration }}</td>
                                    <td>{{ $item->article ?: '-' }}</td>
                                    <td>{{ $item->expense_classification ?: '-' }}</td>
                                    <td>{{ $item->serial_number ?: '-' }}</td>
                                    <td>{{ $item->unit_classification ?: '-' }}</td>
                                    <td>{{ $item->brand }} {{ $item->model }}</td>
                                    <td>{{ Str::limit($item->mains_specifications, 50) ?: '-' }}</td>
                                    <td class="text-right">₱{{ $item->acquisition_cost ? number_format($item->acquisition_cost, 2) : '-' }}</td>
                                    <td>{{ $item->acquisition_date ? $item->acquisition_date->format('Y-m-d') : '-' }}</td>
                                    <td>{{ $item->property_number ?: '-' }}</td>
                                    <td>{{ Str::limit($item->notes, 30) ?: '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $item->status == 'available' ? 'success' : ($item->status == 'assigned' ? 'primary' : ($item->status == 'maintenance' ? 'warning' : 'danger')) }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('ict-equipment.show', $item) }}" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('ict-equipment.edit', $item) }}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('ict-equipment.destroy', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="13" class="text-center">No equipment found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $equipment->withQueryString()->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
