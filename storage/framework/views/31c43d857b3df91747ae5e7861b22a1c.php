

<?php $__env->startSection('title', 'My Requests'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Requests</h1>
        <a href="<?php echo e(route('requests.create-my')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Request
        </a>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Pending</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($stats['pending'] ?? 0); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-clock"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Approved</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($stats['approved'] ?? 0); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card danger h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Rejected</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($stats['rejected'] ?? 0); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-x-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Total Requests</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($stats['total'] ?? 0); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-clipboard-list"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">My Request History (<?php echo e($requests->total()); ?>)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Request ID</th>
                            <th>Item Name</th>
                            <th>Type</th>
                            <th>Requested</th>
                            <th>Approved</th>
                            <th>Status</th>
                            <th>Date Requested</th>
                            <th>Processed By</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><span class="badge bg-secondary">#<?php echo e(str_pad($request->id, 5, '0', STR_PAD_LEFT)); ?></span></td>
                                <td>
                                    <div class="fw-bold"><?php echo e($request->item_name); ?></div>
                                    <small class="text-muted"><?php echo e(Str::limit($request->reason, 50)); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($request->item_type === 'ict_equipment' ? 'info' : 'success'); ?>">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $request->item_type))); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?php echo e($request->quantity_requested); ?></span>
                                    <?php if($request->item_type === 'office_supply'): ?>
                                        <small class="text-muted"> <?php echo e($request->item->unit); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($request->quantity_approved): ?>
                                        <span class="badge bg-success"><?php echo e($request->quantity_approved); ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($request->status === 'approved' ? 'success' : ($request->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                        <?php echo e(ucfirst($request->status)); ?>

                                    </span>
                                </td>
                                <td><?php echo e($request->created_at->format('M d, Y H:i')); ?></td>
                                <td>
                                    <?php if($request->approved_by): ?>
                                        <?php echo e($request->approvedBy->name); ?>

                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo e(route('requests.show', $request)); ?>" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if($request->status === 'pending'): ?>
                                        <form action="<?php echo e(route('requests.destroy', $request)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to cancel this request?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel Request">
                                                <i class="bi bi-x-circle"></i>
                                            </button>
                                        </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing <?php echo e($requests->firstItem()); ?> to <?php echo e($requests->lastItem()); ?> of <?php echo e($requests->total()); ?> entries
                </div>
                <?php echo e($requests->links()); ?>

            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?php echo e(route('requests.create-my')); ?>" class="btn btn-primary">
                            <i class="bi bi-plus-circle"></i> Request ICT Equipment
                        </a>
                        <a href="<?php echo e(route('requests.create-my')); ?>" class="btn btn-success">
                            <i class="bi bi-plus-circle"></i> Request Office Supplies
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Request Guidelines</h6>
                </div>
                <div class="card-body">
                    <ul class="small">
                        <li>All requests are subject to approval by the Supply Officer</li>
                        <li>Provide clear justification for your request</li>
                        <li>Check availability before requesting items</li>
                        <li>Pending requests can be cancelled if needed</li>
                        <li>Approved items will be assigned to you automatically</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/requests/my-requests.blade.php ENDPATH**/ ?>