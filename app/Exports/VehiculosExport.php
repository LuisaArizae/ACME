<?php

namespace App\Exports;

use App\Models\Vehiculo;
use Maatwebsite\Excel\Concerns\FromCollection;

class VehiculosExport implements FromCollection
{
    public function collection()
    {
        return Vehiculo::all();
    }
}
