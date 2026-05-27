<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Categoria; 

class CategoriaController extends Controller 
{
    //Listar en index.php
    public function index() {
        $categorias = Categoria::all();
        return view('categorias.index', compact('categorias'));
    }

    //Mostrar Formulario de Creación en Create.Blade.php
    public function create() { 
        return view('categorias.create'); 
    }

    //Guardar en Base de Datos todo los registros
    public function store(Request $request) {
        $request->validate(['nombre' => 'required']);
        Categoria::create($request->all());
        return redirect()->route('categorias.index');
    }

    //Cargar Datos para Editar en Edit.blade.php
    public function edit($id) {
        $categoria = Categoria::findOrFail($id);
        return view('categorias.edit', compact('categoria'));
    }

    //Actualizar en Base de Datos todo los registros en el formulario
    public function update(Request $request, $id) {
        $request->validate(['nombre' => 'required']);
        Categoria::findOrFail($id)->update($request->all());
        return redirect()->route('categorias.index');
    }
    
    //Eliminar un registro de la Base de Datos ejecutando el método delete() en el modelo Categoria
    public function destroy($id) {
        Categoria::findOrFail($id)->delete();
        return redirect()->route('categorias.index');
    }
}