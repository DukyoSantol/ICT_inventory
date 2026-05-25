<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfficeSupply extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'item_code',
        'name',
        'category_id',
        'description',
        'unit',
        'quantity',
        'available_stock',
        'minimum_stock',
        'unit_cost',
        'status',
        'location',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'unit_cost' => 'decimal:2',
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
        return $this->hasMany(AssignedItem::class, 'item_id')->where('item_type', 'office_supply');
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class, 'item_id')->where('item_type', 'office_supply');
    }

    public function itemRequests()
    {
        return $this->hasMany(ItemRequest::class, 'item_id')->where('item_type', 'office_supply');
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeLowStock($query)
    {
        return $query->where('available_stock', '<=', 'minimum_stock');
    }

    public function scopeOutOfStock($query)
    {
        return $query->where('available_stock', '<=', 0);
    }

    // Accessors
    public function getIsLowStockAttribute()
    {
        return $this->available_stock <= $this->minimum_stock;
    }

    public function getStockStatusAttribute()
    {
        if ($this->available_stock <= 0) {
            return 'Out of Stock';
        } elseif ($this->available_stock <= $this->minimum_stock) {
            return 'Low Stock';
        }
        return 'Available';
    }

    public function getTotalValueAttribute()
    {
        return $this->quantity * $this->unit_cost;
    }
}
