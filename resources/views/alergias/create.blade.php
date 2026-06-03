@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Registrar Alergia</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{route('alergias.store')}}" method="post">
                        @csrf

                        <div class="mb-3">
                            <label for="id_ninio" class="form-label">Niño</label>
                            <select class="form-select" id="id_ninio" name="id_ninio" required>
                                <option value="">-- Selecciona un niño --</option>
                                @foreach($ninios as $ninio)
                                <option value="{{$ninio->id_ninio}}">{{$ninio->nombre}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="id_ingrediente" class="form-label">Ingrediente</label>
                            <select class="form-select" id="id_ingrediente" name="id_ingrediente" required>
                                <option value="">-- Selecciona un ingrediente --</option>
                                @foreach($ingredientes as $ingrediente)
                                <option value="{{$ingrediente->id_ingrediente}}">{{$ingrediente->nombre}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('alergias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            <button class="btn btn-success px-4">Guardar</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
