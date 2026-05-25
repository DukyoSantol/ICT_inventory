<?php

namespace App\Exports;

use App\Models\IctEquipment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class IctEquipmentExport implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return IctEquipment::orderBy('item_code')->get()->map(function ($item) {
            return [
                'article' => $item->article,
                'expense_classification' => $item->expense_classification,
                'serial_number' => $item->serial_number,
                'mains_specifications' => $item->mains_specifications,
                'unit_classification' => $item->unit_classification,
                'brand' => $item->brand,
                'model' => $item->model,
                'acquisition_cost' => $item->acquisition_cost,
                'acquisition_date' => $item->acquisition_date ? $item->acquisition_date->format('Y-m-d') : '',
                'property_number' => $item->property_number,
                'notes' => $item->notes,
                'equipment_type' => $item->equipment_type,
                'status' => $item->status,
                'location' => $item->location,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Article',
            'Expense Classification',
            'Serial Number',
            'Mains Specifications',
            'Unit Classification',
            'Brand',
            'Model',
            'Acquisition Cost',
            'Acquisition Date',
            'Property Number',
            'Remarks',
            'Equipment Type',
            'Status',
            'Location',
        ];
    }
}
