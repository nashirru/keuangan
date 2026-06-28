<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = Account::pluck("id", "name");
        $categories = Category::pluck("id", "name");

        $transactions = [
            // === APRIL 2026 ===
            ["type" => "income", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Penjualan"], "amount" => 45000000, "description" => "Penjualan produk A - PT Maju Jaya", "date" => "2026-04-02"],
            ["type" => "income", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Pendapatan Jasa"], "amount" => 15000000, "description" => "Jasa konsultasi - CV Sukses Makmur", "date" => "2026-04-05"],
            ["type" => "income", "account_id" => $accounts["Kas Tunai"], "category_id" => $categories["Penjualan"], "amount" => 5000000, "description" => "Penjualan tunai produk B", "date" => "2026-04-07"],
            ["type" => "income", "account_id" => $accounts["Bank Mandiri"], "category_id" => $categories["Pendapatan Lain-lain"], "amount" => 2500000, "description" => "Bunga deposito", "date" => "2026-04-10"],
            ["type" => "income", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Penjualan"], "amount" => 32000000, "description" => "Penjualan produk C - Toko ABC", "date" => "2026-04-14"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Gaji Karyawan"], "amount" => 35000000, "description" => "Gaji karyawan bulan April 2026", "date" => "2026-04-01"],
            ["type" => "expense", "account_id" => $accounts["Kas Tunai"], "category_id" => $categories["Operasional"], "amount" => 1500000, "description" => "Beli ATK dan perlengkapan kantor", "date" => "2026-04-03"],
            ["type" => "expense", "account_id" => $accounts["Bank Mandiri"], "category_id" => $categories["Transportasi"], "amount" => 2500000, "description" => "Biaya pengiriman barang ke Surabaya", "date" => "2026-04-08"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Marketing"], "amount" => 5000000, "description" => "Iklan Google Ads April 2026", "date" => "2026-04-12"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Utilitas"], "amount" => 1800000, "description" => "Listrik dan internet April 2026", "date" => "2026-04-15"],
            ["type" => "expense", "account_id" => $accounts["Kas Tunai"], "category_id" => $categories["Operasional"], "amount" => 750000, "description" => "Konsumsi rapat mingguan", "date" => "2026-04-17"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Biaya Lain-lain"], "amount" => 350000, "description" => "Biaya admin bank", "date" => "2026-04-20"],
            ["type" => "transfer", "account_id" => $accounts["Bank BCA"], "category_id" => null, "amount" => 5000000, "description" => "Tarik tunai untuk kas operasional", "date" => "2026-04-06"],

            // === MAY 2026 ===
            ["type" => "income", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Penjualan"], "amount" => 52000000, "description" => "Penjualan produk A & B - PT Maju Jaya", "date" => "2026-05-03"],
            ["type" => "income", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Pendapatan Jasa"], "amount" => 18000000, "description" => "Jasa konsultasi - PT Sejahtera", "date" => "2026-05-07"],
            ["type" => "income", "account_id" => $accounts["Kas Tunai"], "category_id" => $categories["Penjualan"], "amount" => 7500000, "description" => "Penjualan tunai produk D", "date" => "2026-05-10"],
            ["type" => "income", "account_id" => $accounts["Bank BRI"], "category_id" => $categories["Penjualan"], "amount" => 28000000, "description" => "Penjualan produk C - PT Makmur Abadi", "date" => "2026-05-12"],
            ["type" => "income", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Investasi"], "amount" => 10000000, "description" => "Dividen saham tahunan", "date" => "2026-05-15"],
            ["type" => "income", "account_id" => $accounts["Bank Mandiri"], "category_id" => $categories["Pendapatan Lain-lain"], "amount" => 3000000, "description" => "Bunga deposito", "date" => "2026-05-10"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Gaji Karyawan"], "amount" => 35000000, "description" => "Gaji karyawan bulan Mei 2026", "date" => "2026-05-01"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Marketing"], "amount" => 7500000, "description" => "Iklan Facebook & Instagram Mei 2026", "date" => "2026-05-04"],
            ["type" => "expense", "account_id" => $accounts["Kas Tunai"], "category_id" => $categories["Operasional"], "amount" => 2200000, "description" => "Beli perlengkapan kantor", "date" => "2026-05-06"],
            ["type" => "expense", "account_id" => $accounts["Bank Mandiri"], "category_id" => $categories["Transportasi"], "amount" => 3500000, "description" => "Pengiriman barang ke Bali", "date" => "2026-05-11"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Utilitas"], "amount" => 1950000, "description" => "Listrik dan internet Mei 2026", "date" => "2026-05-14"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Operasional"], "amount" => 5000000, "description" => "Sewa gedung bulan Mei 2026", "date" => "2026-05-05"],
            ["type" => "expense", "account_id" => $accounts["Kas Tunai"], "category_id" => $categories["Biaya Lain-lain"], "amount" => 500000, "description" => "Donasi sosial", "date" => "2026-05-20"],
            ["type" => "transfer", "account_id" => $accounts["Bank BCA"], "category_id" => null, "amount" => 3000000, "description" => "Isi ulang kas tunai", "date" => "2026-05-08"],

            // === JUNE 2026 ===
            ["type" => "income", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Penjualan"], "amount" => 60000000, "description" => "Penjualan bulk produk A - PT Maju Jaya", "date" => "2026-06-02"],
            ["type" => "income", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Pendapatan Jasa"], "amount" => 12000000, "description" => "Jasa konsultasi - CV Berkah", "date" => "2026-06-06"],
            ["type" => "income", "account_id" => $accounts["Kas Tunai"], "category_id" => $categories["Penjualan"], "amount" => 4500000, "description" => "Penjualan tunai produk E", "date" => "2026-06-08"],
            ["type" => "income", "account_id" => $accounts["Bank BRI"], "category_id" => $categories["Penjualan"], "amount" => 33000000, "description" => "Penjualan produk B - PT Jaya Abadi", "date" => "2026-06-10"],
            ["type" => "income", "account_id" => $accounts["Bank Mandiri"], "category_id" => $categories["Pendapatan Lain-lain"], "amount" => 2750000, "description" => "Bunga deposito", "date" => "2026-06-10"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Gaji Karyawan"], "amount" => 35000000, "description" => "Gaji karyawan bulan Juni 2026", "date" => "2026-06-01"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Marketing"], "amount" => 6000000, "description" => "Iklan Google Ads Juni 2026", "date" => "2026-06-03"],
            ["type" => "expense", "account_id" => $accounts["Kas Tunai"], "category_id" => $categories["Operasional"], "amount" => 1800000, "description" => "Beli ATK dan perlengkapan", "date" => "2026-06-05"],
            ["type" => "expense", "account_id" => $accounts["Bank Mandiri"], "category_id" => $categories["Transportasi"], "amount" => 4200000, "description" => "Pengiriman barang ke Makassar", "date" => "2026-06-09"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Utilitas"], "amount" => 2000000, "description" => "Listrik dan internet Juni 2026", "date" => "2026-06-12"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Operasional"], "amount" => 5000000, "description" => "Sewa gedung bulan Juni 2026", "date" => "2026-06-05"],
            ["type" => "expense", "account_id" => $accounts["Kas Tunai"], "category_id" => $categories["Biaya Lain-lain"], "amount" => 850000, "description" => "Biaya kebersihan dan keamanan", "date" => "2026-06-15"],
            ["type" => "expense", "account_id" => $accounts["Bank BCA"], "category_id" => $categories["Operasional"], "amount" => 3500000, "description" => "Pembelian lisensi software", "date" => "2026-06-13"],
            ["type" => "transfer", "account_id" => $accounts["Bank BCA"], "category_id" => null, "amount" => 4000000, "description" => "Isi ulang kas tunai", "date" => "2026-06-07"],
        ];

        foreach ($transactions as $tx) {
            Transaction::create($tx);
        }

        $this->command->info(count($transactions) . " transaksi berhasil dibuat.");
    }
}