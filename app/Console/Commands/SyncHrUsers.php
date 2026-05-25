<?php

namespace App\Console\Commands;

use App\Models\HrEmployee;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SyncHrUsers extends Command
{
    protected $signature = 'hr:sync-users';
    protected $description = 'Sync HR employees into the users table with generated credentials';

    public function handle()
    {
        $personnelRole = Role::firstOrCreate(['name' => 'personnel']);

        $employees = HrEmployee::search(status: 'active');
        $count = 0;
        $skipped = 0;

        foreach ($employees as $employee) {
            if (User::where('hr_employee_id', $employee->id)
                ->where('hr_employee_type', $employee->employee_type)
                ->exists()
            ) {
                $skipped++;
                continue;
            }

            $username = $this->generateUsername($employee);
            $email = $employee->email_addr;

            if (empty($email)) {
                $email = $username . '@mgb.local';
            }

            $user = User::create([
                'hr_employee_id' => $employee->id,
                'hr_employee_type' => $employee->employee_type,
                'name' => $employee->full_name ?? $employee->firstname . ' ' . $employee->surname,
                'email' => $email,
                'username' => $username,
                'password' => Hash::make('password'),
                'must_change_password' => true,
                'must_change_username' => true,
                'is_active' => true,
            ]);

            $user->assignRole($personnelRole);
            $count++;

            $this->info("Created: {$user->name} -> {$username}");
        }

        $this->info("Done. Created: {$count}, Skipped (already exist): {$skipped}");
        return Command::SUCCESS;
    }

    private function generateUsername($employee): string
    {
        $division = $this->abbreviateDivision($employee->division ?? 'XX');
        $firstLetter = strtolower(substr($employee->firstname ?? '', 0, 1));
        $lastName = strtolower(preg_replace('/[^a-z]/i', '', $employee->surname ?? ''));
        $base = $division . '_' . $firstLetter . $lastName;

        $username = $base;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base . $counter;
            $counter++;
        }

        return $username;
    }

    private function abbreviateDivision(string $division): string
    {
        $map = [
            'OFFICE OF THE REGIONAL DIRECTOR' => 'ord',
            'FINANCE AND ADMINISTRATIVE DIVISION' => 'fad',
            'GEOSCIENCES DIVISION' => 'gd',
            'MINE MANAGEMENT DIVISION' => 'mmd',
            'MINE SAFETY, ENVIRONMENT AND SOCIAL DEVELOPMENT DIVISION' => 'msesdd',
        ];

        $upper = strtoupper(trim($division));

        return $map[$upper] ?? strtolower(str_replace(' ', '_', preg_replace('/[^a-z0-9 ]/i', '', $division)));
    }
}
