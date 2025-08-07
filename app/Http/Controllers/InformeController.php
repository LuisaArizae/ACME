<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehiculo;
use App\Models\Persona;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InformeExport;

class InformeController extends Controller
{
    public function index()
    {
        $datos = DB::table('vehiculos as v')
            ->leftJoin('persona_vehiculo as pv1', function($join) {
                $join->on('v.id', '=', 'pv1.vehiculo_id')
                     ->where('pv1.tipo', '=', 'conductor');
            })
            ->leftJoin('personas as conductor', 'pv1.persona_id', '=', 'conductor.id')

            ->leftJoin('persona_vehiculo as pv2', function($join) {
                $join->on('v.id', '=', 'pv2.vehiculo_id')
                     ->where('pv2.tipo', '=', 'propietario');
            })
            ->leftJoin('personas as propietario', 'pv2.persona_id', '=', 'propietario.id')

            ->select(
                'v.placa',
                'v.marca',
                DB::raw("CONCAT(conductor.primer_nombre, ' ', conductor.apellidos) as nombre_conductor"),
                DB::raw("CONCAT(propietario.primer_nombre, ' ', propietario.apellidos) as nombre_propietario")
            )
            ->get();

        return view('informes.index', compact('datos'));
    }

    
   public function exportCSV()
{
    $datos = DB::table('vehiculos as v')
        ->leftJoin('persona_vehiculo as pv1', function($join) {
            $join->on('v.id', '=', 'pv1.vehiculo_id')
                 ->where('pv1.tipo', '=', 'conductor');
        })
        ->leftJoin('personas as conductor', 'pv1.persona_id', '=', 'conductor.id')

        ->leftJoin('persona_vehiculo as pv2', function($join) {
            $join->on('v.id', '=', 'pv2.vehiculo_id')
                 ->where('pv2.tipo', '=', 'propietario');
        })
        ->leftJoin('personas as propietario', 'pv2.persona_id', '=', 'propietario.id')

        ->select(
            'v.placa',
            'v.marca',
            DB::raw("CONCAT(conductor.primer_nombre, ' ', conductor.apellidos) as nombre_conductor"),
            DB::raw("CONCAT(propietario.primer_nombre, ' ', propietario.apellidos) as nombre_propietario")
        )
        ->get();

    $filename = "informe_vehiculos.csv";

    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
    ];

    $callback = function () use ($datos) {
        $handle = fopen('php://output', 'w');
        fputcsv($handle, ['Placa', 'Marca', 'Conductor', 'Propietario']);

        foreach ($datos as $fila) {
            fputcsv($handle, [
                $fila->placa,
                $fila->marca,
                $fila->nombre_conductor,
                $fila->nombre_propietario
            ]);
        }

        fclose($handle);
    };

    return response()->stream($callback, 200, $headers);
}

}
