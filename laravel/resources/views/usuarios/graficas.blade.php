@extends('layouts.app')

@section('titulo', 'Gráficas de Usuarios')

@section('content')
<div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
    <h1 class="mb-0"><i class="bi bi-bar-chart-fill"></i> Gráficas de Usuarios</h1>
    <a href="{{ route('usuarios.index') }}" class="btn btn-outline-primary"><i class="bi bi-arrow-left"></i> Volver a Usuarios</a>
</div>

{{-- public/js/graficas.js dibuja cada lienzo con sus datos: etiqueta => total. --}}
<div class="row">
    @foreach ([
        ['doughnut', 'Usuarios por Rango de Edad', 'pie-chart-fill text-primary', 'col-lg-6', $rangos],
        ['line', 'Usuarios por Año de Nacimiento', 'graph-up-arrow text-success', 'col-lg-6', $porAnio],
        ['bar', 'Usuarios Registrados por Mes', 'calendar-week-fill text-info', 'col-12', $porMes],
    ] as [$tipo, $titulo, $icono, $ancho, $datos])
        <div class="{{ $ancho }} mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h2 class="card-title h5"><i class="bi bi-{{ $icono }}"></i> {{ $titulo }}</h2>
                    <div class="position-relative" style="height: 20rem">
                        <canvas role="img" aria-label="{{ $titulo }}" data-tipo="{{ $tipo }}"
                            data-etiquetas="{{ json_encode(collect($datos)->keys()) }}" data-totales="{{ json_encode(collect($datos)->values()) }}"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.6.3/dist/chart.umd.min.js"></script>
<script src="{{ asset('js/graficas.js') }}"></script>
@endpush
