<?php $__env->startSection('title', $officeSupply->name . ' - Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Office Supply Details</h1>
        <div>
            <a href="<?php echo e(route('office-supplies.edit', $officeSupply)); ?>" class="btn btn-warning">
                <i class="bi bi-pencil"></i> Edit
            </a>
            <a href="<?php echo e(route('office-supplies.index')); ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Supply Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Supply Information</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="avatar-lg bg-success text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                            <i class="bi bi-box fs-2"></i>
                        </div>
                        <h4><?php echo e($officeSupply->name); ?></h4>
                        <span class="badge bg-<?php echo e($officeSupply->status === 'available' ? 'success' : ($officeSupply->status === 'low_stock' ? 'warning' : 'danger')); ?>">
                            <?php echo e(ucfirst(str_replace('_', ' ', $officeSupply->status))); ?>

                        </span>
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Item Code:</td>
                            <td><span class="badge bg-secondary"><?php echo e($officeSupply->item_code); ?></span></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Category:</td>
                            <td><?php echo e($officeSupply->category->name); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Unit:</td>
                            <td><?php echo e($officeSupply->unit); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Unit Cost:</td>
                            <td>₱<?php echo e(number_format($officeSupply->unit_cost ?? 0, 2)); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Location:</td>
                            <td><?php echo e($officeSupply->location ?? 'N/A'); ?></td>
                        </tr>
                    </table>

                    <?php if($officeSupply->description): ?>
                    <div class="mt-3">
                        <h6 class="text-muted">Description:</h6>
                        <p class="small"><?php echo e($officeSupply->description); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Stock Information and History -->
        <div class="col-lg-8">
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card stat-card success h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase mb-1">Available Stock</div>
                                    <div class="h3 mb-0 font-weight-bold"><?php echo e($officeSupply->available_stock); ?></div>
                                </div>
                                <div class="h1"><i class="bi bi-box-seam"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card warning h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase mb-1">Minimum Stock</div>
                                    <div class="h3 mb-0 font-weight-bold"><?php echo e($officeSupply->minimum_stock); ?></div>
                                </div>
                                <div class="h1"><i class="bi bi-exclamation-triangle"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card stat-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase mb-1">Total Quantity</div>
                                    <div class="h3 mb-0 font-weight-bold"><?php echo e($officeSupply->quantity); ?></div>
                                </div>
                                <div class="h1"><i class="bi bi-bar-chart"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Level Indicator -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Stock Level</h5>
                </div>
                <div class="card-body">
                    <?php
                        $stockPercent = $officeSupply->minimum_stock > 0 
                            ? min(100, ($officeSupply->available_stock / ($officeSupply->minimum_stock * 2)) * 100) 
                            : 100;
                        $stockColor = $officeSupply->available_stock <= 0 ? 'danger' : ($officeSupply->available_stock <= $officeSupply->minimum_stock ? 'warning' : 'success');
                    ?>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-<?php echo e($stockColor); ?>" role="progressbar" 
                             style="width: <?php echo e($stockPercent); ?>%" 
                             aria-valuenow="<?php echo e($stockPercent); ?>" aria-valuemin="0" aria-valuemax="100">
                            <?php echo e($officeSupply->available_stock); ?> <?php echo e($officeSupply->unit); ?>

                        </div>
                    </div>
                    <div class="d-flex justify-content-between mt-2 small text-muted">
                        <span>0</span>
                        <span>Minimum: <?php echo e($officeSupply->minimum_stock); ?></span>
                        <span>Healthy Level</span>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#stock-logs" role="tab">
                                <i class="bi bi-clock-history"></i> Stock History (<?php echo e($officeSupply->stockLogs->count()); ?>)
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#assignments" role="tab">
                                <i class="bi bi-arrow-left-right"></i> Assignments (<?php echo e($officeSupply->assignedItems->count()); ?>)
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Stock Logs Tab -->
                        <div class="tab-pane fade show active" id="stock-logs" role="tabpanel">
                            <?php if($officeSupply->stockLogs->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Type</th>
                                                <th>Quantity</th>
                                                <th>Previous</th>
                                                <th>New</th>
                                                <th>Reason</th>
                                                <th>User</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $officeSupply->stockLogs->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($log->transaction_type === 'in' ? 'success' : ($log->transaction_type === 'out' ? 'danger' : 'warning')); ?>">
                                                            <?php echo e(ucfirst($log->transaction_type)); ?>

                                                        </span>
                                                    </td>
                                                    <td><?php echo e($log->quantity); ?></td>
                                                    <td><?php echo e($log->previous_stock); ?></td>
                                                    <td><?php echo e($log->new_stock); ?></td>
                                                    <td><?php echo e($log->reason); ?></td>
                                                    <td><?php echo e($log->user?->name ?? 'N/A'); ?></td>
                                                    <td><?php echo e($log->created_at->format('M d, Y')); ?></td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php if($officeSupply->stockLogs->count() > 10): ?>
                                    <a href="<?php echo e(route('office-supplies.stock-history', $officeSupply)); ?>" class="btn btn-sm btn-outline-primary mt-2">
                                        View Full History
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-clock-history fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No stock history available</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Assignments Tab -->
                        <div class="tab-pane fade" id="assignments" role="tabpanel">
                            <?php if($officeSupply->assignedItems->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Personnel</th>
                                                <th>Quantity</th>
                                                <th>Date Assigned</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $officeSupply->assignedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td><?php echo e($assignment->personnel->full_name); ?></td>
                                                    <td><?php echo e($assignment->quantity); ?></td>
                                                    <td><?php echo e($assignment->date_assigned->format('M d, Y')); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($assignment->status === 'assigned' ? 'primary' : ($assignment->status === 'returned' ? 'success' : 'warning')); ?>">
                                                            <?php echo e(ucfirst($assignment->status)); ?>

                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="<?php echo e(route('assignments.show', $assignment)); ?>" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No assignments for this supply</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/office-supplies/show.blade.php ENDPATH**/ ?>