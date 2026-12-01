{{-- =============================================
     PRINCIPAL
     ============================================= --}}
<li class="nav-header menu-section-label">Principal</li>

{{-- INICIO --}}
<li class="nav-item">
    <a href="{{ route('home') }}"
       class="nav-link {{ Request::is('/') || Request::is('home*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-home"></i>
        <p>Inicio</p>
    </a>
</li>

{{-- =============================================
     INVENTARIO (Submenu)
     ============================================= --}}
@canany(['productos.ver', 'bodegas.ver', 'categorias.ver'])
@php
    $inventarioActivo = Request::is('products*') || Request::is('stores*') || Request::is('categoryProducts*') || Request::is('product/importar*');
@endphp
<li class="nav-item has-treeview {{ $inventarioActivo ? 'menu-open' : '' }}">
    <a href="#" class="nav-link {{ $inventarioActivo ? 'active' : '' }}">
        <i class="nav-icon fas fa-boxes"></i>
        <p>
            Inventario
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        @can('productos.ver')
        <li class="nav-item">
            <a href="{{ route('products.index') }}"
               class="nav-link {{ Request::is('products*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Productos</p>
            </a>
        </li>
        @endcan
        @can('bodegas.ver')
        <li class="nav-item">
            <a href="{{ route('stores.index') }}"
               class="nav-link {{ Request::is('stores*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Bodegas</p>
            </a>
        </li>
        @endcan
        @can('categorias.ver')
        <li class="nav-item">
            <a href="{{ route('categoryProducts.index') }}"
               class="nav-link {{ Request::is('categoryProducts*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Categorías</p>
            </a>
        </li>
        @endcan
        @can('productos.importar')
        <li class="nav-item">
            <a href="{{ route('products.index_importar') }}"
               class="nav-link {{ Request::is('product/importar*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Importar Productos</p>
            </a>
        </li>
        @endcan
    </ul>
</li>
@endcanany

{{-- =============================================
     SERVICIO TÉCNICO (Submenu)
     ============================================= --}}
@canany(['ordenes.ver', 'clientes.ver', 'tecnicos.ver', 'servicios.ver', 'artefactos.ver', 'tipo_artefactos.ver'])
@php
    $servicioActivo = Request::is('ordenes_servicio*') || Request::is('tecnicos*') || Request::is('clientes*') || Request::is('servicios*') || Request::is('artefactos*') || Request::is('tipo_artefactos*');
@endphp
<li class="nav-item has-treeview {{ $servicioActivo ? 'menu-open' : '' }}">
    <a href="#" class="nav-link {{ $servicioActivo ? 'active' : '' }}">
        <i class="nav-icon fas fa-tools"></i>
        <p>
            Servicio Técnico
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        @can('ordenes.ver')
        <li class="nav-item">
            <a href="{{ route('ordenes_servicio.index') }}"
               class="nav-link {{ Request::is('ordenes_servicio*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Órdenes de Servicio</p>
            </a>
        </li>
        @endcan
        @can('clientes.ver')
        <li class="nav-item">
            <a href="{{ route('clientes.index') }}"
               class="nav-link {{ Request::is('clientes*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Clientes</p>
            </a>
        </li>
        @endcan
        @can('tecnicos.ver')
        <li class="nav-item">
            <a href="{{ route('tecnicos.index') }}"
               class="nav-link {{ Request::is('tecnicos*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Técnicos</p>
            </a>
        </li>
        @endcan
        @can('servicios.ver')
        <li class="nav-item">
            <a href="{{ route('servicios.index') }}"
               class="nav-link {{ Request::is('servicios*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Servicios</p>
            </a>
        </li>
        @endcan
        @can('artefactos.ver')
        <li class="nav-item">
            <a href="{{ route('artefactos.index') }}"
               class="nav-link {{ Request::is('artefactos') || Request::is('artefactos/create') || Request::is('artefactos/*/edit') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Artefactos</p>
            </a>
        </li>
        @endcan
        @can('artefactos.importar')
        <li class="nav-item">
            <a href="{{ route('artefactos.index_importar') }}"
               class="nav-link {{ Request::is('artefactos/importar') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Importar Artefactos</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('artefactos.historial') }}"
               class="nav-link {{ Request::is('artefactos/historial-importacion') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Historial Importación</p>
            </a>
        </li>
        @endcan
        @can('tipo_artefactos.ver')
        <li class="nav-item">
            <a href="{{ route('tipo_artefactos.index') }}"
               class="nav-link {{ Request::is('tipo_artefactos*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Tipos de Artefacto</p>
            </a>
        </li>
        @endcan
    </ul>
</li>
@endcanany

{{-- =============================================
     FLUJO DE CAJA
     ============================================= --}}
@can('flujo_caja.ver')
<li class="nav-item">
    <a href="{{ route('flujo_caja.index') }}"
       class="nav-link {{ Request::is('flujo-caja*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-cash-register"></i>
        <p>Flujo de Caja</p>
    </a>
</li>
@endcan

{{-- =============================================
     FACTURACION ELECTRONICA (Submenu)
     ============================================= --}}
@canany(['dte.configuracion', 'dte.certificados', 'dte.folios', 'dte.boletas.ver', 'dte.boletas.emitir'])
@php
    $dteActivo = Request::is('dte*');
