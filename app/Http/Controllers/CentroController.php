<?php

namespace App\Http\Controllers;

use App\Models\Centro;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CentroController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $centros = Centro::all();
        return view('centros.index', compact('centros'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('centros.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Pasamos los datos manualmente asignando 'nombre' del formulario a 'nom' de la BD
        Centro::create([
            'id_centro' => $request->id_centro,
            'nom'       => $request->nombre, // <-- Corrección aquí
            'costo'     => $request->costo
        ]);

        return redirect()->route('centros.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Centro $centro)
    {
        return "Hola desde show de centros";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Centro $centro)
    {
        return view('centros.edit', compact('centro'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Centro $centro)
    {
        // Al igual que en el store, asignamos manualmente para evitar el error de columna
        $centro->update([
            'id_centro' => $request->id_centro,
            'nom'       => $request->nombre, // <-- Corrección aquí
            'costo'     => $request->costo
        ]);

        return redirect()->route('centros.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Centro $centro)
    {
        $centro->delete();
        return redirect()->route('centros.index');
    }
}
