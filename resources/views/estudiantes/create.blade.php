@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Dashboard</div>

                <div class="card-body">
                    <h4>Formulario para crear Estudiante</h4>
                    <form method="POST" action="{{ route('estudiantes.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>

                        <div class="mb-3">
                            <label for="edad" class="form-label">Edad</label>
                            <input type="text" class="form-control" id="edad" name="edad" required>
                        </div>

                        <div class="mb-3">
                            <label for="promedio" class="form-label">Promedio</label>
                            <input type="text" class="form-control" id="promedio" name="promedio" required>
                        </div>
                        <div class="mb-3">
                            <label for="ciudad" class="form-label">Ciudad</label>
                            <input type="text" class="form-control" id="ciudad" name="ciudad" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Guardar</button>
                        <a class="btn btn-danger" href="{{ route('estudiantes.index') }}">Cancelar</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
