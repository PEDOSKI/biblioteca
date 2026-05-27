<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Alumno;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('alumno')->get();
        return view('pedidos.index', compact('pedidos'));
    }

    public function create()
    {
        $alumnos = Alumno::all();
        return view('pedidos.create', compact('alumnos'));
    }

    public function store(Request $request)
    {
        Pedido::create($request->all());
        return redirect()->route('pedidos.index');
    }

    public function show(Pedido $pedido)
    {
        return view('pedidos.show', compact('pedido'));
    }

    public function edit(Pedido $pedido)
    {
        $alumnos = Alumno::all();
        return view('pedidos.edit', compact('pedido', 'alumnos'));
    }

    public function update(Request $request, Pedido $pedido)
    {
        $pedido->update($request->all());
        return redirect()->route('pedidos.index');
    }

    public function destroy(Pedido $pedido)
    {
        $pedido->delete();
        return redirect()->route('pedidos.index');
    }

    
}