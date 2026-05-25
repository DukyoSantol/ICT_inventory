<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sku',
        'name',
        'description',
        'short_description',
        'category_id',
        'brand',
        'unit_of_measure',
        'barcode',
        'qr_code',
        'weight',
        'dimensions',
        'is_active',
        'is_trackable',
        'has_variants',
        'image',
        'reorder_point',
        'reorder_quantity',
        'cost_price',
        'selling_price',
        'tax_rate',
        'tax_included',
        'meta_title',
        'meta_description',
        'slug',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_trackable' => 'boolean',
        'has_variants' => 'boolean',
        'weight' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_included' => 'boolean',
        'reorder_point' => 'integer',
        'reorder_quantity' => 'integer',
        'dimensions' => 'array',
    ];

    // Relationships
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function inventory()
    {
        return $this->hasMany(Inventory::class);
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'product_suppliers')
            ->withPivot('supplier_sku', 'cost_price', 'lead_time', 'is_preferred')
            ->withTimestamps();
    }

    public function transactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereHas('inventory', function ($q) {
            $q->whereRaw('quantity <= products.reorder_point');
        });
    }

    public function scopeInStock($query)
    {
        return $query->whereHas('inventory', function ($q) {
            $q->where('quantity', '>', 0);
        });
    }

    public function scopeOutOfStock($query)
    {
        return $query->whereHas('inventory', function ($q) {
            $q->where('quantity', '<=', 0);
        })->orWhereDoesntHave('inventory');
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Accessors
    public function getTotalStockAttribute()
    {
        return $this->inventory->sum('quantity');
    }

    public function getIsLowStockAttribute()
    {
        return $this->total_stock <= $this->reorder_point;
    }

    public function getMainImageUrlAttribute()
    {
        return $this->image
            ? asset('storage/' . $this->image)
            : asset('images/default-product.png');
    }

    // Methods
    public function getStockByWarehouse($warehouseId)
    {
        $inventory = $this->inventory->where('warehouse_id', $warehouseId)->first();
        return $inventory ? $inventory->quantity : 0;
    }
}
