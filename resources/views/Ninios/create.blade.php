@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Registrar Niño</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{route('ninios.store')}}" method="post">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="matricula" class="form-label">Matrícula</label>
                                <input type="text" class="form-control" id="matricula" name="matricula"
                                       placeholder="Ej. 202407056" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="fecha" class="form-label">Fecha Ingreso</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="id_persona" class="form-label">Persona (Niño)</label>
                            <select class="form-select" id="id_persona" name="id_persona" required>
                                <option value="">-- Selecciona una persona --</option>
                                @foreach($personas as $persona)
                                <option value="{{$persona->id_persona}}">{{$persona->nombre}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="id_centro" class="form-label">Centro</label>
                            <select class="form-select" id="id_centro" name="id_centro" required>
                                <option value="">-- Selecciona un centro --</option>
                                @foreach($centros as $centro)
                                <option value="{{$centro->id_centro}}">{{$centro->nom}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('ninios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            <button class="btn btn-success px-4">Guardar</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
