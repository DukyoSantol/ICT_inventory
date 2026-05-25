<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssignedItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'hr_employee_id',
        'hr_employee_type',
        'item_id',
        'item_type',
        'quantity',
        'date_assigned',
        'date_returned',
        'status',
        'notes',
        'assigned_by',
        'qr_code',
    ];

    protected $casts = [
        'date_assigned' => 'date',
        'date_returned' => 'date',
    ];

    // Relationships
    public function employee()
    {
        if (!$this->hr_employee_id || !$this->hr_employee_type) {
            return null;
        }
        return HrEmployee::find($this->hr_employee_id, $this->hr_employee_type);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function item()
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }

    public function scopeReturned($query)
    {
        return $query->where('status', 'returned');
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
        return $this->item ? ($this->item->name ?? $this->item->full_name ?? 'Unknown Item') : 'Unknown Item';
    }

    public function getEmployeeNameAttribute()
    {
        $emp = $this->employee();
        return $emp ? HrEmployee::getFullName($emp) : 'Unknown Employee';
    }

    public function getDurationAttribute()
    {
        if ($this->date_returned) {
            return $this->date_assigned->diffInDays($this->date_returned);
        }
        return $this->date_assigned->diffInDays(now());
    }
}
