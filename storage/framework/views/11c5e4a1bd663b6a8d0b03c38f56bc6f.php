

<?php $__env->startSection('title', 'ICT Equipment Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>ICT Equipment Management</h1>
        <a href="<?php echo e(route('ict-equipment.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Equipment
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('ict-equipment.index')); ?>">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Search by name, code, or serial..." value="<?php echo e(request('search')); ?>">
                    </div>
                    <div class="col-md-2">
                        <select name="category_id" class="form-select">
                            <option value="">All Categories</option>
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($category->id); ?>" <?php echo e(request('category_id') == $category->id ? 'selected' : ''); ?>><?php echo e($category->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="equipment_type" class="form-select">
                            <option value="">All Types</option>
                            <option value="laptop" <?php echo e(request('equipment_type') == 'laptop' ? 'selected' : ''); ?>>Laptop</option>
                            <option value="desktop" <?php echo e(request('equipment_type') == 'desktop' ? 'selected' : ''); ?>>Desktop</option>
                            <option value="monitor" <?php echo e(request('equipment_type') == 'monitor' ? 'selected' : ''); ?>>Monitor</option>
                            <option value="printer" <?php echo e(request('equipment_type') == 'printer' ? 'selected' : ''); ?>>Printer</option>
                            <option value="scanner" <?php echo e(request('equipment_type') == 'scanner' ? 'selected' : ''); ?>>Scanner</option>
                            <option value="network" <?php echo e(request('equipment_type') == 'network' ? 'selected' : ''); ?>>Network</option>
                            <option value="storage" <?php echo e(request('equipment_type') == 'storage' ? 'selected' : ''); ?>>Storage</option>
                            <option value="other" <?php echo e(request('equipment_type') == 'other' ? 'selected' : ''); ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="available" <?php echo e(request('status') == 'available' ? 'selected' : ''); ?>>Available</option>
                            <option value="assigned" <?php echo e(request('status') == 'assigned' ? 'selected' : ''); ?>>Assigned</option>
                            <option value="maintenance" <?php echo e(request('status') == 'maintenance' ? 'selected' : ''); ?>>Maintenance</option>
                            <option value="retired" <?php echo e(request('status') == 'retired' ? 'selected' : ''); ?>>Retired</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="<?php echo e(route('ict-equipment.index')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Equipment Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">ICT Equipment (<?php echo e($equipment->total()); ?>)</h5>
            <div class="btn-group btn-group-sm">
                <a href="<?php echo e(route('ict-equipment.export')); ?>" class="btn btn-outline-success">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
                <a href="<?php echo e(route('ict-equipment.export.pdf')); ?>" class="btn btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf"></i> Export PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>Item Code</th>
                            <th>Name</th>
                            <th>Brand/Model</th>
                            <th>Serial Number</th>
                            <th>Type / Property No.</th>
                            <th>Status</th>
                            <th>Location</th>
                            <th>Warranty</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><span class="badge bg-secondary"><?php echo e($item->item_code); ?></span></td>
                                <td>
                                    <div class="fw-bold"><?php echo e($item->name); ?></div>
                                    <?php if($item->description): ?>
                                        <small class="text-muted"><?php echo e(Str::limit($item->description, 50)); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div><?php echo e($item->brand); ?></div>
                                    <small class="text-muted"><?php echo e($item->model); ?></small>
                                </td>
                                <td><code><?php echo e($item->serial_number); ?></code></td>
                                <td>
                                    <div class="mb-1">
                                        <span class="badge bg-info text-capitalize"><?php echo e($item->equipment_type); ?></span>
                                    </div>
                                    <div>
                                        <small class="text-muted">Prop: </small><code class="small"><?php echo e($item->property_number); ?></code>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-<?php echo e($item->status === 'available' ? 'success' : ($item->status === 'assigned' ? 'primary' : ($item->status === 'maintenance' ? 'warning' : 'danger'))); ?>">
                                        <?php echo e(ucfirst($item->status)); ?>

                                    </span>
                                </td>
                                <td><?php echo e($item->location); ?></td>
                                <td>
                                    <?php if($item->warranty_expiry): ?>
                                        <div class="small">
                                            <?php echo e($item->warranty_expiry->format('M d, Y')); ?>

                                            <?php if($item->is_warranty_expired): ?>
                                                <span class="badge bg-danger">Expired</span>
                                            <?php elseif($item->is_warranty_expiring_soon): ?>
                                                <span class="badge bg-warning">Expiring Soon</span>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo e(route('ict-equipment.show', $item)); ?>" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('ict-equipment.edit', $item)); ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if($item->status === 'available'): ?>
                                        <a href="<?php echo e(route('assignments.create', ['item_type' => 'ict_equipment', 'item_id' => $item->id])); ?>" class="btn btn-sm btn-outline-success" title="Assign">
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                        <?php endif; ?>
                                        <form action="<?php echo e(route('ict-equipment.destroy', $item)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this equipment?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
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
                    Showing <?php echo e($equipment->firstItem()); ?> to <?php echo e($equipment->lastItem()); ?> of <?php echo e($equipment->total()); ?> entries
                </div>
                <?php echo e($equipment->links()); ?>

            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/ict-equipment/index.blade.php ENDPATH**/ ?>