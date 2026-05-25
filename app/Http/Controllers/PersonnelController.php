<?php

namespace App\Http\Controllers;

use App\Models\HrEmployee;
use App\Models\AssignedItem;
use App\Models\ItemRequest;
use Illuminate\Http\Request;

class PersonnelController extends Controller
{
    public function index(Request $request)
    {
        $employees = HrEmployee::search(
            query: $request->search,
            division: $request->division,
            status: $request->status,
            employee_type: $request->employee_type
        );

        $paginated = $this->paginateCollection($employees, 20);
        $divisions = HrEmployee::divisions();

        return view('personnel.index', compact('paginated', 'divisions'));
    }

    public function show(int $id, string $type)
    {
        $employee = HrEmployee::find($id, $type);

        if (!$employee) {
            abort(404);
        }

        $assignedItems = AssignedItem::where('hr_employee_id', $id)
            ->where('hr_employee_type', $type)
            ->with('item')
            ->orderBy('date_assigned', 'desc')
            ->paginate(15);

        $requests = ItemRequest::where('hr_employee_id', $id)
            ->where('hr_employee_type', $type)
            ->with('item')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $name = HrEmployee::getFullName($employee);

        return view('personnel.show', compact('employee', 'name', 'assignedItems', 'requests'));
    }

    public function assignedItems(int $id, string $type)
    {
        $employee = HrEmployee::find($id, $type);

        if (!$employee) {
            abort(404);
        }

        $assignedItems = AssignedItem::where('hr_employee_id', $id)
            ->where('hr_employee_type', $type)
            ->with('item')
            ->orderBy('date_assigned', 'desc')
            ->paginate(15);

        $name = HrEmployee::getFullName($employee);

        return view('personnel.assigned-items', compact('employee', 'name', 'assignedItems'));
    }

    public function requests(int $id, string $type)
    {
        $employee = HrEmployee::find($id, $type);

        if (!$employee) {
            abort(404);
        }

        $requests = ItemRequest::where('hr_employee_id', $id)
            ->where('hr_employee_type', $type)
            ->with('item')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $name = HrEmployee::getFullName($employee);

        return view('personnel.requests', compact('employee', 'name', 'requests'));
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
}
