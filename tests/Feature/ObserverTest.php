<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\FundTransfer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ObserverTest extends TestCase
{
    use RefreshDatabase;

    public function test_transaction_observer_updates_account_balance()
    {
        $account = Account::create([
            'name' => 'Cash Account',
            'type' => 'cash',
            'balance' => 1000000,
        ]);

        $category = Category::create([
            'name' => 'Food',
            'type' => 'expense',
        ]);

        // 1. Create expense transaction
        $tx = Transaction::create([
            'type' => 'expense',
            'account_id' => $account->id,
            'category_id' => $category->id,
            'amount' => 200000,
            'date' => now()->format('Y-m-d'),
        ]);

        $this->assertEquals(800000, $account->refresh()->balance);

        // 2. Update transaction amount
        $tx->update(['amount' => 300000]);

        $this->assertEquals(700000, $account->refresh()->balance);

        // 3. Delete transaction
        $tx->delete();

        $this->assertEquals(1000000, $account->refresh()->balance);
    }

    public function test_fund_transfer_observer_updates_balances()
    {
        $from = Account::create([
            'name' => 'Bank A',
            'type' => 'bank',
            'balance' => 2000000,
        ]);

        $to = Account::create([
            'name' => 'Bank B',
            'type' => 'bank',
            'balance' => 500000,
        ]);

        // 1. Create transfer
        $transfer = FundTransfer::create([
            'from_account_id' => $from->id,
            'to_account_id' => $to->id,
            'amount' => 500000,
            'date' => now()->format('Y-m-d'),
        ]);

        $this->assertEquals(1500000, $from->refresh()->balance);
        $this->assertEquals(1000000, $to->refresh()->balance);

        // 2. Update transfer amount
        $transfer->update(['amount' => 1000000]);

        $this->assertEquals(1000000, $from->refresh()->balance);
        $this->assertEquals(1500000, $to->refresh()->balance);

        // 3. Delete transfer
        $transfer->delete();

        $this->assertEquals(2000000, $from->refresh()->balance);
        $this->assertEquals(500000, $to->refresh()->balance);
    }
}
