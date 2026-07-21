<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PaymentsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(
        private readonly Collection $data,
    ) {}

    public function collection(): Collection
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'Member Name',
            'PSCA Number',
            'Month',
            'Year',
            'Amount',
            'Receipt Number',
            'Recorded At',
        ];
    }

    public function map($row): array
    {
        return [
            $row['member_name'],
            $row['psca_number'],
            $row['payment_month'],
            $row['payment_year'],
            $row['amount'],
            $row['receipt_number'] ?? 'N/A',
            $row['recorded_at'] ?? '',
        ];
    }
}
