<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample employees
        $employees = [
            [
                'employee_code' => 'EMP25001',
                'full_name' => 'John Doe',
                'email' => 'john.doe@company.com',
                'phone' => '081234567890',
                'position' => 'Software Engineer',
                'department' => 'IT',
                'location' => 'GA',
                'hire_date' => '2024-01-15',
                'status' => 'active',
                'base_salary' => 8000000,
                'address' => 'Jakarta Selatan',
                'bank_account' => '1234567890',
                'bank_name' => 'BCA',
            ],
            [
                'employee_code' => 'EMP25002',
                'full_name' => 'Jane Smith',
                'email' => 'jane.smith@company.com',
                'phone' => '081234567891',
                'position' => 'HR Specialist',
                'department' => 'Human Resources',
                'location' => 'HR',
                'hire_date' => '2024-02-01',
                'status' => 'active',
                'base_salary' => 7000000,
                'address' => 'Jakarta Pusat',
                'bank_account' => '1234567891',
                'bank_name' => 'Mandiri',
            ],
            [
                'employee_code' => 'EMP25003',
                'full_name' => 'Michael Johnson',
                'email' => 'michael.johnson@company.com',
                'phone' => '081234567892',
                'position' => 'Marketing Manager',
                'department' => 'Marketing',
                'location' => 'GA',
                'hire_date' => '2023-12-01',
                'status' => 'active',
                'base_salary' => 9000000,
                'address' => 'Jakarta Barat',
                'bank_account' => '1234567892',
                'bank_name' => 'BNI',
            ],
        ];

        foreach ($employees as $employee) {
            \App\Models\Employee::create($employee);
        }

        // Create sample payments based on the data from the screenshot
        $adminUser = \App\Models\User::where('role', 'admin')->first();
        $employees = \App\Models\Employee::all();

        $samplePayments = [
            [
                'reg_no' => 'PAY-20250806-0001',
                'description' => 'Payment for SG cost October 2024',
                'amount_idr' => 50000000,
                'payment_method' => 'Transfer',
                'location' => 'GA',
                'payment_date' => '2024-10-15',
                'status' => 'paid',
                'employee_id' => $employees->first()->id ?? null,
                'created_by' => $adminUser->id,
                'approved_by' => $adminUser->id,
                'approved_at' => now(),
                'notes' => 'Monthly cost payment for SG operations',
            ],
            [
                'reg_no' => 'PAY-20250806-0002',
                'description' => 'Payment for equipment cost October 204',
                'amount_idr' => 52000000,
                'payment_method' => 'Transfer',
                'location' => 'GA',
                'payment_date' => '2024-10-20',
                'status' => 'approved',
                'employee_id' => $employees->get(1)->id ?? null,
                'created_by' => $adminUser->id,
                'notes' => 'Equipment procurement cost',
            ],
            [
                'reg_no' => 'PAY-20250806-0003',
                'description' => 'Payment for printing water October 2024',
                'amount_idr' => 575000,
                'payment_method' => 'Cash',
                'location' => 'GA',
                'payment_date' => '2024-10-25',
                'status' => 'pending',
                'employee_id' => null,
                'created_by' => $adminUser->id,
                'notes' => 'Office printing and water supply',
            ],
            [
                'reg_no' => 'PAY-20250806-0004',
                'description' => 'Payment for printing regulation book 75 pcs',
                'amount_idr' => 1250000,
                'payment_method' => 'Transfer',
                'location' => 'GA',
                'payment_date' => '2024-11-01',
                'status' => 'pending',
                'employee_id' => null,
                'created_by' => $adminUser->id,
                'notes' => 'Regulation book printing for compliance',
            ],
            [
                'reg_no' => 'PAY-20250806-0005',
                'description' => 'Payment for Oil special crimmal port pass of year',
                'amount_idr' => 2500000,
                'payment_method' => 'Transfer',
                'location' => 'Hidayah',
                'payment_date' => '2024-11-05',
                'status' => 'approved',
                'employee_id' => $employees->get(2)->id ?? null,
                'created_by' => $adminUser->id,
                'approved_by' => $adminUser->id,
                'approved_at' => now(),
                'notes' => 'Special port pass annual payment',
            ],
        ];

        foreach ($samplePayments as $payment) {
            $createdPayment = \App\Models\Payment::create($payment);
            // Auto-convert currency for each payment
            $createdPayment->convertCurrency();
        }
    }
}
