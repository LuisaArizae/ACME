@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Lista de Vehículos</h1>

    <div class="d-flex justify-content-start gap-2 mb-4">
        <a href="{{ route('vehiculos.create') }}" class="btn btn-outline-primary">
            <i class="fas fa-plus me-1"></i> Registrar Vehículo
        </a>

        <a href="{{ route('vehiculos.export.csv') }}" class="btn btn-outline-success">
            <i class="fas fa-file-csv me-1"></i> Exportar CSV
        </a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Placa</th>
                <th>Color</th>
                <th>Marca</th>
                <th>Tipo</th>
                <th>Propietario</th>
                <th>Conductores</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($vehiculos as $vehiculo)
                <tr>
                    <td>{{ $vehiculo->placa }}</td>
                    <td>{{ $vehiculo->color }}</td>
                    <td>{{ $vehiculo->marca }}</td>
                    <td>{{ ucfirst($vehiculo->tipo_vehiculo) }}</td>
                    <td>
                        @foreach($vehiculo->personas->where('pivot.tipo', 'propietario') as $propietario)
                            {{ $propietario->primer_nombre }} {{ $propietario->apellidos }}<br>
                        @endforeach
                    </td>
                    <td>
                        @foreach($vehiculo->personas->where('pivot.tipo', 'conductor') as $conductor)
                            {{ $conductor->primer_nombre }} {{ $conductor->apellidos }}<br>
                        @endforeach
                    </td>
                  <td>
    <a href="{{ route('vehiculos.edit', $vehiculo) }}" class="btn btn-sm btn-warning">Editar</a>
    
    <form action="{{ route('vehiculos.destroy', $vehiculo) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-danger" onclick="return confirm('¿Estás segura de eliminar este vehículo?')">
            Eliminar
        </button>
    </form>
</td>

                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
