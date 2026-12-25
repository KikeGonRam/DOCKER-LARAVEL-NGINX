{{-- Tarjeta centrada de la ficha y el formulario. --}}
@props(['titulo', 'icono'])
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm mt-4 border-primary">
            <div class="card-header bg-primary bg-gradient text-white d-flex align-items-center">
                <i class="bi bi-{{ $icono }} me-2"></i>
                <h1 class="h4 mb-0">{{ $titulo }}</h1>
            </div>
            <div class="card-body bg-light">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
