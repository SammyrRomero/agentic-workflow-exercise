<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BirthdaysExport implements FromCollection, WithHeadings, WithMapping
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
            'Full Name',
            'PSCA Number',
            'Birth Date',
            'Contact Number',
        ];
    }

    public function map($row): array
    {
        return [
            $row['full_name'],
            $row['psca_number'],
            $row['birthdate'],
            $row['contact_number'],
        ];
    }
}
