@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Registrar Abono</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{route('abonos.store')}}" method="post">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="cantidad" class="form-label">Cantidad</label>
                                <input type="number" class="form-control" id="cantidad"
                                       name="cantidad" placeholder="$0.00" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="fecha" class="form-label">Fecha</label>
                                <input type="date" class="form-control" id="fecha"
                                       name="fecha" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="id_regcuenta" class="form-label">Cuenta / Familiar</label>
                            <select class="form-select" id="id_regcuenta" name="id_regcuenta" required>
                                <option value="">-- Selecciona una cuenta --</option>
                                @foreach($cuentas as $cuenta)
                                <option value="{{$cuenta->id_regcuenta}}">
                                    Cuenta {{$cuenta->cuenta}} — {{$cuenta->nombre_familiar}}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('abonos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            <button class="btn btn-success px-4">Guardar</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
