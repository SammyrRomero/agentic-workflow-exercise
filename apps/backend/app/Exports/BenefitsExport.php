<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BenefitsExport implements FromCollection, WithHeadings, WithMapping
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
            'Benefit Type',
            'Amount',
            'Release Date',
            'Remarks',
        ];
    }

    public function map($row): array
    {
        return [
            $row['member_name'],
            $row['psca_number'],
            $row['benefit_type'],
            $row['amount'] ?? '',
            $row['release_date'],
            $row['remarks'] ?? '',
        ];
    }
}
