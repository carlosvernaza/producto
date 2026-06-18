<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::all();
        return view('producto.index', compact('productos'));
    }

    public function create()
    {
        return view('producto.create');
    }

    public function store(Request $request)
    {
        Producto::create($request->all());

        return redirect()->route('producto.index');
    }

    public function edit(string $id)
    {
        return Producto::findOrFail($id);
    }

    public function update(Request $request, string $id)
    {
        $producto = Producto::findOrFail($id);

        $producto->update($request->all());

        return redirect()->route('producto.index');
    }

    public function destroy(string $id)
    {
        Producto::destroy($id);

        return redirect()->route('producto.index');
    }
}