<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// Test database connection
Route::get('/test-db', function () {
    try {
        DB::connection()->getPdo();
        return response()->json([
            'status' => 'success',
            'message' => 'Database connection successful!',
            'database' => DB::connection()->getDatabaseName(),
            'tables_exist' => Schema::hasTable('users')
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Database connection failed: ' . $e->getMessage()
        ]);
    }
});

// Test if migrations have been run
Route::get('/test-migrations', function () {
    $tables = ['users', 'personnel_profiles', 'ict_equipment', 'office_supplies', 'categories'];
    $results = [];
    
    foreach ($tables as $table) {
        $results[$table] = Schema::hasTable($table);
    }
    
    return response()->json([
        'tables' => $results,
        'all_exist' => !in_array(false, $results)
    ]);
});
