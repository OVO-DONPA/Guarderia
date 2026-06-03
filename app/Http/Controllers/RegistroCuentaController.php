<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RegistroCuenta;
use App\Models\Familiar;
use App\Models\Persona;

class RegistroCuentaController extends Controller
{
    public function index()
    {
        $cuentas = RegistroCuenta::join('familiares', 'registro_cuentas.id_fam', '=', 'familiares.id_fam')
            ->join('personas', 'familiares.id_persona', '=', 'personas.id_persona')
            ->select(
                'registro_cuentas.id_regcuenta',
                'registro_cuentas.id_fam',
                'registro_cuentas.cuenta',
                \DB::raw("CONCAT(personas.nom, ' ', personas.ap) as nombre_familiar")
            )
            ->get();

        return view('registro_cuentas.index', compact('cuentas'));
    }

    public function create()
    {
        $familiares = Familiar::join('personas', 'familiares.id_persona', '=', 'personas.id_persona')
            ->select('familiares.id_fam', \DB::raw("CONCAT(personas.nom, ' ', personas.ap) as nombre"))
            ->get();

        return view('registro_cuentas.create', compact('familiares'));
    }

    public function store(Request $request)
    {
        RegistroCuenta::create($request->all());
        return redirect()->route('registro_cuentas.index');
    }

    public function edit(RegistroCuenta $registro_cuenta)
    {
        $familiares = Familiar::join('personas', 'familiares.id_persona', '=', 'personas.id_persona')
            ->select('familiares.id_fam', \DB::raw("CONCAT(personas.nom, ' ', personas.ap) as nombre"))
            ->get();

        return view('registro_cuentas.edit', compact('registro_cuenta', 'familiares'));
    }

    public function update(Request $request, RegistroCuenta $registro_cuenta)
    {
        $registro_cuenta->update($request->all());
        return redirect()->route('registro_cuentas.index');
    }

    public function destroy(RegistroCuenta $registro_cuenta)
    {
        $registro_cuenta->delete();
        return redirect()->route('registro_cuentas.index');
    }
}
