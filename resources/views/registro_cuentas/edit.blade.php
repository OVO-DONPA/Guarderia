@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Editar Registro Cuenta</h4>
                </div>

                <div class="card-body p-4">
                    <form action="{{ route('registro_cuentas.update', $registro_cuenta->id_regcuenta) }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">ID Registro Cuenta</label>
                            <input type="text" class="form-control bg-light"
                                   value="{{ $registro_cuenta->id_regcuenta }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Familiar Responsable</label>
                            <select class="form-select" name="id_fam" required>
                                <option value="">-- Selecciona un familiar --</option>
                                @foreach($familiares as $familiar)
                                <option value="{{$familiar->id_fam}}"
                                        {{ $registro_cuenta->id_fam == $familiar->id_fam ? 'selected' : '' }}>
                                    {{$familiar->nombre}}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Número de Cuenta</label>
                            <input type="number" class="form-control" name="cuenta"
                                   value="{{ $registro_cuenta->cuenta }}" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('registro_cuentas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success px-4">Actualizar</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
