<?php $__env->startSection('title', 'Employee Details - ' . $name); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Employee Details</h1>
        <a href="<?php echo e(route('personnel.index')); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to List
        </a>
    </div>

    <div class="row">
        <!-- Employee Information -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Employee Information</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <div class="avatar-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                            <?php echo e(strtoupper(substr($employee->firstname, 0, 1))); ?><?php echo e(strtoupper(substr($employee->surname, 0, 1))); ?>

                        </div>
                        <h4><?php echo e($name); ?></h4>
                        <span class="badge bg-<?php echo e($employee->is_active ? 'success' : 'secondary'); ?>">
                            <?php echo e($employee->is_active ? 'Active' : 'Inactive'); ?>

                        </span>
                    </div>

                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Division:</td>
                            <td><?php echo e($employee->division ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Position:</td>
                            <td><?php echo e($employee->position_title ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email:</td>
                            <td><?php echo e($employee->email_addr ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Contact:</td>
                            <td><?php echo e($employee->contact ?? 'N/A'); ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Type:</td>
                            <td><span class="badge bg-<?php echo e($employee->employee_type === 'regular' ? 'primary' : 'info'); ?>"><?php echo e(ucfirst($employee->employee_type)); ?></span></td>
                        </tr>
                        <?php if($employee->date_hired): ?>
                        <tr>
                            <td class="text-muted">Date Started:</td>
                            <td><?php echo e(\Carbon\Carbon::parse($employee->date_hired)->format('M d, Y')); ?></td>
                        </tr>
                        <?php endif; ?>
                    </table>

                    <?php if($employee->addr): ?>
                    <div class="mt-3">
                        <h6 class="text-muted">Address:</h6>
                        <p class="small"><?php echo e($employee->addr); ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Assigned Items and Requests -->
        <div class="col-lg-8">
            <!-- Summary Cards -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card stat-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase mb-1">Equipment Assigned</div>
                                    <div class="h3 mb-0 font-weight-bold"><?php echo e($assignedItems->where('item_type', 'ict_equipment')->where('status', 'assigned')->count()); ?></div>
                                </div>
                                <div class="h1"><i class="bi bi-laptop"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card stat-card success h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="text-uppercase mb-1">Supplies Assigned</div>
                                    <div class="h3 mb-0 font-weight-bold"><?php echo e($assignedItems->where('item_type', 'office_supply')->where('status', 'assigned')->sum('quantity')); ?></div>
                                </div>
                                <div class="h1"><i class="bi bi-box"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabs -->
            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-bs-toggle="tab" href="#assigned-items" role="tab">
                                <i class="bi bi-laptop"></i> Assigned Items
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-bs-toggle="tab" href="#requests" role="tab">
                                <i class="bi bi-clipboard-list"></i> Requests
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        <!-- Assigned Items Tab -->
                        <div class="tab-pane fade show active" id="assigned-items" role="tabpanel">
                            <?php if($assignedItems->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Item</th>
                                                <th>Type</th>
                                                <th>Qty</th>
                                                <th>Date Assigned</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $assignedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td>
                                                        <div class="fw-bold"><?php echo e($assignment->item_name); ?></div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($assignment->item_type === 'ict_equipment' ? 'info' : 'success'); ?>">
                                                            <?php echo e(ucfirst(str_replace('_', ' ', $assignment->item_type))); ?>

                                                        </span>
                                                    </td>
                                                    <td><?php echo e($assignment->quantity); ?></td>
                                                    <td><?php echo e($assignment->date_assigned); ?></td>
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
                                <?php echo e($assignedItems->links()); ?>

                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No items assigned to this employee</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Requests Tab -->
                        <div class="tab-pane fade" id="requests" role="tabpanel">
                            <?php if($requests->count() > 0): ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Item</th>
                                                <th>Type</th>
                                                <th>Requested</th>
                                                <th>Approved</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $req): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <tr>
                                                    <td>
                                                        <div class="fw-bold"><?php echo e($req->item_name); ?></div>
                                                        <small class="text-muted"><?php echo e($req->reason); ?></small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($req->item_type === 'ict_equipment' ? 'info' : 'success'); ?>">
                                                            <?php echo e(ucfirst(str_replace('_', ' ', $req->item_type))); ?>

                                                        </span>
                                                    </td>
                                                    <td><?php echo e($req->quantity_requested); ?></td>
                                                    <td><?php echo e($req->quantity_approved ?? 'N/A'); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo e($req->status === 'approved' ? 'success' : ($req->status === 'rejected' ? 'danger' : 'warning')); ?>">
                                                            <?php echo e(ucfirst($req->status)); ?>

                                                        </span>
                                                    </td>
                                                    <td><?php echo e($req->created_at->format('M d, Y')); ?></td>
                                                    <td>
                                                        <a href="<?php echo e(route('requests.show', $req)); ?>" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php echo e($requests->links()); ?>

                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-clipboard-list fs-1 text-muted d-block mb-2"></i>
                                    <p class="text-muted">No requests from this employee</p>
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/personnel/show.blade.php ENDPATH**/ ?>