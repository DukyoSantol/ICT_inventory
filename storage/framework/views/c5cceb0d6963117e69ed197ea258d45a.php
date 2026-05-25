<?php $__env->startSection('title', 'All Requests'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>All Requests</h1>
        <a href="<?php echo e(route('requests.create-my')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Request
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('requests.index')); ?>">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search by personnel or item name..." value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                            <option value="approved" <?php echo e(request('status') == 'approved' ? 'selected' : ''); ?>>Approved</option>
                            <option value="rejected" <?php echo e(request('status') == 'rejected' ? 'selected' : ''); ?>>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="item_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="ict_equipment" <?php echo e(request('item_type') == 'ict_equipment' ? 'selected' : ''); ?>>ICT Equipment</option>
                            <option value="office_supply" <?php echo e(request('item_type') == 'office_supply' ? 'selected' : ''); ?>>Office Supply</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="<?php echo e(route('requests.index')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Pending</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($requests->where('status', 'pending')->count()); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-clock"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Approved</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($requests->where('status', 'approved')->count()); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card danger h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Rejected</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($requests->where('status', 'rejected')->count()); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-x-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Requests Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">All Requests (<?php echo e($requests->total()); ?>)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Item</th>
                            <th>Type</th>
                            <th>Requested By</th>
                            <th>Qty Requested</th>
                            <th>Qty Approved</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $request): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><span class="badge bg-secondary">#<?php echo e($request->id); ?></span></td>
                                <td>
                                    <div class="fw-bold"><?php echo e($request->item_name); ?></div>
                                    <small class="text-muted"><?php echo e($request->reason); ?></small>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($request->item_type === 'ict_equipment' ? 'info' : 'success'); ?>">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $request->item_type))); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php $emp = $request->employee(); ?>
                                    <div class="fw-bold"><?php echo e($emp ? $emp->firstname . ' ' . $emp->surname : 'Unknown'); ?></div>
                                    <small class="text-muted"><?php echo e($emp->id_no ?? 'N/A'); ?></small>
                                </td>
                                <td><?php echo e($request->quantity_requested); ?></td>
                                <td><?php echo e($request->quantity_approved ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($request->status === 'approved' ? 'success' : ($request->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                        <?php echo e(ucfirst($request->status)); ?>

                                    </span>
                                </td>
                                <td><?php echo e($request->created_at->format('M d, Y')); ?></td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo e(route('requests.show', $request)); ?>" class="btn btn-sm btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if($request->status === 'pending'): ?>
                                            <a href="<?php echo e(route('requests.approve', $request)); ?>" class="btn btn-sm btn-outline-success" title="Approve">
                                                <i class="bi bi-check"></i>
                                            </a>
                                            <a href="<?php echo e(route('requests.reject', $request)); ?>" class="btn btn-sm btn-outline-danger" title="Reject">
                                                <i class="bi bi-x"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing <?php echo e($requests->firstItem() ?? 0); ?> to <?php echo e($requests->lastItem() ?? 0); ?> of <?php echo e($requests->total()); ?> entries
                </div>
                <?php echo e($requests->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/requests/index.blade.php ENDPATH**/ ?>