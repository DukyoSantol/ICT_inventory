<?php

namespace App\Http\Controllers;

use App\Models\HrEmployee;
use App\Models\ItemRequest;
use App\Models\IctEquipment;
use App\Models\OfficeSupply;
use App\Models\AssignedItem;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $requests = ItemRequest::with(['approvedBy'])
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('item_name', 'like', "%{$search}%")
                      ->orWhere('reason', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->item_type, function ($query, $type) {
                $query->where('item_type', $type);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        $employees = HrEmployee::search(status: 'active');
        $ictEquipment = IctEquipment::with('category')->get();
        $officeSupplies = OfficeSupply::with('category')->get();

        return view('requests.create', compact('employees', 'ictEquipment', 'officeSupplies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hr_employee_id' => 'required|integer',
            'hr_employee_type' => 'required|in:regular,contractual',
            'item_type' => 'required|in:ict_equipment,office_supply',
            'item_id' => 'required|integer',
            'quantity_requested' => 'required|integer|min:1',
            'reason' => 'nullable|string',
        ]);

        // Check if item exists
        if ($request->item_type === 'ict_equipment') {
            IctEquipment::findOrFail($request->item_id);
        } else {
            OfficeSupply::findOrFail($request->item_id);
        }

        // Check for existing pending requests
        $existingRequest = ItemRequest::where('hr_employee_id', $request->hr_employee_id)
            ->where('hr_employee_type', $request->hr_employee_type)
            ->where('item_type', $request->item_type)
            ->where('item_id', $request->item_id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->withInput()->with('error', 'There is already a pending request for this item.');
        }

        ItemRequest::create([
            'hr_employee_id' => $request->hr_employee_id,
            'hr_employee_type' => $request->hr_employee_type,
            'item_type' => $request->item_type,
            'item_id' => $request->item_id,
            'quantity_requested' => $request->quantity_requested,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('requests.index')
            ->with('success', 'Request submitted successfully.');
    }

    public function show(ItemRequest $itemRequest)
    {
        $itemRequest->load(['approvedBy']);
        return view('requests.show', compact('itemRequest'));
    }

    public function approve(Request $request, ItemRequest $itemRequest)
    {
        if ($itemRequest->status !== 'pending') {
            return back()->with('error', 'Request cannot be approved.');
        }

        $request->validate([
            'quantity_approved' => 'required|integer|min:1|max:' . $itemRequest->quantity_requested,
            'approval_notes' => 'nullable|string',
        ]);

        // Check availability
        if ($itemRequest->item_type === 'ict_equipment') {
            $item = IctEquipment::findOrFail($itemRequest->item_id);
            if ($item->status !== 'available') {
                return back()->with('error', 'Item is not available for assignment.');
            }
            if ($request->quantity_approved > 1) {
                return back()->with('error', 'ICT equipment can only be assigned individually.');
            }
        } else {
            $item = OfficeSupply::findOrFail($itemRequest->item_id);
            if ($item->available_stock < $request->quantity_approved) {
                return back()->with('error', 'Insufficient stock available.');
            }
        }

        DB::beginTransaction();
        try {
            // Update request
            $itemRequest->update([
                'quantity_approved' => $request->quantity_approved,
                'status' => 'approved',
                'approval_notes' => $request->approval_notes,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            // Create assignment
            $assignment = AssignedItem::create([
                'hr_employee_id' => $itemRequest->hr_employee_id,
                'hr_employee_type' => $itemRequest->hr_employee_type,
                'item_id' => $itemRequest->item_id,
                'item_type' => $itemRequest->item_type,
                'quantity' => $request->quantity_approved,
                'date_assigned' => now(),
                'status' => 'assigned',
                'notes' => 'From approved request #' . $itemRequest->id,
                'assigned_by' => Auth::id(),
            ]);

            // Update item status/stock
            if ($itemRequest->item_type === 'ict_equipment') {
                $item->update(['status' => 'assigned']);
            } else {
                $newStock = $item->available_stock - $request->quantity_approved;
                $item->update([
                    'available_stock' => $newStock,
                    'status' => $newStock <= 0 ? 'out_of_stock' : 'available',
                ]);

                // Create stock log
                $emp = $itemRequest->employee();
                $employeeName = $emp ? HrEmployee::getFullName($emp) : 'Unknown Employee';
                StockLog::create([
                    'item_id' => $item->id,
                    'item_type' => 'office_supply',
                    'transaction_type' => 'out',
                    'quantity' => $request->quantity_approved,
                    'previous_stock' => $item->available_stock + $request->quantity_approved,
                    'new_stock' => $newStock,
                    'reason' => "Assigned to {$employeeName} (Request #{$itemRequest->id})",
                    'user_id' => Auth::id(),
                    'reference_id' => $assignment->id,
                    'reference_type' => 'assigned_item',
                ]);
            }

            DB::commit();
            return redirect()->route('requests.index')
                ->with('success', 'Request approved and item assigned successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                ->with('error', 'Error approving request: ' . $e->getMessage());
        }
    }

    public function reject(Request $request, ItemRequest $itemRequest)
    {
        if ($itemRequest->status !== 'pending') {
            return back()->with('error', 'Request cannot be rejected.');
        }

        $request->validate([
            'approval_notes' => 'required|string',
        ]);

        $itemRequest->update([
            'status' => 'rejected',
            'approval_notes' => $request->approval_notes,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('requests.index')
            ->with('success', 'Request rejected successfully.');
    }

    public function myRequests(Request $request)
    {
        $user = Auth::user();

        if (!$user->hr_employee_id) {
            return back()->with('error', 'Your account is not linked to an employee record.');
        }

        $requests = ItemRequest::where('hr_employee_id', $user->hr_employee_id)
            ->where('hr_employee_type', $user->hr_employee_type)
            ->with(['approvedBy'])
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('requests.my-requests', compact('requests'));
    }

    public function createMyRequest()
    {
        $user = Auth::user();

        if (!$user->hr_employee_id) {
            return back()->with('error', 'Your account is not linked to an employee record.');
        }

        $personnel = $user->hrEmployee();

        if (!$personnel) {
            return back()->with('error', 'Employee record not found.');
        }

        $ictEquipment = IctEquipment::with('category')->get();
        $officeSupplies = OfficeSupply::with('category')->get();

        return view('requests.create-my-request', compact('personnel', 'ictEquipment', 'officeSupplies'));
    }

    public function storeMyRequest(Request $request)
    {
        $user = Auth::user();

        if (!$user->hr_employee_id) {
            return back()->with('error', 'Your account is not linked to an employee record.');
        }

        $request->validate([
            'item_type' => 'required|in:ict_equipment,office_supply',
            'item_id' => 'required|integer',
            'quantity_requested' => 'required|integer|min:1',
            'reason' => 'required|string',
        ]);

        // Check if item exists
        if ($request->item_type === 'ict_equipment') {
            IctEquipment::findOrFail($request->item_id);
        } else {
            OfficeSupply::findOrFail($request->item_id);
        }

        // Check for existing pending requests
        $existingRequest = ItemRequest::where('hr_employee_id', $user->hr_employee_id)
            ->where('hr_employee_type', $user->hr_employee_type)
            ->where('item_type', $request->item_type)
            ->where('item_id', $request->item_id)
            ->where('status', 'pending')
            ->first();

        if ($existingRequest) {
            return back()->withInput()->with('error', 'You already have a pending request for this item.');
        }

        ItemRequest::create([
            'hr_employee_id' => $user->hr_employee_id,
            'hr_employee_type' => $user->hr_employee_type,
            'item_type' => $request->item_type,
            'item_id' => $request->item_id,
            'quantity_requested' => $request->quantity_requested,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('requests.my')
            ->with('success', 'Request submitted successfully.');
    }
}
