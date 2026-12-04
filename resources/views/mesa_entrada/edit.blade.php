@extends('adminlte::page')

@section('content_header')
    <h1 class="m-0 custom-heading">Editar Mesa de Entrada</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <p>Revisá los datos antes de guardar.</p>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('mesaentrada.update', $mesaEntrada->id) }}" method="post" autocomplete="off">
                @csrf
                @method('PUT')

                <fieldset @disabled(!$puedeCabecera)>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label for="fecha_recepcion">Fecha de recepción</label>
                            <input type="date" class="form-control" id="fecha_recepcion" name="fecha_recepcion"
                                value="{{ old('fecha_recepcion', $mesaEntrada->fecha_recepcion) }}" required>
                        </div>
                        @foreach ([
                            'id_tipo_doc' => ['Descripción', $tiposDoc],
                            'id_origen' => ['Origen', $origenes],
                            'id_tipo_docr' => ['Tipo de documento', $tiposDocR],
                            'id_destino' => ['Destino', $destinos],
                        ] as $campo => [$etiqueta, $opciones])
                            <x-adminlte-select2 :name="$campo" :label="$etiqueta" fgroup-class="col-md-4"
                                :disabled="!$puedeCabecera" :required="$campo !== 'id_tipo_docr'">
                                @if ($campo === 'id_tipo_docr')
                                    <option value="">Seleccionar tipo de documento</option>
                                @endif
                                @foreach ($opciones as $opcion)
                                    <option value="{{ $opcion->id }}" @selected(old($campo, $mesaEntrada->$campo) == $opcion->id)>
                                        {{ $opcion->nombre }}
                                    </option>
                                @endforeach
                            </x-adminlte-select2>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset @disabled(!$puedeContenido)>
                    <x-adminlte-textarea name="observacion" label="Observación">{{ old('observacion', $mesaEntrada->observacion) }}</x-adminlte-textarea>
                    <x-adminlte-textarea name="duplicado" label="Verificar duplicación">{{ old('duplicado', $mesaEntrada->duplicado) }}</x-adminlte-textarea>

                    <input type="hidden" name="editar_firmantes" value="1">
                    <h2 class="h5">Firmantes</h2>
                    <div id="firmantes">
                        @foreach (old('editar_firmantes') && $puedeContenido ? old('firmantes', []) : $firmantes as $index => $firmante)
                            @include('mesa_entrada.firmante_edicion', ['index' => $index, 'firmante' => $firmante])
                        @endforeach
                    </div>

                    @if ($puedeContenido)
                        <button id="agregar-firmante" class="btn btn-outline-primary mt-2" type="button">Agregar firmante</button>
                    @endif
                </fieldset>

                <div class="mt-3 text-right">
                    <a class="btn btn-secondary" href="{{ route('mesaentrada.index') }}">Cancelar</a>
                    <x-adminlte-button type="submit" label="Actualizar" theme="primary" icon="fas fa-save" />
                </div>
            </form>
        </div>
    </div>

    @if ($puedeContenido)
        <template id="nuevo-firmante">
            @include('mesa_entrada.firmante_edicion', ['index' => '__indice__', 'firmante' => []])
        </template>
    @endif
@stop

@if ($puedeContenido)
    @push('js')
        <script src="{{ asset('vendor/jquery-ui-1.13.2/jquery-ui.min.js') }}"></script>
        <script>
            const listaFirmantes = document.getElementById('firmantes');
            let siguienteIndice = Math.max(-1, ...Array.from(listaFirmantes.children, fila => Number(fila.dataset.index))) + 1;

            document.getElementById('agregar-firmante').addEventListener('click', () => {
                const plantilla = document.getElementById('nuevo-firmante');
                listaFirmantes.insertAdjacentHTML('beforeend', plantilla.innerHTML.replaceAll('__indice__', siguienteIndice++));
                listaFirmantes.lastElementChild.querySelector('[data-campo="cedula"]').focus();
            });

            listaFirmantes.addEventListener('click', event => {
                const boton = event.target.closest('.quitar-firmante');
                if (boton) {
                    boton.closest('[data-index]').remove();
                }
            });

            if ($.fn.autocomplete) {
                $(listaFirmantes).on('focus', '[data-campo="nombre"], [data-campo="cedula"]', function () {
                    if ($(this).autocomplete('instance')) {
                        return;
                    }

                    const campo = this.dataset.campo;
                    const fila = this.closest('[data-index]');
                    $(this).autocomplete({
                        minLength: 2,
                        source(request, respond) {
                            $.getJSON(@json(route('obtenerfirmante')), { term: request.term })
                                .done(firmantes => respond(firmantes.map(firmante => ({
                                    label: [firmante.nombre, firmante.cedula].filter(Boolean).join(' · '),
                                    value: firmante[campo] || '',
                                    firmante
                                }))))
                                .fail(() => respond([]));
                        },
                        select(event, { item }) {
                            fila.querySelectorAll('[data-campo]').forEach(input => {
                                input.value = item.firmante[input.dataset.campo] ?? '';
                            });
                            return false;
                        }
                    });
                });
            }
        </script>
    @endpush
@endif
