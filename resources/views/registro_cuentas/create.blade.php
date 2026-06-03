@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Registrar Nueva Cuenta</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('registro_cuentas.store') }}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label for="id_fam" class="form-label fw-bold">Familiar Responsable</label>
                            <select class="form-select" id="id_fam" name="id_fam" required>
                                <option value="">-- Selecciona un familiar --</option>
                                @foreach($familiares as $familiar)
                                <option value="{{$familiar->id_fam}}">{{$familiar->nombre}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="cuenta" class="form-label fw-bold">Número de Cuenta</label>
                            <input type="number" class="form-control" id="cuenta" name="cuenta"
                                   placeholder="Ej. 5006" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">Guardar Registro</button>
                            <a href="{{ route('registro_cuentas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
