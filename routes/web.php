<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonnelController;
use App\Http\Controllers\IctEquipmentController;
use App\Http\Controllers\OfficeSupplyController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Authentication Routes
Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', function (Request $request) {
    $request->validate([
        'username' => ['required'],
        'password' => ['required'],
    ]);

    $field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

    if (Auth::attempt([$field => $request->username, 'password' => $request->password], $request->boolean('remember'))) {
        $request->session()->regenerate();
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors([
        'username' => 'The provided credentials do not match our records.',
    ])->onlyInput('username');
})->middleware('guest');

// Change Credentials (for first-time login)
Route::middleware(['auth', 'web'])->group(function () {
    Route::get('/change-credentials', function () {
        return view('auth.change-credentials');
    })->name('auth.change-credentials');

    Route::post('/change-credentials', function (Request $request) {
        $user = Auth::user();

        $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $user->id, 'regex:/^[a-zA-Z0-9_]+$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'username.regex' => 'Username may only contain letters, numbers, and underscores.',
            'username.unique' => 'This username is already taken.',
        ]);

        $user->update([
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'must_change_password' => false,
            'must_change_username' => false,
        ]);

        return redirect('/dashboard')
            ->with('success', 'Username and password updated successfully.');
    })->name('auth.update-credentials');
});

Route::match(['get', 'post'], '/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout');

// Password Reset Routes
Route::get('/forgot-password', function () {
    return view('auth.forgot-password');
})->middleware('guest')->name('password.request');

Route::post('/forgot-password', function (Request $request) {
    $request->validate(['email' => 'required|email']);
    $status = \Illuminate\Support\Facades\Password::sendResetLink(
        $request->only('email')
    );
    return $status === \Illuminate\Support\Facades\Password::RESET_LINK_SENT
        ? back()->with(['status' => __($status)])
        : back()->withErrors(['email' => __($status)]);
})->middleware('guest')->name('password.email');

Route::get('/reset-password/{token}', function (string $token) {
    return view('auth.reset-password', ['token' => $token]);
})->middleware('guest')->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $credentials = $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:8|confirmed',
    ]);
    $status = \Illuminate\Support\Facades\Password::reset(
        $credentials,
        function ($user, $password) {
            $user->forceFill([
                'password' => bcrypt($password)
            ])->save();
        }
    );
    return $status === \Illuminate\Support\Facades\Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->middleware('guest')->name('password.update');

// Redirect root to dashboard (now shows quick add form)
Route::get('/', function () {
    return view('dashboard.form');
})->middleware('auth')->name('dashboard');

Route::get('/dashboard', function () {
    return view('dashboard.form');
})->middleware('auth')->name('dashboard.main');

// Original dashboard with stats (accessible via /dashboard-stats)
Route::get('/dashboard-stats', function () {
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
})->middleware('auth')->name('dashboard.stats');

// Test routes for debugging
Route::get('/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'Laravel is working!',
        'timestamp' => now()
    ]);
});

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
})->middleware('auth');

// Database test routes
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

Route::get('/api/stock-alerts', [DashboardController::class, 'getStockAlerts'])->name('api.stock-alerts')->middleware('auth');

// Personnel Routes
Route::middleware(['auth', 'role:admin,super_admin,supply_officer'])->group(function () {
    Route::get('personnel', [PersonnelController::class, 'index'])->name('personnel.index');
    Route::get('personnel/{id}/{type}', [PersonnelController::class, 'show'])->name('personnel.show')->where('type', 'regular|contractual');
    Route::get('personnel/{id}/{type}/assigned-items', [PersonnelController::class, 'assignedItems'])->name('personnel.assigned-items')->where('type', 'regular|contractual');
    Route::get('personnel/{id}/{type}/requests', [PersonnelController::class, 'requests'])->name('personnel.requests')->where('type', 'regular|contractual');
});

// ICT Equipment Routes
Route::middleware(['auth', 'role:admin,super_admin,supply_officer'])->group(function () {
    Route::resource('ict-equipment', IctEquipmentController::class);
    Route::get('ict-equipment/export/excel', [IctEquipmentController::class, 'export'])->name('ict-equipment.export');
    Route::get('ict-equipment/export/pdf', [IctEquipmentController::class, 'exportPdf'])->name('ict-equipment.export.pdf');
});

// Office Supplies Routes
Route::middleware(['auth', 'role:admin,super_admin,supply_officer'])->group(function () {
    Route::resource('office-supplies', OfficeSupplyController::class);
    Route::post('office-supplies/{officeSupply}/adjust-stock', [OfficeSupplyController::class, 'adjustStock'])->name('office-supplies.adjust-stock');
    Route::get('office-supplies/{officeSupply}/stock-history', [OfficeSupplyController::class, 'stockHistory'])->name('office-supplies.stock-history');
});

// Assignment Routes
Route::middleware(['auth', 'role:admin,super_admin,supply_officer'])->group(function () {
    Route::resource('assignments', AssignmentController::class);
    Route::get('assignments/{assignedItem}/return', [AssignmentController::class, 'return'])->name('assignments.return');
    Route::post('assignments/{assignedItem}/process-return', [AssignmentController::class, 'processReturn'])->name('assignments.process-return');
    Route::get('assignments/history', [AssignmentController::class, 'history'])->name('assignments.history');
    Route::get('api/item-details', [AssignmentController::class, 'getItemDetails'])->name('api.item-details');
});

// Request Routes
Route::middleware(['auth'])->group(function () {
    Route::get('requests/my', [RequestController::class, 'myRequests'])->name('requests.my');
    Route::get('requests/create-my', [RequestController::class, 'createMyRequest'])->name('requests.create-my');
    Route::post('requests/store-my', [RequestController::class, 'storeMyRequest'])->name('requests.store-my');
});

Route::middleware(['auth', 'role:admin,super_admin,supply_officer'])->group(function () {
    Route::resource('requests', RequestController::class)->except(['create', 'store']);
    Route::get('requests/{itemRequest}/approve', [RequestController::class, 'approve'])->name('requests.approve');
    Route::post('requests/{itemRequest}/approve', [RequestController::class, 'approve']);
    Route::get('requests/{itemRequest}/reject', [RequestController::class, 'reject'])->name('requests.reject');
    Route::post('requests/{itemRequest}/reject', [RequestController::class, 'reject']);
});

// Admin Routes
Route::middleware(['auth', 'role:admin,super_admin'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function () {
        // User Management
        Route::get('users', [AdminController::class, 'users'])->name('users');
        Route::get('users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');
        Route::post('users/{user}/reset-credentials', [AdminController::class, 'resetCredentials'])->name('users.reset-credentials');
        
        // Reports
        Route::get('reports', [AdminController::class, 'reports'])->name('reports');
        Route::get('reports/inventory', [AdminController::class, 'inventoryReport'])->name('reports.inventory');
        Route::get('reports/supplies', [AdminController::class, 'suppliesReport'])->name('reports.supplies');
        Route::get('reports/assignments', [AdminController::class, 'assignmentsReport'])->name('reports.assignments');
        Route::get('reports/personnel', [AdminController::class, 'personnelReport'])->name('reports.personnel');
    });
});

// Super Admin Only Routes
Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::prefix('super-admin')->name('super-admin.')->group(function () {
        // System settings can be added here
        Route::get('/settings', function () {
            return view('super-admin.settings');
        })->name('settings');
    });
});
