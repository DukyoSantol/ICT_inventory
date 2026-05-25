@extends('layouts.app')

@section('title', 'Edit ICT Equipment')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit ICT Equipment</h1>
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
                    <form method="POST" action="{{ route('ict-equipment.update', $equipment) }}">
                        @csrf
                        @method('PUT')
                        <div class="row g-3">
                            <!-- Basic Information -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3">Basic Information</h6>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Item Code <span class="text-danger">*</span></label>
                                <input type="text" name="item_code" class="form-control @error('item_code') is-invalid @enderror"
                                       value="{{ old('item_code', $equipment->item_code) }}" required>
                                @error('item_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Equipment Type <span class="text-danger">*</span></label>
                                <select name="equipment_type" class="form-select @error('equipment_type') is-invalid @enderror" required>
                                    <option value="">Select Type...</option>
                                    <option value="laptop" {{ old('equipment_type', $equipment->equipment_type) == 'laptop' ? 'selected' : '' }}>Laptop</option>
                                    <option value="desktop" {{ old('equipment_type', $equipment->equipment_type) == 'desktop' ? 'selected' : '' }}>Desktop</option>
                                    <option value="monitor" {{ old('equipment_type', $equipment->equipment_type) == 'monitor' ? 'selected' : '' }}>Monitor</option>
                                    <option value="printer" {{ old('equipment_type', $equipment->equipment_type) == 'printer' ? 'selected' : '' }}>Printer</option>
                                    <option value="scanner" {{ old('equipment_type', $equipment->equipment_type) == 'scanner' ? 'selected' : '' }}>Scanner</option>
                                    <option value="network" {{ old('equipment_type', $equipment->equipment_type) == 'network' ? 'selected' : '' }}>Network Equipment</option>
                                    <option value="storage" {{ old('equipment_type', $equipment->equipment_type) == 'storage' ? 'selected' : '' }}>Storage Device</option>
                                    <option value="other" {{ old('equipment_type', $equipment->equipment_type) == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('equipment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                    <option value="">Select Category...</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $equipment->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="available" {{ old('status', $equipment->status) == 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="assigned" {{ old('status', $equipment->status) == 'assigned' ? 'selected' : '' }}>Assigned</option>
                                    <option value="maintenance" {{ old('status', $equipment->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                    <option value="retired" {{ old('status', $equipment->status) == 'retired' ? 'selected' : '' }}>Retired</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Equipment Details -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Equipment Details</h6>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Equipment Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $equipment->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Brand <span class="text-danger">*</span></label>
                                <input type="text" name="brand" class="form-control @error('brand') is-invalid @enderror"
                                       value="{{ old('brand', $equipment->brand) }}" required>
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Model <span class="text-danger">*</span></label>
                                <input type="text" name="model" class="form-control @error('model') is-invalid @enderror"
                                       value="{{ old('model', $equipment->model) }}" required>
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Serial Number <span class="text-danger">*</span></label>
                                <input type="text" name="serial_number" class="form-control @error('serial_number') is-invalid @enderror"
                                       value="{{ old('serial_number', $equipment->serial_number) }}" required>
                                @error('serial_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Property Number <span class="text-danger">*</span></label>
                                <input type="text" name="property_number" class="form-control @error('property_number') is-invalid @enderror"
                                       value="{{ old('property_number', $equipment->property_number) }}" required>
                                @error('property_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Location and Description -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Location & Description</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Location</label>
                                <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                                       value="{{ old('location', $equipment->location) }}">
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Specification</label>
                                <input type="text" name="specification" class="form-control @error('specification') is-invalid @enderror"
                                       value="{{ old('specification', $equipment->specifications) }}" placeholder="e.g., Core i5, 8GB RAM, 256GB SSD">
                                @error('specification')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3">{{ old('description', $equipment->description) }}</textarea>
                            </div>

                            <!-- Warranty Information -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Warranty Information</h6>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Purchase Date</label>
                                <input type="date" name="purchase_date" class="form-control @error('purchase_date') is-invalid @enderror"
                                       value="{{ old('purchase_date', $equipment->acquisition_date ? $equipment->acquisition_date->format('Y-m-d') : '') }}">
                                @error('purchase_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Warranty Expiry</label>
                                <input type="date" name="warranty_expiry" class="form-control @error('warranty_expiry') is-invalid @enderror"
                                       value="{{ old('warranty_expiry', $equipment->warranty_expiry ? \Carbon\Carbon::parse($equipment->warranty_expiry)->format('Y-m-d') : '') }}">
                                @error('warranty_expiry')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Supplier</label>
                                <input type="text" name="supplier" class="form-control @error('supplier') is-invalid @enderror"
                                       value="{{ old('supplier') }}">
                                @error('supplier')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Financial Information -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Financial Information</h6>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Purchase Cost</label>
                                <input type="number" name="purchase_cost" class="form-control @error('purchase_cost') is-invalid @enderror"
                                       value="{{ old('purchase_cost', $equipment->acquisition_cost) }}" step="0.01" min="0">
                                @error('purchase_cost')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Current Value</label>
                                <input type="number" name="current_value" class="form-control @error('current_value') is-invalid @enderror"
                                       value="{{ old('current_value') }}" step="0.01" min="0">
                                @error('current_value')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Depreciation Rate (%)</label>
                                <input type="number" name="depreciation_rate" class="form-control @error('depreciation_rate') is-invalid @enderror"
                                       value="{{ old('depreciation_rate', 20) }}" step="0.1" min="0" max="100">
                                @error('depreciation_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Notes -->
                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Additional Notes</h6>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Notes</label>
                                <textarea name="notes" class="form-control" rows="2" placeholder="Any additional information about this equipment...">{{ old('notes', $equipment->notes) }}</textarea>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('ict-equipment.index') }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle"></i> Update Equipment
                                        </button>
                                     </div>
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
                     <h6>Item Code</h6>
                     <p class="text-muted small">Use a unique identifier like ICT-001, ICT-002, etc.</p>
                     <h6>Equipment Type</h6>
                     <p class="text-muted small">Select the type of ICT equipment being added.</p>
                     <h6>Serial Number</h6>
                     <p class="text-muted small">Enter the manufacturer's serial number for tracking.</p>
                     <h6>Property Number</h6>
                     <p class="text-muted small">Enter the government property number for inventory.</p>
                     <h6>Warranty</h6>
                     <p class="text-muted small">Set warranty expiry date for maintenance tracking.</p>
                 </div>
             </div>
         </div>
     </div>
</div>
@endsection