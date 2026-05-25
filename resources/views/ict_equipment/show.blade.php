@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Equipment Details</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th width="200">Article</th>
                            <td>{{ $equipment->article ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Expense Classification</th>
                            <td>{{ $equipment->expense_classification ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Serial Number</th>
                            <td>{{ $equipment->serial_number ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Unit Classification</th>
                            <td>{{ $equipment->unit_classification ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Brand</th>
                            <td>{{ $equipment->brand ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Model</th>
                            <td>{{ $equipment->model ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Mains Specifications</th>
                            <td>{{ $equipment->mains_specifications ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Acquisition Cost</th>
                            <td class="text-success">₱{{ $equipment->acquisition_cost ? number_format($equipment->acquisition_cost, 2) : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Acquisition Date</th>
                            <td>{{ $equipment->acquisition_date ? $equipment->acquisition_date->format('F d, Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Property Number</th>
                            <td><strong>{{ $equipment->property_number ?: '-' }}</strong></td>
                        </tr>
                        <tr>
                            <th>Remarks</th>
                            <td>{{ $equipment->notes ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Equipment Type</th>
                            <td><span class="badge bg-info">{{ ucfirst($equipment->equipment_type) }}</span></td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>
                                <span class="badge bg-{{ $equipment->status == 'available' ? 'success' : ($equipment->status == 'assigned' ? 'primary' : ($equipment->status == 'maintenance' ? 'warning' : 'danger')) }}">
                                    {{ ucfirst($equipment->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>Date Added</th>
                            <td>{{ $equipment->created_at->format('F d, Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <th>Last Updated</th>
                            <td>{{ $equipment->updated_at->format('F d, Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <a href="{{ route('ict-equipment.edit', $equipment) }}" class="btn btn-warning btn-block mb-2 w-100">
                        <i class="fas fa-edit"></i> Edit Equipment
                    </a>
                    <form action="{{ route('ict-equipment.destroy', $equipment) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-block w-100" onclick="return confirm('Are you sure you want to delete this equipment?')">
                            <i class="fas fa-trash"></i> Delete Equipment
                        </button>
                    </form>
                    <hr>
                    <a href="{{ route('ict-equipment.index') }}" class="btn btn-secondary btn-block w-100">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
