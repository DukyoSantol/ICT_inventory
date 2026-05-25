<?php

require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// Create SQLite database
$db = new PDO('sqlite:inventory.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Create table
$db->exec("
    CREATE TABLE IF NOT EXISTS ict_equipment (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        item_number INTEGER,
        location_division TEXT,
        property_no TEXT,
        equipment_description TEXT,
        serial_number TEXT,
        acquisition_date TEXT,
        acquisition_cost REAL,
        status TEXT DEFAULT 'Active',
        created_at TEXT DEFAULT CURRENT_TIMESTAMP,
        updated_at TEXT DEFAULT CURRENT_TIMESTAMP
    )
");

// Read Excel
$reader = IOFactory::createReader('Xlsx');
$reader->setReadDataOnly(true);
$spreadsheet = $reader->load('ICT MASTERLIST 2026.xlsx');
$sheet = $spreadsheet->getActiveSheet();

// Prepare insert statement
$stmt = $db->prepare("
    INSERT INTO ict_equipment (item_number, location_division, property_no, equipment_description, serial_number, acquisition_date, acquisition_cost, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");

// Counter
$count = 0;

// Read data starting from row 9
for ($row = 9; $row <= $sheet->getHighestRow(); $row++) {
    $itemNumber = $sheet->getCell('A' . $row)->getValue();
    
    // Skip if not numeric (header or empty row)
    if (!is_numeric($itemNumber)) {
        continue;
    }
    
    $location = $sheet->getCell('B' . $row)->getValue();
    $propertyNo = $sheet->getCell('C' . $row)->getValue();
    $description = $sheet->getCell('D' . $row)->getValue();
    $serial = $sheet->getCell('E' . $row)->getValue();
    
    // Convert Excel date
    $dateValue = $sheet->getCell('F' . $row)->getValue();
    $acquisitionDate = !empty($dateValue) ? \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($dateValue)->format('Y-m-d') : null;
    
    $cost = $sheet->getCell('G' . $row)->getValue();
    $status = $sheet->getCell('H' . $row)->getValue() ?: 'Active';
    
    $stmt->execute([
        $itemNumber,
        $location,
        $propertyNo,
        $description,
        $serial,
        $acquisitionDate,
        $cost,
        $status
    ]);
    
    $count++;
    
    if ($count % 10 == 0) {
        echo "Imported {$count} records...\n";
    }
}

echo "Successfully imported {$count} records into inventory.db\n";
