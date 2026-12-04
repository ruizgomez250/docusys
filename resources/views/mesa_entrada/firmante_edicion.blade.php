<div class="form-row align-items-end mb-2" data-index="{{ $index }}">
    <input type="hidden" name="firmantes[{{ $index }}][id]" data-campo="id" value="{{ $firmante['id'] ?? 0 }}">
    @foreach (['cedula' => 'Cédula', 'nombre' => 'Nombre', 'telefono' => 'Teléfono', 'correo' => 'Correo'] as $campo => $label)
        <label class="{{ $campo === 'nombre' ? 'col-md-3' : 'col-md-2' }} mb-0">
            {{ $label }}
            <input type="{{ $campo === 'correo' ? 'email' : 'text' }}" class="form-control"
                name="firmantes[{{ $index }}][{{ $campo }}]" data-campo="{{ $campo }}"
                value="{{ $firmante[$campo] ?? '' }}" maxlength="255" @required($campo === 'nombre')>
        </label>
    @endforeach
    @if ($puedeContenido)
        <div class="col-md-auto mt-2">
            <button class="quitar-firmante btn btn-outline-danger" type="button">Quitar</button>
        </div>
    @endif
</div>
