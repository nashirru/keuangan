<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\FundTransfer;
use Illuminate\Database\Seeder;

class FundTransferSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = Account::pluck("id", "name");

        $transfers = [
            ["from_account_id" => $accounts["Bank BCA"], "to_account_id" => $accounts["Bank Mandiri"], "amount" => 20000000, "date" => "2026-04-10", "note" => "Transfer ke Mandiri untuk pembayaran supplier"],
            ["from_account_id" => $accounts["Bank Mandiri"], "to_account_id" => $accounts["Bank BCA"], "amount" => 10000000, "date" => "2026-04-25", "note" => "Pengembalian dana"],
            ["from_account_id" => $accounts["Bank BCA"], "to_account_id" => $accounts["Bank BRI"], "amount" => 15000000, "date" => "2026-05-15", "note" => "Deposito BRI"],
            ["from_account_id" => $accounts["Bank BCA"], "to_account_id" => $accounts["Bank Mandiri"], "amount" => 25000000, "date" => "2026-06-10", "note" => "Transfer untuk pembayaran proyek"],
        ];

        foreach ($transfers as $transfer) {
            FundTransfer::create($transfer);
        }

        $this->command->info(count($transfers) . " transfer dana berhasil dibuat.");
    }
}