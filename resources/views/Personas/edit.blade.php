@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-light">
            <h4 class="mb-0">Editar Persona</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('personas.update', $persona->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="cedula" class="form-label">Cédula</label>
                    <input type="text" name="cedula" class="form-control" value="{{ old('cedula', $persona->cedula) }}" required>
                </div>

                <div class="mb-3">
                    <label for="primer_nombre" class="form-label">Primer Nombre</label>
                    <input type="text" name="primer_nombre" class="form-control" value="{{ old('primer_nombre', $persona->primer_nombre) }}" required>
                </div>

                <div class="mb-3">
                    <label for="apellidos" class="form-label">Apellidos</label>
                    <input type="text" name="apellidos" class="form-control" value="{{ old('apellidos', $persona->apellidos) }}" required>
                </div>

                <div class="mb-3">
                    <label for="direccion" class="form-label">Dirección</label>
                    <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $persona->direccion) }}" required>
                </div>

                <div class="mb-3">
                    <label for="telefono" class="form-label">Teléfono</label>
                    <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $persona->telefono) }}" required>
                </div>

                <div class="mb-3">
                    <label for="ciudad" class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" class="form-control" value="{{ old('ciudad', $persona->ciudad) }}" required>
                </div>

                <div class="mb-3">
                    <label for="tipo_persona" class="form-label">Tipo de Persona</label>
                    <select name="tipo_persona" class="form-select" required>
                        <option value="Propietario" {{ old('tipo_persona', $persona->tipo_persona) == 'Propietario' ? 'selected' : '' }}>Propietario</option>
                        <option value="Conductor" {{ old('tipo_persona', $persona->tipo_persona) == 'Conductor' ? 'selected' : '' }}>Conductor</option>
                        <option value="Ambos" {{ old('tipo_persona', $persona->tipo_persona) == 'Ambos' ? 'selected' : '' }}>Ambos</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="1" {{ old('estado', $persona->estado) == 1 ? 'selected' : '' }}>Activo</option>
                        <option value="0" {{ old('estado', $persona->estado) == 0 ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('personas.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
</div>
@endsection
