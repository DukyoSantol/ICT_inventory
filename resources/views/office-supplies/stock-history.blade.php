@extends('layouts.app')

@section('title', $officeSupply->name . ' - Stock History')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Stock History - {{ $officeSupply->name }}</h1>
            <p class="text-muted">Item Code: {{ $officeSupply->item_code }} | Current Stock: {{ $officeSupply->available_stock }} {{ $officeSupply->unit }}</p>
        </div>
        <a href="{{ route('office-supplies.show', $officeSupply) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Supply
        </a>
    </div>

    <!-- Current Stock Card -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-1">Current Stock Level</h5>
                    <p class="text-muted mb-0">Last updated: {{ $officeSupply->updated_at->format('M d, Y h:i A') }}</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="badge bg-{{ $officeSupply->available_stock <= 0 ? 'danger' : ($officeSupply->available_stock <= $officeSupply->minimum_stock ? 'warning' : 'success') }} fs-5 px-3 py-2">
                        {{ $officeSupply->available_stock }} {{ $officeSupply->unit }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Logs Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Stock Transactions</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Transaction Type</th>
                            <th>Quantity</th>
                            <th>Previous Stock</th>
                            <th>New Stock</th>
                            <th>Reason</th>
                            <th>User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stockLogs as $log)
                            <tr>
                                <td>{{ $log->created_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    <span class="badge bg-{{ $log->transaction_type === 'in' ? 'success' : ($log->transaction_type === 'out' ? 'danger' : 'warning') }}">
                                        {{ ucfirst($log->transaction_type) }}
                                    </span>
                                </td>
                                <td class="fw-bold">{{ $log->quantity }}</td>
                                <td>{{ $log->previous_stock }}</td>
                                <td>{{ $log->new_stock }}</td>
                                <td>{{ $log->reason }}</td>
                                <td>{{ $log->user?->name ?? 'System' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing {{ $stockLogs->firstItem() ?? 0 }} to {{ $stockLogs->lastItem() ?? 0 }} of {{ $stockLogs->total() }} entries
                </div>
                {{ $stockLogs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
