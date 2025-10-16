@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Editar Estudiante</h4>

    <form method="POST" action="{{ route('estudiantes.update', $estudiante->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" value="{{ $estudiante->nombre }}" required>
        </div>

        <div class="mb-3">
            <label for="edad" class="form-label">Edad</label>
            <input type="text" class="form-control" id="edad" name="edad" value="{{ $estudiante->edad }}" required>
        </div>

        <div class="mb-3">
            <label for="promedio" class="form-label">Promedio</label>
            <input type="text" class="form-control" id="promedio" name="promedio" value="{{ $estudiante->promedio }}" required>
        </div>

        <div class="mb-3">
            <label for="ciudad" class="form-label">Ciudad</label>
            <input type="text" class="form-control" id="ciudad" name="ciudad" value="{{ $estudiante->ciudad }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('estudiantes.index') }}" class="btn btn-danger">Cancelar</a>
    </form>
</div>
@endsection
