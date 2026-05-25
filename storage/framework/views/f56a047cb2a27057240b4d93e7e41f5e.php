<?php $__env->startSection('title', 'Employee Directory'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Employee Directory</h1>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('personnel.index')); ?>">
                <div class="row g-3">
                    <div class="col-md-4">
                        <input type="text" name="search" class="form-control" placeholder="Search by name or email..." value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-3">
                        <select name="division" class="form-select">
                            <option value="">All Divisions</option>
                            <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($division); ?>" <?php echo e(request('division') == $division ? 'selected' : ''); ?>><?php echo e($division); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                        <div class="col-md-3">
                            <select name="status" class="form-select">
                                <option value="">All Status</option>
                                <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Active</option>
                                <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="employee_type" class="form-select">
                                <option value="">All Types</option>
                                <option value="regular" <?php echo e(request('employee_type') == 'regular' ? 'selected' : ''); ?>>Regular</option>
                                <option value="contractual" <?php echo e(request('employee_type') == 'contractual' ? 'selected' : ''); ?>>Contractual</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="<?php echo e(route('personnel.index')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Employee Table -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Employees (<?php echo e($paginated->total()); ?>)</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Division</th>
                            <th>Position</th>
                            <th>Email</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $paginated; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <?php echo e(strtoupper(substr($emp->firstname, 0, 1))); ?><?php echo e(strtoupper(substr($emp->surname, 0, 1))); ?>

                                        </div>
                                        <div>
                                            <div class="fw-bold"><?php echo e(trim("{$emp->firstname} {$emp->middlename} {$emp->surname}")); ?></div>
                                            <small class="text-muted"><?php echo e($emp->contact ?? 'N/A'); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo e($emp->division ?? 'N/A'); ?></td>
                                <td><?php echo e($emp->position_title ?? 'N/A'); ?></td>
                                <td><?php echo e($emp->email_addr ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($emp->employee_type === 'regular' ? 'primary' : 'info'); ?>">
                                        <?php echo e(ucfirst($emp->employee_type)); ?>

                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($emp->is_active ? 'success' : 'secondary'); ?>">
                                        <?php echo e($emp->is_active ? 'Active' : 'Inactive'); ?>

                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo e(route('personnel.show', ['id' => $emp->id, 'type' => $emp->employee_type])); ?>" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('personnel.assigned-items', ['id' => $emp->id, 'type' => $emp->employee_type])); ?>" class="btn btn-sm btn-outline-info" title="View Assignments">
                                            <i class="bi bi-laptop"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-people fs-1 d-block mb-2"></i>
                                        No employees found
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted">
                    Showing <?php echo e($paginated->firstItem()); ?> to <?php echo e($paginated->lastItem()); ?> of <?php echo e($paginated->total()); ?> entries
                </div>
                <?php echo e($paginated->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/personnel/index.blade.php ENDPATH**/ ?>