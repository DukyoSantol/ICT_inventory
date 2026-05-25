<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'po_number',
        'supplier_id',
        'user_id',
        'warehouse_id',
        'status',
        'subtotal',
        'tax_amount',
        'shipping_cost',
        'discount_amount',
        'total_amount',
        'notes',
        'expected_delivery_date',
        'received_at',
        'cancelled_at',
        'cancelled_reason',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'expected_delivery_date' => 'date',
        'received_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    // Statuses
    const STATUS_DRAFT = 'draft';
    const STATUS_SENT = 'sent';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_PARTIAL = 'partial';
    const STATUS_RECEIVED = 'received';
    const STATUS_CANCELLED = 'cancelled';

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($po) {
            if (empty($po->po_number)) {
                $po->po_number = self::generatePoNumber();
            }
        });
    }

    public static function generatePoNumber()
    {
        $year = now()->format('Y');
        $month = now()->format('m');
        $count = self::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count() + 1;

        return "PO-{$year}{$month}-" . str_pad($count, 5, '0', STR_PAD_LEFT);
    }

    // Relationships
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class);
    }

    // Scopes
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', [self::STATUS_SENT, self::STATUS_CONFIRMED]);
    }

    // Methods
    public function calculateTotals()
    {
        $this->subtotal = $this->items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });

        $this->tax_amount = $this->subtotal * 0.10; // 10% tax
        $this->total_amount = $this->subtotal + $this->tax_amount + $this->shipping_cost - $this->discount_amount;
        $this->save();

        return $this;
    }

    public function receiveItems($items, $userId = null)
    {
        foreach ($items as $item) {
            $poItem = $this->items()->find($item['id']);
            if ($poItem) {
                $poItem->received_quantity += $item['quantity'];
                $poItem->save();

                // Create inventory transaction
                InventoryTransaction::create([
                    'product_id' => $poItem->product_id,
                    'warehouse_id' => $this->warehouse_id,
                    'supplier_id' => $this->supplier_id,
                    'type' => InventoryTransaction::TYPE_PURCHASE,
                    'quantity' => $item['quantity'],
                    'unit_cost' => $poItem->unit_price,
                    'total_cost' => $item['quantity'] * $poItem->unit_price,
                    'reference_type' => self::class,
                    'reference_id' => $this->id,
                    'user_id' => $userId ?? auth()-\u003eid(),
                ]);

                // Update inventory
                $inventory = Inventory::firstOrCreate(
                    [
                        'product_id' => $poItem->product_id,
                        'warehouse_id' => $this->warehouse_id,
                    ],
                    ['quantity' => 0]
                );
                $inventory->quantity += $item['quantity'];
                $inventory->save();
            }
        }

        // Update status
        $allReceived = $this->items->every(fn($item) => $item->received_quantity >= $item->quantity);
        $this->status = $allReceived ? self::STATUS_RECEIVED : self::STATUS_PARTIAL;
        $this->received_at = now();
        $this->save();

        return $this;
    }
}
