<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Carrera;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function index()
    {
        $alumnos = Alumno::with('carrera')->get();
        return view('alumnos.index', compact('alumnos'));
    }

    public function create()
    {
        $carreras = Carrera::all();
        return view('alumnos.create', compact('carreras'));
    }

    public function store(Request $request)
    {   
        $data = $request->validate([,
        ]);  
        
        if ($request->File('foto')) {
           
        }

        Alumno::create($data());
               
        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno.created');
    }

    public function show(Alumno $alumno)
    {
        return view('alumnos.show', compact('alumno'));
    }

    public function edit(Alumno $alumno)
    {
        $carreras = Carrera::all();
        return view('alumnos.edit', compact('alumno', 'carreras'));
    }

    public function update(Request $request, Alumno $alumno)
    {
        $data = $request->validate([
        ]);
        if ($request->File('foto')) {
           
        }

        $alumno->update($data);

        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno.updated');
    }

    public function destroy(Alumno $alumno)
    {
        $alumno->delete();
        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno.deleted');
    }
}