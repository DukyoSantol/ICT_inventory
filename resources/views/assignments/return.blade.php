@extends('layouts.app')

@section('title', 'Return Item')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Return Item</h1>
        <a href="{{ route('assignments.show', $assignedItem) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back to Assignment
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Process Return</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> You are processing the return of:
                        <strong>{{ $assignedItem->item_name }}</strong> assigned to <strong>{{ optional($assignedItem->personnel)->full_name ?? 'Unknown' }}</strong>
                    </div>

                    <form method="POST" action="{{ route('assignments.process-return', $assignedItem) }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <h6 class="text-primary mb-3">Item Information</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Item</label>
                                <input type="text" class="form-control" value="{{ $assignedItem->item_name }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Personnel</label>
                                <input type="text" class="form-control" value="{{ optional($assignedItem->personnel)->full_name ?? 'Unknown' }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Quantity</label>
                                <input type="text" class="form-control" value="{{ $assignedItem->quantity }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date Assigned</label>
                                <input type="text" class="form-control" value="{{ $assignedItem->date_assigned->format('M d, Y') }}" disabled>
                            </div>

                            <div class="col-12">
                                <h6 class="text-primary mb-3 mt-4">Return Condition <span class="text-danger">*</span></h6>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <input class="form-check-input" type="radio" name="return_condition" id="conditionGood" value="good" required>
                                        <label class="form-check-label d-block mt-2" for="conditionGood">
                                            <i class="bi bi-check-circle text-success fs-3"></i><br>
                                            <strong>Good</strong>
                                            <small class="text-muted d-block">Item in working condition</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <input class="form-check-input" type="radio" name="return_condition" id="conditionDamaged" value="damaged">
                                        <label class="form-check-label d-block mt-2" for="conditionDamaged">
                                            <i class="bi bi-exclamation-triangle text-warning fs-3"></i><br>
                                            <strong>Damaged</strong>
                                            <small class="text-muted d-block">Item needs repair</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card h-100">
                                    <div class="card-body text-center">
                                        <input class="form-check-input" type="radio" name="return_condition" id="conditionLost" value="lost">
                                        <label class="form-check-label d-block mt-2" for="conditionLost">
                                            <i class="bi bi-x-circle text-danger fs-3"></i><br>
                                            <strong>Lost</strong>
                                            <small class="text-muted d-block">Item cannot be found</small>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Return Notes</label>
                                <textarea name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                          rows="3" placeholder="Any notes about the return condition...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <hr>
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('assignments.show', $assignedItem) }}" class="btn btn-secondary">
                                        <i class="bi bi-x-circle"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle"></i> Process Return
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
                    <h6 class="mb-0"><i class="bi bi-info-circle"></i> Return Guidelines</h6>
                </div>
                <div class="card-body">
                    <h6>Good Condition</h6>
                    <p class="text-muted small">Item is fully functional and can be reassigned. Stock will be restored for office supplies.</p>

                    <h6>Damaged</h6>
                    <p class="text-muted small">Item needs repair or replacement. Will not be available for reassignment until fixed.</p>

                    <h6>Lost</h6>
                    <p class="text-muted small">Item cannot be recovered. This will be recorded for inventory audit purposes.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
