<?php

namespace App\Http\Controllers;

use App\Models\HrEmployee;
use App\Models\User;
use App\Models\IctEquipment;
use App\Models\OfficeSupply;
use App\Models\AssignedItem;
use App\Models\ItemRequest;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class AdminController extends Controller
{
    // User Management
    public function users(Request $request)
    {
        $users = User::with(['roles'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($request->role, function ($query, $role) {
                $query->whereHas('roles', function ($subQ) use ($role) {
                    $subQ->where('name', $role);
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('is_active', $status === 'active');
            })
            ->orderBy('name')
            ->paginate(20);

        return view('admin.users', compact('users'));
    }

    public function createUser()
    {
        return view('admin.create-user');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'role' => 'required|exists:roles,name',
            'is_active' => 'boolean',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $user->assignRole($request->role);

        return redirect()->route('admin.users')
            ->with('success', 'User created successfully.');
    }

    public function editUser(User $user)
    {
        $user->load('roles');
        return view('admin.edit-user', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'role' => 'required|exists:roles,name',
            'is_active' => 'boolean',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'is_active' => $request->boolean('is_active', true),
        ]);

        // Update role
        $user->syncRoles([$request->role]);

        return redirect()->route('admin.users')
            ->with('success', 'User updated successfully.');
    }

    public function deleteUser(User $user)
    {
        if ($user->hasRole('super_admin') && User::role('super_admin')->count() <= 1) {
            return back()->with('error', 'Cannot delete the last super admin.');
        }

        $user->delete();
        return redirect()->route('admin.users')
            ->with('success', 'User deleted successfully.');
    }

    public function resetCredentials(User $user)
    {
        if ($user->hasRole('super_admin')) {
            return back()->with('error', 'Cannot reset credentials for super admin users.');
        }

        $user->update([
            'password' => Hash::make('password'),
            'must_change_password' => true,
            'must_change_username' => true,
        ]);

        return redirect()->route('admin.users.edit', $user)
            ->with('success', "Credentials reset for {$user->name}. Default password is 'password'. User will be prompted to change on next login.");
    }

    // Reports
    public function reports()
    {
        return view('admin.reports');
    }

    public function inventoryReport(Request $request)
    {
        $query = IctEquipment::with(['category', 'assignedItems'])
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($request->equipment_type, function ($query, $type) {
                $query->where('equipment_type', $type);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            });

        if ($request->export === 'excel') {
            return $this->exportInventoryExcel($query);
        } elseif ($request->export === 'pdf') {
            return $this->exportInventoryPdf($query);
        }

        $equipment = $query->paginate(50);
        return view('admin.inventory-report', compact('equipment'));
    }

    public function suppliesReport(Request $request)
    {
        $query = OfficeSupply::with(['category'])
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($request->stock_level, function ($query, $level) {
                switch ($level) {
                    case 'low':
                        $query->whereRaw('available_stock <= minimum_stock');
                        break;
                    case 'out':
                        $query->where('available_stock', '<=', 0);
                        break;
                    case 'normal':
                        $query->whereRaw('available_stock > minimum_stock');
                        break;
                }
            });

        if ($request->export === 'excel') {
            return $this->exportSuppliesExcel($query);
        } elseif ($request->export === 'pdf') {
            return $this->exportSuppliesPdf($query);
        }

        $supplies = $query->paginate(50);
        return view('admin.supplies-report', compact('supplies'));
    }

    public function assignmentsReport(Request $request)
    {
        $query = AssignedItem::with(['item', 'assignedBy'])
            ->when($request->date_from, function ($query, $date) {
                $query->whereDate('date_assigned', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                $query->whereDate('date_assigned', '<=', $date);
            })
            ->when($request->item_type, function ($query, $type) {
                $query->where('item_type', $type);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            });

        if ($request->export === 'excel') {
            return $this->exportAssignmentsExcel($query);
        } elseif ($request->export === 'pdf') {
            return $this->exportAssignmentsPdf($query);
        }

        $assignments = $query->paginate(50);
        return view('admin.assignments-report', compact('assignments'));
    }

    public function personnelReport(Request $request)
    {
        $employees = HrEmployee::search(
            query: $request->search,
            division: $request->division,
            status: $request->status,
            employee_type: $request->employee_type
        );

        if ($request->export === 'pdf') {
            return $this->exportPersonnelPdf($employees);
        }

        $personnel = $this->paginateCollection($employees, 50);
        return view('admin.personnel-report', compact('personnel'));
    }

    protected function paginateCollection($collection, $perPage, $pageName = 'page', $page = null)
    {
        $page = $page ?: \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage($pageName);
        $currentPageItems = $collection->slice(($page - 1) * $perPage, $perPage)->values();
        return new \Illuminate\Pagination\LengthAwarePaginator(
            $currentPageItems,
            $collection->count(),
            $perPage,
            $page,
            ['path' => \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPath(), 'pageName' => $pageName]
        );
    }

    // Export Methods
    private function exportInventoryExcel($query)
    {
        $data = $query->get()->map(function ($item) {
            return [
                'Item Code' => $item->item_code,
                'Name' => $item->name,
                'Category' => $item->category->name,
                'Type' => $item->equipment_type,
                'Brand' => $item->brand,
                'Model' => $item->model,
                'Serial Number' => $item->serial_number,
                'Property Number' => $item->property_number,
                'Status' => $item->status,
                'Location' => $item->location,
                'Acquisition Date' => $item->acquisition_date,
                'Acquisition Cost' => $item->acquisition_cost,
                'Assigned To' => $item->currentAssignment?->personnel->full_name ?? 'Not Assigned',
            ];
        });

        return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromCollection {
            private $data;
            public function __construct($data) { $this->data = $data; }
            public function collection() { return $this->data; }
        }, 'inventory-report-' . now()->format('Y-m-d') . '.xlsx');
    }

    private function exportSuppliesExcel($query)
    {
        $data = $query->get()->map(function ($item) {
            return [
                'Item Code' => $item->item_code,
                'Name' => $item->name,
                'Category' => $item->category->name,
                'Description' => $item->description,
                'Unit' => $item->unit,
                'Total Quantity' => $item->quantity,
                'Available Stock' => $item->available_stock,
                'Minimum Stock' => $item->minimum_stock,
                'Unit Cost' => $item->unit_cost,
                'Total Value' => $item->total_value,
                'Status' => $item->stock_status,
                'Location' => $item->location,
            ];
        });

        return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromCollection {
            private $data;
            public function __construct($data) { $this->data = $data; }
            public function collection() { return $this->data; }
        }, 'supplies-report-' . now()->format('Y-m-d') . '.xlsx');
    }

    private function exportAssignmentsExcel($query)
    {
        $data = $query->get()->map(function ($item) {
            $emp = $item->employee();
            $employeeName = $emp ? HrEmployee::getFullName($emp) : 'Unknown';
            $division = $emp ? ($emp->division ?? '') : '';
            $position = $emp ? ($emp->position_title ?? '') : '';

            return [
                'Assignment ID' => $item->id,
                'Employee' => $employeeName,
                'Division' => $division,
                'Position' => $position,
                'Item Name' => $item->item_name,
                'Item Type' => ucfirst(str_replace('_', ' ', $item->item_type)),
                'Quantity' => $item->quantity,
                'Date Assigned' => $item->date_assigned,
                'Date Returned' => $item->date_returned,
                'Status' => ucfirst($item->status),
                'Assigned By' => $item->assignedBy->name,
                'Notes' => $item->notes,
            ];
        });

        return Excel::download(new class($data) implements \Maatwebsite\Excel\Concerns\FromCollection {
            private $data;
            public function __construct($data) { $this->data = $data; }
            public function collection() { return $this->data; }
        }, 'assignments-report-' . now()->format('Y-m-d') . '.xlsx');
    }

    private function exportPersonnelPdf($employees)
    {
        $pdf = Pdf::loadView('admin.exports.personnel-pdf', compact('employees'));
        return $pdf->download('personnel-report-' . now()->format('Y-m-d') . '.pdf');
    }

    private function exportInventoryPdf($query)
    {
        $equipment = $query->get();
        $pdf = Pdf::loadView('admin.exports.inventory-pdf', compact('equipment'));
        return $pdf->download('inventory-report-' . now()->format('Y-m-d') . '.pdf');
    }

    private function exportSuppliesPdf($query)
    {
        $supplies = $query->get();
        $pdf = Pdf::loadView('admin.exports.supplies-pdf', compact('supplies'));
        return $pdf->download('supplies-report-' . now()->format('Y-m-d') . '.pdf');
    }

    private function exportAssignmentsPdf($query)
    {
        $assignments = $query->get();
        $pdf = Pdf::loadView('admin.exports.assignments-pdf', compact('assignments'));
        return $pdf->download('assignments-report-' . now()->format('Y-m-d') . '.pdf');
    }
}
