<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'supplier_id',
        'type',
        'quantity',
        'previous_quantity',
        'new_quantity',
        'unit_cost',
        'total_cost',
        'reference_type',
        'reference_id',
        'reason',
        'notes',
        'user_id',
        'batch_number',
        'expiry_date',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'previous_quantity' => 'decimal:3',
        'new_quantity' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'expiry_date' => 'date',
    ];

    // Transaction types
    const TYPE_IN = 'in';
    const TYPE_OUT = 'out';
    const TYPE_ADJUSTMENT = 'adjustment';
    const TYPE_TRANSFER = 'transfer';
    const TYPE_PURCHASE = 'purchase';
    const TYPE_RETURN = 'return';
    const TYPE_SALE = 'sale';
    const TYPE_DAMAGED = 'damaged';
    const TYPE_EXPIRED = 'expired';

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reference()
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    public function scopeByProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    public function scopeByWarehouse($query, $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    public function scopeRecent($query, $limit = 50)
    {
        return $query->orderBy('created_at', 'desc')->limit($limit);
    }

    // Get movement types for reporting
    public static function getTypes()
    {
        return [
            self::TYPE_IN => 'Stock In',
            self::TYPE_OUT => 'Stock Out',
            self::TYPE_ADJUSTMENT => 'Adjustment',
            self::TYPE_TRANSFER => 'Transfer',
            self::TYPE_PURCHASE => 'Purchase',
            self::TYPE_RETURN => 'Return',
            self::TYPE_SALE => 'Sale',
            self::TYPE_DAMAGED => 'Damaged',
            self::TYPE_EXPIRED => 'Expired',
        ];
    }

    // Get type color for UI
    public function getTypeColorAttribute()
    {
        $colors = [
            self::TYPE_IN => 'success',
            self::TYPE_OUT => 'danger',
            self::TYPE_ADJUSTMENT => 'warning',
            self::TYPE_TRANSFER => 'info',
            self::TYPE_PURCHASE => 'primary',
            self::TYPE_RETURN => 'secondary',
            self::TYPE_SALE => 'success',
            self::TYPE_DAMAGED => 'dark',
            self::TYPE_EXPIRED => 'danger',
        ];

        return $colors[$this->type] ?? 'secondary';
    }
}