@endphp
<li class="nav-item has-treeview {{ $dteActivo ? 'menu-open' : '' }}">
    <a href="#" class="nav-link {{ $dteActivo ? 'active' : '' }}">
        <i class="nav-icon fas fa-file-invoice"></i>
        <p>
            Facturación
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        @can('dte.configuracion')
        <li class="nav-item">
            <a href="{{ route('dte.configuracion.index') }}"
               class="nav-link {{ Request::is('dte/configuracion*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Config. Fiscal</p>
            </a>
        </li>
        @endcan
        @can('dte.certificados')
        <li class="nav-item">
            <a href="{{ route('dte.certificados.index') }}"
               class="nav-link {{ Request::is('dte/certificados*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Certificados</p>
            </a>
        </li>
        @endcan
        @can('dte.folios')
        <li class="nav-item">
            <a href="{{ route('dte.cafs.index') }}"
               class="nav-link {{ Request::is('dte/cafs*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Folios (CAF)</p>
            </a>
        </li>
        @endcan
        @can('dte.boletas.emitir')
        <li class="nav-item">
            <a href="{{ route('dte.boleta_rapida.create') }}"
               class="nav-link {{ Request::is('dte/venta-rapida*') ? 'active' : '' }}">
                <i class="fas fa-bolt nav-icon text-warning"></i>
                <p>Venta Rapida</p>
            </a>
        </li>
        @endcan
        @can('dte.boletas.ver')
        <li class="nav-item">
            <a href="{{ route('dte.boletas.index') }}"
               class="nav-link {{ Request::is('dte/boletas*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Boletas</p>
            </a>
        </li>
        @endcan
        @can('dte.consultar')
        <li class="nav-item">
            <a href="{{ route('dte.consulta.index') }}"
               class="nav-link {{ Request::is('dte/consulta*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Estado SII</p>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dte.rcof.index') }}"
               class="nav-link {{ Request::is('dte/rcof*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>RCOF</p>
            </a>
        </li>
        @endcan
    </ul>
</li>
@endcanany

{{-- =============================================
     OFERTAS (retail a la venta)
     ============================================= --}}
@can('ofertas.ver')
<li class="nav-item">
    <a href="{{ route('ofertas.index') }}"
       class="nav-link {{ Request::is('ofertas*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-tags"></i>
        <p>Ofertas</p>
    </a>
</li>
@endcan

{{-- =============================================
     SISTEMA
     ============================================= --}}
<li class="nav-header menu-section-label">Sistema</li>

@canany(['concesiones.ver', 'representantes.ver', 'historial.ver'])
@php
    $adminActivo = Request::is('concessions*') || Request::is('representative*') || Request::is('historial*');
@endphp
<li class="nav-item has-treeview {{ $adminActivo ? 'menu-open' : '' }}">
    <a href="#" class="nav-link {{ $adminActivo ? 'active' : '' }}">
        <i class="nav-icon fas fa-sliders-h"></i>
        <p>
            Administración
            <i class="right fas fa-angle-left"></i>
        </p>
    </a>
    <ul class="nav nav-treeview">
        @can('concesiones.ver')
        <li class="nav-item">
            <a href="{{ route('concessions.index') }}"
               class="nav-link {{ Request::is('concessions*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Concesiones</p>
            </a>
        </li>
        @endcan
        @can('representantes.ver')
        <li class="nav-item">
            <a href="{{ route('representative.index') }}"
               class="nav-link {{ Request::is('representative*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Representantes</p>
            </a>
        </li>
        @endcan
        @can('historial.ver')
        <li class="nav-item">
            <a href="{{ route('logs.index') }}"
               class="nav-link {{ Request::is('historial*') ? 'active' : '' }}">
                <span class="nav-icon dot-indicator"></span>
                <p>Historial</p>
            </a>
        </li>
        @endcan
    </ul>
</li>
@endcanany

{{-- ROLES Y PERMISOS --}}
@role('super_admin')
<li class="nav-item">
    <a href="{{ route('roles.index') }}"
       class="nav-link {{ Request::is('roles*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-shield-alt"></i>
        <p>Roles y Permisos</p>
    </a>
</li>
@endrole

{{-- USUARIOS --}}
@can('usuarios.ver')
<li class="nav-item">
    <a href="{!! route('users.index') !!}"
       class="nav-link {{ Request::is('users*') ? 'active' : '' }}">
        <i class="nav-icon fas fa-users-cog"></i>
        <p>Usuarios</p>
    </a>
</li>
@endcan

{{-- MENSAJES --}}
@can('mensajes.ver')
@php $mensajesSinLeer = \App\Models\ContactoLanding::where('leido', false)->count(); @endphp
<li class="nav-item">
    <a href="{!! route('mensajes.index') !!}"
       class="nav-link {{ Request::is('mensajes-contacto*') ? 'active' : '' }}">
       <i class="nav-icon fas fa-inbox"></i>
        <p>
            Mensajes Contacto
            @if($mensajesSinLeer)
            <span class="badge badge-danger right" style="background:#f95914">{{ $mensajesSinLeer }}</span>
            @endif
        </p>
    </a>
</li>
@endcan