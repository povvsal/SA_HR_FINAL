<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Models\Payroll;
use App\Models\Position;
use App\Models\SalaryComponent;
use App\Models\TaxSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class HrSystemSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedDepartments();
        $this->seedPositions();
        $this->seedUsers();
        $this->seedTaxSettings();
        $this->seedLeaveTypes();
        $this->seedLeaveBalances();
        $this->seedSalaryComponents();
        $this->seedAttendance();
        $this->seedPayroll();
        $this->seedAnnouncements();
    }

    protected function seedDepartments(): void
    {
        $now = now();

        $departments = [
            ['name' => 'Human Resources', 'description' => 'HR department managing personnel', 'budget' => 50000, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Information Technology', 'description' => 'IT and software development', 'budget' => 100000, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Finance', 'description' => 'Accounting and finance division', 'budget' => 80000, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Marketing', 'description' => 'Marketing and brand management', 'budget' => 75000, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Operations', 'description' => 'Day-to-day operations', 'budget' => 60000, 'created_at' => $now, 'updated_at' => $now],
        ];

        Department::insert($departments);
    }

    protected function seedPositions(): void
    {
        $positions = [
            ['title' => 'HR Manager', 'department_id' => 1, 'description' => 'HR Manager position'],
            ['title' => 'HR Staff', 'department_id' => 1, 'description' => 'HR Staff position'],
            ['title' => 'Software Engineer', 'department_id' => 2, 'description' => 'Software Engineer position'],
            ['title' => 'IT Manager', 'department_id' => 2, 'description' => 'IT Manager position'],
            ['title' => 'Accountant', 'department_id' => 3, 'description' => 'Accountant position'],
            ['title' => 'Finance Manager', 'department_id' => 3, 'description' => 'Finance Manager position'],
            ['title' => 'Marketing Specialist', 'department_id' => 4, 'description' => 'Marketing Specialist position'],
            ['title' => 'Operations Manager', 'department_id' => 5, 'description' => 'Operations Manager position'],
            ['title' => 'General Worker', 'department_id' => 5, 'description' => 'General Worker position'],
        ];

        foreach ($positions as $pos) {
            Position::create($pos);
        }
    }

    protected function seedUsers(): void
    {
        $now = now();

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@setec.edu',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'employee_id' => 'EMP-0001',
            'phone' => '012 345 6789',
            'address' => '123 Main Street, Phnom Penh',
            'date_of_birth' => '1985-05-15',
            'gender' => 'male',
            'hire_date' => '2020-01-01',
            'employment_status' => 'active',
            'base_salary' => 1500,
            'email_verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $hr = User::create([
            'name' => 'HR Manager',
            'email' => 'hr@setec.edu',
            'password' => Hash::make('password123'),
            'role' => 'hr',
            'employee_id' => 'EMP-0002',
            'phone' => '012 345 6790',
            'address' => '456 Oak Avenue, Phnom Penh',
            'date_of_birth' => '1990-03-22',
            'gender' => 'female',
            'department_id' => 1,
            'position_id' => 1,
            'hire_date' => '2021-03-15',
            'employment_status' => 'active',
            'base_salary' => 800,
            'email_verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Department::where('id', 1)->update(['manager_id' => $hr->id]);

        $itManager = User::create([
            'name' => 'John Smith',
            'email' => 'john.smith@setec.edu',
            'password' => Hash::make('password123'),
            'role' => 'hr',
            'employee_id' => 'EMP-0003',
            'phone' => '012 345 6791',
            'address' => '789 Pine Street, Phnom Penh',
            'date_of_birth' => '1988-07-10',
            'gender' => 'male',
            'department_id' => 2,
            'position_id' => 4,
            'hire_date' => '2019-06-10',
            'employment_status' => 'active',
            'base_salary' => 1200,
            'email_verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Department::where('id', 2)->update(['manager_id' => $itManager->id]);

        $financeManager = User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.johnson@setec.edu',
            'password' => Hash::make('password123'),
            'role' => 'hr',
            'employee_id' => 'EMP-0004',
            'phone' => '012 345 6792',
            'address' => '321 Maple Street, Phnom Penh',
            'date_of_birth' => '1992-11-05',
            'gender' => 'female',
            'department_id' => 3,
            'position_id' => 6,
            'hire_date' => '2020-09-20',
            'employment_status' => 'active',
            'base_salary' => 1100,
            'email_verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        Department::where('id', 3)->update(['manager_id' => $financeManager->id]);

        Department::where('id', 4)->update(['manager_id' => $admin->id]);
        Department::where('id', 5)->update(['manager_id' => $admin->id]);

        $employees = [
            [
                'name' => 'Michael Brown',
                'email' => 'michael.brown@setec.edu',
                'employee_id' => 'EMP-0005',
                'phone' => '070 123 456',
                'date_of_birth' => '1995-04-12',
                'gender' => 'male',
                'department_id' => 2,
                'position_id' => 3,
                'hire_date' => '2022-01-15',
                'base_salary' => 600,
            ],
            [
                'name' => 'Emma Wilson',
                'email' => 'emma.wilson@setec.edu',
                'employee_id' => 'EMP-0006',
                'phone' => '070 234 567',
                'date_of_birth' => '1994-08-23',
                'gender' => 'female',
                'department_id' => 2,
                'position_id' => 3,
                'hire_date' => '2021-11-01',
                'base_salary' => 600,
            ],
            [
                'name' => 'David Lee',
                'email' => 'david.lee@setec.edu',
                'employee_id' => 'EMP-0007',
                'phone' => '070 345 678',
                'date_of_birth' => '1996-12-08',
                'gender' => 'male',
                'department_id' => 3,
                'position_id' => 5,
                'hire_date' => '2022-03-10',
                'base_salary' => 550,
            ],
            [
                'name' => 'Lisa Chen',
                'email' => 'lisa.chen@setec.edu',
                'employee_id' => 'EMP-0008',
                'phone' => '070 456 789',
                'date_of_birth' => '1993-06-30',
                'gender' => 'female',
                'department_id' => 4,
                'position_id' => 7,
                'hire_date' => '2021-07-05',
                'base_salary' => 500,
            ],
            [
                'name' => 'Tommy He',
                'email' => 'tommy.he@setec.edu',
                'employee_id' => 'EMP-0009',
                'phone' => '070 567 890',
                'date_of_birth' => '1997-02-15',
                'gender' => 'male',
                'department_id' => 5,
                'position_id' => 8,
                'hire_date' => '2023-01-20',
                'base_salary' => 450,
            ],
            [
                'name' => 'Srey Pov',
                'email' => 'srey.pov@setec.edu',
                'employee_id' => 'EMP-0010',
                'phone' => '070 678 901',
                'date_of_birth' => '1998-09-18',
                'gender' => 'female',
                'department_id' => 5,
                'position_id' => 9,
                'hire_date' => '2023-05-12',
                'base_salary' => 400,
            ],
            [
                'name' => 'Alex Johnson',
                'email' => 'alex.johnson@setec.edu',
                'employee_id' => 'EMP-0011',
                'phone' => '070 789 012',
                'date_of_birth' => '1992-01-25',
                'gender' => 'male',
                'department_id' => 2,
                'position_id' => 3,
                'hire_date' => '2020-05-08',
                'base_salary' => 650,
            ],
        ];

        foreach ($employees as $emp) {
            User::create([
                'name' => $emp['name'],
                'email' => $emp['email'],
                'password' => Hash::make('password123'),
                'role' => 'employee',
                'employee_id' => $emp['employee_id'],
                'phone' => $emp['phone'],
                'address' => 'Phnom Penh, Cambodia',
                'date_of_birth' => $emp['date_of_birth'],
                'gender' => $emp['gender'],
                'department_id' => $emp['department_id'],
                'position_id' => $emp['position_id'],
                'hire_date' => $emp['hire_date'],
                'employment_status' => 'active',
                'base_salary' => $emp['base_salary'],
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        User::create([
            'name' => 'Employee User',
            'email' => 'employee@setec.edu',
            'password' => Hash::make('password123'),
            'role' => 'employee',
            'employee_id' => 'EMP-0012',
            'phone' => '070 890 123',
            'address' => 'Phnom Penh, Cambodia',
            'date_of_birth' => '1999-01-01',
            'gender' => 'male',
            'department_id' => 2,
            'position_id' => 3,
            'hire_date' => '2023-07-01',
            'employment_status' => 'active',
            'base_salary' => 500,
            'email_verified_at' => $now,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    protected function seedTaxSettings(): void
    {
        $now = now();

        TaxSetting::insert([
            ['name' => 'Bracket 1', 'min_salary' => 0, 'max_salary' => 5000, 'tax_rate' => 0, 'fixed_amount' => 0, 'order' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Bracket 2', 'min_salary' => 5000, 'max_salary' => 15000, 'tax_rate' => 5, 'fixed_amount' => 0, 'order' => 2, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Bracket 3', 'min_salary' => 15000, 'max_salary' => 30000, 'tax_rate' => 10, 'fixed_amount' => 500, 'order' => 3, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Bracket 4', 'min_salary' => 30000, 'max_salary' => 50000, 'tax_rate' => 15, 'fixed_amount' => 2000, 'order' => 4, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Bracket 5', 'min_salary' => 50000, 'max_salary' => null, 'tax_rate' => 20, 'fixed_amount' => 5000, 'order' => 5, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    protected function seedLeaveTypes(): void
    {
        $now = now();

        LeaveType::insert([
            ['name' => 'Annual Leave', 'description' => 'Yearly vacation leave', 'default_days' => 15, 'is_paid' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sick Leave', 'description' => 'Medical leave for illness', 'default_days' => 10, 'is_paid' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Maternity Leave', 'description' => 'Maternity/paternity leave', 'default_days' => 90, 'is_paid' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Casual Leave', 'description' => 'Short-term casual leave', 'default_days' => 7, 'is_paid' => true, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Emergency Leave', 'description' => 'Unpaid emergency leave', 'default_days' => 3, 'is_paid' => false, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    protected function seedLeaveBalances(): void
    {
        $employees = User::employees()->get();
        $leaveTypes = LeaveType::all();

        foreach ($employees as $employee) {
            foreach ($leaveTypes as $type) {
                LeaveBalance::create([
                    'employee_id' => $employee->id,
                    'leave_type_id' => $type->id,
                    'total_days' => $type->default_days,
                    'used_days' => 0,
                    'remaining_days' => $type->default_days,
                    'year' => now()->year,
                ]);
            }
        }
    }

    protected function seedSalaryComponents(): void
    {
        $employees = User::employees()->get();
        $now = now();

        foreach ($employees as $employee) {
            SalaryComponent::create([
                'employee_id' => $employee->id,
                'type' => 'allowance',
                'name' => 'Transport Allowance',
                'amount' => 100,
                'is_taxable' => false,
                'month' => null,
                'year' => null,
                'effective_from' => $now,
                'effective_to' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            SalaryComponent::create([
                'employee_id' => $employee->id,
                'type' => 'allowance',
                'name' => 'Meal Allowance',
                'amount' => 50,
                'is_taxable' => false,
                'month' => null,
                'year' => null,
                'effective_from' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            SalaryComponent::create([
                'employee_id' => $employee->id,
                'type' => 'deduction',
                'name' => 'Social Security',
                'amount' => 30,
                'is_taxable' => true,
                'month' => null,
                'year' => null,
                'effective_from' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        SalaryComponent::create([
            'employee_id' => 5,
            'type' => 'bonus',
            'name' => 'Performance Bonus',
            'amount' => 500,
            'is_taxable' => true,
            'month' => now()->subMonth()->month,
            'year' => now()->subMonth()->year,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        SalaryComponent::create([
            'employee_id' => 6,
            'type' => 'overtime',
            'name' => 'Overtime Payment',
            'amount' => 150,
            'is_taxable' => true,
            'month' => now()->subMonth()->month,
            'year' => now()->subMonth()->year,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    protected function seedAttendance(): void
    {
        $employees = User::employees()->get();
        $startDate = now()->startOfMonth();
        $endDate = now();

        $dates = [];
        $current = $startDate->copy();
        while ($current <= $endDate) {
            if ($current->isWeekend()) {
                $current->addDay();

                continue;
            }
            $dates[] = $current->copy()->toDateString();
            $current->addDay();
        }

        $now = now();

        foreach ($employees as $employee) {
            foreach ($dates as $date) {
                $workedHours = 8;
                $overtimeHours = 0;
                $lateMinutes = 0;
                $status = 'present';

                $rand = rand(0, 100);
                if ($rand < 5) {
                    $status = 'absent';
                    $workedHours = 0;
                } elseif ($rand < 15) {
                    $status = 'late';
                    $lateMinutes = rand(5, 30);
                    $workedHours = 7.5;
                } elseif ($rand < 20) {
                    $status = 'half_day';
                    $workedHours = 4;
                } elseif ($rand < 40) {
                    $workedHours = 8.5;
                    $overtimeHours = 0.5;
                    $lateMinutes = rand(0, 5);
                } else {
                    $workedHours = 8;
                    $overtimeHours = rand(0, 3) > 0 ? rand(1, 3) : 0;
                }

                Attendance::create([
                    'employee_id' => $employee->id,
                    'date' => $date,
                    'check_in' => $lateMinutes > 0 ? '09:0'.rand(1, 5).':00' : '08:30:00',
                    'check_out' => '17:00:00',
                    'status' => $status,
                    'late_minutes' => $lateMinutes,
                    'worked_hours' => $workedHours,
                    'overtime_hours' => $overtimeHours,
                    'notes' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    protected function seedPayroll(): void
    {
        $employees = User::employees()->get();
        $now = now();
        $prevMonth = now()->subMonth();

        foreach ($employees as $employee) {
            $taxAmount = TaxSetting::calculateTax($employee->base_salary);
            $allowance = 100 + 50;
            $overtime = rand(0, 100);
            $bonus = rand(0, 300);
            $deduction = 30 + rand(0, 70);

            Payroll::create([
                'employee_id' => $employee->id,
                'month' => $prevMonth->month,
                'year' => $prevMonth->year,
                'base_salary' => $employee->base_salary,
                'total_allowance' => $allowance,
                'total_overtime' => $overtime,
                'total_bonus' => $bonus,
                'tax_amount' => $taxAmount,
                'total_deduction' => $deduction,
                'net_salary' => $employee->base_salary + $allowance + $overtime + $bonus - $taxAmount - $deduction,
                'status' => 'paid',
                'payment_date' => $prevMonth->endOfMonth()->toDateString(),
                'approved_by' => 1,
                'approved_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    protected function seedAnnouncements(): void
    {
        $now = now();

        Announcement::insert([
            [
                'title' => 'Welcome to SETEC INSTITUTE HRMS',
                'content' => 'Welcome to the new Human Resource Management System. You can now manage your attendance, leave requests, and payroll through this system.',
                'audience' => 'all',
                'is_active' => true,
                'created_by' => 1,
                'published_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Quarterly Performance Review',
                'content' => 'The quarterly performance review will be conducted next month. Please ensure your self-evaluation forms are submitted by the deadline.',
                'audience' => 'admin',
                'is_active' => true,
                'created_by' => 1,
                'published_at' => $now->subDays(5),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'New Leave Policy',
                'content' => 'Updated leave policies are now in effect. Please review the changes to annual and sick leave allocations.',
                'audience' => 'employee',
                'is_active' => true,
                'created_by' => 2,
                'published_at' => $now->subDays(10),
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'Maintenance Notice',
                'content' => 'System maintenance will occur on the first Saturday of next month from 2 AM to 6 AM. Please plan accordingly.',
                'audience' => 'hr',
                'is_active' => true,
                'created_by' => 1,
                'published_at' => $now->subDays(3),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
