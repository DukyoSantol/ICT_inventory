

<?php $__env->startSection('title', 'Dashboard - Quick Actions'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>ICT Inventory Dashboard</h1>
        <div class="btn-group">
            <a href="<?php echo e(route('dashboard.stats')); ?>" class="btn btn-outline-info">
                <i class="bi bi-graph-up"></i> View Statistics
            </a>
            <a href="<?php echo e(route('ict-equipment.index')); ?>" class="btn btn-outline-primary">
                <i class="bi bi-laptop"></i> Equipment List
            </a>
            <a href="<?php echo e(route('office-supplies.index')); ?>" class="btn btn-outline-success">
                <i class="bi bi-box"></i> Office Supplies
            </a>
        </div>
    </div>

    <!-- Quick Actions Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white h-100">
                <div class="card-body text-center">
                    <i class="bi bi-plus-circle fs-1 mb-2"></i>
                    <h5 class="card-title">Quick Add</h5>
                    <p class="card-text">Add new equipment or supplies</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white h-100">
                <div class="card-body text-center">
                    <i class="bi bi-search fs-1 mb-2"></i>
                    <h5 class="card-title">Search</h5>
                    <p class="card-text">Find items in inventory</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white h-100">
                <div class="card-body text-center">
                    <i class="bi bi-arrow-left-right fs-1 mb-2"></i>
                    <h5 class="card-title">Assign</h5>
                    <p class="card-text">Assign items to personnel</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white h-100">
                <div class="card-body text-center">
                    <i class="bi bi-file-earmark-text fs-1 mb-2"></i>
                    <h5 class="card-title">Reports</h5>
                    <p class="card-text">View inventory reports</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Add Form -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Add New Item</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="#" id="quickAddForm">
                        <?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <!-- Item Type Selection -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3">Select Item Type</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Item Type <span class="text-danger">*</span></label>
                                <select name="item_type" id="itemType" class="form-select" required>
                                    <option value="">Select Type...</option>
                                    <option value="ict_equipment">ICT Equipment</option>
                                    <option value="office_supply">Office Supply</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Quick Action</label>
                                <select name="action" id="quickAction" class="form-select">
                                    <option value="add">Add New Item</option>
                                    <option value="assign">Assign Existing Item</option>
                                    <option value="request">Create Request</option>
                                </select>
                            </div>

                            <!-- Common Fields -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Basic Information</h6>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Item Code <span class="text-danger">*</span></label>
                                <input type="text" name="item_code" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Select Category...</option>
                                    <option value="1">Computers</option>
                                    <option value="2">Peripherals</option>
                                    <option value="3">Office Supplies</option>
                                    <option value="4">Furniture</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control">
                            </div>

                            <!-- ICT Equipment Fields (shown when ICT Equipment is selected) -->
                            <div id="ictFields" style="display: none;">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3 mt-4">ICT Equipment Details</h6>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Equipment Type</label>
                                    <select name="equipment_type" class="form-select">
                                        <option value="">Select Type...</option>
                                        <option value="laptop">Laptop</option>
                                        <option value="desktop">Desktop</option>
                                        <option value="monitor">Monitor</option>
                                        <option value="printer">Printer</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Brand</label>
                                    <input type="text" name="brand" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Model</label>
                                    <input type="text" name="model" class="form-control">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Serial Number</label>
                                    <input type="text" name="serial_number" class="form-control">
                                </div>
                            </div>

                            <!-- Office Supply Fields (shown when Office Supply is selected) -->
                            <div id="officeFields" style="display: none;">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3 mt-4">Office Supply Details</h6>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Unit</label>
                                    <select name="unit" class="form-select">
                                        <option value="pcs">Pieces</option>
                                        <option value="box">Box</option>
                                        <option value="pack">Pack</option>
                                        <option value="set">Set</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="quantity" class="form-control" min="1" value="1">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Minimum Stock</label>
                                    <input type="number" name="minimum_stock" class="form-control" min="0" value="5">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Unit Cost</label>
                                    <input type="number" name="unit_cost" class="form-control" step="0.01" min="0">
                                </div>
                            </div>

                            <!-- Assignment Fields (shown when Assign is selected) -->
                            <div id="assignFields" style="display: none;">
                                <div class="col-12">
                                    <h6 class="text-primary mb-3 mt-4">Assignment Details</h6>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Assign To</label>
                                    <select name="personnel_id" class="form-select">
                                        <option value="">Select Personnel...</option>
                                        <option value="1">John Doe</option>
                                        <option value="2">Jane Smith</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Date Assigned</label>
                                    <input type="date" name="date_assigned" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="assign_quantity" class="form-control" min="1" value="1">
                                </div>
                            </div>

                            <!-- Common Fields -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Additional Information</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control" rows="2"></textarea>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <button type="reset" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-circle"></i> Clear Form
                                    </button>
                                    <div>
                                        <button type="button" class="btn btn-outline-primary me-2" onclick="saveAsDraft()">
                                            <i class="bi bi-save"></i> Save as Draft
                                        </button>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle"></i> Add Item
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Show/hide fields based on item type and action
document.getElementById('itemType').addEventListener('change', function() {
    const itemType = this.value;
    const ictFields = document.getElementById('ictFields');
    const officeFields = document.getElementById('officeFields');
    
    // Hide all specific fields first
    ictFields.style.display = 'none';
    officeFields.style.display = 'none';
    
    // Show relevant fields
    if (itemType === 'ict_equipment') {
        ictFields.style.display = 'block';
    } else if (itemType === 'office_supply') {
        officeFields.style.display = 'block';
    }
});

document.getElementById('quickAction').addEventListener('change', function() {
    const action = this.value;
    const assignFields = document.getElementById('assignFields');
    
    if (action === 'assign') {
        assignFields.style.display = 'block';
    } else {
        assignFields.style.display = 'none';
    }
});

// Form submission
document.getElementById('quickAddForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Show success message
    const alert = document.createElement('div');
    alert.className = 'alert alert-success alert-dismissible fade show';
    alert.innerHTML = `
        <strong>Success!</strong> Item has been added to the inventory.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    this.parentElement.insertBefore(alert, this);
    
    // Reset form after 2 seconds
    setTimeout(() => {
        this.reset();
        document.getElementById('ictFields').style.display = 'none';
        document.getElementById('officeFields').style.display = 'none';
        document.getElementById('assignFields').style.display = 'none';
    }, 2000);
});

function saveAsDraft() {
    // Show draft saved message
    const alert = document.createElement('div');
    alert.className = 'alert alert-info alert-dismissible fade show';
    alert.innerHTML = `
        <strong>Draft Saved!</strong> Your form has been saved as a draft.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.getElementById('quickAddForm').parentElement.insertBefore(alert, document.getElementById('quickAddForm'));
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/dashboard/form.blade.php ENDPATH**/ ?>