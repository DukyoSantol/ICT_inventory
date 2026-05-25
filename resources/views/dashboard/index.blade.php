@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">ICT Inventory Dashboard</h1>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Total ICT Equipment</div>
                            <div class="h3 mb-0 font-weight-bold">{{ number_format($totalIctEquipment) }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-laptop"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Office Supplies</div>
                            <div class="h3 mb-0 font-weight-bold">{{ number_format($totalOfficeSupplies) }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-box"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Available Stock</div>
                            <div class="h3 mb-0 font-weight-bold">{{ number_format($totalAvailableStock) }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Total Personnel</div>
                            <div class="h3 mb-0 font-weight-bold">{{ number_format($totalPersonnel) }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-people"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Cards -->
    <div class="row mb-4">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Low Stock Items</div>
                            <div class="h3 mb-0 font-weight-bold">{{ number_format($lowStockItems) }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card danger h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Out of Stock</div>
                            <div class="h3 mb-0 font-weight-bold">{{ number_format($outOfStockItems) }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-x-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Pending Requests</div>
                            <div class="h3 mb-0 font-weight-bold">{{ number_format($pendingRequests) }}</div>
                        </div>
                        <div class="h1"><i class="bi bi-clock"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <!-- Equipment Distribution Chart -->
        <div class="col-lg-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Equipment Distribution by Type</h5>
                    <a href="{{ route('admin.reports.inventory') }}" class="btn btn-sm btn-outline-primary">View Report</a>
                </div>
                <div class="card-body">
                    <canvas id="equipmentChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Recently Issued Items -->
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-clock-history text-primary"></i> Recently Issued Items</h5>
                    <span class="badge bg-primary">{{ $recentlyIssued->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentlyIssued as $assignment)
                            <a href="{{ route('assignments.show', $assignment) }}" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="font-weight-bold">{{ $assignment->item_name }}</div>
                                        <div class="small text-muted">{{ $assignment->personnel_name }}</div>
                                    </div>
                                    <div class="text-end">
                                        <div class="badge bg-primary">{{ $assignment->quantity }} pcs</div>
                                        <div class="small text-muted">{{ $assignment->date_assigned->diffForHumans() }}</div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="list-group-item text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                No recent assignments
                            </div>
                        @endforelse
                    </div>
                </div>
                @if($recentlyIssued->count() > 0)
                    <div class="card-footer">
                        <a href="{{ route('assignments.index') }}" class="btn btn-sm btn-primary w-100">
                            View All Assignments
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Monthly Usage Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Monthly Usage Statistics</h5>
                    <a href="{{ route('admin.reports.assignments') }}" class="btn btn-sm btn-outline-primary">View Report</a>
                </div>
                <div class="card-body">
                    <canvas id="usageChart" height="150"></canvas>
                </div>
            </div>
        </div>

        <!-- Personnel by Division -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Personnel by Division</h5>
                    <a href="{{ route('admin.reports.personnel') }}" class="btn btn-sm btn-outline-primary">View Report</a>
                </div>
                <div class="card-body">
                    <canvas id="personnelChart" height="150"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Issued Items -->
    @if($topIssuedItems->count() > 0)
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-trophy text-warning"></i> Top Issued Items This Month</h5>
                    <a href="{{ route('admin.reports.assignments') }}" class="btn btn-sm btn-outline-primary">View Full Report</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Type</th>
                                    <th>Times Issued</th>
                                    <th>Total Quantity</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topIssuedItems as $item)
                                    <tr>
                                        <td>{{ $item->item->name ?? 'Unknown' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $item->item_type === 'ict_equipment' ? 'info' : 'success' }}">
                                                {{ ucfirst(str_replace('_', ' ', $item->item_type)) }}
                                            </span>
                                        </td>
                                        <td>{{ $item->issued_count }}</td>
                                        <td>{{ $item->total_quantity }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('scripts')
<script>
    // Equipment Distribution Chart
    const equipmentCtx = document.getElementById('equipmentChart').getContext('2d');
    new Chart(equipmentCtx, {
        type: 'doughnut',
        data: {
            labels: @json($equipmentByType?->pluck('equipment_type') ?? []),
            datasets: [{
                data: @json($equipmentByType?->pluck('count') ?? []),
                backgroundColor: [
                    '#667eea',
                    '#764ba2',
                    '#f093fb',
                    '#f5576c',
                    '#4facfe',
                    '#00f2fe'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right'
                }
            }
        }
    });

    // Monthly Usage Chart
    const usageCtx = document.getElementById('usageChart').getContext('2d');
    new Chart(usageCtx, {
        type: 'bar',
        data: {
            labels: @json($monthlyUsage?->pluck('month') ?? []),
            datasets: [
                {
                    label: 'Stock Out',
                    data: @json($monthlyUsage?->pluck('total_out') ?? []),
                    backgroundColor: '#f5576c',
                    borderColor: '#f5576c',
                    borderWidth: 1
                },
                {
                    label: 'Stock In',
                    data: @json($monthlyUsage?->pluck('total_in') ?? []),
                    backgroundColor: '#43e97b',
                    borderColor: '#43e97b',
                    borderWidth: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Personnel by Division Chart
    const personnelCtx = document.getElementById('personnelChart').getContext('2d');
    new Chart(personnelCtx, {
        type: 'pie',
        data: {
            labels: @json($personnelByDivision?->pluck('division') ?? []),
            datasets: [{
                data: @json($personnelByDivision?->pluck('count') ?? []),
                backgroundColor: [
                    '#667eea',
                    '#764ba2',
                    '#f093fb',
                    '#f5576c',
                    '#4facfe',
                    '#00f2fe'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right'
                }
            }
        }
    });

    // Auto-refresh stock alerts every 30 seconds
    setInterval(function() {
        fetch('/api/stock-alerts')
            .then(response => response.json())
            .then(data => {
                // Update low stock and out of stock counts if needed
                console.log('Stock alerts updated:', data);
            })
            .catch(error => console.error('Error fetching stock alerts:', error));
    }, 30000);
</script>
@endpush
@endsection
