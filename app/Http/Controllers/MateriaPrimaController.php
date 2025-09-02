<?php

namespace App\Http\Controllers;

use App\Models\MateriaPrima;
use Illuminate\Http\Request;

class MateriaPrimaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $materiasPrimas = MateriaPrima::all();
        return view('materia_prima.index', compact('materiasPrimas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('materia_prima.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:500',
            'unidad_medida_id' => 'required|exists:unidades_medida,id',
            'costo' => 'required|numeric|min:0',
            'codigo' => 'nullable|string|max:50|unique:materias_primas,codigo|max:50',
        ]);
        MateriaPrima::create($request->all());
        return redirect()->route('materias_primas.index')->with('success', 'Materia Prima creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(MateriaPrima $materiaPrima)
    {
        //
        return view('materias_primas.show', compact('materiaPrima'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(MateriaPrima $materiaPrima)
    {
        //
        return view('materias_primas.edit', compact('materiaPrima'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MateriaPrima $materiaPrima)
    {
        //
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string|max:500',
            'unidad_medida_id' => 'required|exists:unidades_medida,id',
            'costo' => 'required|numeric|min:0',
            'codigo' => 'nullable|string|max:50|unique:materias_primas,codigo,' . $materiaPrima->id,
        ]);
        $materiaPrima->update($request->all());
        return redirect()->route('materias_primas.index')->with('success', 'Materia Prima actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(MateriaPrima $materiaPrima)
    {
        //
        $materiaPrima->delete();
        return redirect()->route('materias_primas.index')->with('success', 'Materia Prima eliminada exitosamente.');
    }
}
