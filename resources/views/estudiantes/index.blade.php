@extends('layouts.app') @section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __("Dashboard") }}</div>

                <div class="card-body">
                    <h4>Nomina de Estudiantes</h4>
                    <div>
                        <a href="{{ route('estudiantes.create') }}" class="btn btn-primary ">Agregar Estudiante</a>
                        
                    </div>
                    
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NOMBRE</th>
                                <th>EDAD</th>
                                <th>PROMEDIO</th>
                                <th>CIUDAD</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($estudiantes as $estudiante)
                            <tr>
                                <td>{{ $estudiante->id }}</td>
                                <td>{{ $estudiante->nombre }}</td>
                                <td>{{ $estudiante->edad }}</td>
                                <td>{{ $estudiante->promedio }}</td>
                                <td>{{ $estudiante->ciudad }}</td>
                                  <td>
                    <a href="{{ route('estudiantes.edit', $estudiante->id) }}" class="btn btn-warning btn-sm">Editar</a>
                    
                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
             

    <h4>Gráfica de sedes</h4>
    <canvas id="graficaPromedios" width="600" height="300"></canvas>
</div>

Script de Chart.js 
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('graficaPromedios').getContext('2d');

    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels:  ['Santo Domingo', 'Buenos Aires', 'Uganda', 'Monterrey'],
            datasets: [{
                label: 'Grafica de estudiantes por ciudad',
                data: [{{ $santodomingos }}, {{ $buenosaires }}, {{ $uganda }}, {{ $monterrey }}],
                backgroundColor: 'rgba(75, 192, 192, 0.5)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    suggestedMax: 10
                }
            }
        }
    });
</script>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
