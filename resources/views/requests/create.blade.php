@extends('layouts.app')

@section('title', 'Create Request')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Create Request</h1>
        <a href="{{ route('requests.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Requests
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Request Form</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('requests.store') }}">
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
                                        <option value="{{ $item->id }}">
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
                                        <option value="{{ $item->id }}">
                                            {{ $item->name }} ({{ $item->category->name }}) - Stock: {{ $item->available_stock }} {{ $item->unit }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Quantity Requested <span class="text-danger">*</span></label>
                                <input type="number" name="quantity_requested" class="form-control @error('quantity_requested') is-invalid @enderror"
                                       value="{{ old('quantity_requested', 1) }}" min="1" required>
                                @error('quantity_requested')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Reason <span class="text-danger">*</span></label>
                                <textarea name="reason" class="form-control @error('reason') is-invalid @enderror"
                                          rows="3" required placeholder="Explain why you need this item...">{{ old('reason') }}</textarea>
                                @error('reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('requests.index') }}" class="btn btn-secondary">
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
                    <p class="text-muted small">Requests will be reviewed by the administrator. You will be notified once your request is approved or rejected.</p>

                    <h6>ICT Equipment</h6>
                    <p class="text-muted small">Only available items can be requested. Each piece of equipment can only be assigned to one person at a time.</p>

                    <h6>Office Supplies</h6>
                    <p class="text-muted small">Request will be fulfilled based on available stock.</p>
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
