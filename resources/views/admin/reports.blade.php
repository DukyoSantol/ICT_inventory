@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Reports & Analytics</h1>

    <!-- Report Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Inventory Report</div>
                            <p class="small mb-0">Complete inventory status and valuation</p>
                        </div>
                        <div class="h1"><i class="bi bi-boxes"></i></div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.reports.inventory') }}" class="btn btn-light btn-sm w-100">
                            <i class="bi bi-download"></i> Generate Report
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Supplies Report</div>
                            <p class="small mb-0">Office supplies consumption and stock levels</p>
                        </div>
                        <div class="h1"><i class="bi bi-box"></i></div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.reports.supplies') }}" class="btn btn-light btn-sm w-100">
                            <i class="bi bi-download"></i> Generate Report
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Assignments Report</div>
                            <p class="small mb-0">Equipment and supplies assignment history</p>
                        </div>
                        <div class="h1"><i class="bi bi-arrow-left-right"></i></div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.reports.assignments') }}" class="btn btn-light btn-sm w-100">
                            <i class="bi bi-download"></i> Generate Report
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Personnel Report</div>
                            <p class="small mb-0">Personnel equipment and supplies allocation</p>
                        </div>
                        <div class="h1"><i class="bi bi-people"></i></div>
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.reports.personnel') }}" class="btn btn-light btn-sm w-100">
                            <i class="bi bi-download"></i> Generate Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Statistics -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> System Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center">
                            <h3 class="text-primary">{{ $overview['total_equipment'] ?? 0 }}</h3>
                            <p class="text-muted">Total ICT Equipment</p>
                        </div>
                        <div class="col-md-3 text-center">
                            <h3 class="text-success">{{ $overview['total_supplies'] ?? 0 }}</h3>
                            <p class="text-muted">Office Supplies</p>
                        </div>
                        <div class="col-md-3 text-center">
                            <h3 class="text-info">{{ $overview['total_assignments'] ?? 0 }}</h3>
                            <p class="text-muted">Active Assignments</p>
                        </div>
                        <div class="col-md-3 text-center">
                            <h3 class="text-warning">{{ $overview['total_value'] ?? 0 }}</h3>
                            <p class="text-muted">Total Value (₱)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Activity</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>User</th>
                                    <th>Action</th>
                                    <th>Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentActivity as $activity)
                                    <tr>
                                        <td>{{ $activity->created_at->format('M d, Y H:i') }}</td>
                                        <td>{{ $activity->user->name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $activity->action_color ?? 'secondary' }}">
                                                {{ $activity->action }}
                                            </span>
                                        </td>
                                        <td>{{ $activity->description }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="bi bi-clock fs-1 d-block mb-2"></i>
                                                No recent activity
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Alerts & Notifications</h5>
                </div>
                <div class="card-body">
                    @if($alerts->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($alerts as $alert)
                                <div class="list-group-item">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-{{ $alert->icon }} text-{{ $alert->color }} me-2"></i>
                                        <div class="flex-grow-1">
                                            <div class="fw-bold">{{ $alert->title }}</div>
                                            <small class="text-muted">{{ $alert->description }}</small>
                                        </div>
                                        <span class="badge bg-{{ $alert->color }}">{{ $alert->count }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                            <p class="text-muted">All systems normal</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-download"></i> Quick Export</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary" onclick="exportReport('inventory', 'excel')">
                            <i class="bi bi-file-earmark-excel"></i> Export Inventory (Excel)
                        </button>
                        <button class="btn btn-outline-danger" onclick="exportReport('inventory', 'pdf')">
                            <i class="bi bi-file-earmark-pdf"></i> Export Inventory (PDF)
                        </button>
                        <button class="btn btn-outline-success" onclick="exportReport('assignments', 'excel')">
                            <i class="bi bi-file-earmark-excel"></i> Export Assignments (Excel)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    function exportReport(type, format) {
        const url = `/admin/reports/${type}/export/${format}`;
        window.open(url, '_blank');
    }

    // Auto-refresh alerts every 60 seconds
    setInterval(function() {
        // You can implement AJAX refresh here if needed
        console.log('Refreshing alerts...');
    }, 60000);
</script>
@endsection
@endsection
