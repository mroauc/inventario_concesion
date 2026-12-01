<style>
    /* ===== Sidebar Corporativo Roaval ===== */
    .sidebar-brand-area {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.9rem 1rem;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        text-decoration: none;
    }
    .sidebar-brand-area:hover { text-decoration: none; }
    .sidebar-brand-area .brand-logo-img {
        max-width: 180px;
        height: auto;
        filter: brightness(1.05);
    }

    .empresa-activa-bar {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.55rem 1rem;
        background: rgba(255,255,255,0.06);
        border-bottom: 1px solid rgba(255,255,255,0.08);
        position: relative;
    }
    .empresa-activa-bar .dot-activo {
        width: 8px; height: 8px;
        background: #2ecc71;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .empresa-activa-bar .info-empresa {
        font-size: 0.72rem;
        color: rgba(255,255,255,0.6);
    }
    .empresa-activa-bar .info-empresa strong {
        color: #fff;
        font-weight: 600;
    }
    .empresa-activa-bar .iconoCambiar {
        color: rgba(255,255,255,0.4);
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        font-size: 0.8rem;
        transition: color 0.2s;
    }
    .empresa-activa-bar .iconoCambiar:hover { color: rgba(255,255,255,0.7); }

    .menu-section-label {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        padding: 1rem 1rem 0.3rem;
        color: rgba(255,255,255,0.35);
        font-weight: 600;
    }

    .sub-menu { display: none; }
    .sub-menu > a { padding-left: 35px; }

    .has-treeview ul {
        background: rgba(0,0,0,0.15) !important;
    }

    .nav-item { cursor: pointer; }

    /* Active state: barra lateral naranja */
    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active,
    .sidebar-light-primary .nav-sidebar > .nav-item > .nav-link.active {
        background-color: rgba(249, 89, 20, 0.12);
        color: #fff;
        font-weight: 600;
        border-left: 3px solid #f95914;
    }
    .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link.active .nav-icon {
        color: #f95914;
    }

    /* Hover de items */
    .nav-sidebar .nav-link:hover {
        background-color: rgba(255,255,255,0.08);
    }

    /* Sub-items con dot en vez de circulo */
    .nav-treeview .nav-link .nav-icon.dot-indicator {
        width: 5px !important;
        height: 5px;
        min-width: 5px;
        background: rgba(255,255,255,0.25);
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
        vertical-align: middle;
    }
    .nav-treeview .nav-link.active .nav-icon.dot-indicator {
        background: #f95914;
    }

    .btn-primary {
        background-color: #132a56;
        border-color: #132a56;
    }
    .btn-primary:hover {
        color: #132a56;
        background-color: #fff;
        border-color: #132a56;
    }
</style>

    <aside class="main-sidebar sidebar-dark-primary elevation-4" style="overflow-x: hidden; color: white;">
        {{-- Logo Roaval --}}
        <a href="{{ route('home') }}" class="sidebar-brand-area">
            <img src="{{ asset('icon/roaval_horizontal.png') }}" alt="Roaval" class="brand-logo-img">
        </a>

        {{-- Empresa activa --}}
        <div class="empresa-activa-bar">
            <div class="dot-activo"></div>
            <div class="info-empresa">
                <strong>{{ auth()->user()->concession->nombre ?? 'ROAVAL' }}</strong> &middot; Activa
            </div>
            <a class="iconoCambiar fas fa-exchange-alt" data-toggle="modal" data-target="#myModal"></a>
        </div>
        
        <div class="sidebar" id="sidebar" data-api="tree" data-accordion=0 style="overflow: hidden; height: calc(100vh - 130px); margin-right: 1px">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                    @include('layouts.menu')
                    {{-- <div id="menuERP">
                        @include('layouts.menu')
                    </div>
                    <div id="menuCRM" style="display: none">
                        @include('layouts.menu_crm')
                    </div> --}}
                </ul>
            </nav>
        </div>
    </aside>

@push('page_scripts')
    <script>
        var url = window.location;
        // for treeview
        $('ul.nav-treeview a').filter(function() {
            return this.href == url;
        }).parentsUntil(".nav-sidebar > .nav-treeview").addClass('menu-open').prev('a').addClass('active');

        $('.main-sidebar').hover(
            function() {
                $('#sidebar').css('overflow', 'auto'); }, 
            function() { 
                $('#sidebar').css('overflow', 'hidden'); }
        );
    </script>
@endpush
