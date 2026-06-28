<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Income
            ["name" => "Penjualan", "type" => "income", "color" => "#22c55e"],
            ["name" => "Pendapatan Jasa", "type" => "income", "color" => "#3b82f6"],
            ["name" => "Investasi", "type" => "income", "color" => "#a855f7"],
            ["name" => "Pendapatan Lain-lain", "type" => "income", "color" => "#6b7280"],
            // Expense
            ["name" => "Gaji Karyawan", "type" => "expense", "color" => "#ef4444"],
            ["name" => "Operasional", "type" => "expense", "color" => "#f97316"],
            ["name" => "Transportasi", "type" => "expense", "color" => "#eab308"],
            ["name" => "Marketing", "type" => "expense", "color" => "#ec4899"],
            ["name" => "Utilitas", "type" => "expense", "color" => "#06b6d4"],
            ["name" => "Biaya Lain-lain", "type" => "expense", "color" => "#6b7280"],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info("10 kategori berhasil dibuat.");
    }
}