<?php

namespace App\Exports;

use App\Models\Registrant;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RegistrantsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Registrant::with(['user', 'scholarship'])->get()->map(function($r){
            return [
                'Nama' => $r->user->name ?? '-',
                'Email' => $r->user->email ?? '-',
                'Beasiswa' => $r->scholarship->name ?? '-',
                'Status' => $r->status,
                'Tanggal Daftar' => $r->created_at,
            ];
        });
    }

    public function headings(): array
    {
        return ['Nama', 'Email', 'Beasiswa', 'Status', 'Tanggal Daftar'];
    }
}
