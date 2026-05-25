<?php $__env->startSection('title', $personnel->full_name . ' - Assigned Items'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Assigned Items - <?php echo e($personnel->full_name); ?></h1>
            <p class="text-muted"><?php echo e($personnel->employee_id); ?> | <?php echo e($personnel->division); ?> | <?php echo e($personnel->position); ?></p>
        </div>
        <a href="<?php echo e(route('personnel.show', $personnel)); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Personnel
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Total Assigned</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($assignedItems->total()); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-box-seam"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Currently Assigned</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($assignedItems->where('status', 'assigned')->count()); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Returned</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($assignedItems->where('status', 'returned')->count()); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-arrow-return-left"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Assigned Items Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Assigned Items</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Type</th>
                            <th>Quantity</th>
                            <th>Date Assigned</th>
                            <th>Date Returned</th>
                            <th>Status</th>
                            <th>Assigned By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $assignedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?php echo e($item->item_name); ?></div>
                                    <?php if($item->item): ?>
                                        <small class="text-muted"><?php echo e($item->item->brand ?? ''); ?> <?php echo e($item->item->model ?? ''); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($item->item_type === 'ict_equipment' ? 'info' : 'success'); ?>">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $item->item_type))); ?>

                                    </span>
                                </td>
                                <td><?php echo e($item->quantity); ?></td>
                                <td><?php echo e($item->date_assigned->format('M d, Y')); ?></td>
                                <td><?php echo e($item->date_returned?->format('M d, Y') ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($item->status === 'assigned' ? 'primary' : ($item->status === 'returned' ? 'success' : ($item->status === 'damaged' ? 'danger' : 'warning'))); ?>">
                                        <?php echo e(ucfirst($item->status)); ?>

                                    </span>
                                </td>
                                <td><?php echo e($item->assignedBy?->name ?? 'N/A'); ?></td>
                                <td class="text-center">
                                    <a href="<?php echo e(route('assignments.show', $item)); ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing <?php echo e($assignedItems->firstItem() ?? 0); ?> to <?php echo e($assignedItems->lastItem() ?? 0); ?> of <?php echo e($assignedItems->total()); ?> entries
                </div>
                <?php echo e($assignedItems->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/personnel/assigned-items.blade.php ENDPATH**/ ?>