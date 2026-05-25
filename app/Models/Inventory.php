<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'quantity',
        'quantity_reserved',
        'quantity_available',
        'location_code',
        'aisle',
        'rack',
        'shelf',
        'bin',
        'last_counted_at',
        'last_moved_at',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'quantity_reserved' => 'decimal:3',
        'quantity_available' => 'decimal:3',
        'last_counted_at' => 'datetime',
        'last_moved_at' => 'datetime',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function transactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    // Boot method to calculate available quantity
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($inventory) {
            $inventory->quantity_available = $inventory->quantity - $inventory->quantity_reserved;
        });
    }

    // Scopes
    public function scopeLowStock($query)
    {
        return $query->whereHas('product', function ($q) {
            $q->whereRaw('inventory.quantity <= products.reorder_point');
        });
    }

    public function scopeByWarehouse($query, $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    public function scopeByProduct($query, $productId)
    {
        return $query->where('product_id', $productId);
    }

    // Accessors
    public function getIsLowStockAttribute()
    {
        return $this->quantity <= $this->product->reorder_point;
    }

    public function getLocationStringAttribute()
    {
        return "{$this->aisle}-{$this->rack}-{$this->shelf}-{$this->bin}";
    }

    // Methods
    public function adjustStock($quantity, $type, $reason = null, $userId = null)
    {
        $oldQuantity = $this->quantity;
        $this->quantity += $quantity;
        $this->save();

        // Create transaction record
        InventoryTransaction::create([
            'product_id' => $this->product_id,
            'warehouse_id' => $this->warehouse_id,
            'type' => $type,
            'quantity' => $quantity,
            'previous_quantity' => $oldQuantity,
            'new_quantity' => $this->quantity,
            'reason' => $reason,
            'user_id' => $userId ?? auth()-\u003eid(),
        ]);

        return $this;
    }

    public function reserveStock($quantity)
    {
        if ($this->quantity_available < $quantity) {
            throw new \Exception('Insufficient stock to reserve');
        }

        $this->quantity_reserved += $quantity;
        $this->save();

        return $this;
    }

    public function releaseStock($quantity)
    {
        $this->quantity_reserved = max(0, $this->quantity_reserved - $quantity);
        $this->save();

        return $this;
    }
}
