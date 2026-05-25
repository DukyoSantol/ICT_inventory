<?php

namespace App\Http\Controllers;

use App\Models\HrEmployee;
use App\Models\AssignedItem;
use App\Models\IctEquipment;
use App\Models\OfficeSupply;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $assignments = AssignedItem::with(['item', 'assignedBy'])
            ->when($request->search, function ($query, $search) {
                $query->where('hr_employee_id', function ($q) use ($search) {
                    // Search by matching against HR employee data is handled via raw query
                });
            })
            ->when($request->item_type, function ($query, $type) {
                $query->where('item_type', $type);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->date_from, function ($query, $date) {
                $query->whereDate('date_assigned', '>=', $date);
            })
            ->when($request->date_to, function ($query, $date) {
                $query->whereDate('date_assigned', '<=', $date);
            })
            ->orderBy('date_assigned', 'desc')
            ->paginate(20);

        $divisions = HrEmployee::divisions();

        $stats = [
            'assigned' => AssignedItem::where('status', 'assigned')->count(),
            'returned' => AssignedItem::where('status', 'returned')->count(),
            'damaged' => AssignedItem::where('status', 'damaged')->count(),
            'lost' => AssignedItem::where('status', 'lost')->count(),
        ];

        return view('assignments.index', compact('assignments', 'divisions', 'stats'));
    }

    public function create()
    {
        $employees = HrEmployee::search(status: 'active');
        $ictEquipment = IctEquipment::available()->with('category')->get();
        $officeSupplies = OfficeSupply::where('available_stock', '>', 0)->with('category')->get();

        return view('assignments.create', compact('employees', 'ictEquipment', 'officeSupplies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hr_employee_id' => 'required|integer',
            'hr_employee_type' => 'required|in:regular,contractual',
            'item_type' => 'required|in:ict_equipment,office_supply',
            'item_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        // Validate employee exists
        $employee = HrEmployee::find($request->hr_employee_id, $request->hr_employee_type);
        if (!$employee) {
            return back()->withInput()->with('error', 'Selected employee not found.');
        }

        // Validate item availability
        if ($request->item_type === 'ict_equipment') {
            $item = IctEquipment::findOrFail($request->item_id);
            if ($item->status !== 'available') {
                return back()->withInput()->with('error', 'Selected ICT equipment is not available.');
            }
            if ($request->quantity > 1) {
                return back()->withInput()->with('error', 'ICT equipment can only be assigned individually.');
            }
        } else {
            $item = OfficeSupply::findOrFail($request->item_id);
            if ($item->available_stock < $request->quantity) {
                return back()->withInput()->with('error', 'Insufficient stock available.');
            }
        }

        DB::beginTransaction();
        try {
            // Create assignment
            $assignment = AssignedItem::create([
                'hr_employee_id' => $request->hr_employee_id,
                'hr_employee_type' => $request->hr_employee_type,
                'item_id' => $request->item_id,
                'item_type' => $request->item_type,
                'quantity' => $request->quantity,
                'date_assigned' => now(),
                'status' => 'assigned',
                'notes' => $request->notes,
                'assigned_by' => Auth::id(),
            ]);

            // Update item status/stock
            if ($request->item_type === 'ict_equipment') {
                $item->update(['status' => 'assigned']);
            } else {
                $newStock = $item->available_stock - $request->quantity;
                $item->update([
                    'available_stock' => $newStock,
                    'status' => $newStock <= 0 ? 'out_of_stock' : 'available',
                ]);

                // Create stock log
                $employeeName = HrEmployee::getFullName($employee);
                StockLog::create([
                    'item_id' => $item->id,
                    'item_type' => 'office_supply',
                    'transaction_type' => 'out',
                    'quantity' => $request->quantity,
                    'previous_stock' => $item->available_stock + $request->quantity,
                    'new_stock' => $newStock,
                    'reason' => "Assigned to {$employeeName}",
                    'user_id' => Auth::id(),
                    'reference_id' => $assignment->id,
                    'reference_type' => 'assigned_item',
                ]);
            }

            DB::commit();
            return redirect()->route('assignments.index')
                ->with('success', 'Item assigned successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                ->with('error', 'Error assigning item: ' . $e->getMessage());
        }
    }

    public function show(AssignedItem $assignedItem)
    {
        $assignedItem->load('assignedBy');
        return view('assignments.show', compact('assignedItem'));
    }

    public function return(AssignedItem $assignedItem)
    {
        return view('assignments.return', compact('assignedItem'));
    }

    public function processReturn(Request $request, AssignedItem $assignedItem)
    {
        $request->validate([
            'return_condition' => 'required|in:good,damaged,lost',
            'notes' => 'nullable|string',
        ]);

        if ($assignedItem->status !== 'assigned') {
            return back()->with('error', 'Item is not currently assigned.');
        }

        DB::beginTransaction();
        try {
            $returnDate = now();
            $status = $request->return_condition === 'good' ? 'returned' : $request->return_condition;

            // Update assignment
            $assignedItem->update([
                'status' => $status,
                'date_returned' => $returnDate,
                'notes' => ($assignedItem->notes ?? '') . "\n\nReturn notes: " . ($request->notes ?? ''),
            ]);

            // Update item status/stock
            if ($assignedItem->item_type === 'ict_equipment') {
                $itemStatus = $request->return_condition === 'good' ? 'available' : 'maintenance';
                $assignedItem->item->update(['status' => $itemStatus]);
            } else {
                // Only return stock if condition is good
                if ($request->return_condition === 'good') {
                    $newStock = $assignedItem->item->available_stock + $assignedItem->quantity;
                    $assignedItem->item->update([
                        'available_stock' => $newStock,
                        'status' => 'available',
                    ]);

                    // Create stock log
                    $emp = $assignedItem->employee();
                    $employeeName = $emp ? HrEmployee::getFullName($emp) : 'Unknown Employee';
                    StockLog::create([
                        'item_id' => $assignedItem->item->id,
                        'item_type' => 'office_supply',
                        'transaction_type' => 'in',
                        'quantity' => $assignedItem->quantity,
                        'previous_stock' => $assignedItem->item->available_stock - $assignedItem->quantity,
                        'new_stock' => $newStock,
                        'reason' => "Returned from {$employeeName}",
                        'user_id' => Auth::id(),
                        'reference_id' => $assignedItem->id,
                        'reference_type' => 'assigned_item',
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('assignments.index')
                ->with('success', 'Item returned successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withInput()
                ->with('error', 'Error returning item: ' . $e->getMessage());
        }
    }

    public function history(Request $request)
    {
        $assignments = AssignedItem::with(['item', 'assignedBy'])
            ->whereIn('status', ['returned', 'damaged', 'lost'])
            ->when($request->search, function ($query, $search) {
                // Search handled in view
            })
            ->orderBy('date_returned', 'desc')
            ->paginate(20);

        return view('assignments.history', compact('assignments'));
    }

    public function getItemDetails(Request $request)
    {
        $itemType = $request->item_type;
        $itemId = $request->item_id;

        if ($itemType === 'ict_equipment') {
            $item = IctEquipment::with('category')->findOrFail($itemId);
            return response()->json([
                'name' => $item->full_name,
                'category' => $item->category->name,
                'available_quantity' => $item->status === 'available' ? 1 : 0,
                'unit' => 'unit',
            ]);
        } else {
            $item = OfficeSupply::with('category')->findOrFail($itemId);
            return response()->json([
                'name' => $item->name,
                'category' => $item->category->name,
                'available_quantity' => $item->available_stock,
                'unit' => $item->unit,
            ]);
        }
    }
}
