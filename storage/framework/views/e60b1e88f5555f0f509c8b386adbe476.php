<?php $__env->startSection('title', 'Assignment Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Assignment Details</h1>
        <div>
            <?php if($assignedItem->status === 'assigned'): ?>
                <a href="<?php echo e(route('assignments.return', $assignedItem)); ?>" class="btn btn-success">
                    <i class="bi bi-arrow-return-left"></i> Process Return
                </a>
            <?php endif; ?>
            <a href="<?php echo e(route('assignments.index')); ?>" class="btn btn-secondary">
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
                        <span class="badge bg-<?php echo e($assignedItem->status === 'assigned' ? 'primary' : ($assignedItem->status === 'returned' ? 'success' : ($assignedItem->status === 'damaged' ? 'danger' : 'warning'))); ?> fs-6 px-3 py-2">
                            <?php echo e(ucfirst($assignedItem->status)); ?>

                        </span>
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Date Assigned:</td>
                            <td><?php echo e($assignedItem->date_assigned?->format('M d, Y') ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Date Returned:</td>
                            <td><?php echo e($assignedItem->date_returned?->format('M d, Y') ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Assigned By:</td>
                            <td><?php echo e($assignedItem->assignedBy?->name ?? 'N/A'); ?></td>
                        </tr>
                    </table>

                    <?php if($assignedItem->notes): ?>
                    <div class="mt-3">
                        <h6 class="text-muted">Notes:</h6>
                        <p class="small"><?php echo e($assignedItem->notes); ?></p>
                    </div>
                    <?php endif; ?>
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
                            <?php $person = $assignedItem->personnel; ?>
                            <?php if($person): ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <?php echo e(strtoupper(substr($person->first_name ?? '?', 0, 1))); ?><?php echo e(strtoupper(substr($person->last_name ?? '?', 0, 1))); ?>

                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo e($person->full_name ?? 'Unknown'); ?></h5>
                                    <small class="text-muted"><?php echo e($person->employee_id ?? 'N/A'); ?></small>
                                </div>
                            </div>
                            <table class="table table-borderless small">
                                <tr>
                                    <td class="text-muted">Division:</td>
                                    <td><?php echo e($person->division ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Position:</td>
                                    <td><?php echo e($person->position ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Email:</td>
                                    <td><?php echo e($person->email ?? 'N/A'); ?></td>
                                </tr>
                            </table>
                            <?php else: ?>
                            <div class="text-center py-4">
                                <i class="bi bi-person-x fs-1 text-muted d-block mb-2"></i>
                                <p class="text-muted mb-0">Personnel record not found</p>
                            </div>
                            <?php endif; ?>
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
                                <div class="avatar-sm bg-<?php echo e($assignedItem->item_type === 'ict_equipment' ? 'info' : 'success'); ?> text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                    <i class="bi bi-<?php echo e($assignedItem->item_type === 'ict_equipment' ? 'laptop' : 'box'); ?>"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo e($assignedItem->item_name); ?></h5>
                                    <small class="text-muted">Quantity: <?php echo e($assignedItem->quantity); ?></small>
                                </div>
                            </div>
                            <table class="table table-borderless small">
                                <tr>
                                    <td class="text-muted">Type:</td>
                                    <td>
                                        <span class="badge bg-<?php echo e($assignedItem->item_type === 'ict_equipment' ? 'info' : 'success'); ?>">
                                            <?php echo e(ucfirst(str_replace('_', ' ', $assignedItem->item_type))); ?>

                                        </span>
                                    </td>
                                </tr>
                                <?php if($assignedItem->item): ?>
                                <tr>
                                    <td class="text-muted">Status:</td>
                                    <td><?php echo e(ucfirst($assignedItem->item->status ?? 'N/A')); ?></td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/assignments/show.blade.php ENDPATH**/ ?>