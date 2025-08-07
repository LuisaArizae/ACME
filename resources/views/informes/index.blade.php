@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Informe de Vehículos</h3>
   
<a href="{{ route('informes.export.csv') }}" class="btn btn-success mb-3">
    Exportar Informe a CSV
</a>


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Placa</th>
                <th>Marca</th>
                <th>Conductor</th>
                <th>Propietario</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($datos as $item)
                <tr>
                    <td>{{ $item->placa }}</td>
                    <td>{{ $item->marca }}</td>
                    <td>{{ $item->nombre_conductor ?? 'No asignado' }}</td>
                    <td>{{ $item->nombre_propietario ?? 'No asignado' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
