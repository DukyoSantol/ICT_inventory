@extends('layouts.app')

@section('title', 'Add New Equipment')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Add New Equipment</h1>
        <a href="{{ route('ict-equipment.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Equipment
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Equipment Information</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('ict-equipment.store') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Article *</label>
                                <input type="text" name="article" class="form-control @error('article') is-invalid @enderror"
                                       value="{{ old('article') }}" required>
                                @error('article')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Expense Classification *</label>
                                <input type="text" name="expense_classification" class="form-control @error('expense_classification') is-invalid @enderror"
                                       value="{{ old('expense_classification') }}" required>
                                @error('expense_classification')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Serial Number</label>
                                <input type="text" name="serial_number" class="form-control @error('serial_number') is-invalid @enderror"
                                       value="{{ old('serial_number') }}">
                                @error('serial_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Unit Classification *</label>
                                <input type="text" name="unit_classification" class="form-control @error('unit_classification') is-invalid @enderror"
                                       value="{{ old('unit_classification') }}" required>
                                @error('unit_classification')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Mains Specifications</label>
                                <textarea name="mains_specifications" class="form-control @error('mains_specifications') is-invalid @enderror" rows="3">{{ old('mains_specifications') }}</textarea>
                                @error('mains_specifications')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Brand *</label>
                                <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror"
                                       value="{{ old('brand') }}" required>
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Model *</label>
                                <input type="text" name="model" class="form-control @error('model') is-invalid @enderror"
                                       value="{{ old('model') }}" required>
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Acquisition Cost</label>
                                <input type="number" step="0.01" name="acquisition_cost" class="form-control @error('acquisition_cost') is-invalid @enderror"
                                       value="{{ old('acquisition_cost') }}">
                                @error('acquisition_cost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Acquisition Date</label>
                                <input type="date" name="acquisition_date" class="form-control @error('acquisition_date') is-invalid @enderror"
                                       value="{{ old('acquisition_date') }}">
                                @error('acquisition_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Equipment Type *</label>
                                <select name="equipment_type" class="form-select @error('equipment_type') is-invalid @enderror" required>
                                    <option value="">Select Type</option>
                                    <option value="laptop" {{ old('equipment_type') == 'laptop' ? 'selected' : '' }}>Laptop</option>
                                    <option value="desktop" {{ old('equipment_type') == 'desktop' ? 'selected' : '' }}>Desktop</option>
                                    <option value="monitor" {{ old('equipment_type') == 'monitor' ? 'selected' : '' }}>Monitor</option>
                                    <option value="printer" {{ old('equipment_type') == 'printer' ? 'selected' : '' }}>Printer</option>
                                    <option value="scanner" {{ old('equipment_type') == 'scanner' ? 'selected' : '' }}>Scanner</option>
                                    <option value="network" {{ old('equipment_type') == 'network' ? 'selected' : '' }}>Network</option>
                                    <option value="storage" {{ old('equipment_type') == 'storage' ? 'selected' : '' }}>Storage</option>
                                    <option value="other" {{ old('equipment_type') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('equipment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Property Number (Optional)</label>
                                <input type="text" name="property_number" class="form-control @error('property_number') is-invalid @enderror"
                                       value="{{ old('property_number') }}">
                                @error('property_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label">Remarks (Optional)</label>
                                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" rows="3">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('ict-equipment.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> Save Equipment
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
                    <h6>Article</h6>
                    <p class="text-muted small">Enter the article or item name for the equipment.</p>

                    <h6>Expense Classification</h6>
                    <p class="text-muted small">Specify the expense classification code for accounting.</p>

                    <h6>Serial Number</h6>
                    <p class="text-muted small">Enter the manufacturer's serial number for tracking.</p>

                    <h6>Unit Classification</h6>
                    <p class="text-muted small">Enter the classification unit (e.g., unit, piece, set).</p>

                    <h6>Acquisition Cost</h6>
                    <p class="text-muted small">Enter the purchase cost for depreciation tracking.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
