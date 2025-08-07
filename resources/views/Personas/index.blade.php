@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Personas</h1>
    <a href="{{ route('personas.create') }}" class="btn btn-primary mb-3">Nueva Persona</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Cédula</th>
                <th>Nombre completo</th>
                <th>Teléfono</th>
                <th>Ciudad</th>
                <th>Tipo persona</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personas as $persona)
                <tr>
                    <td>{{ $persona->cedula }}</td>
                    <td>{{ $persona->primer_nombre }} {{ $persona->segundo_nombre }} {{ $persona->apellidos }}</td>
                    <td>{{ $persona->telefono }}</td>
                    <td>{{ $persona->ciudad }}</td>
                    <td>{{ $persona->tipo_persona }}</td>
                    <td>{{ $persona->estado ? 'Activo' : 'Inactivo' }}</td>
                    <td>
                        <a href="{{ route('personas.edit', $persona->id) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('personas.destroy', $persona->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('¿Estás seguro de eliminar esta persona?')" class="btn btn-sm btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
