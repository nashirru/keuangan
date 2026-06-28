<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\Employee;
use App\Models\PayrollPeriod;
use App\Models\PayrollDetail;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    public function test_payroll_period_generation_and_cascading_deletion()
    {
        // 1. Setup default account & active employee
        $account = Account::create([
            'name' => 'BCA',
            'type' => 'bank',
            'balance' => 50000000,
        ]);

        $employee = Employee::create([
            'name' => 'John Doe',
            'position' => 'Developer',
            'department' => 'IT',
            'base_salary' => 5000000,
            'join_date' => '2026-01-01',
            'status' => 'active',
        ]);

        // Add allowance salary component
        $employee->salaryComponents()->create([
            'name' => 'Tunjangan Makan',
            'type' => 'allowance',
            'amount' => 500000,
        ]);

        // 2. Create Payroll Period
        $period = PayrollPeriod::create([
            'month' => 6,
            'year' => 2026,
            'status' => 'draft',
        ]);

        // Verify PayrollDetail is auto-generated
        $this->assertDatabaseHas('payroll_details', [
            'payroll_period_id' => $period->id,
            'employee_id' => $employee->id,
            'base_salary' => 5000000,
            'total_allowance' => 500000,
            'net_salary' => 5500000,
        ]);

        // 3. Process Payroll
        $category = Category::create([
            'name' => 'Gaji Karyawan',
            'type' => 'expense',
        ]);

        $period->update(['status' => 'processed']);

        $tx = Transaction::create([
            'type' => 'expense',
            'account_id' => $account->id,
            'category_id' => $category->id,
            'amount' => 5500000,
            'description' => 'Gaji Juni 2026',
            'date' => now()->format('Y-m-d'),
            'ref_payroll_id' => $period->id,
        ]);

        // Verify balance is updated (50,000,000 - 5,500,000 = 44,500,000)
        $this->assertEquals(44500000, $account->refresh()->balance);

        // 4. Delete Payroll Period
        $period->delete();

        // Verify transaction is deleted via PayrollPeriodObserver
        $this->assertDatabaseMissing('transactions', [
            'id' => $tx->id,
        ]);

        // Verify balance is refunded (back to 50,000,000)
        $this->assertEquals(50000000, $account->refresh()->balance);
    }
}
