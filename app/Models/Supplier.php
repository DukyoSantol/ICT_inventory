<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'contact_person',
        'email',
        'phone',
        'mobile',
        'website',
        'address',
        'city',
        'state',
        'country',
        'postal_code',
        'tax_number',
        'registration_number',
        'payment_terms',
        'credit_limit',
        'is_active',
        'notes',
        'rating',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'credit_limit' => 'decimal:2',
        'rating' => 'integer',
    ];

    // Relationships
    public function products()
    {
        return $this->belongsToMany(Product::class, 'product_suppliers')
            ->withPivot('supplier_sku', 'cost_price', 'lead_time', 'is_preferred', 'minimum_order_quantity')
            ->withTimestamps();
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function transactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeRated($query, $minRating)
    {
        return $query->where('rating', '>=', $minRating);
    }
}
