

<?php $__env->startSection('title', 'Office Supplies Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Office Supplies Management</h1>
        <a href="<?php echo e(route('office-supplies.create')); ?>" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Add Supply
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('office-supplies.index')); ?>">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control" placeholder="Search by name or code..." value="<?php echo e(request('search')); ?>">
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
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="available" <?php echo e(request('status') == 'available' ? 'selected' : ''); ?>>Available</option>
                            <option value="out_of_stock" <?php echo e(request('status') == 'out_of_stock' ? 'selected' : ''); ?>>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="stock_level" class="form-select">
                            <option value="">All Stock Levels</option>
                            <option value="normal" <?php echo e(request('stock_level') == 'normal' ? 'selected' : ''); ?>>Normal</option>
                            <option value="low" <?php echo e(request('stock_level') == 'low' ? 'selected' : ''); ?>>Low Stock</option>
                            <option value="out" <?php echo e(request('stock_level') == 'out' ? 'selected' : ''); ?>>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <div class="btn-group w-100">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="bi bi-search"></i> Search
                            </button>
                            <a href="<?php echo e(route('office-supplies.index')); ?>" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Supplies Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Office Supplies (<?php echo e($supplies->total()); ?>)</h5>
            <div class="btn-group btn-group-sm">
                <a href="<?php echo e(route('office-supplies.index', ['export' => 'excel'])); ?>" class="btn btn-outline-success">
                    <i class="bi bi-file-earmark-excel"></i> Export Excel
                </a>
                <a href="<?php echo e(route('office-supplies.index', ['export' => 'pdf'])); ?>" class="btn btn-outline-danger">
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
                            <th>Category</th>
                            <th>Unit</th>
                            <th>Available Stock</th>
                            <th>Min Stock</th>
                            <th>Status</th>
                            <th>Unit Cost</th>
                            <th>Total Value</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $supplies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supply): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><span class="badge bg-secondary"><?php echo e($supply->item_code); ?></span></td>
                                <td>
                                    <div class="fw-bold"><?php echo e($supply->name); ?></div>
                                    <?php if($supply->description): ?>
                                        <small class="text-muted"><?php echo e(Str::limit($supply->description, 50)); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info"><?php echo e($supply->category->name); ?></span>
                                </td>
                                <td><?php echo e($supply->unit); ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="fw-bold <?php echo e($supply->is_low_stock ? 'text-danger' : ''); ?>"><?php echo e($supply->available_stock); ?></span>
                                        <?php if($supply->is_low_stock): ?>
                                            <i class="bi bi-exclamation-triangle text-danger ms-2" title="Low Stock"></i>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?php echo e($supply->minimum_stock); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo e($supply->stock_status === 'Available' ? 'success' : ($supply->stock_status === 'Low Stock' ? 'warning' : 'danger')); ?>">
                                        <?php echo e($supply->stock_status); ?>

                                    </span>
                                </td>
                                <td><?php echo e($supply->unit_cost ? '₱' . number_format($supply->unit_cost, 2) : 'N/A'); ?></td>
                                <td><?php echo e($supply->unit_cost ? '₱' . number_format($supply->total_value, 2) : 'N/A'); ?></td>
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="<?php echo e(route('office-supplies.show', $supply)); ?>" class="btn btn-sm btn-outline-primary" title="View Details">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?php echo e(route('office-supplies.edit', $supply)); ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-info" title="Adjust Stock" 
                                                data-bs-toggle="modal" data-bs-target="#adjustStockModal<?php echo e($supply->id); ?>">
                                            <i class="bi bi-arrow-left-right"></i>
                                        </button>
                                        <a href="<?php echo e(route('office-supplies.stock-history', $supply)); ?>" class="btn btn-sm btn-outline-secondary" title="Stock History">
                                            <i class="bi bi-clock-history"></i>
                                        </a>
                                        <form action="<?php echo e(route('office-supplies.destroy', $supply)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this supply?')">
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
                    Showing <?php echo e($supplies->firstItem()); ?> to <?php echo e($supplies->lastItem()); ?> of <?php echo e($supplies->total()); ?> entries
                </div>
                <?php echo e($supplies->links()); ?>

            </div>
        </div>
    </div>
</div>

<!-- Adjust Stock Modals -->
<?php $__currentLoopData = $supplies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $supply): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="modal fade" id="adjustStockModal<?php echo e($supply->id); ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Adjust Stock - <?php echo e($supply->name); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?php echo e(route('office-supplies.adjust-stock', $supply)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Current Stock:</label>
                            <input type="text" class="form-control" value="<?php echo e($supply->available_stock); ?>" readonly>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Unit:</label>
                            <input type="text" class="form-control" value="<?php echo e($supply->unit); ?>" readonly>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Adjustment Type:</label>
                        <select name="adjustment_type" class="form-select" required>
                            <option value="add">Add Stock</option>
                            <option value="subtract">Subtract Stock</option>
                            <option value="set">Set Stock Level</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Quantity:</label>
                        <input type="number" name="quantity" class="form-control" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Reason:</label>
                        <textarea name="reason" class="form-control" rows="2" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Adjust Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/office-supplies/index.blade.php ENDPATH**/ ?>