<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class HrEmployee
{
    const TYPE_REGULAR = 'regular';
    const TYPE_CONTRACTUAL = 'contractual';

    public static function all()
    {
        $regular = DB::connection('hr')
            ->table('emp_regular')
            ->select(
                'id_no as id',
                'surname',
                'firstname',
                'middlename',
                'name_ext',
                'division',
                'position_title',
                'email_addr',
                'contact',
                'addr',
                'gender',
                'civil_status',
                'is_active',
                'dresigned',
                'original_appointment as date_hired',
                DB::raw("'" . self::TYPE_REGULAR . "' as employee_type")
            )
            ->get()
            ->toArray();

        $contractual = DB::connection('hr')
            ->table('emp_contractual')
            ->select(
                'id_no as id',
                'surname',
                'firstname',
                'middlename',
                'name_ext',
                'division',
                'position_title',
                'email_addr',
                'contact_no as contact',
                'addr',
                'gender',
                'civil_status',
                'is_active',
                'dresigned',
                'date_started as date_hired',
                DB::raw("'" . self::TYPE_CONTRACTUAL . "' as employee_type")
            )
            ->get()
            ->toArray();

        return collect(array_merge($regular, $contractual))->map(function ($e) {
            return self::addAliases($e);
        });
    }

    public static function find(int $id, string $type)
    {
        $table = $type === self::TYPE_REGULAR ? 'emp_regular' : 'emp_contractual';
        $select = $type === self::TYPE_REGULAR
            ? ['id_no as id', 'surname', 'firstname', 'middlename', 'name_ext', 'division', 'position_title', 'email_addr', 'contact', 'addr', 'gender', 'civil_status', 'is_active', 'dresigned', 'original_appointment as date_hired']
            : ['id_no as id', 'surname', 'firstname', 'middlename', 'name_ext', 'division', 'position_title', 'email_addr', 'contact_no as contact', 'addr', 'gender', 'civil_status', 'is_active', 'dresigned', 'date_started as date_hired'];

        $result = DB::connection('hr')->table($table)
            ->select($select)
            ->where('id_no', $id)
            ->first();

        return self::addAliases($result);
    }

    public static function findByEmail(string $email)
    {
        $regular = DB::connection('hr')
            ->table('emp_regular')
            ->select('id_no as id', 'surname', 'firstname', 'middlename', 'name_ext', 'division', 'position_title', 'email_addr', 'contact', 'addr', 'gender', 'civil_status', 'is_active', 'dresigned', 'original_appointment as date_hired')
            ->where('email_addr', $email)
            ->first();

        if ($regular) {
            $regular->employee_type = self::TYPE_REGULAR;
            return self::addAliases($regular);
        }

        $contractual = DB::connection('hr')
            ->table('emp_contractual')
            ->select('id_no as id', 'surname', 'firstname', 'middlename', 'name_ext', 'division', 'position_title', 'email_addr', 'contact_no as contact', 'addr', 'gender', 'civil_status', 'is_active', 'dresigned', 'date_started as date_hired')
            ->where('email_addr', $email)
            ->first();

        if ($contractual) {
            $contractual->employee_type = self::TYPE_CONTRACTUAL;
            return self::addAliases($contractual);
        }

        return null;
    }

    public static function search(?string $query = null, ?string $division = null, ?string $status = null, ?string $employee_type = null)
    {
        $regularQuery = DB::connection('hr')->table('emp_regular')
            ->select(
                'id_no as id',
                'surname',
                'firstname',
                'middlename',
                'name_ext',
                'division',
                'position_title',
                'email_addr',
                'contact',
                'addr',
                'is_active',
                DB::raw("'" . self::TYPE_REGULAR . "' as employee_type")
            );

        $contractualQuery = DB::connection('hr')->table('emp_contractual')
            ->select(
                'id_no as id',
                'surname',
                'firstname',
                'middlename',
                'name_ext',
                'division',
                'position_title',
                'email_addr',
                'contact_no as contact',
                'addr',
                'is_active',
                DB::raw("'" . self::TYPE_CONTRACTUAL . "' as employee_type")
            );

        if ($query) {
            $like = "%{$query}%";
            $regularQuery->where(function ($q) use ($like) {
                $q->where('surname', 'like', $like)
                    ->orWhere('firstname', 'like', $like)
                    ->orWhere('middlename', 'like', $like)
                    ->orWhere('email_addr', 'like', $like);
            });
            $contractualQuery->where(function ($q) use ($like) {
                $q->where('surname', 'like', $like)
                    ->orWhere('firstname', 'like', $like)
                    ->orWhere('middlename', 'like', $like)
                    ->orWhere('email_addr', 'like', $like);
            });
        }

        if ($division) {
            $regularQuery->where('division', $division);
            $contractualQuery->where('division', $division);
        }

        if ($status === 'active') {
            $regularQuery->where('is_active', 1);
            $contractualQuery->where('is_active', 1);
        } elseif ($status === 'inactive') {
            $regularQuery->where('is_active', 0);
            $contractualQuery->where('is_active', 0);
        }

        if ($employee_type === self::TYPE_REGULAR) {
            $regular = $regularQuery->get()->toArray();
            return collect($regular)->map(function ($e) {
                return self::addAliases($e);
            })->sortBy(function ($e) {
                return $e->surname . ' ' . $e->firstname;
            })->values();
        } elseif ($employee_type === self::TYPE_CONTRACTUAL) {
            $contractual = $contractualQuery->get()->toArray();
            return collect($contractual)->map(function ($e) {
                return self::addAliases($e);
            })->sortBy(function ($e) {
                return $e->surname . ' ' . $e->firstname;
            })->values();
        }

        $regular = $regularQuery->get()->toArray();
        $contractual = $contractualQuery->get()->toArray();

        return collect(array_merge($regular, $contractual))
            ->map(function ($e) {
                return self::addAliases($e);
            })
            ->sortBy(function ($e) {
                return $e->surname . ' ' . $e->firstname;
            })
            ->values();
    }

    protected static function addAliases($employee)
    {
        if (!$employee) return $employee;
        $employee->full_name = self::getFullName($employee);
        $employee->first_name = $employee->firstname;
        $employee->last_name = $employee->surname;
        $employee->employee_id = $employee->id;
        $employee->position = $employee->position_title;
        $employee->email = $employee->email_addr;
        return $employee;
    }

    public static function getFullName($employee): string
    {
        $name = trim("{$employee->firstname} {$employee->middlename} {$employee->surname}");
        if (!empty($employee->name_ext)) {
            $name .= ' ' . $employee->name_ext;
        }
        return $name;
    }

    public static function divisions()
    {
        $regular = DB::connection('hr')
            ->table('emp_regular')
            ->whereNotNull('division')
            ->distinct()
            ->pluck('division')
            ->toArray();

        $contractual = DB::connection('hr')
            ->table('emp_contractual')
            ->whereNotNull('division')
            ->distinct()
            ->pluck('division')
            ->toArray();

        return collect(array_merge($regular, $contractual))->unique()->sort()->values();
    }
}
