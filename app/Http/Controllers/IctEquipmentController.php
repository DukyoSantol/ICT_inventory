<?php

namespace App\Http\Controllers;

use App\Models\IctEquipment;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\IctEquipmentExport;

class IctEquipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = IctEquipment::query();

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->byLocation($request->location);
        }

        // Filter by equipment type
        if ($request->filled('equipment_type')) {
            $query->byEquipmentType($request->equipment_type);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $equipment = $query->orderBy('item_code')->paginate(20)->withQueryString();
        $statuses = ['available', 'assigned', 'maintenance', 'damaged', 'disposed'];
        $categories = \App\Models\Category::orderBy('name')->get();

        return view('ict-equipment.index', compact('equipment', 'statuses', 'categories'));
    }

    public function show(string $id)
    {
        $equipment = IctEquipment::findOrFail($id);
        return view('ict_equipment.show', compact('equipment'));
    }

    public function edit(string $id)
    {
        $equipment = IctEquipment::findOrFail($id);
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('ict_equipment.edit', compact('equipment', 'categories'));
    }

    public function update(Request $request, string $id)
    {
        $equipment = IctEquipment::findOrFail($id);

        $validated = $request->validate([
            'item_code' => 'required|string|max:100|unique:ict_equipment,item_code,' . $id,
            'name' => 'required|string|max:255',
            'equipment_type' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'serial_number' => 'required|string|max:255|unique:ict_equipment,serial_number,' . $id,
            'property_number' => 'required|string|max:100|unique:ict_equipment,property_number,' . $id,
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'supplier' => 'nullable|string|max:255',
            'purchase_cost' => 'nullable|numeric|min:0',
            'current_value' => 'nullable|numeric|min:0',
            'depreciation_rate' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        $validated['status'] = $request->status ?? 'available';
        $validated['updated_by'] = auth()->id();
        $validated['acquisition_date'] = $request->purchase_date;
        $validated['acquisition_cost'] = $request->purchase_cost;
        $validated['specifications'] = $request->specification;
        unset($validated['purchase_date'], $validated['purchase_cost'], $validated['specification'], $validated['current_value'], $validated['depreciation_rate'], $validated['supplier']);

        $equipment->update($validated);

        return redirect()->route('ict-equipment.index')
            ->with('success', 'Equipment updated successfully.');
    }

    public function create()
    {
        $categories = \App\Models\Category::orderBy('name')->get();
        return view('ict-equipment.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_code' => 'required|string|max:100|unique:ict_equipment,item_code',
            'name' => 'required|string|max:255',
            'equipment_type' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'brand' => 'required|string|max:100',
            'model' => 'required|string|max:100',
            'serial_number' => 'required|string|max:255|unique:ict_equipment,serial_number',
            'property_number' => 'required|string|max:100|unique:ict_equipment,property_number',
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'location' => 'nullable|string|max:255',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'supplier' => 'nullable|string|max:255',
            'purchase_cost' => 'nullable|numeric|min:0',
            'current_value' => 'nullable|numeric|min:0',
            'depreciation_rate' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
        ]);

        $validated['status'] = $request->status ?? 'available';
        $validated['created_by'] = auth()->id();
        $validated['acquisition_date'] = $request->purchase_date;
        $validated['acquisition_cost'] = $request->purchase_cost;
        $validated['specifications'] = $request->specification;
        unset($validated['purchase_date'], $validated['purchase_cost'], $validated['specification'], $validated['current_value'], $validated['depreciation_rate'], $validated['supplier']);

        IctEquipment::create($validated);

        return redirect()->route('ict-equipment.index')
            ->with('success', 'Equipment added successfully.');
    }

    public function destroy(string $id)
    {
        $equipment = IctEquipment::findOrFail($id);
        $equipment->delete();

        return redirect()->route('ict-equipment.index')
            ->with('success', 'Equipment deleted successfully.');
    }

    public function export()
    {
        return Excel::download(new \App\Exports\IctEquipmentExport, 'ict_equipment_' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $equipment = IctEquipment::orderBy('item_code')->get();
        $pdf = Pdf::loadView('ict-equipment.pdf', compact('equipment'));
        return $pdf->download('ict_equipment_' . date('Y-m-d') . '.pdf');
    }
}
