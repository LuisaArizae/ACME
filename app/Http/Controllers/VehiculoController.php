<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use App\Models\Persona;
use Illuminate\Http\Request;

use OpenSpout\Writer\Common\Creator\WriterEntityFactory;
use OpenSpout\Common\Entity\Row;


class VehiculoController extends Controller
{
    public function index()
    {
        $vehiculos = Vehiculo::with('personas')->get();
        return view('vehiculos.index', compact('vehiculos'));
    }

    public function create()
    {
        $personas = Persona::where('estado', true)->get();
        return view('vehiculos.create', compact('personas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'placa' => 'required|unique:vehiculos',
            'color' => 'required',
            'marca' => 'required',
            'tipo_vehiculo' => 'required|in:particular,publico',
            'propietario_id' => 'required|exists:personas,id',
            'conductor_ids' => 'required|array',
            'conductor_ids.*' => 'exists:personas,id',
        ]);

        $vehiculo = Vehiculo::create($request->only(['placa', 'color', 'marca', 'tipo_vehiculo']));

        // Asociar propietario
        $vehiculo->personas()->attach($request->propietario_id, ['tipo' => 'propietario']);

        // Asociar conductores
        foreach ($request->conductor_ids as $conductor_id) {
            $vehiculo->personas()->attach($conductor_id, ['tipo' => 'conductor']);
        }

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo registrado correctamente.');
    }
  
    public function edit(Vehiculo $vehiculo)
{
    $personas = Persona::where('estado', true)->get();

    $propietario_id = $vehiculo->personas()
        ->wherePivot('tipo', 'propietario')
        ->pluck('personas.id')
        ->first();

    $conductor_ids = $vehiculo->personas()
        ->wherePivot('tipo', 'conductor')
        ->pluck('personas.id')
        ->toArray();

    return view('vehiculos.edit', compact('vehiculo', 'personas', 'propietario_id', 'conductor_ids'));
}

public function update(Request $request, Vehiculo $vehiculo)
{
    $request->validate([
        'placa' => 'required|unique:vehiculos,placa,' . $vehiculo->id,
        'color' => 'required',
        'marca' => 'required',
        'tipo_vehiculo' => 'required|in:particular,publico',
        'propietario_id' => 'required|exists:personas,id',
        'conductor_ids' => 'required|array',
        'conductor_ids.*' => 'exists:personas,id',
    ]);

    $vehiculo->update($request->only(['placa', 'color', 'marca', 'tipo_vehiculo']));

    // Eliminar relaciones anteriores
    $vehiculo->personas()->detach();

    // Re-asociar propietario
    $vehiculo->personas()->attach($request->propietario_id, ['tipo' => 'propietario']);

    // Re-asociar conductores
    foreach ($request->conductor_ids as $conductor_id) {
        $vehiculo->personas()->attach($conductor_id, ['tipo' => 'conductor']);
    }

    return redirect()->route('vehiculos.index')->with('success', 'Vehículo actualizado correctamente.');
}

    public function destroy(Vehiculo $vehiculo)
    {
        $vehiculo->personas()->detach();
        $vehiculo->delete();

        return redirect()->route('vehiculos.index')->with('success', 'Vehículo eliminado correctamente.');
    }


    public function conductor()
    {
        return $this->belongsTo(Persona::class, 'conductor_id');
    }

    public function propietario()
    {
        return $this->belongsTo(Persona::class, 'propietario_id');
    }





public function export()
{
    $vehiculos = Vehiculo::all();

    $writer = WriterEntityFactory::createXLSXWriter();
    $writer->openToBrowser("vehiculos.xlsx");

    // Encabezados
    $writer->addRow(WriterEntityFactory::createRowFromArray(['ID', 'Placa', 'Marca', 'Color']));

    // Datos
    foreach ($vehiculos as $vehiculo) {
        $writer->addRow(WriterEntityFactory::createRowFromArray([
            $vehiculo->id,
            $vehiculo->placa,
            $vehiculo->marca,
            $vehiculo->color
        ]));
    }

    $writer->close();
}

public function exportCSV()
{
    $vehiculos = Vehiculo::all();
    $filename = "vehiculos.csv";

    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
    ];

    $callback = function () use ($vehiculos) {
        $handle = fopen('php://output', 'w');
        fputcsv($handle, ['ID', 'Placa', 'Marca', 'Color']);

        foreach ($vehiculos as $v) {
            fputcsv($handle, [$v->id, $v->placa, $v->marca, $v->color]);
        }

        fclose($handle);
    };

    return response()->stream($callback, 200, $headers);
}


}
