<?php

namespace Database\Seeders;

use App\Models\Account;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ["name" => "Kas Tunai", "type" => "cash", "balance" => 25000000, "description" => "Kas kecil untuk operasional harian"],
            ["name" => "Bank BCA", "type" => "bank", "balance" => 150000000, "description" => "Rekening Giro BCA - 1234567890"],
            ["name" => "Bank Mandiri", "type" => "bank", "balance" => 75000000, "description" => "Rekening Mandiri - 9876543210"],
            ["name" => "Bank BRI", "type" => "bank", "balance" => 50000000, "description" => "Rekening BRI Simpedes - 5566778899"],
        ];

        foreach ($accounts as $account) {
            Account::create($account);
        }

        $this->command->info("4 akun berhasil dibuat.");
    }
}