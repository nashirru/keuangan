<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CashflowExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $transactions;
    protected $summary;

    public function __construct($transactions, $summary)
    {
        $this->transactions = $transactions;
        $this->summary = $summary;
    }

    public function collection()
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return [
            ['Laporan Arus Kas'],
            ['Periode:', $this->summary['period']],
            [],
            ['Tanggal', 'Tipe', 'Kategori', 'Akun', 'Keterangan', 'Jumlah']
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->date ? $transaction->date->format('d/m/Y') : '-',
            $transaction->type === 'income' ? 'Pemasukan' : ($transaction->type === 'expense' ? 'Pengeluaran' : 'Transfer'),
            $transaction->category?->name ?? 'Tanpa Kategori',
            $transaction->account?->name ?? '-',
            $transaction->description ?? '-',
            (float) $transaction->amount
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:F1');
        
        $lastRow = $sheet->getHighestRow();
        $totalInRow = $lastRow + 2;
        $totalOutRow = $totalInRow + 1;
        $balanceRow = $totalOutRow + 1;

        $sheet->setCellValue("E{$totalInRow}", "Total Masuk:");
        $sheet->setCellValue("F{$totalInRow}", $this->summary['total_income']);

        $sheet->setCellValue("E{$totalOutRow}", "Total Keluar:");
        $sheet->setCellValue("F{$totalOutRow}", $this->summary['total_expense']);

        $sheet->setCellValue("E{$balanceRow}", "Saldo:");
        $sheet->setCellValue("F{$balanceRow}", $this->summary['balance']);

        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true]],
            "E{$totalInRow}:F{$balanceRow}" => ['font' => ['bold' => true]],
        ];
    }
}
