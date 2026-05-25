<?php

use Illuminate\Support\Facades\Route;

// Test route to bypass database issues
Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Laravel is working!',
        'timestamp' => now()
    ]);
});

// Test dashboard with hardcoded data
Route::get('/test-dashboard', function () {
    return view('dashboard.index', [
        'totalIctEquipment' => 0,
        'totalOfficeSupplies' => 0,
        'totalAvailableStock' => 0,
        'totalPersonnel' => 0,
        'lowStockItems' => 0,
        'outOfStockItems' => 0,
        'recentlyIssued' => collect(),
        'pendingRequests' => 0,
        'equipmentByType' => collect(),
        'monthlyUsage' => collect(),
        'personnelByDivision' => collect(),
        'topIssuedItems' => collect()
    ]);
});
