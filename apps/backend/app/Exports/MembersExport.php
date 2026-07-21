<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MembersExport implements FromCollection, WithHeadings, WithMapping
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
            'PhilSys #',
            'RRN',
            'Status',
            'Birth Date',
            'Contact Number',
            'Address',
            'Gender',
            'Age',
        ];
    }

    public function map($row): array
    {
        return [
            $row['full_name'],
            $row['psca_number'],
            $row['philsys_number'] ?? '—',
            $row['rrn'] ?? '—',
            ucfirst($row['status']),
            $row['birthdate'],
            $row['contact_number'],
            $row['address'],
            $row['gender'],
            $row['age'],
        ];
    }
}
