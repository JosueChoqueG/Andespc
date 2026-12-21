<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Models\Modelo;
use Illuminate\Http\Request;

class ModeloController extends Controller
{
    public function index()
    {
        $modelos = Modelo::with('marca')->get();
        $marcas = Marca::orderBy('nombre_marca')->get();
        return view('admin.modelos.index', compact('modelos', 'marcas'));
    }

    public function create()
    {
        $marcas = Marca::all();
        return view('admin.modelos.create', compact('marcas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_modelo' => 'required|string|max:100',
            'marca_id' => 'required|exists:marcas,id',
        ]);

        Modelo::create($validated);

        return redirect()->route('modelos.index')
            ->with('success', 'Modelo creado correctamente.');
    }

    public function show(Modelo $modelo)
    {
        $modelo->load('marca');
        return view('admin.modelos.show', compact('modelo'));
    }

    public function edit(Modelo $modelo)
    {
        $marcas = Marca::all();
        return view('admin.modelos.edit', compact('modelo', 'marcas'));
    }

    public function update(Request $request, Modelo $modelo)
    {
        $validated = $request->validate([
            'nombre_modelo' => 'required|string|max:100',
            'marca_id' => 'required|exists:marcas,id',
        ]);
        
        $modelo->update($validated);

        return redirect()->route('modelos.index')
            ->with('success', 'Modelo actualizado correctamente.');
    }

    public function destroy(Modelo $modelo)
    {
        $modelo->delete();

        return redirect()->route('modelos.index')
            ->with('success', 'Modelo eliminado correctamente.');
    }
}

