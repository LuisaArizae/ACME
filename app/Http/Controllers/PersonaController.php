<?php

// app/Http/Controllers/PersonaController.php

namespace App\Http\Controllers;

use App\Models\Persona;
use Illuminate\Http\Request;

class PersonaController extends Controller
{
    public function index()
    {
        $personas = Persona::all();
        return view('personas.index', compact('personas'));
    }

    public function create()
    {
        return view('personas.create');
    }

public function store(Request $request)
{
    $request->validate([
        'cedula' => 'required|numeric',
        'primer_nombre' => 'required|string',
        'apellidos' => 'required|string',
        'direccion' => 'required|string',
        'telefono' => 'required|string',
        'ciudad' => 'required|string',
        'tipo_persona' => 'required|string',
        'estado' => 'required|boolean',
    ]);

    Persona::create([
        'cedula' => $request->cedula,
        'primer_nombre' => $request->primer_nombre,
        'segundo_nombre' => $request->segundo_nombre,
        'apellidos' => $request->apellidos,
        'direccion' => $request->direccion,
        'telefono' => $request->telefono,
        'ciudad' => $request->ciudad,
        'tipo_persona' => $request->tipo_persona, 
        'estado' => $request->estado,
    ]);

    return redirect()->route('personas.index')->with('success', 'Persona creada correctamente');
}


    public function edit(Persona $persona)
    {
        return view('personas.edit', compact('persona'));
    }

    public function update(Request $request, Persona $persona)
    {
        $request->validate([
            'cedula' => 'required|unique:personas,cedula,' . $persona->id,
            'primer_nombre' => 'required',
            'apellidos' => 'required',
            'direccion' => 'required',
            'telefono' => 'required',
            'ciudad' => 'required',
            'tipo_persona' => 'required|string',
            'estado' => 'required|boolean',

        ]);

        $persona->update($request->all());
        return redirect()->route('personas.index')->with('success', 'Persona actualizada correctamente.');
    }

    public function destroy(Persona $persona)
    {
        $persona->delete();
        return redirect()->route('personas.index')->with('success', 'Persona eliminada.');
    }
}
