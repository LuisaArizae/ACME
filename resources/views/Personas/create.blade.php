@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formularios/estilos.css') }}">

<div class="container mt-5">
    <div class="card shadow w-100" style="max-width: 900px; margin: auto;">
        <div class="card-header text-center bg-light text-dark rounded-top border-bottom">
            <h3 class="mb-0">Crear Persona</h3>
        </div>

        <div class="card-body">
            <form action="{{ route('personas.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Cédula</label>
                            <input type="text" name="cedula" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Primer Nombre</label>
                            <input type="text" name="primer_nombre" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Segundo Nombre</label>
                            <input type="text" name="segundo_nombre" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Apellidos</label>
                            <input type="text" name="apellidos" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Dirección</label>
                            <input type="text" name="direccion" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ciudad</label>
                            <input type="text" name="ciudad" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo de Persona</label>
                            <select name="tipo_persona" class="form-select" required>
                                <option value="conductor">Conductor</option>
                                <option value="propietario">Propietario</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Estado</label>
                            <select name="estado" class="form-select">
                                <option value="1" selected>Activo</option>
                                <option value="0">Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold mt-3">Guardar Persona</button>
            </form>
        </div>
    </div>
</div>
@endsection
