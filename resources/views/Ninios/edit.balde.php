@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Editar Niño</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('ninios.update', $ninio) }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ID Niño</label>
                                <input type="text" class="form-control bg-light"
                                       value="{{ $ninio->id_ninio }}" readonly>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Matrícula</label>
                                <input type="text" class="form-control" name="matricula"
                                       value="{{ $ninio->matricula }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fecha Ingreso</label>
                            <input type="date" class="form-control" name="fecha"
                                   value="{{ $ninio->fecha }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Persona (Niño)</label>
                            <select class="form-select" name="id_persona" required>
                                <option value="">-- Selecciona una persona --</option>
                                @foreach($personas as $persona)
                                <option value="{{$persona->id_persona}}"
                                        {{ $ninio->id_persona == $persona->id_persona ? 'selected' : '' }}>
                                    {{$persona->nombre}}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Centro</label>
                            <select class="form-select" name="id_centro" required>
                                <option value="">-- Selecciona un centro --</option>
                                @foreach($centros as $centro)
                                <option value="{{$centro->id_centro}}"
                                        {{ $ninio->id_centro == $centro->id_centro ? 'selected' : '' }}>
                                    {{$centro->nom}}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('ninios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success px-4">Actualizar</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
