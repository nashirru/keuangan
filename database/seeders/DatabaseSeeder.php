<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ["email" => "admin@cashflow.test"],
            [
                "name" => "Admin Cashflow",
                "password" => "password",
            ]
        );

        $this->call([
            AccountSeeder::class,
            CategorySeeder::class,
            TransactionSeeder::class,
            FundTransferSeeder::class,
            EmployeeSeeder::class,
            PayrollSeeder::class,
        ]);

        $this->command->info("Admin user: admin@cashflow.test / password");
        $this->command->info("Semua data dummy berhasil di-seed!");
    }
}