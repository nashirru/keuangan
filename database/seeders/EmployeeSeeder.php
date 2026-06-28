<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\SalaryComponent;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            [
                "name" => "Budi Santoso",
                "position" => "Direktur Utama",
                "department" => "Manajemen",
                "base_salary" => 15000000,
                "join_date" => "2020-01-15",
                "status" => "active",
            ],
            [
                "name" => "Siti Rahmawati",
                "position" => "Manajer Keuangan",
                "department" => "Keuangan",
                "base_salary" => 10000000,
                "join_date" => "2021-03-01",
                "status" => "active",
            ],
            [
                "name" => "Ahmad Hidayat",
                "position" => "Staff IT",
                "department" => "Teknologi",
                "base_salary" => 7000000,
                "join_date" => "2022-06-20",
                "status" => "active",
            ],
            [
                "name" => "Dewi Lestari",
                "position" => "Staff Marketing",
                "department" => "Marketing",
                "base_salary" => 6500000,
                "join_date" => "2022-09-01",
                "status" => "active",
            ],
            [
                "name" => "Rudi Hermawan",
                "position" => "Staff Operasional",
                "department" => "Operasional",
                "base_salary" => 5500000,
                "join_date" => "2023-02-15",
                "status" => "active",
            ],
        ];

        foreach ($employees as $data) {
            $employee = Employee::create($data);

            SalaryComponent::create(["employee_id" => $employee->id, "name" => "Tunjangan Transport", "type" => "allowance", "amount" => 500000]);
            SalaryComponent::create(["employee_id" => $employee->id, "name" => "Tunjangan Makan", "type" => "allowance", "amount" => 300000]);
            SalaryComponent::create(["employee_id" => $employee->id, "name" => "BPJS Kesehatan", "type" => "deduction", "amount" => 150000]);
            SalaryComponent::create(["employee_id" => $employee->id, "name" => "BPJS Ketenagakerjaan", "type" => "deduction", "amount" => 200000]);
        }

        $this->command->info(count($employees) . " karyawan dengan komponen gaji berhasil dibuat.");
    }
}