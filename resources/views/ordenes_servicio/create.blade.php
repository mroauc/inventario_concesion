@extends('layouts.app')

@push('page_css')
<style>
    .ot-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 1rem;
        align-items: start;
    }
    @media (max-width: 991px) {
        .ot-layout { grid-template-columns: 1fr; }
        .ot-sidebar { position: static !important; }
    }
    .ot-sidebar {
        position: sticky;
        top: 10px;
    }
    .ot-section-title {
        font-size: .78rem;
        font-weight: 700;
        color: #132a56;
        text-transform: uppercase;
        letter-spacing: .04em;
        margin-bottom: .5rem;
        display: flex;
        align-items: center;
        gap: .4rem;
    }
    .ot-card {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: #fff;
        margin-bottom: 1rem;
        overflow: hidden;
    }
    .ot-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .6rem .9rem;
        border-bottom: 1px solid #e5e7eb;
        background: #f8f9fb;
    }
    .ot-card-header h4 {
        font-size: .85rem;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: .4rem;
        color: #1a1d23;
    }
    .ot-card-body { padding: .9rem; }

    /* Sidebar summary */
    .sidebar-summary-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: .75rem;
        margin-bottom: .75rem;
    }
    .sidebar-summary-card h5 {
        font-size: .7rem;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: .05em;
        margin: 0 0 .4rem;
    }
    .sidebar-total-box {
        text-align: center;
        padding: .75rem;
        background: #eef1f7;
        border: 1px solid #132a56;
        border-radius: 8px;
        margin-bottom: .75rem;
    }
    .sidebar-total-amount {
        font-size: 1.5rem;
        font-weight: 700;
        color: #132a56;
    }
    .sidebar-total-label {
        font-size: .7rem;
        color: #6b7280;
        display: block;
        margin-top: .15rem;
    }
    .sidebar-info-row {
        display: flex;
        justify-content: space-between;
        font-size: .75rem;
        padding: .2rem 0;
    }
    .sidebar-info-label { color: #6b7280; }
    .sidebar-info-value { font-weight: 500; color: #1a1d23; }
    .sidebar-item-line {
        display: flex;
        justify-content: space-between;
        font-size: .75rem;
        padding: .25rem 0;
        border-bottom: 1px dashed #e5e7eb;
    }
    .sidebar-item-line:last-child { border-bottom: none; }

    /* Toggle buttons para Tipo Atención */
    .btn-group-atencion .btn {
        min-width: 90px;
        font-size: .82rem;
    }

    /* Table items */
    .tabla-items th {
        font-size: .72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .03em;
        color: #6b7280;
        background: #f8f9fb;
    }
    .tabla-items td { vertical-align: middle; }

    /* Cliente info panel */
    .cliente-info-panel {
        background: #f8f9fb;
        border-radius: 6px;
        padding: .6rem .75rem;
        margin-top: .5rem;
    }
    .info-mini-label {
        font-size: .68rem;
        color: #9ca3af;
        display: block;
    }
    .info-mini-value {
        font-size: .8rem;
        font-weight: 500;
        color: #1a1d23;
    }
</style>
@endpush

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="text-dark font-weight-bold">Crear Orden de Servicio</h1>
            </div>
            <div class="col-sm-6 text-right">
                <span class="badge badge-primary px-3 py-2" style="font-size:1rem; letter-spacing:0.05em; background-color:#132a56;">
                    Folio: OT-{{ str_pad($proximoNumero, 6, '0', STR_PAD_LEFT) }}
                </span>
            </div>
        </div>
    </div>
</section>

<div class="content px-3">
    @include('flash-message')

    <form method="POST" action="{{ route('ordenes_servicio.store') }}" id="form-orden">
        @csrf

        <div class="ot-layout">

            {{-- ═══════════ COLUMNA PRINCIPAL ═══════════ --}}
            <div class="ot-main">

                {{-- CARD: CLIENTE --}}
                <div class="ot-card">
                    <div class="ot-card-header">
                        <h4><i class="fas fa-user mr-1 text-brand"></i> Cliente</h4>
                        <button type="button" class="btn btn-sm btn-outline-brand" data-toggle="modal" data-target="#modal-nuevo-cliente">
                            <i class="fas fa-user-plus mr-1"></i>Nuevo cliente
                        </button>
                    </div>
                    <div class="ot-card-body">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="form-group mb-2">
                                    <label class="font-weight-medium">Cliente <span class="text-danger">*</span></label>
                                    <select class="form-control select2" name="cliente_id" id="cliente_id" required>
                                        <option value="">Buscar cliente...</option>
                                        @foreach($clientes as $cliente)
                                            <option value="{{ $cliente->id }}">
                                                {{ $cliente->rut ? $cliente->rut . ' – ' : '' }}{{ $cliente->nombre }} {{ $cliente->apellido }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group mb-2">
                                    <label class="font-weight-medium">Artefacto</label>
                                    @php
                                        $artefactosPorTipo = $artefactos->groupBy(fn($a) =>
                                            $a->tipoArtefacto ? $a->tipoArtefacto->nombre : 'Sin tipo'
                                        );
                                    @endphp
                                    <select class="form-control select2" name="artefacto_id" id="artefacto_id">
                                        <option value="">Seleccionar artefacto...</option>
                                        @foreach($artefactosPorTipo as $tipoNombre => $grupo)
                                            <optgroup label="{{ $tipoNombre }}">
                                                @foreach($grupo as $artefacto)
                                                    @php
                                                        if ($artefacto->marca && $artefacto->modelo)
                                                            $label = $artefacto->marca . ' ' . $artefacto->modelo;
                                                        elseif ($artefacto->modelo)
                                                            $label = $artefacto->modelo;
                                                        elseif ($artefacto->marca)
                                                            $label = $artefacto->marca . ($artefacto->descripcion ? ' – ' . $artefacto->descripcion : '');
                                                        else
                                                            $label = $artefacto->descripcion ?? 'Sin identificar';
                                                    @endphp
                                                    <option value="{{ $artefacto->id }}"
                                                        data-codigo="{{ $artefacto->codigo ?? '' }}"
                                                        data-marca="{{ $artefacto->marca ?? '' }}"
                                                        data-modelo="{{ $artefacto->modelo ?? '' }}"
                                                        data-descripcion="{{ $artefacto->descripcion ?? '' }}"
                                                        data-tipo="{{ $artefacto->tipoArtefacto ? $artefacto->tipoArtefacto->nombre : '' }}"
                                                        {{ old('artefacto_id') == $artefacto->id ? 'selected' : '' }}>
                                                        {{ $label }}{{ $artefacto->codigo ? ' ('.$artefacto->codigo.')' : '' }}
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        {{-- Panel datos cliente --}}
                        <div id="cliente-info" class="cliente-info-panel" style="display:none;">
                            <div class="row">
                                <div class="col-3">
                                    <span class="info-mini-label">RUT</span>
                                    <span id="ci-rut" class="info-mini-value">—</span>
                                </div>
                                <div class="col-3">
                                    <span class="info-mini-label">Teléfono</span>
                                    <span id="ci-telefono" class="info-mini-value">—</span>
                                </div>
                                <div class="col-3">
                                    <span class="info-mini-label">Email</span>
                                    <span id="ci-email" class="info-mini-value">—</span>
                                </div>
                                <div class="col-3">
                                    <span class="info-mini-label">Dirección</span>
                                    <span id="ci-direccion" class="info-mini-value">—</span>
                                    <span id="ci-ciudad" class="text-muted" style="font-size:.7rem;"></span>
                                </div>
                            </div>
                            <span id="ci-nombre" style="display:none;"></span>
                        </div>
                        {{-- Panel detalle artefacto --}}
                        <div id="artefacto-info" class="cliente-info-panel" style="display:none;">
                            <div class="row">
                                <div class="col-3">
                                    <span class="info-mini-label">Tipo</span>
                                    <span id="ai-tipo" class="info-mini-value">—</span>
                                </div>
                                <div class="col-3">
                                    <span class="info-mini-label">Marca</span>
                                    <span id="ai-marca" class="info-mini-value">—</span>
                                </div>
                                <div class="col-3">
                                    <span class="info-mini-label">Modelo</span>
                                    <span id="ai-modelo" class="info-mini-value">—</span>
                                </div>
                                <div class="col-3">
                                    <span class="info-mini-label">Código</span>
                                    <span id="ai-codigo" class="info-mini-value">—</span>
                                </div>
                            </div>
                            <span id="ai-descripcion" style="display:none;"></span>
                        </div>
                    </div>
                </div>

                {{-- CARD: DETALLE DE LA ORDEN --}}
                <div class="ot-card">
                    <div class="ot-card-header">
                        <h4><i class="fas fa-clipboard-list mr-1 text-brand"></i> Detalle de la Orden</h4>
                    </div>
                    <div class="ot-card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-medium">Tipo de Asistencia</label>
                                    <select class="form-control" name="tipo_asistencia" id="tipo_asistencia">
                                        <option value="">Seleccionar...</option>
                                        <option value="garantia_extendida" {{ old('tipo_asistencia') == 'garantia_extendida' ? 'selected' : '' }}>Garantía extendida</option>
                                        <option value="garantia_fabrica"   {{ old('tipo_asistencia') == 'garantia_fabrica'   ? 'selected' : '' }}>Garantía fábrica</option>
                                        <option value="garantia_trabajo"   {{ old('tipo_asistencia') == 'garantia_trabajo'   ? 'selected' : '' }}>Garantía de trabajo</option>
                                        <option value="fuera_garantia"     {{ old('tipo_asistencia') == 'fuera_garantia'     ? 'selected' : '' }}>Fuera de garantía</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-medium">Tipo de Atención <span class="text-danger">*</span></label>
                                    <div class="btn-group btn-group-toggle btn-group-atencion w-100" data-toggle="buttons">
                                        <label class="btn btn-outline-secondary {{ old('tipo_atencion', '') == 'taller' ? 'active' : '' }}">
                                            <input type="radio" name="tipo_atencion" id="tipo_atencion_taller" value="taller"
                                                   {{ old('tipo_atencion') == 'taller' ? 'checked' : '' }}> <i class="fas fa-tools mr-1"></i>Taller
                                        </label>
                                        <label class="btn btn-outline-secondary {{ old('tipo_atencion') == 'terreno' ? 'active' : '' }}">
                                            <input type="radio" name="tipo_atencion" id="tipo_atencion_terreno" value="terreno"
                                                   {{ old('tipo_atencion') == 'terreno' ? 'checked' : '' }}> <i class="fas fa-truck mr-1"></i>Terreno
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-medium">Técnico</label>
                                    <select class="form-control select2" name="tecnico_id" id="tecnico_id">
                                        <option value="">Sin asignar</option>
                                        @foreach($tecnicos as $tecnico)
                                            <option value="{{ $tecnico->id }}">{{ $tecnico->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="folio-garantia-row" style="display:none;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-medium">Folio Garantía</label>
                                    <input type="text" class="form-control" name="folio_garantia" value="{{ old('folio_garantia') }}" placeholder="Opcional">
                                </div>
                            </div>
                        </div>

                        {{-- Campos terreno --}}
                        <div class="row" id="terreno-fields" style="display:none;">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-medium">Fecha de Visita</label>
                                    <input type="datetime-local" class="form-control" name="fecha_visita" value="{{ old('fecha_visita') }}">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-medium">Valor Visita</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                                        <input type="number" class="form-control" name="valor_visita" id="valor_visita"
                                               step="1" min="0" value="{{ old('valor_visita', 0) }}" placeholder="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-medium">Descripción de la Falla <span class="text-danger">*</span></label>
                            <textarea class="form-control" name="descripcion_falla" rows="2" required
                                      placeholder="Describa el problema reportado...">{{ old('descripcion_falla') }}</textarea>
                        </div>
                        <div class="form-group mb-0">
                            <label class="font-weight-medium">Observaciones</label>
                            <textarea class="form-control" name="observaciones" rows="2"
                                      placeholder="Notas internas opcionales...">{{ old('observaciones') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- CARD: PRODUCTOS Y SERVICIOS --}}
                <div class="ot-card">
                    <div class="ot-card-header">
                        <h4><i class="fas fa-list-ul mr-1 text-brand"></i> Productos y Servicios</h4>
                        <div class="d-flex align-items-center" style="gap:6px;">
                            <select id="item-select" class="form-control select2-item" style="width:320px;">
                                <option value="">Seleccionar ítem...</option>
                                <optgroup label="Servicios">
                                    @foreach($servicios as $s)
                                        <option value="{{ $s->id }}" data-tipo="servicio" data-nombre="{{ $s->nombre_servicio }}" data-precio="{{ $s->precio ?? 0 }}">
                                            {{ $s->nombre_servicio }}
                                        </option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Productos">
                                    @foreach($productos as $p)
                                        <option value="{{ $p->id }}" data-tipo="producto" data-nombre="{{ $p->name }}" data-precio="{{ $p->price ?? 0 }}">
                                            {{ $p->code ? '[' . $p->code . '] ' : '' }}{{ $p->name }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            </select>
                            <button type="button" id="btn-agregar-item" class="btn btn-success btn-sm">
                                <i class="fas fa-plus mr-1"></i>Agregar
                            </button>
                        </div>
                    </div>
                    <div class="p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 tabla-items" id="tabla-detalles">
                                <thead>
                                    <tr>
                                        <th class="pl-3">Ítem</th>
                                        <th style="width:90px;">Tipo</th>
                                        <th class="text-center" style="width:80px;">Cant.</th>
                                        <th class="text-right" style="width:140px;">Precio Unit.</th>
                                        <th class="text-right" style="width:120px;">Subtotal</th>
                                        <th style="width:150px;">Nota</th>
                                        <th style="width:40px;"></th>
                                    </tr>
                                </thead>
                                <tbody id="detalles-tbody">
                                    <tr id="fila-vacia">
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                            Sin ítems. Agregue productos o servicios.
                                        </td>
                                    </tr>
                                </tbody>
                                <tfoot class="thead-light">
                                    <tr>
                                        <td colspan="4" class="text-right font-weight-bold">Total:</td>
                                        <td class="text-right font-weight-bold text-success" style="font-size:1.05rem;" id="total-general">$0</td>
                                        <td colspan="2"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

            </div>{{-- /ot-main --}}

            {{-- ═══════════ SIDEBAR RESUMEN ═══════════ --}}
            <div class="ot-sidebar">

                {{-- Total --}}
                <div class="sidebar-total-box">
                    <span class="sidebar-total-amount" id="sidebar-total">$0</span>
                    <span class="sidebar-total-label">Total estimado</span>
                </div>

                {{-- Cliente --}}
                <div class="sidebar-summary-card" id="sidebar-cliente">
                    <h5><i class="fas fa-user mr-1"></i> Cliente</h5>
                    <div id="sidebar-cliente-vacio" class="text-muted" style="font-size:.78rem;">
                        <i class="fas fa-info-circle mr-1"></i>Seleccione un cliente
                    </div>
                    <div id="sidebar-cliente-data" style="display:none;">
                        <div style="font-size:.82rem;font-weight:600;" id="sidebar-cliente-nombre">—</div>
                        <div style="font-size:.72rem;color:#6b7280;" id="sidebar-cliente-rut">—</div>
                        <div style="font-size:.72rem;color:#6b7280;" id="sidebar-cliente-tel">—</div>
                    </div>
                </div>

                {{-- Ítems --}}
                <div class="sidebar-summary-card">
                    <h5><i class="fas fa-list mr-1"></i> Ítems (<span id="sidebar-items-count">0</span>)</h5>
                    <div id="sidebar-items-list">
                        <div class="text-muted" style="font-size:.78rem;" id="sidebar-items-vacio">
                            <i class="fas fa-info-circle mr-1"></i>Sin ítems agregados
                        </div>
                    </div>
                </div>

                {{-- Config --}}
                <div class="sidebar-summary-card">
                    <h5><i class="fas fa-cog mr-1"></i> Configuración</h5>
                    <div class="sidebar-info-row">
                        <span class="sidebar-info-label">Atención</span>
                        <span class="sidebar-info-value" id="sidebar-atencion">—</span>
                    </div>
                    <div class="sidebar-info-row">
                        <span class="sidebar-info-label">Técnico</span>
                        <span class="sidebar-info-value" id="sidebar-tecnico">Sin asignar</span>
                    </div>
                    <div class="sidebar-info-row">
                        <span class="sidebar-info-label">Asistencia</span>
                        <span class="sidebar-info-value" id="sidebar-asistencia">—</span>
                    </div>
                </div>

                {{-- Acciones --}}
                <div class="mt-3">
                    <button type="submit" class="btn btn-brand btn-block mb-2">
                        <i class="fas fa-save mr-1"></i>Guardar Orden
                    </button>
                    <a href="{{ route('ordenes_servicio.index') }}" class="btn btn-outline-secondary btn-block">
                        Cancelar
                    </a>
                </div>

            </div>{{-- /ot-sidebar --}}

        </div>{{-- /ot-layout --}}

    </form>
</div>

@include('ordenes_servicio._cliente_modal')

@push('page_scripts')
<script>
$(document).ready(function () {

    // ── Select2 ──────────────────────────────────────────────────────────────
    $('#cliente_id, #tecnico_id').select2({ width: '100%' });

    $('#artefacto_id').select2({
        width: '100%',
        templateResult: function (option) {
            if (!option.id) return option.text;
            var codigo = $(option.element).data('codigo');
            if (codigo) {
                return $('<span>' + $('<span>').text(option.text.replace(' (' + codigo + ')', '')).text() + ' <small class="text-muted">(' + $('<span>').text(codigo).text() + ')</small></span>');
            }
            return option.text;
        },
        templateSelection: function (option) {
            if (!option.id) return option.text;
            var codigo = $(option.element).data('codigo');
            if (codigo) {
                return $('<span>' + $('<span>').text(option.text.replace(' (' + codigo + ')', '')).text() + ' <small class="text-muted">(' + $('<span>').text(codigo).text() + ')</small></span>');
            }
            return option.text;
        }
    });

    $('#item-select').select2({ width: '320px' });

    // ── Panel detalle artefacto ───────────────────────────────────────────────
    function actualizarPanelArtefacto() {
        const opt = $('#artefacto_id option:selected');
        if (!opt.val()) { $('#artefacto-info').hide(); return; }
        $('#ai-codigo').text(opt.data('codigo') || '—');
        $('#ai-tipo').text(opt.data('tipo') || '—');
        $('#ai-marca').text(opt.data('marca') || '—');
        $('#ai-modelo').text(opt.data('modelo') || '—');
        $('#ai-descripcion').text(opt.data('descripcion') || '—');
        $('#artefacto-info').show();
    }
    $('#artefacto_id').on('change', actualizarPanelArtefacto);

    // ── Datos cliente AJAX ────────────────────────────────────────────────────
    function cargarDatosCliente(clienteId) {
        if (!clienteId) {
            $('#cliente-info').hide();
            $('#sidebar-cliente-vacio').show();
            $('#sidebar-cliente-data').hide();
            return;
        }
        $.getJSON("{{url('/clientes')}}/" + clienteId + '/datos', function (data) {
            $('#ci-rut').text(data.rut || '—');
            $('#ci-nombre').text(data.nombre || '—');
            $('#ci-telefono').text(data.numero_contacto || '—');
            $('#ci-email').text(data.email || '—');
            $('#ci-direccion').text(data.direccion || '—');
            $('#ci-ciudad').text(data.ciudad ? '(' + data.ciudad + ')' : '');
            $('#cliente-info').show();

            // Sidebar
            $('#sidebar-cliente-nombre').text(data.nombre || '—');
            $('#sidebar-cliente-rut').text(data.rut || '');
            $('#sidebar-cliente-tel').text(data.numero_contacto || '');
            $('#sidebar-cliente-vacio').hide();
            $('#sidebar-cliente-data').show();
        });
    }
    $('#cliente_id').on('change', function () { cargarDatosCliente($(this).val()); });

    @include('ordenes_servicio._cliente_quick_script')

    // ── Tipo asistencia → folio garantía ─────────────────────────────────────
    function toggleFolioGarantia() {
        const val = $('#tipo_asistencia').val();
        const mostrar = val === 'garantia_extendida' || val === 'garantia_fabrica';
        $('#folio-garantia-row').toggle(mostrar);
        if (!mostrar) $('input[name="folio_garantia"]').val('');
    }
    $('#tipo_asistencia').on('change', function() {
        toggleFolioGarantia();
        actualizarSidebarConfig();
    });
    toggleFolioGarantia();

    // ── Tipo atención (toggle buttons) ───────────────────────────────────────
    function toggleTerrenoFields() {
        const isTerreno = $('input[name="tipo_atencion"]:checked').val() === 'terreno';
        $('#terreno-fields').toggle(isTerreno);
        if (!isTerreno) {
            $('input[name="fecha_visita"]').val('');
            $('input[name="valor_visita"]').val(0);
        }
        actualizarSidebarConfig();
    }
    $('input[name="tipo_atencion"]').on('change', function() {
        toggleTerrenoFields();
        recalcularTotal();
    });
    toggleTerrenoFields();

    // ── Técnico → sidebar ────────────────────────────────────────────────────
    $('#tecnico_id').on('change', actualizarSidebarConfig);

    // ── Sidebar config ───────────────────────────────────────────────────────
    function actualizarSidebarConfig() {
        var atencion = $('input[name="tipo_atencion"]:checked').val();
        $('#sidebar-atencion').text(atencion ? (atencion.charAt(0).toUpperCase() + atencion.slice(1)) : '—');

        var tecnico = $('#tecnico_id option:selected').text().trim();
        $('#sidebar-tecnico').text(tecnico && $('#tecnico_id').val() ? tecnico : 'Sin asignar');

        var asistencia = $('#tipo_asistencia option:selected').text().trim();
        $('#sidebar-asistencia').text($('#tipo_asistencia').val() ? asistencia : '—');
    }
    actualizarSidebarConfig();

    // ── Detalles: índice ──────────────────────────────────────────────────────
    function nextIndex() {
        return $('#detalles-tbody tr[data-idx]').length > 0
            ? Math.max(...$('#detalles-tbody tr[data-idx]').map(function () { return parseInt($(this).data('idx')); }).get()) + 1
            : 0;
    }

    // ── Detalles: agregar fila ────────────────────────────────────────────────
    $('#btn-agregar-item').on('click', function () {
        const opt    = $('#item-select option:selected');
        const tipo   = opt.data('tipo') || 'producto';
        const itemId = opt.val();
        if (!itemId) { alert('Seleccione un ítem antes de agregar.'); return; }

        const nombre  = opt.data('nombre') || opt.text();
        const precio  = parseFloat(opt.data('precio')) || 0;
        const idx     = nextIndex();
        const badge   = tipo === 'producto'
            ? '<span class="badge badge-info">Producto</span>'
            : '<span class="badge badge-success">Servicio</span>';

        $('#fila-vacia').remove();

        const fila = `
        <tr data-idx="${idx}">
            <td class="pl-3 font-weight-medium">
                ${$('<span>').text(nombre).html()}
                <input type="hidden" name="detalles[${idx}][tipo]" value="${tipo}">
                <input type="hidden" name="detalles[${idx}][id]"   value="${itemId}">
            </td>
            <td>${badge}</td>
            <td class="text-center">
                <input type="number" name="detalles[${idx}][cantidad]"
                       class="form-control form-control-sm text-center input-cantidad"
                       value="1" min="1" style="width:70px;">
            </td>
            <td class="text-right">
                <div class="input-group input-group-sm justify-content-end">
                    <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                    <input type="number" name="detalles[${idx}][precio]"
                           class="form-control form-control-sm text-right input-precio"
                           value="${precio}" min="0" style="width:100px;">
                </div>
            </td>
            <td class="text-right font-weight-medium subtotal-cell">$${formatNum(precio)}</td>
            <td>
                <input type="text" name="detalles[${idx}][nota]"
                       class="form-control form-control-sm" placeholder="Nota">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm btn-eliminar-detalle">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </td>
        </tr>`;

        $('#detalles-tbody').append(fila);
        recalcularTotal();
        $('#item-select').val('').trigger('change.select2');
    });

    // ── Detalles: eliminar fila ───────────────────────────────────────────────
    $(document).on('click', '.btn-eliminar-detalle', function () {
        $(this).closest('tr').remove();
        if ($('#detalles-tbody tr').length === 0) {
            $('#detalles-tbody').append(`
                <tr id="fila-vacia">
                    <td colspan="7" class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                        Sin ítems. Agregue productos o servicios.
                    </td>
                </tr>`);
        }
        recalcularTotal();
    });

    // ── Detalles: recalcular subtotales y total ───────────────────────────────
    function formatNum(n) {
        return Math.round(n).toLocaleString('es-CL');
    }

    function recalcularTotal() {
        let total = 0;
        const items = [];
        $('#detalles-tbody tr[data-idx]').each(function () {
            const qty   = parseFloat($(this).find('.input-cantidad').val()) || 0;
            const price = parseFloat($(this).find('.input-precio').val())   || 0;
            const sub   = qty * price;
            $(this).find('.subtotal-cell').text('$' + formatNum(sub));
            total += sub;

            const nombre = $(this).find('td:first').text().trim();
            items.push({ nombre: nombre, subtotal: sub });
        });

        const visita = parseFloat($('input[name="valor_visita"]').val()) || 0;
        const grandTotal = total + visita;
        $('#total-general').text('$' + formatNum(grandTotal));
        $('#sidebar-total').text('$' + formatNum(grandTotal));

        // Sidebar items
        $('#sidebar-items-count').text(items.length);
        let html = '';
        if (items.length === 0) {
            html = '<div class="text-muted" style="font-size:.78rem;" id="sidebar-items-vacio"><i class="fas fa-info-circle mr-1"></i>Sin ítems agregados</div>';
        } else {
            items.forEach(function(item) {
                html += '<div class="sidebar-item-line"><span>' + $('<span>').text(item.nombre.substring(0, 25)).html() + '</span><span style="font-weight:600;">$' + formatNum(item.subtotal) + '</span></div>';
            });
            if (visita > 0) {
                html += '<div class="sidebar-item-line"><span class="text-muted">Valor visita</span><span style="font-weight:600;">$' + formatNum(visita) + '</span></div>';
            }
        }
        $('#sidebar-items-list').html(html);
    }

    $(document).on('input', '.input-cantidad, .input-precio', recalcularTotal);
    $('input[name="valor_visita"]').on('input', recalcularTotal);

    recalcularTotal();
});
</script>
@endpush
@endsection
