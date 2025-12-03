<?php

namespace App\Exports;

use App\Models\Scholarship;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ScholarshipExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $rowNumber = 0;
    public function collection()
    {
        return Scholarship::all();
    }

    public function headings(): array
    {
        return ['No', 'Nama Beasiswa', 'Kategori', 'Timeline'];
    }

    public function map($scholarship): array
    {
        return [
            ++$this->rowNumber,
            $scholarship->name,
            $scholarship->category,
            $scholarship->timeline
        ];
    }
}
