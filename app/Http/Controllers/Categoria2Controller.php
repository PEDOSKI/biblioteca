<?php

namespace App\Http\Controllers;
use App\Models\Categoria2;
use Illuminate\Http\Request;

class Categoria2Controller extends Controller
{
    public function index()
    {
        $categorias = Categoria2::all();

        return view('categoria2.index',
        compact('categorias'));
    }

    public function create()
    {
        return view('categoria2.create');
    }

    public function store(Request $request)
    {
        Categoria2::create($request->all());

        return redirect()->route('categoria2.index');
    }

    public function show(Categoria2 $categoria2)
    {
        return view('categoria2.show',
        compact('categoria2'));
    }

    public function edit(Categoria2 $categoria2)
    {
        return view('categoria2.edit',
        compact('categoria2'));
    }

    public function update(Request $request,
    Categoria2 $categoria2)
    {
        $categoria2->update($request->all());

        return redirect()->route('categoria2.index');
    }

    public function destroy(Categoria2 $categoria2)
    {
        $categoria2->delete();

        return redirect()->route('categoria2.index');
    }
}