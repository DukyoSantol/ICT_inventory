

<?php $__env->startSection('title', 'Item Assignments'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Item Assignments</h1>
        <a href="<?php echo e(route('assignments.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Assignment
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('assignments.index')); ?>">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Search by item or personnel..." value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-2">
                        <select name="item_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="ict_equipment" <?php echo e(request('item_type') == 'ict_equipment' ? 'selected' : ''); ?>>ICT Equipment</option>
                            <option value="office_supply" <?php echo e(request('item_type') == 'office_supply' ? 'selected' : ''); ?>>Office Supplies</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="assigned" <?php echo e(request('status') == 'assigned' ? 'selected' : ''); ?>>Assigned</option>
                            <option value="returned" <?php echo e(request('status') == 'returned' ? 'selected' : ''); ?>>Returned</option>
                            <option value="lost" <?php echo e(request('status') == 'lost' ? 'selected' : ''); ?>>Lost</option>
                            <option value="damaged" <?php echo e(request('status') == 'damaged' ? 'selected' : ''); ?>>Damaged</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="division" class="form-select">
                            <option value="">All Divisions</option>
                            <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($division); ?>" <?php echo e(request('division') == $division ? 'selected' : ''); ?>><?php echo e($division); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="<?php echo e(route('assignments.index')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Assignments Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Assignments (<?php echo e($assignments->total()); ?>)</h5>
            <div class="btn-group btn-group-sm">
                <a href="<?php echo e(route('assignments.history')); ?>" class="btn btn-outline-info">
                    <i class="bi bi-clock-history"></i> Assignment History
                </a>
                <a href="<?php echo e(route('assignments.index', ['export' => 'excel'])); ?>" class="btn btn-outline-success">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
                <a href="<?php echo e(route('assignments.index', ['export' => 'pdf'])); ?>" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Item Name</th>
                            <th>Type</th>
                            <th>Personnel</th>
                            <th>Division</th>
                            <th>Quantity</th>
                            <th>Date Assigned</th>
                            <th>Status</th>
                            <th>Return Date</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <div class="fw-bold"><?php echo e($assignment->item_name); ?></div>
                                    <?php if($assignment->item_type === 'ict_equipment' && $assignment->item): ?>
                                        <small class="text-muted">
                                            <?php echo e($assignment->item->brand); ?> <?php echo e($assignment->item->model); ?>

                                            <br>SN: <?php echo e($assignment->item->serial_number); ?>

                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($assignment->item_type === 'ict_equipment' ? 'info' : 'success'); ?>">
                                        <?php echo e(ucfirst(str_replace('_', ' ', $assignment->item_type))); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php $emp = $assignment->employee(); ?>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <?php echo e($emp ? strtoupper(substr($emp->firstname, 0, 1) . substr($emp->surname, 0, 1)) : '?'); ?>

                                        </div>
                                        <div>
                                            <div class="fw-bold"><?php echo e($assignment->employee_name); ?></div>
                                            <small class="text-muted"><?php echo e($emp ? ($emp->position_title ?? '') : ''); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo e($emp ? ($emp->division ?? '') : ''); ?></td>
                                <td>
                                    <span class="badge bg-secondary"><?php echo e($assignment->quantity); ?></span>
                                    <?php if($assignment->item_type === 'office_supply' && $assignment->item): ?>
                                        <small class="text-muted"> <?php echo e($assignment->item->unit); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo e($assignment->date_assigned?->format('M d, Y') ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($assignment->status === 'assigned' ? 'primary' : ($assignment->status === 'returned' ? 'success' : ($assignment->status === 'damaged' ? 'warning' : 'danger'))); ?>">
                                        <?php echo e(ucfirst($assignment->status)); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php if($assignment->date_returned): ?>
                                        <?php echo e($assignment->date_returned->format('M d, Y')); ?>

                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo e(route('assignments.show', $assignment)); ?>" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if($assignment->status === 'assigned'): ?>
                                        <a href="<?php echo e(route('assignments.return', $assignment)); ?>" class="btn btn-sm btn-outline-warning" title="Process Return">
                                            <i class="bi bi-arrow-left"></i>
                                        </a>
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
                    Showing <?php echo e($assignments->firstItem()); ?> to <?php echo e($assignments->lastItem()); ?> of <?php echo e($assignments->total()); ?> entries
                </div>
                <?php echo e($assignments->links()); ?>

            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Currently Assigned</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($stats['assigned'] ?? 0); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-check-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card success h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Returned</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($stats['returned'] ?? 0); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-arrow-return-left"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card warning h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Damaged</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($stats['damaged'] ?? 0); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-exclamation-triangle"></i></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card danger h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-uppercase mb-1">Lost</div>
                            <div class="h3 mb-0 font-weight-bold"><?php echo e($stats['lost'] ?? 0); ?></div>
                        </div>
                        <div class="h1"><i class="bi bi-x-circle"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/assignments/index.blade.php ENDPATH**/ ?>