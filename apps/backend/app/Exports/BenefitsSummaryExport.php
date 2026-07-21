<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BenefitsSummaryExport implements FromCollection, WithHeadings, WithMapping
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
            'Benefit Type',
            'Count',
            'Total Amount',
        ];
    }

    public function map($row): array
    {
        return [
            $row['benefit_type'],
            $row['count'],
            $row['total'],
        ];
    }
}
