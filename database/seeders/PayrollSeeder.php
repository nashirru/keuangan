<?php

namespace Database\Seeders;

use App\Models\PayrollPeriod;
use App\Models\Employee;
use App\Models\PayrollDetail;
use Illuminate\Database\Seeder;

class PayrollSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();

        // Payroll April 2026
        $period1 = PayrollPeriod::create(["month" => 4, "year" => 2026, "status" => "paid"]);
        foreach ($employees as $emp) {
            $totalAllowance = 800000;
            $totalDeduction = 350000;
            $bonus = $emp->position === "Direktur Utama" ? 2000000 : ($emp->position === "Manajer Keuangan" ? 1000000 : 0);
            $netSalary = $emp->base_salary + $totalAllowance + $bonus - $totalDeduction;
            PayrollDetail::create([
                "payroll_period_id" => $period1->id,
                "employee_id" => $emp->id,
                "base_salary" => $emp->base_salary,
                "total_allowance" => $totalAllowance,
                "total_deduction" => $totalDeduction,
                "bonus" => $bonus ?: null,
                "net_salary" => $netSalary,
                "paid_at" => "2026-04-01 08:00:00",
            ]);
        }

        // Payroll May 2026
        $period2 = PayrollPeriod::create(["month" => 5, "year" => 2026, "status" => "paid"]);
        foreach ($employees as $emp) {
            $totalAllowance = 800000;
            $totalDeduction = 350000;
            $bonus = $emp->position === "Direktur Utama" ? 1500000 : ($emp->position === "Manajer Keuangan" ? 750000 : ($emp->position === "Staff IT" ? 500000 : 0));
            $netSalary = $emp->base_salary + $totalAllowance + $bonus - $totalDeduction;
            PayrollDetail::create([
                "payroll_period_id" => $period2->id,
                "employee_id" => $emp->id,
                "base_salary" => $emp->base_salary,
                "total_allowance" => $totalAllowance,
                "total_deduction" => $totalDeduction,
                "bonus" => $bonus ?: null,
                "net_salary" => $netSalary,
                "paid_at" => "2026-05-01 08:00:00",
            ]);
        }

        // Payroll June 2026 (draft)
        $period3 = PayrollPeriod::create(["month" => 6, "year" => 2026, "status" => "draft"]);
        foreach ($employees as $emp) {
            $totalAllowance = 800000;
            $totalDeduction = 350000;
            $netSalary = $emp->base_salary + $totalAllowance - $totalDeduction;
            PayrollDetail::create([
                "payroll_period_id" => $period3->id,
                "employee_id" => $emp->id,
                "base_salary" => $emp->base_salary,
                "total_allowance" => $totalAllowance,
                "total_deduction" => $totalDeduction,
                "bonus" => null,
                "net_salary" => $netSalary,
                "paid_at" => null,
            ]);
        }

        $this->command->info("3 periode payroll berhasil dibuat.");
    }
}