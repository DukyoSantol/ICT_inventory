<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Imports\IctEquipmentImport;
use App\Models\IctEquipment;
use Maatwebsite\Excel\Facades\Excel;

class ImportIctEquipment extends Command
{
    protected $signature = 'app:import-ict-equipment {file=ICT MASTERLIST 2026.xlsx}';
    protected $description = 'Import ICT Equipment from Excel file';

    public function handle()
    {
        $file = $this->argument('file');

        if (!file_exists($file)) {
            $this->error("File not found: {$file}");
            return 1;
        }

        $this->info("Importing from: {$file}");

        // Clear existing data
        IctEquipment::truncate();

        // Import
        Excel::import(new IctEquipmentImport, $file);

        $count = IctEquipment::count();
        $this->info("Successfully imported {$count} records.");

        return 0;
    }
}
