{{-- Campo con su etiqueta, su icono y su error. --}}
@props(['nombre', 'etiqueta', 'icono', 'tipo' => 'text', 'valor' => null])
<div class="mb-3">
    <label for="{{ $nombre }}" class="form-label"><i class="bi bi-{{ $icono }}"></i> {{ $etiqueta }}</label>
    <input type="{{ $tipo }}" id="{{ $nombre }}" name="{{ $nombre }}" @if ($tipo !== 'file') value="{{ old($nombre, $valor) }}" @endif
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($nombre)]) }}>
    @error($nombre)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    {{ $slot }}
</div>
