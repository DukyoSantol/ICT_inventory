@extends('layouts.app')

@section('title', 'Assign Item')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Assign Item to Employee</h1>
        <a href="{{ route('assignments.index') }}" class="btn btn-secondary">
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
                    <form method="POST" action="{{ route('assignments.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">Employee</h6>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Select Employee <span class="text-danger">*</span></label>
                                <select id="employeeSelect" class="form-select" required>
                                    <option value="">Choose employee...</option>
                                    @foreach($employees as $emp)
                                        <option value="{{ $emp->id }}" data-type="{{ $emp->employee_type }}" data-name="{{ trim("{$emp->firstname} {$emp->middlename} {$emp->surname}") }}" data-division="{{ $emp->division ?? '' }}">
                                            {{ trim("{$emp->firstname} {$emp->middlename} {$emp->surname}") }} - {{ $emp->division ?? 'N/A' }} ({{ ucfirst($emp->employee_type) }})
                                        </option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="hr_employee_id" id="hrEmployeeId" value="{{ old('hr_employee_id') }}" required>
                                <input type="hidden" name="hr_employee_type" id="hrEmployeeType" value="{{ old('hr_employee_type') }}" required>
                                @error('hr_employee_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Item Type <span class="text-danger">*</span></h6>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="item_type" id="typeIct" value="ict_equipment"
                                           {{ old('item_type') === 'ict_equipment' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="typeIct">
                                        <i class="bi bi-laptop"></i> ICT Equipment
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="item_type" id="typeSupply" value="office_supply"
                                           {{ old('item_type') === 'office_supply' ? 'checked' : '' }}>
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
                                <select name="item_id" id="ictEquipmentSelect" class="form-select @error('item_id') is-invalid @enderror" disabled>
                                    <option value="">Select ICT equipment...</option>
                                    @foreach($ictEquipment as $item)
                                        <option value="{{ $item->id }}" data-name="{{ $item->full_name }}">
                                            {{ $item->full_name }} ({{ $item->category->name }}) - {{ ucfirst($item->status) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Office Supply</label>
                                <select name="item_id" id="officeSupplySelect" class="form-select @error('item_id') is-invalid @enderror" disabled>
                                    <option value="">Select office supply...</option>
                                    @foreach($officeSupplies as $item)
                                        <option value="{{ $item->id }}" data-stock="{{ $item->available_stock }}">
                                            {{ $item->name }} ({{ $item->category->name }}) - Stock: {{ $item->available_stock }} {{ $item->unit }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror"
                                       value="{{ old('quantity', 1) }}" min="1" required>
                                @error('quantity')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror"
                                          rows="3" placeholder="Any additional notes about this assignment...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('assignments.index') }}" class="btn btn-secondary">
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
@endsection

@push('scripts')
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

    @if(old('item_type') === 'ict_equipment')
        document.getElementById('ictEquipmentSelect').disabled = false;
        document.getElementById('ictEquipmentSelect').required = true;
    @elseif(old('item_type') === 'office_supply')
        document.getElementById('officeSupplySelect').disabled = false;
        document.getElementById('officeSupplySelect').required = true;
    @endif

    @if(old('hr_employee_id'))
        document.getElementById('hrEmployeeId').value = '{{ old('hr_employee_id') }}';
        document.getElementById('hrEmployeeType').value = '{{ old('hr_employee_type') }}';
        const sel = document.getElementById('employeeSelect');
        for (let i = 0; i < sel.options.length; i++) {
            if (sel.options[i].value == '{{ old('hr_employee_id') }}' && sel.options[i].dataset.type == '{{ old('hr_employee_type') }}') {
                sel.selectedIndex = i;
                break;
            }
        }
    @endif
</script>
@endpush
