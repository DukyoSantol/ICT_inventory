<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\IctEquipment;
use App\Models\OfficeSupply;
use App\Models\AssignedItem;
use App\Models\ItemRequest;
use App\Models\StockLog;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class IctSystemSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedRoles();
        $this->seedUsers();
        $this->seedCategories();
    }

    private function seedRoles(): void
    {
        $roles = ['super_admin', 'admin', 'supply_officer', 'personnel'];
        foreach ($roles as $roleName) {
            \Spatie\Permission\Models\Role::firstOrCreate(['name' => $roleName]);
        }
    }

    private function seedUsers(): void
    {
        // Create Super Admin
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@ict.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $superAdmin->assignRole('super_admin');

        // Create Admin
        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@ict.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $admin->assignRole('admin');

        // Create Supply Officer
        $supplyOfficer = User::create([
            'name' => 'Supply Officer',
            'email' => 'supply@ict.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
        $supplyOfficer->assignRole('supply_officer');

        // Create sample personnel users
        $personnelUsers = [
            ['John Doe', 'john.doe@ict.com'],
            ['Jane Smith', 'jane.smith@ict.com'],
            ['Mike Johnson', 'mike.johnson@ict.com'],
            ['Sarah Williams', 'sarah.williams@ict.com'],
            ['Robert Brown', 'robert.brown@ict.com'],
        ];

        foreach ($personnelUsers as [$name, $email]) {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make('password'),
                'is_active' => true,
            ]);
            $user->assignRole('personnel');
        }
    }

    private function seedCategories(): void
    {
        $categories = [
            ['name' => 'Computers', 'description' => 'Desktop and laptop computers'],
            ['name' => 'Monitors', 'description' => 'Computer monitors and displays'],
            ['name' => 'Printers', 'description' => 'Printing equipment'],
            ['name' => 'Scanners', 'description' => 'Document scanners'],
            ['name' => 'Networking', 'description' => 'Network equipment'],
            ['name' => 'Storage', 'description' => 'Storage devices'],
            ['name' => 'Office Supplies', 'description' => 'General office supplies'],
            ['name' => 'Paper Products', 'description' => 'Paper and related products'],
            ['name' => 'Writing Supplies', 'description' => 'Pens, pencils, and markers'],
            ['name' => 'Computer Accessories', 'description' => 'Keyboards, mice, etc.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }

    private function seedIctEquipment(): void
    {
        $equipmentData = [
            [
                'item_code' => 'ICT-LAP-001',
                'name' => 'Dell Latitude 5420',
                'category_id' => 1, // Computers
                'description' => 'Business laptop with 14" display',
                'brand' => 'Dell',
                'model' => 'Latitude 5420',
                'serial_number' => 'DL5420SN001',
                'property_number' => 'PROP-001',
                'equipment_type' => 'laptop',
                'status' => 'available',
                'location' => 'IT Storage',
                'acquisition_date' => '2023-01-15',
                'acquisition_cost' => 1200.00,
                'warranty_expiry' => '2025-01-15',
                'specifications' => 'Intel i5, 8GB RAM, 256GB SSD',
                'created_by' => 2, // Admin user
            ],
            [
                'item_code' => 'ICT-LAP-002',
                'name' => 'HP EliteBook 840',
                'category_id' => 1, // Computers
                'description' => 'Business laptop with 14" display',
                'brand' => 'HP',
                'model' => 'EliteBook 840',
                'serial_number' => 'HP840SN002',
                'property_number' => 'PROP-002',
                'equipment_type' => 'laptop',
                'status' => 'assigned',
                'location' => 'Assigned to John Doe',
                'acquisition_date' => '2023-02-20',
                'acquisition_cost' => 1350.00,
                'warranty_expiry' => '2025-02-20',
                'specifications' => 'Intel i7, 16GB RAM, 512GB SSD',
                'created_by' => 2,
            ],
            [
                'item_code' => 'ICT-LAP-003',
                'name' => 'Lenovo ThinkPad X1',
                'category_id' => 1, // Computers
                'description' => 'Ultrabook with 13" display',
                'brand' => 'Lenovo',
                'model' => 'ThinkPad X1 Carbon',
                'serial_number' => 'LTPX1SN003',
                'property_number' => 'PROP-003',
                'equipment_type' => 'laptop',
                'status' => 'available',
                'location' => 'IT Storage',
                'acquisition_date' => '2023-05-10',
                'acquisition_cost' => 1800.00,
                'warranty_expiry' => '2025-05-10',
                'specifications' => 'Intel i7, 16GB RAM, 1TB SSD',
                'created_by' => 2,
            ],
            [
                'item_code' => 'ICT-MON-001',
                'name' => 'Dell UltraSharp 24',
                'category_id' => 2, // Monitors
                'description' => '24" LED monitor',
                'brand' => 'Dell',
                'model' => 'U2422H',
                'serial_number' => 'DMU2422SN001',
                'property_number' => 'PROP-004',
                'equipment_type' => 'monitor',
                'status' => 'available',
                'location' => 'IT Storage',
                'acquisition_date' => '2023-03-10',
                'acquisition_cost' => 350.00,
                'warranty_expiry' => '2025-03-10',
                'specifications' => '24" 1920x1080, IPS, USB-C',
                'created_by' => 2,
            ],
            [
                'item_code' => 'ICT-MON-002',
                'name' => 'LG 27" Monitor',
                'category_id' => 2, // Monitors
                'description' => '27" 4K monitor',
                'brand' => 'LG',
                'model' => '27UL850',
                'serial_number' => 'LG27ULSN002',
                'property_number' => 'PROP-005',
                'equipment_type' => 'monitor',
                'status' => 'assigned',
                'location' => 'Assigned to Jane Smith',
                'acquisition_date' => '2023-04-15',
                'acquisition_cost' => 450.00,
                'warranty_expiry' => '2025-04-15',
                'specifications' => '27" 4K UHD, IPS, HDR',
                'created_by' => 2,
            ],
            [
                'item_code' => 'ICT-PRN-001',
                'name' => 'HP LaserJet Pro',
                'category_id' => 3, // Printers
                'description' => 'Monochrome laser printer',
                'brand' => 'HP',
                'model' => 'LaserJet Pro M404n',
                'serial_number' => 'HPLJPM404SN001',
                'property_number' => 'PROP-006',
                'equipment_type' => 'printer',
                'status' => 'available',
                'location' => 'Office Area',
                'acquisition_date' => '2023-01-20',
                'acquisition_cost' => 250.00,
                'warranty_expiry' => '2025-01-20',
                'specifications' => 'Monochrome, 40ppm, Network',
                'created_by' => 2,
            ],
            [
                'item_code' => 'ICT-SCAN-001',
                'name' => 'Canon CanoScan',
                'category_id' => 4, // Scanners
                'description' => 'Flatbed scanner',
                'brand' => 'Canon',
                'model' => 'CanoScan LiDE 400',
                'serial_number' => 'CCSL400SN001',
                'property_number' => 'PROP-007',
                'equipment_type' => 'scanner',
                'status' => 'available',
                'location' => 'IT Storage',
                'acquisition_date' => '2023-04-05',
                'acquisition_cost' => 100.00,
                'warranty_expiry' => '2025-04-05',
                'specifications' => '4800dpi, USB, CIS sensor',
                'created_by' => 2,
            ],
        ];

        foreach ($equipmentData as $data) {
            IctEquipment::create($data);
        }
    }

    private function seedOfficeSupplies(): void
    {
        $suppliesData = [
            [
                'item_code' => 'SUP-PAP-001',
                'name' => 'A4 Bond Paper',
                'category_id' => 8, // Paper Products
                'description' => 'Short bond paper, ream of 500 sheets',
                'unit' => 'ream',
                'quantity' => 50,
                'available_stock' => 35,
                'minimum_stock' => 10,
                'unit_cost' => 150.00,
                'status' => 'available',
                'location' => 'Supply Room',
                'created_by' => 2,
            ],
            [
                'item_code' => 'SUP-PAP-002',
                'name' => 'A4 Long Bond Paper',
                'category_id' => 8, // Paper Products
                'description' => 'Long bond paper, ream of 500 sheets',
                'unit' => 'ream',
                'quantity' => 30,
                'available_stock' => 8,
                'minimum_stock' => 10,
                'unit_cost' => 180.00,
                'status' => 'available',
                'location' => 'Supply Room',
                'created_by' => 2,
            ],
            [
                'item_code' => 'SUP-PEN-001',
                'name' => 'Ballpen Black',
                'category_id' => 9, // Writing Supplies
                'description' => 'Black ballpoint pen',
                'unit' => 'pcs',
                'quantity' => 200,
                'available_stock' => 150,
                'minimum_stock' => 50,
                'unit_cost' => 15.00,
                'status' => 'available',
                'location' => 'Supply Room',
                'created_by' => 2,
            ],
            [
                'item_code' => 'SUP-PEN-002',
                'name' => 'Ballpen Blue',
                'category_id' => 9, // Writing Supplies
                'description' => 'Blue ballpoint pen',
                'unit' => 'pcs',
                'quantity' => 200,
                'available_stock' => 180,
                'minimum_stock' => 50,
                'unit_cost' => 15.00,
                'status' => 'available',
                'location' => 'Supply Room',
                'created_by' => 2,
            ],
            [
                'item_code' => 'SUP-PEN-003',
                'name' => 'Ballpen Red',
                'category_id' => 9, // Writing Supplies
                'description' => 'Red ballpoint pen',
                'unit' => 'pcs',
                'quantity' => 100,
                'available_stock' => 25,
                'minimum_stock' => 30,
                'unit_cost' => 15.00,
                'status' => 'available',
                'location' => 'Supply Room',
                'created_by' => 2,
            ],
            [
                'item_code' => 'SUP-INK-001',
                'name' => 'Printer Ink Black',
                'category_id' => 7, // Office Supplies
                'description' => 'Black ink cartridge for HP LaserJet',
                'unit' => 'cartridge',
                'quantity' => 20,
                'available_stock' => 8,
                'minimum_stock' => 5,
                'unit_cost' => 800.00,
                'status' => 'available',
                'location' => 'Supply Room',
                'created_by' => 2,
            ],
            [
                'item_code' => 'SUP-FOL-001',
                'name' => 'Folder Yellow',
                'category_id' => 7, // Office Supplies
                'description' => 'Yellow plastic folder',
                'unit' => 'pcs',
                'quantity' => 100,
                'available_stock' => 75,
                'minimum_stock' => 20,
                'unit_cost' => 25.00,
                'status' => 'available',
                'location' => 'Supply Room',
                'created_by' => 2,
            ],
            [
                'item_code' => 'SUP-FOL-002',
                'name' => 'Folder Blue',
                'category_id' => 7, // Office Supplies
                'description' => 'Blue plastic folder',
                'unit' => 'pcs',
                'quantity' => 100,
                'available_stock' => 60,
                'minimum_stock' => 20,
                'unit_cost' => 25.00,
                'status' => 'available',
                'location' => 'Supply Room',
                'created_by' => 2,
            ],
        ];

        foreach ($suppliesData as $data) {
            OfficeSupply::create($data);
        }
    }

    private function seedAssignments(): void
    {
        // Assign laptop to AQUINO, RICHARD (regular, id_no: 1002)
        AssignedItem::create([
            'hr_employee_id' => 1002,
            'hr_employee_type' => 'regular',
            'item_id' => 2, // HP EliteBook
            'item_type' => 'ict_equipment',
            'quantity' => 1,
            'date_assigned' => Carbon::now()->subDays(30),
            'status' => 'assigned',
            'notes' => 'Assigned for development work',
            'assigned_by' => 3, // Supply Officer
        ]);

        // Assign monitor to ARRIESGADO, SHANICE BIANCA (regular, id_no: 1003)
        AssignedItem::create([
            'hr_employee_id' => 1003,
            'hr_employee_type' => 'regular',
            'item_id' => 5, // LG Monitor
            'item_type' => 'ict_equipment',
            'quantity' => 1,
            'date_assigned' => Carbon::now()->subDays(20),
            'status' => 'assigned',
            'notes' => 'Assigned for presentations',
            'assigned_by' => 3,
        ]);

        // Assign paper to LACID, KATYRHENE (regular, id_no: 1004)
        AssignedItem::create([
            'hr_employee_id' => 1004,
            'hr_employee_type' => 'regular',
            'item_id' => 1, // A4 Paper
            'item_type' => 'office_supply',
            'quantity' => 5,
            'date_assigned' => Carbon::now()->subDays(15),
            'status' => 'assigned',
            'notes' => 'For reports',
            'assigned_by' => 3,
        ]);

        // Assign pens to MANUALES, AILY (contractual, id_no: 5000)
        AssignedItem::create([
            'hr_employee_id' => 5000,
            'hr_employee_type' => 'contractual',
            'item_id' => 3, // Black ballpen
            'item_type' => 'office_supply',
            'quantity' => 10,
            'date_assigned' => Carbon::now()->subDays(7),
            'status' => 'assigned',
            'notes' => 'For daily operations',
            'assigned_by' => 3,
        ]);
    }

    private function seedRequests(): void
    {
        // Pending request for laptop from BENENOSO, JULIE (regular, id_no: 1005)
        ItemRequest::create([
            'hr_employee_id' => 1005,
            'hr_employee_type' => 'regular',
            'item_type' => 'ict_equipment',
            'item_id' => 3, // Lenovo ThinkPad
            'quantity_requested' => 1,
            'reason' => 'Need laptop for presentations and client meetings',
            'status' => 'pending',
        ]);

        // Pending request for supplies from BREBANTE, BEVERLY MAE (regular, id_no: 1006)
        ItemRequest::create([
            'hr_employee_id' => 1006,
            'hr_employee_type' => 'regular',
            'item_type' => 'office_supply',
            'item_id' => 4, // Red ballpen
            'quantity_requested' => 20,
            'reason' => 'Need red pens for document review and marking',
            'status' => 'pending',
        ]);

        // Approved request from ORACIO, LEA MAE (contractual, id_no: 5001)
        ItemRequest::create([
            'hr_employee_id' => 5001,
            'hr_employee_type' => 'contractual',
            'item_type' => 'office_supply',
            'item_id' => 2, // A4 Long Bond Paper
            'quantity_requested' => 10,
            'quantity_approved' => 5,
            'reason' => 'Need paper for printing',
            'status' => 'approved',
            'approval_notes' => 'Partial approval due to limited stock',
            'approved_by' => 3, // Supply Officer
            'approved_at' => Carbon::now()->subDays(5),
        ]);
    }
}
