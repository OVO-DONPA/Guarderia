<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alergia;
use App\Models\Ninio;
use App\Models\Ingrediente;
use App\Models\Persona;

class AlergiaController extends Controller
{
    public function index()
    {
        // Traemos alergias con los nombres relacionados mediante joins
        $alergias = Alergia::join('ninios', 'alergias.id_ninio', '=', 'ninios.id_ninio')
            ->join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->join('ingredientes', 'alergias.id_ingrediente', '=', 'ingredientes.id_ingrediente')
            ->select(
                'alergias.id_alergia',
                'alergias.id_ninio',
                'alergias.id_ingrediente',
                \DB::raw("CONCAT(personas.nom, ' ', personas.ap) as nombre_ninio"),
                'ingredientes.nombre as nombre_ingrediente'
            )
            ->get();

        return view('alergias.index', compact('alergias'));
    }

    public function create()
    {
        // Pasamos listas con nombres para los selects
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select('ninios.id_ninio', \DB::raw("CONCAT(personas.nom, ' ', personas.ap) as nombre"))
            ->get();

        $ingredientes = Ingrediente::all();

        return view('alergias.create', compact('ninios', 'ingredientes'));
    }

    public function store(Request $request)
    {
        Alergia::create($request->all());
        return redirect()->route('alergias.index');
    }

    public function edit(Alergia $alergia)
    {
        $ninios = Ninio::join('personas', 'ninios.id_persona', '=', 'personas.id_persona')
            ->select('ninios.id_ninio', \DB::raw("CONCAT(personas.nom, ' ', personas.ap) as nombre"))
            ->get();

        $ingredientes = Ingrediente::all();

        return view('alergias.edit', compact('alergia', 'ninios', 'ingredientes'));
    }

    public function update(Request $request, Alergia $alergia)
    {
        $alergia->update($request->all());
        return redirect()->route('alergias.index');
    }

    public function destroy(Alergia $alergia)
    {
        $alergia->delete();
        return redirect()->route('alergias.index');
    }
}
