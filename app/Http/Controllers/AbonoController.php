<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Abono;
use App\Models\RegistroCuenta;
use App\Models\Familiar;
use App\Models\Persona;

class AbonoController extends Controller
{
    public function index()
    {
        $abonos = Abono::join('registro_cuentas', 'abonos.id_regcuenta', '=', 'registro_cuentas.id_regcuenta')
            ->join('familiares', 'registro_cuentas.id_fam', '=', 'familiares.id_fam')
            ->join('personas', 'familiares.id_persona', '=', 'personas.id_persona')
            ->select(
                'abonos.id_abono',
                'abonos.cantidad',
                'abonos.fecha',
                'abonos.id_regcuenta',
                \DB::raw("CONCAT(personas.nom, ' ', personas.ap) as nombre_familiar")
            )
            ->get();

        return view('abonos.index', compact('abonos'));
    }

    public function create()
    {
        // Mostramos el número de cuenta + nombre del familiar para que sea claro
        $cuentas = RegistroCuenta::join('familiares', 'registro_cuentas.id_fam', '=', 'familiares.id_fam')
            ->join('personas', 'familiares.id_persona', '=', 'personas.id_persona')
            ->select(
                'registro_cuentas.id_regcuenta',
                'registro_cuentas.cuenta',
                \DB::raw("CONCAT(personas.nom, ' ', personas.ap) as nombre_familiar")
            )
            ->get();

        return view('abonos.create', compact('cuentas'));
    }

    public function store(Request $request)
    {
        Abono::create($request->all());
        return redirect()->route('abonos.index');
    }

    public function edit(Abono $abono)
    {
        $cuentas = RegistroCuenta::join('familiares', 'registro_cuentas.id_fam', '=', 'familiares.id_fam')
            ->join('personas', 'familiares.id_persona', '=', 'personas.id_persona')
            ->select(
                'registro_cuentas.id_regcuenta',
                'registro_cuentas.cuenta',
                \DB::raw("CONCAT(personas.nom, ' ', personas.ap) as nombre_familiar")
            )
            ->get();

        return view('abonos.edit', compact('abono', 'cuentas'));
    }

    public function update(Request $request, Abono $abono)
    {
        $abono->update($request->all());
        return redirect()->route('abonos.index');
    }

    public function destroy(Abono $abono)
    {
        $abono->delete();
        return redirect()->route('abonos.index');
    }
}
