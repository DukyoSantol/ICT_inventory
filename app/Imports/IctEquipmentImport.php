<?php

namespace App\Imports;

use App\Models\IctEquipment;
use Maatwebsite\Excel\Concerns\ToModel;

use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;

class IctEquipmentImport implements ToModel, WithStartRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Skip empty rows or header rows
        if (empty($row[0]) || $row[0] == '#' || !is_numeric($row[0])) {
            return null;
        }

        return new IctEquipment([
            'item_number' => $row[0] ?? null,
            'location_division' => $row[1] ?? null,
            'property_no' => $row[2] ?? null,
            'equipment_description' => $row[3] ?? null,
            'serial_number' => $row[4] ?? null,
            'acquisition_date' => !empty($row[5]) ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($row[5]) : null,
            'acquisition_cost' => $row[6] ?? null,
            'status' => $row[7] ?? 'Active',
        ]);
    }

    public function startRow(): int
    {
        return 9; // Data starts at row 9 (after headers)
    }
}
