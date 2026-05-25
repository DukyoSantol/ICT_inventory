<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class IctEquipment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'item_code',
        'article',
        'name',
        'category_id',
        'description',
        'expense_classification',
        'serial_number',
        'mains_specifications',
        'unit_classification',
        'brand',
        'model',
        'acquisition_cost',
        'acquisition_date',
        'property_number',
        'equipment_type',
        'status',
        'warranty_expiry',
        'specifications',
        'notes',
        'created_by',
        'updated_by',
        'qr_code',
    ];

    protected $casts = [
        'acquisition_date' => 'date',
        'acquisition_cost' => 'decimal:2',
        'warranty_expiry' => 'date',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function assignedItems()
    {
        return $this->hasMany(AssignedItem::class, 'item_id')->where('item_type', 'ict_equipment');
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class, 'item_id')->where('item_type', 'ict_equipment');
    }

    public function itemRequests()
    {
        return $this->hasMany(ItemRequest::class, 'item_id')->where('item_type', 'ict_equipment');
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeAssigned($query)
    {
        return $query->where('status', 'assigned');
    }

    public function scopeMaintenance($query)
    {
        return $query->where('status', 'maintenance');
    }

    public function scopeByEquipmentType($query, $type)
    {
        return $query->where('equipment_type', $type);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('item_code', 'like', "%{$search}%")
              ->orWhere('article', 'like', "%{$search}%")
              ->orWhere('expense_classification', 'like', "%{$search}%")
              ->orWhere('serial_number', 'like', "%{$search}%")
              ->orWhere('property_number', 'like', "%{$search}%")
              ->orWhere('brand', 'like', "%{$search}%")
              ->orWhere('model', 'like', "%{$search}%")
              ->orWhere('unit_classification', 'like', "%{$search}%")
              ->orWhere('mains_specifications', 'like', "%{$search}%");
        });
    }

    // Accessors
    public function getIsAssignedAttribute()
    {
        return $this->assignedItems()->where('status', 'assigned')->exists();
    }

    public function getCurrentAssignmentAttribute()
    {
        return $this->assignedItems()->where('status', 'assigned')->first();
    }

    public function getIsUnderWarrantyAttribute()
    {
        return $this->warranty_expiry && $this->warranty_expiry->isFuture();
    }

    public function getAgeAttribute()
    {
        return $this->acquisition_date ? $this->acquisition_date->diffInYears(now()) : null;
    }

    public function getIsWarrantyExpiredAttribute()
    {
        return $this->warranty_expiry && $this->warranty_expiry->isPast();
    }

    public function getIsWarrantyExpiringSoonAttribute()
    {
        return $this->warranty_expiry && $this->warranty_expiry->isFuture() && $this->warranty_expiry->diffInDays(now()) <= 30;
    }

    public function getFullNameAttribute()
    {
        return trim("{$this->brand} {$this->model} {$this->name}");
    }
}
