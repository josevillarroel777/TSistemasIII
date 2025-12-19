<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Laravel'))</title>
    
    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css">
    
    @stack('css')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>
        </nav>
        
        <!-- Sidebar -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="{{ url('/') }}" class="brand-link">
                <span class="brand-text font-weight-light">{{ config('app.name', 'Laravel') }}</span>
            </a>
            
            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <!-- Ejemplo de items - AJUSTA ESTOS -->
                        <li class="nav-item">
                            <a href="{{ route('home') }}" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('conductor.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Conductores</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('bus.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-bus"></i>
                                <p>Buses</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('terminal.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-terminal"></i>
                                <p>Terminales</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('pasajero.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-terminal"></i>
                                <p>Pasajeros</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('viaje.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-terminal"></i>
                                <p>Viajes</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('boleto.index') }}" class="nav-link">
                                <i class="nav-icon fas fa-terminal"></i>
                                <p>Boletos</p>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>
        
        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Content Header -->
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1 class="m-0">@yield('content_header', 'Dashboard')</h1>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <section class="content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </section>
        </div>
        
        <!-- Footer -->
        <footer class="main-footer">
            <strong>Copyright &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}</strong>
        </footer>
    </div>
    
    <!-- jQuery -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    
    <!-- Bootstrap 4 -->
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- AdminLTE -->
    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
    
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Fix para aria-hidden -->
    <script>
    $(document).ready(function() {
        // 1. Remover aria-hidden existente
        $('.wrapper').removeAttr('aria-hidden');
        
        // 2. Prevenir que se agregue en modales
        $(document).on('show.bs.modal', '.modal', function() {
            $('.wrapper').removeAttr('aria-hidden');
        });
        
        // 3. Limpiar backdrop al cerrar
        $(document).on('hidden.bs.modal', '.modal', function() {
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
        });
    });
    </script>
    
    @stack('js')
</body>
</html>