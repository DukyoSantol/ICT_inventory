@extends('layouts.app')

@section('title', 'Request #' . $itemRequest->id . ' - Details')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Request Details</h1>
        <div>
            @if($itemRequest->status === 'pending')
                <a href="{{ route('requests.approve', $itemRequest) }}" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Approve
                </a>
                <a href="{{ route('requests.reject', $itemRequest) }}" class="btn btn-danger">
                    <i class="bi bi-x-circle"></i> Reject
                </a>
            @endif
            <a href="{{ route('requests.index') }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Request Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Request Information</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <span class="badge bg-{{ $itemRequest->status === 'approved' ? 'success' : ($itemRequest->status === 'rejected' ? 'danger' : 'warning') }} fs-6 px-3 py-2">
                            {{ ucfirst($itemRequest->status) }}
                        </span>
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Request ID:</td>
                            <td><span class="badge bg-secondary">#{{ $itemRequest->id }}</span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Date Submitted:</td>
                            <td>{{ $itemRequest->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Date Approved:</td>
                            <td>{{ $itemRequest->approved_at?->format('M d, Y') ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Approved By:</td>
                            <td>{{ $itemRequest->approvedBy?->name ?? 'N/A' }}</td>
                        </tr>
                    </table>

                    @if($itemRequest->approval_notes)
                    <div class="mt-3">
                        <h6 class="text-muted">Approval Notes:</h6>
                        <p class="small">{{ $itemRequest->approval_notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Request Details -->
        <div class="col-lg-8">
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-person"></i> Requested By</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    {{ strtoupper(substr($itemRequest->personnel->first_name, 0, 1)) }}{{ strtoupper(substr($itemRequest->personnel->last_name, 0, 1)) }}
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $itemRequest->personnel->full_name }}</h5>
                                    <small class="text-muted">{{ $itemRequest->personnel->employee_id }}</small>
                                </div>
                            </div>
                            <table class="table table-borderless small">
                                <tr>
                                    <td class="text-muted">Division:</td>
                                    <td>{{ $itemRequest->personnel->division }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Position:</td>
                                    <td>{{ $itemRequest->personnel->position }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="bi bi-box-seam"></i> Item Requested</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm bg-{{ $itemRequest->item_type === 'ict_equipment' ? 'info' : 'success' }} text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <i class="bi bi-{{ $itemRequest->item_type === 'ict_equipment' ? 'laptop' : 'box' }}"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0">{{ $itemRequest->item_name }}</h5>
                                </div>
                            </div>
                            <table class="table table-borderless small">
                                <tr>
                                    <td class="text-muted">Type:</td>
                                    <td>
                                        <span class="badge bg-{{ $itemRequest->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                            {{ ucfirst(str_replace('_', ' ', $itemRequest->item_type)) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Quantity Requested:</td>
                                    <td><strong>{{ $itemRequest->quantity_requested }}</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Quantity Approved:</td>
                                    <td><strong>{{ $itemRequest->quantity_approved ?? 'N/A' }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reason Card -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Request Reason</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $itemRequest->reason ?? 'No reason provided.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
