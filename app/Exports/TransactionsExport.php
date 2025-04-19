<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Sale::with(['customer', 'staff'])->get();
    }

    public function headings(): array
    {
        return [
            'Transaction ID',
            'Date',
            'Customer Name',
            'Customer Type',
            'Total Price',
            'Points Used',
            'Points Earned',
            'Cashier',
        ];
    }

    public function map($sale): array
    {
        return [
            '#' . $sale->id,
            $sale->created_at->format('d/m/Y H:i:s'),
            $sale->customer ? $sale->customer->name : 'Non-Member',
            $sale->customer ? 'Member' : 'Non-Member',
            'Rp ' . number_format($sale->total_price, 0, ',', '.'),
            $sale->point_used ?? 0,
            $sale->poin,
            $sale->staff->name,
        ];
    }
}