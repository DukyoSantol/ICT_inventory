<?php $__env->startSection('title', $officeSupply->name . ' - Stock History'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Stock History - <?php echo e($officeSupply->name); ?></h1>
            <p class="text-muted">Item Code: <?php echo e($officeSupply->item_code); ?> | Current Stock: <?php echo e($officeSupply->available_stock); ?> <?php echo e($officeSupply->unit); ?></p>
        </div>
        <a href="<?php echo e(route('office-supplies.show', $officeSupply)); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Supply
        </a>
    </div>

    <!-- Current Stock Card -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-1">Current Stock Level</h5>
                    <p class="text-muted mb-0">Last updated: <?php echo e($officeSupply->updated_at->format('M d, Y h:i A')); ?></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <span class="badge bg-<?php echo e($officeSupply->available_stock <= 0 ? 'danger' : ($officeSupply->available_stock <= $officeSupply->minimum_stock ? 'warning' : 'success')); ?> fs-5 px-3 py-2">
                        <?php echo e($officeSupply->available_stock); ?> <?php echo e($officeSupply->unit); ?>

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
                        <?php $__currentLoopData = $stockLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><?php echo e($log->created_at->format('M d, Y h:i A')); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($log->transaction_type === 'in' ? 'success' : ($log->transaction_type === 'out' ? 'danger' : 'warning')); ?>">
                                        <?php echo e(ucfirst($log->transaction_type)); ?>

                                    </span>
                                </td>
                                <td class="fw-bold"><?php echo e($log->quantity); ?></td>
                                <td><?php echo e($log->previous_stock); ?></td>
                                <td><?php echo e($log->new_stock); ?></td>
                                <td><?php echo e($log->reason); ?></td>
                                <td><?php echo e($log->user?->name ?? 'System'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing <?php echo e($stockLogs->firstItem() ?? 0); ?> to <?php echo e($stockLogs->lastItem() ?? 0); ?> of <?php echo e($stockLogs->total()); ?> entries
                </div>
                <?php echo e($stockLogs->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/office-supplies/stock-history.blade.php ENDPATH**/ ?>