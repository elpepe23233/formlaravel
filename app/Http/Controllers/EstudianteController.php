<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;

class EstudianteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
          $estudiantes = Estudiante::all();
        
    $ciudades = $estudiantes->pluck('ciudad');
    $santodomingos = $estudiantes->where('ciudad', 'Santo Domingo')->count();
    $buenosaires = $estudiantes->where('ciudad', 'Buenos Aires')->count();
    $uganda = $estudiantes->where('ciudad', 'Uganda')-> count();
    $monterrey = $estudiantes->where('ciudad', 'Monterrey')-> count();



    return view('estudiantes.index', compact('estudiantes',  'ciudades', 'santodomingos', 'buenosaires', 'uganda', 'monterrey'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('estudiantes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $estudiantes = new Estudiante();
        $estudiantes->nombre = $request->input('nombre');
        $estudiantes->edad = $request->input('edad');
        $estudiantes->promedio = $request->input('promedio');
        $estudiantes->ciudad = $request->input('ciudad');
        $estudiantes->save();
        return redirect()->route('estudiantes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $estudiante = Estudiante::findOrFail($id);
return view('estudiantes.edit', compact('estudiante'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
                $request->validate([
            'nombre' => 'required|string|max:255',
            'edad' => 'required|integer',
            'promedio' => 'required|numeric',
            'ciudad' => 'required|string|max:255',
        ]);
        $estudiante = Estudiante::findOrFail($id);
        $estudiante->nombre = $request->input('nombre');
        $estudiante->edad = $request->input('edad');
        $estudiante->promedio = $request->input('promedio');
        $estudiante->ciudad = $request->input('ciudad');
        $estudiante->save();
        return redirect()->route('estudiantes.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
