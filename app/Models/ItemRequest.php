<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ItemRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'hr_employee_id',
        'hr_employee_type',
        'item_type',
        'item_id',
        'quantity_requested',
        'quantity_approved',
        'reason',
        'status',
        'approval_notes',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    // Relationships
    public function employee()
    {
        if (!$this->hr_employee_id || !$this->hr_employee_type) {
            return null;
        }
        return HrEmployee::find($this->hr_employee_id, $this->hr_employee_type);
    }

    public function item()
    {
        if ($this->item_type === 'ict_equipment') {
            return $this->belongsTo(IctEquipment::class, 'item_id');
        }
        return $this->belongsTo(OfficeSupply::class, 'item_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeByItemType($query, $type)
    {
        return $query->where('item_type', $type);
    }

    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('hr_employee_id', $employeeId);
    }

    // Accessors
    public function getPersonnelAttribute()
    {
        return $this->employee();
    }

    public function getItemNameAttribute()
    {
        return $this->item ? $this->item->name : 'Unknown Item';
    }

    public function getEmployeeNameAttribute()
    {
        $emp = $this->employee();
        return $emp ? HrEmployee::getFullName($emp) : 'Unknown Employee';
    }

    public function getStatusLabelAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->status));
    }

    public function getIsFullyApprovedAttribute()
    {
        return $this->status === 'approved' && 
               $this->quantity_approved === $this->quantity_requested;
    }

    public function getIsPartiallyApprovedAttribute()
    {
        return $this->status === 'approved' && 
               $this->quantity_approved < $this->quantity_requested;
    }
}
