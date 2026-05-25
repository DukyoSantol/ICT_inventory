<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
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
                            <div class="h3 mb-0 font-weight-bold"><?php echo e(number_format($totalIctEquipment)); ?></div>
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
                            <div class="h3 mb-0 font-weight-bold"><?php echo e(number_format($totalOfficeSupplies)); ?></div>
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
                            <div class="h3 mb-0 font-weight-bold"><?php echo e(number_format($totalAvailableStock)); ?></div>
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
                            <div class="h3 mb-0 font-weight-bold"><?php echo e(number_format($totalPersonnel)); ?></div>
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
                            <div class="h3 mb-0 font-weight-bold"><?php echo e(number_format($lowStockItems)); ?></div>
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
                            <div class="h3 mb-0 font-weight-bold"><?php echo e(number_format($outOfStockItems)); ?></div>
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
                            <div class="h3 mb-0 font-weight-bold"><?php echo e(number_format($pendingRequests)); ?></div>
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
                    <a href="<?php echo e(route('admin.reports.inventory')); ?>" class="btn btn-sm btn-outline-primary">View Report</a>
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
                    <span class="badge bg-primary"><?php echo e($recentlyIssued->count()); ?></span>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php $__empty_1 = true; $__currentLoopData = $recentlyIssued; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <a href="<?php echo e(route('assignments.show', $assignment)); ?>" class="list-group-item list-group-item-action">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="font-weight-bold"><?php echo e($assignment->item_name); ?></div>
                                        <div class="small text-muted"><?php echo e($assignment->personnel_name); ?></div>
                                    </div>
                                    <div class="text-end">
                                        <div class="badge bg-primary"><?php echo e($assignment->quantity); ?> pcs</div>
                                        <div class="small text-muted"><?php echo e($assignment->date_assigned->diffForHumans()); ?></div>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="list-group-item text-center text-muted py-4">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                No recent assignments
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if($recentlyIssued->count() > 0): ?>
                    <div class="card-footer">
                        <a href="<?php echo e(route('assignments.index')); ?>" class="btn btn-sm btn-primary w-100">
                            View All Assignments
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Monthly Usage Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Monthly Usage Statistics</h5>
                    <a href="<?php echo e(route('admin.reports.assignments')); ?>" class="btn btn-sm btn-outline-primary">View Report</a>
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
                    <a href="<?php echo e(route('admin.reports.personnel')); ?>" class="btn btn-sm btn-outline-primary">View Report</a>
                </div>
                <div class="card-body">
                    <canvas id="personnelChart" height="150"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Issued Items -->
    <?php if($topIssuedItems->count() > 0): ?>
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-trophy text-warning"></i> Top Issued Items This Month</h5>
                    <a href="<?php echo e(route('admin.reports.assignments')); ?>" class="btn btn-sm btn-outline-primary">View Full Report</a>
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
                                <?php $__currentLoopData = $topIssuedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td><?php echo e($item->item->name ?? 'Unknown'); ?></td>
                                        <td>
                                            <span class="badge bg-<?php echo e($item->item_type === 'ict_equipment' ? 'info' : 'success'); ?>">
                                                <?php echo e(ucfirst(str_replace('_', ' ', $item->item_type))); ?>

                                            </span>
                                        </td>
                                        <td><?php echo e($item->issued_count); ?></td>
                                        <td><?php echo e($item->total_quantity); ?></td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Equipment Distribution Chart
    const equipmentCtx = document.getElementById('equipmentChart').getContext('2d');
    new Chart(equipmentCtx, {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($equipmentByType?->pluck('equipment_type') ?? [], 15, 512) ?>,
            datasets: [{
                data: <?php echo json_encode($equipmentByType?->pluck('count') ?? [], 15, 512) ?>,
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
            labels: <?php echo json_encode($monthlyUsage?->pluck('month') ?? [], 15, 512) ?>,
            datasets: [
                {
                    label: 'Stock Out',
                    data: <?php echo json_encode($monthlyUsage?->pluck('total_out') ?? [], 15, 512) ?>,
                    backgroundColor: '#f5576c',
                    borderColor: '#f5576c',
                    borderWidth: 1
                },
                {
                    label: 'Stock In',
                    data: <?php echo json_encode($monthlyUsage?->pluck('total_in') ?? [], 15, 512) ?>,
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
            labels: <?php echo json_encode($personnelByDivision?->pluck('division') ?? [], 15, 512) ?>,
            datasets: [{
                data: <?php echo json_encode($personnelByDivision?->pluck('count') ?? [], 15, 512) ?>,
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
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/dashboard/index.blade.php ENDPATH**/ ?>