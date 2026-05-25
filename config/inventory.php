<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Inventory Settings
    |--------------------------------------------------------------------------
    */

    // Low stock threshold (in units)
    'low_stock_threshold' => env('INVENTORY_LOW_STOCK_THRESHOLD', 10),

    // Default reorder point
    'default_reorder_point' => 10,

    // Default reorder quantity
    'default_reorder_quantity' => 50,

    // Enable negative stock (allow selling when out of stock)
    'allow_negative_stock' => false,

    // Auto-reserve stock when order is created
    'auto_reserve_stock' => true,

    // Allow stock transfers between warehouses
    'allow_transfers' => true,

    // Track inventory by location (aisle, rack, shelf, bin)
    'track_locations' => true,

    /*
    |--------------------------------------------------------------------------
    | Notification Settings
    |--------------------------------------------------------------------------
    */

    // Email for low stock alerts
    'alert_email' => env('INVENTORY_ALERT_EMAIL', 'admin@example.com'),

    // Send daily low stock summary
    'daily_low_stock_summary' => true,

    /*
    |--------------------------------------------------------------------------
    | Order Settings
    |--------------------------------------------------------------------------
    */

    // Default order status when created
    'default_order_status' => 'pending',

    // Order number prefix
    'order_prefix' => 'ORD',

    // Purchase order prefix
    'purchase_order_prefix' => 'PO',

    // Auto-generate order numbers
    'auto_order_number' => true,

    /*
    |--------------------------------------------------------------------------
    | Barcode Settings
    |--------------------------------------------------------------------------
    */

    // Default barcode type (EAN13, CODE128, QR)
    'default_barcode_type' => 'CODE128',

    // Enable QR codes
    'enable_qr_codes' => true,

    /*
    |--------------------------------------------------------------------------
    | Reporting Settings
    |--------------------------------------------------------------------------
    */

    // Default date range for reports (in days)
    'default_report_days' => 30,

    // Export format (xlsx, csv, pdf)
    'default_export_format' => 'xlsx',
];
