@extends('layouts.app')

@section('title', 'Assignment Details')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Assignment Details</h1>
        <div>
            @if($assignedItem->status === 'assigned')
                <a href="{{ route('assignments.return', $assignedItem) }}" class="btn btn-success">
                    <i class="bi bi-arrow-return-left"></i> Process Return
                </a>
            @endif
            <a href="{{ route('assignments.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Assignment Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Assignment Info</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <span class="badge bg-{{ $assignedItem->status === 'assigned' ? 'primary' : ($assignedItem->status === 'returned' ? 'success' : ($assignedItem->status === 'damaged' ? 'danger' : 'warning')) }} fs-6 px-3 py-2">
                            {{ ucfirst($assignedItem->status) }}
                        </span>
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Date Assigned:</td>
                            <td>{{ $assignedItem->date_assigned?->format('M d, Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Date Returned:</td>
                            <td>{{ $assignedItem->date_returned?->format('M d, Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Assigned By:</td>
                            <td>{{ $assignedItem->assignedBy?->name ?? 'N/A' }}</td>
                        </tr>
                    </table>

                    @if($assignedItem->notes)
                    <div class="mt-3">
                        <h6 class="text-muted">Notes:</h6>
                        <p class="small">{{ $assignedItem->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Personnel and Item Details -->
        <div class="col-lg-8">
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-person"></i> Personnel</h5>
                        </div>
                        <div class="card-body">
                            @php $person = $assignedItem->personnel; @endphp
                            @if($person)
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    {{ strtoupper(substr($person->first_name ?? '?', 0, 1)) }}{{ strtoupper(substr($person->last_name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $person->full_name ?? 'Unknown' }}</h5>
                                    <small class="text-muted">{{ $person->employee_id ?? 'N/A' }}</small>
                                </div>
                            </div>
                            <table class="table table-borderless small">
                                <tr>
                                    <td class="text-muted">Division:</td>
                                    <td>{{ $person->division ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Position:</td>
                                    <td>{{ $person->position ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Email:</td>
                                    <td>{{ $person->email ?? 'N/A' }}</td>
                                </tr>
                            </table>
                            @else
                            <div class="text-center py-4">
                                <i class="bi bi-person-x fs-1 text-muted d-block mb-2"></i>
                                <p class="text-muted mb-0">Personnel record not found</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-box-seam"></i> Item</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm bg-{{ $assignedItem->item_type === 'ict_equipment' ? 'info' : 'success' }} text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <i class="bi bi-{{ $assignedItem->item_type === 'ict_equipment' ? 'laptop' : 'box' }}"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $assignedItem->item_name }}</h5>
                                    <small class="text-muted">Quantity: {{ $assignedItem->quantity }}</small>
                                </div>
                            </div>
                            <table class="table table-borderless small">
                                <tr>
                                    <td class="text-muted">Type:</td>
                                    <td>
                                        <span class="badge bg-{{ $assignedItem->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                            {{ ucfirst(str_replace('_', ' ', $assignedItem->item_type)) }}
                                        </span>
                                    </td>
                                </tr>
                                @if($assignedItem->item)
                                <tr>
                                    <td class="text-muted">Status:</td>
                                    <td>{{ ucfirst($assignedItem->item->status ?? 'N/A') }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
