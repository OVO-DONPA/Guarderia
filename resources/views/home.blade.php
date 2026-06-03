@extends('layouts.template')

@section('content')

<div class="container-fluid py-4">

    <div class="row mb-5 bg-white p-4 rounded-4 shadow-sm mx-0 align-items-center border-start border-5 border-dark">
        <div class="col-md-8">
            <h2 class="fw-bolder text-dark mb-1">Gestión de Centros</h2>
            <p class="text-secondary mb-0">
                Administración y resumen general de los centros registrados
            </p>
        </div>

        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <a href="{{ url('/centros/create') }}" class="btn btn-dark rounded-pill px-4 py-2 fw-semibold shadow-sm">
                + Agregar Nuevo Centro
            </a>
        </div>
    </div>

    <div class="row g-4">
        @forelse($centros as $centro)
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 rounded-4 shadow-sm h-100 overflow-hidden">

                <div class="border-top border-4 border-dark"></div>

                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-light text-dark rounded-circle border p-3 d-flex align-items-center justify-content-center lh-1 fs-4 me-3 shadow-sm">
                            🏢
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">
                                {{ $centro->nom }}
                            </h5>
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle mt-1 px-2 py-1">
                                        <small>● Operativo</small>
                                    </span>
                        </div>
                    </div>

                    <div class="bg-light p-3 rounded-3 border">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted fw-semibold small">Cantidad</span>
                            <span class="badge bg-dark text-white rounded-pill px-3 py-2">
                                        {{ $centro->cantidad() ?? 0 }}
                                    </span>
                        </div>

                        <hr class="text-muted my-2 opacity-25">

                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-muted fw-semibold small">Suma Total</span>
                            <span class="fw-bolder text-dark fs-5">
                                        ${{ number_format($centro->sumaTotal() ?? 0, 2) }}
                                    </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center bg-white p-5 rounded-4 shadow-sm border">
                <div class="display-3 mb-3">📭</div>
                <h4 class="fw-bold text-dark">No hay centros registrados</h4>
                <p class="text-muted mb-4">Aún no se ha agregado ningún centro al sistema. Comienza creando uno nuevo.</p>
                <a href="{{ url('/centros/create') }}" class="btn btn-outline-dark rounded-pill px-4">
                    Crear mi primer centro
                </a>
            </div>
        </div>
        @endforelse
    </div>

</div>

@endsection
