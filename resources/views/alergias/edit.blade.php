@extends('layouts.template')

@section('content')
<div class="container" style="margin-top: 100px;">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">Editar Alergia</h4>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('alergias.update', $alergia) }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">ID Alergia</label>
                            <input type="text" class="form-control bg-light" value="{{ $alergia->id_alergia }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="id_ninio" class="form-label">Niño</label>
                            <select class="form-select" name="id_ninio" required>
                                <option value="">-- Selecciona un niño --</option>
                                @foreach($ninios as $ninio)
                                <option value="{{$ninio->id_ninio}}"
                                        {{ $alergia->id_ninio == $ninio->id_ninio ? 'selected' : '' }}>
                                    {{$ninio->nombre}}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="id_ingrediente" class="form-label">Ingrediente</label>
                            <select class="form-select" name="id_ingrediente" required>
                                <option value="">-- Selecciona un ingrediente --</option>
                                @foreach($ingredientes as $ingrediente)
                                <option value="{{$ingrediente->id_ingrediente}}"
                                        {{ $alergia->id_ingrediente == $ingrediente->id_ingrediente ? 'selected' : '' }}>
                                    {{$ingrediente->nombre}}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('alergias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-success px-4">Actualizar</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
