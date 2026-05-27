<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Categoria2;
use Illuminate\Http\Request;

class LibroController extends Controller
{
    public function index()
    {
        $libros = Libro::with('categoria')->get();

        return view('libros.index',
        compact('libros'));
    }

    public function create()
    {
        $categorias = Categoria2::all();

        return view('libros.create',
        compact('categorias'));
    }

    public function store(Request $request)
    {
        $datos = $request->all();

        if($request->hasFile('imagen'))
        {
            $imagen = $request->file('imagen')
                          ->store('libros','public');

            $datos['imagen'] = $imagen;
        }

        Libro::create($datos);

        return redirect()->route('libros.index')
        ->with('success', 'Libro guardado correctamente');
    }

    public function show(Libro $libro)
    {
        return view('libros.show',
        compact('libro'));
    }

    public function edit(Libro $libro)
    {
        $categorias = Categoria2::all();

        return view('libros.edit',
        compact('libro','categorias'));
    }

    public function update(Request $request, Libro $libro)
    {
        $datos = $request->all();

        if($request->hasFile('imagen'))
        {
            $imagen = $request->file('imagen')
                          ->store('libros','public');

            $datos['imagen'] = $imagen;
        }

        $libro->update($datos);

        return redirect()->route('libros.index')
        ->with('success', 'Libro actualizado correctamente');
    }

    public function destroy(Libro $libro)
    {
        $libro->delete();

        return redirect()->route('libros.index')
        ->with('success', 'Libro eliminado correctamente');
    }
}
