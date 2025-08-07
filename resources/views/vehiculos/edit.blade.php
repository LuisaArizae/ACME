@extends('layouts.app')

@section('content')

<link rel="stylesheet" href="{{ asset('css/formularios/estilos.css') }}">

<div class="container mt-5">
    <h1 class="text-center mb-4">Editar Vehículo</h1>

    <form action="{{ route('vehiculos.update', $vehiculo) }}" method="POST">
        @csrf 
        @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="placa" class="form-label">Placa</label>
                    <input type="text" name="placa" id="placa" value="{{ $vehiculo->placa }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="marca" class="form-label">Marca</label>
                    <input type="text" name="marca" id="marca" value="{{ $vehiculo->marca }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="color" class="form-label">Color</label>
                    <input type="text" name="color" id="color" value="{{ $vehiculo->color }}" class="form-control" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="tipo_vehiculo" class="form-label">Tipo de Vehículo</label>
                    <select name="tipo_vehiculo" id="tipo_vehiculo" class="form-control" required>
                        <option value="particular" {{ $vehiculo->tipo_vehiculo === 'particular' ? 'selected' : '' }}>Particular</option>
                        <option value="publico" {{ $vehiculo->tipo_vehiculo === 'publico' ? 'selected' : '' }}>Público</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="propietario_id" class="form-label">Propietario</label>
                    <select name="propietario_id" id="propietario_id" class="form-control" required>
                        <option value="">Seleccione un propietario</option>
                        @foreach($personas->where('tipo_persona', 'propietario') as $persona)
                            <option value="{{ $persona->id }}" {{ $propietario_id == $persona->id ? 'selected' : '' }}>
                                {{ $persona->primer_nombre }} {{ $persona->apellidos }} ({{ $persona->cedula }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="conductor_ids" class="form-label">Conductores</label>
                    <select name="conductor_ids[]" id="conductor_ids" class="form-control" multiple required>
                        @foreach($personas->where('tipo_persona', 'conductor') as $persona)
                            <option value="{{ $persona->id }}" {{ in_array($persona->id, $conductor_ids) ? 'selected' : '' }}>
                                {{ $persona->primer_nombre }} {{ $persona->apellidos }} ({{ $persona->cedula }})
                            </option>
                        @endforeach
                    </select>
                    <small class="form-text text-muted">
                        Mantén presionada la tecla Ctrl (o Cmd en Mac) para seleccionar múltiples conductores.
                    </small>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <button type="submit" class="btn btn-warning">Actualizar Vehículo</button>
            <a href="{{ route('vehiculos.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

@endsection
