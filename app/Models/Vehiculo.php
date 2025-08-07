<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Exports\InformeExport;
use Maatwebsite\Excel\Facades\Excel;

class Vehiculo extends Model
{
    use HasFactory;

    protected $fillable = [
        'placa',
        'color',
        'marca',
        'tipo_vehiculo',
    ];

   public function personas()
{
    return $this->belongsToMany(Persona::class, 'persona_vehiculo')
                ->withPivot('tipo');
}


    public function propietarios()
    {
        return $this->personas()->wherePivot('tipo', 'propietario');
    }

    public function conductores()
    {
        return $this->personas()->wherePivot('tipo', 'conductor');
    }

    public function exportInforme()
    {
        return Excel::download(new InformeExport, 'informe_vehiculos.xlsx');
    }

}