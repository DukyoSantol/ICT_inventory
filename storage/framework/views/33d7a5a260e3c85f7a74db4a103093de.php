<?php $__env->startSection('title', 'Assign Item'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Assign Item to Employee</h1>
        <a href="<?php echo e(route('assignments.index')); ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Assignments
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Assignment Form</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?php echo e(route('assignments.store')); ?>">
                        <?php echo csrf_field(); ?>
                        <div class="row g-3">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">Employee</h6>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Select Employee <span class="text-danger">*</span></label>
                                <select id="employeeSelect" class="form-select" required>
                                    <option value="">Choose employee...</option>
                                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($emp->id); ?>" data-type="<?php echo e($emp->employee_type); ?>" data-name="<?php echo e(trim("{$emp->firstname} {$emp->middlename} {$emp->surname}")); ?>" data-division="<?php echo e($emp->division ?? ''); ?>">
                                            <?php echo e(trim("{$emp->firstname} {$emp->middlename} {$emp->surname}")); ?> - <?php echo e($emp->division ?? 'N/A'); ?> (<?php echo e(ucfirst($emp->employee_type)); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <input type="hidden" name="hr_employee_id" id="hrEmployeeId" value="<?php echo e(old('hr_employee_id')); ?>" required>
                                <input type="hidden" name="hr_employee_type" id="hrEmployeeType" value="<?php echo e(old('hr_employee_type')); ?>" required>
                                <?php $__errorArgs = ['hr_employee_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Item Type <span class="text-danger">*</span></h6>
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
                                        <option value="<?php echo e($item->id); ?>" data-name="<?php echo e($item->full_name); ?>">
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
                                        <option value="<?php echo e($item->id); ?>" data-stock="<?php echo e($item->available_stock); ?>">
                                            <?php echo e($item->name); ?> (<?php echo e($item->category->name); ?>) - Stock: <?php echo e($item->available_stock); ?> <?php echo e($item->unit); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" class="form-control <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       value="<?php echo e(old('quantity', 1)); ?>" min="1" required>
                                <?php $__errorArgs = ['quantity'];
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
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control <?php $__errorArgs = ['notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                          rows="3" placeholder="Any additional notes about this assignment..."><?php echo e(old('notes')); ?></textarea>
                                <?php $__errorArgs = ['notes'];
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
                                    <a href="<?php echo e(route('assignments.index')); ?>" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Assign Item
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
                    <h6>ICT Equipment</h6>
                    <p class="text-muted small">Can only be assigned one at a time. Only available items can be assigned.</p>

                    <h6>Office Supplies</h6>
                    <p class="text-muted small">Stock will be automatically deducted when assigned.</p>

                    <h6>Notes</h6>
                    <p class="text-muted small">Use this field to record any special conditions or remarks about the assignment.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.getElementById('employeeSelect').addEventListener('change', function() {
        const option = this.options[this.selectedIndex];
        if (option.value) {
            document.getElementById('hrEmployeeId').value = option.value;
            document.getElementById('hrEmployeeType').value = option.dataset.type;
        } else {
            document.getElementById('hrEmployeeId').value = '';
            document.getElementById('hrEmployeeType').value = '';
        }
    });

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

    <?php if(old('hr_employee_id')): ?>
        document.getElementById('hrEmployeeId').value = '<?php echo e(old('hr_employee_id')); ?>';
        document.getElementById('hrEmployeeType').value = '<?php echo e(old('hr_employee_type')); ?>';
        const sel = document.getElementById('employeeSelect');
        for (let i = 0; i < sel.options.length; i++) {
            if (sel.options[i].value == '<?php echo e(old('hr_employee_id')); ?>' && sel.options[i].dataset.type == '<?php echo e(old('hr_employee_type')); ?>') {
                sel.selectedIndex = i;
                break;
            }
        }
    <?php endif; ?>
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\MGBRXI\Desktop\laravel-inventory-system\resources\views/assignments/create.blade.php ENDPATH**/ ?>