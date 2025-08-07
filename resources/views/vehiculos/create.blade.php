@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formularios/estilos.css') }}">

<div class="card-body">
         
      <h3 class="  mt-20">Nuevo Vehículo</h3>

 
    <form action="{{ route('vehiculos.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Placa</label>
                    <input type="text" name="placa" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Color</label>
                    <input type="text" name="color" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Marca</label>
                    <input type="text" name="marca" class="form-control" required>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Tipo de Vehículo</label>
                    <select name="tipo_vehiculo" class="form-select" required>
                        <option value="">Seleccione tipo</option>
                        <option value="particular">Particular</option>
                        <option value="publico">Público</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Propietario</label>
                    <select name="propietario_id" class="form-select" required>
                        <option value="">Seleccione un propietario</option>
                        @foreach($personas->where('tipo_persona', 'propietario') as $persona)
                            <option value="{{ $persona->id }}">{{ $persona->primer_nombre }} {{ $persona->apellidos }} ({{ $persona->cedula }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Conductores</label>
                    <select name="conductor_ids[]" class="form-select" multiple required>
                        @foreach($personas->where('tipo_persona', 'conductor') as $persona)
                            <option value="{{ $persona->id }}">{{ $persona->primer_nombre }} {{ $persona->apellidos }} ({{ $persona->cedula }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-warning w-100 fw-bold mt-3"> Guardar Vehículo</button>
    </form>
</div>
@endsection
