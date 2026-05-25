<?php $__env->startSection('title', 'My Request'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Submit a Request</h1>
        <a href="<?php echo e(route('requests.my')); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to My Requests
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Request Form</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> Requesting as: <strong><?php echo e($personnel->full_name); ?></strong> (<?php echo e($personnel->employee_id); ?>)
                    </div>

                    <form method="POST" action="<?php echo e(route('requests.store-my')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">Item Type <span class="text-danger">*</span></h6>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="item_type" id="typeIct" value="ict_equipment" 
                                           <?php echo e(old('item_type') === 'ict_equipment' ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="typeIct">
                                        <i class="bi bi-laptop"></i> ICT Equipment
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="item_type" id="typeSupply" value="office_supply" 
                                           <?php echo e(old('item_type') === 'office_supply' ? 'checked' : ''); ?>>
                                    <label class="form-check-label" for="typeSupply">
                                        <i class="bi bi-box"></i> Office Supply
                                    </label>
                                </div>
                            </div>

                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Item</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">ICT Equipment</label>
                                <select name="item_id" id="ictEquipmentSelect" class="form-select <?php $__errorArgs = ['item_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" disabled>
                                    <option value="">Select ICT equipment...</option>
                                    <?php $__currentLoopData = $ictEquipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($item->id); ?>">
                                            <?php echo e($item->full_name); ?> (<?php echo e($item->category->name); ?>) - <?php echo e(ucfirst($item->status)); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Office Supply</label>
                                <select name="item_id" id="officeSupplySelect" class="form-select <?php $__errorArgs = ['item_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" disabled>
                                    <option value="">Select office supply...</option>
                                    <?php $__currentLoopData = $officeSupplies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($item->id); ?>">
                                            <?php echo e($item->name); ?> (<?php echo e($item->category->name); ?>) - Stock: <?php echo e($item->available_stock); ?> <?php echo e($item->unit); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Quantity Requested <span class="text-danger">*</span></label>
                                <input type="number" name="quantity_requested" class="form-control <?php $__errorArgs = ['quantity_requested'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                       value="<?php echo e(old('quantity_requested', 1)); ?>" min="1" required>
                                <?php $__errorArgs = ['quantity_requested'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Reason <span class="text-danger">*</span></label>
                                <textarea name="reason" class="form-control <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                          rows="3" required placeholder="Explain why you need this item..."><?php echo e(old('reason')); ?></textarea>
                                <?php $__errorArgs = ['reason'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="<?php echo e(route('requests.my')); ?>" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Submit Request
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Help</h6>
                </div>
                <div class="card-body">
                    <h6>Request Process</h6>
                    <p class="text-muted small">Your request will be reviewed by the administrator. You can track the status in "My Requests".</p>

                    <h6>Note</h6>
                    <p class="text-muted small">You cannot submit duplicate requests for the same item while a previous request is still pending.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.querySelectorAll('input[name="item_type"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            document.getElementById('ictEquipmentSelect').disabled = this.value !== 'ict_equipment';
            document.getElementById('officeSupplySelect').disabled = this.value !== 'office_supply';
            
            if (this.value === 'ict_equipment') {
                document.getElementById('ictEquipmentSelect').required = true;
                document.getElementById('officeSupplySelect').required = false;
            } else {
                document.getElementById('officeSupplySelect').required = true;
                document.getElementById('ictEquipmentSelect').required = false;
            }
        });
    });

    <?php if(old('item_type') === 'ict_equipment'): ?>
        document.getElementById('ictEquipmentSelect').disabled = false;
        document.getElementById('ictEquipmentSelect').required = true;
    <?php elseif(old('item_type') === 'office_supply'): ?>
        document.getElementById('officeSupplySelect').disabled = false;
        document.getElementById('officeSupplySelect').required = true;
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/requests/create-my-request.blade.php ENDPATH**/ ?>