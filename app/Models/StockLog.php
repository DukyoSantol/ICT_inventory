<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'item_type',
        'transaction_type',
        'quantity',
        'previous_stock',
        'new_stock',
        'reason',
        'user_id',
        'reference_id',
        'reference_type',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        if ($this->item_type === 'ict_equipment') {
            return $this->belongsTo(IctEquipment::class, 'item_id');
        } elseif ($this->item_type === 'office_supply') {
            return $this->belongsTo(OfficeSupply::class, 'item_id');
        }
        return null;
    }

    // Scopes
    public function scopeStockIn($query)
    {
        return $query->where('transaction_type', 'in');
    }

    public function scopeStockOut($query)
    {
        return $query->where('transaction_type', 'out');
    }

    public function scopeAdjustment($query)
    {
        return $query->where('transaction_type', 'adjustment');
    }

    public function scopeByItemType($query, $type)
    {
        return $query->where('item_type', $type);
    }

    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    // Accessors
    public function getItemNameAttribute()
    {
        return $this->item ? $this->item->name : 'Unknown Item';
    }

    public function getTransactionTypeLabelAttribute()
    {
        return ucfirst(str_replace('_', ' ', $this->transaction_type));
    }

    public function getStockDifferenceAttribute()
    {
        return $this->new_stock - $this->previous_stock;
    }
}
