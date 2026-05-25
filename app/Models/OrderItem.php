<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_variant_id',
        'quantity',
        'unit_price',
        'cost_price',
        'discount_amount',
        'tax_amount',
        'total_price',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    // Boot method to calculate total
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            $item->total_price = ($item->quantity * $item->unit_price) - $item->discount_amount + $item->tax_amount;
        });
    }

    // Accessors
    public function getProfitAttribute()
    {
        return ($this->unit_price - $this->cost_price) * $this->quantity;
    }

    public function getProfitMarginAttribute()
    {
        if ($this->unit_price <= 0) {
            return 0;
        }
        return (($this->unit_price - $this->cost_price) / $this->unit_price) * 100;
    }
}
