<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Garage Auto') - Gestion de Garage</title>
    
    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">
    
    <!-- App CSS -->
    <link href="{{ asset('assets/css/vendor.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css">
    
    @stack('styles')
</head>

<body>
    <!-- Begin page -->
    <div id="wrapper">
        
        <!-- ========== Left Sidebar Start ========== -->
        <div class="left-side-menu">
            <div class="h-100" data-simplebar>

                <!-- Logo -->
                <div class="logo-box">
                    <a href="{{ route('dashboard') }}" class="logo logo-dark text-center">
                         <img src="{{ asset('assets/images/imagegarage.png') }}" alt="Garage Logo"  width="250px" >
                        {{-- <span class="logo-lg">
                            <h3 class="text-wj
                             mb-0">🚗 GARAGE</h3>
                        </span> --}}

                        <span class="logo-sm">
                            <span class="fs-4">🚗</span>
                        </span>
                    </a>
                </div>

                <!--- Sidemenu -->
                <ul class="side-nav">
                    
                    <li class="side-nav-title side-nav-item">Navigation</li>

                    <!-- Dashboard -->
                    <li class="side-nav-item">
                        <a href="{{ route('dashboard') }}" class="side-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="ti ti-dashboard"></i>
                            <span> Tableau de bord </span>
                        </a>
                    </li>

                    <!-- Véhicules -->
                    <li class="side-nav-item {{ request()->is('vehicles*') ? 'menuitem-active' : '' }}">
                        <a data-bs-toggle="collapse" href="#sidebarVehicles" aria-expanded="{{ request()->is('vehicles*') ? 'true' : 'false' }}" aria-controls="sidebarVehicles" class="side-nav-link">
                            <i class="ti ti-car"></i>
                            <span> Véhicules </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ request()->is('vehicles*') ? 'show' : '' }}" id="sidebarVehicles">
                            <ul class="side-nav-second-level">
                                <li class="{{ request()->routeIs('vehicles.index') ? 'active' : '' }}">
                                    <a href="{{ route('vehicles.index') }}">Liste des véhicules</a>
                                </li>
                                <li class="{{ request()->routeIs('vehicles.create') ? 'active' : '' }}">
                                    <a href="{{ route('vehicles.create') }}">Nouveau véhicule</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- Techniciens -->
                    <li class="side-nav-item {{ request()->is('techniciens*') ? 'menuitem-active' : '' }}">
                        <a data-bs-toggle="collapse" href="#sidebarTechniciens" aria-expanded="{{ request()->is('techniciens*') ? 'true' : 'false' }}" aria-controls="sidebarTechniciens" class="side-nav-link">
                            <i class="ti ti-tool"></i>
                            <span> Techniciens </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ request()->is('techniciens*') ? 'show' : '' }}" id="sidebarTechniciens">
                            <ul class="side-nav-second-level">
                                <li class="{{ request()->routeIs('techniciens.index') ? 'active' : '' }}">
                                    <a href="{{ route('techniciens.index') }}">Liste des techniciens</a>
                                </li>
                                <li class="{{ request()->routeIs('techniciens.create') ? 'active' : '' }}">
                                    <a href="{{ route('techniciens.create') }}">Nouveau technicien</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <!-- Réparations -->
                    <li class="side-nav-item {{ request()->is('reparations*') ? 'menuitem-active' : '' }}">
                        <a data-bs-toggle="collapse" href="#sidebarReparations" aria-expanded="{{ request()->is('reparations*') ? 'true' : 'false' }}" aria-controls="sidebarReparations" class="side-nav-link">
                            <i class="ti ti-settings"></i>
                            <span> Réparations </span>
                            <span class="menu-arrow"></span>
                        </a>
                        <div class="collapse {{ request()->is('reparations*') ? 'show' : '' }}" id="sidebarReparations">
                            <ul class="side-nav-second-level">
                                <li class="{{ request()->routeIs('reparations.index') ? 'active' : '' }}">
                                    <a href="{{ route('reparations.index') }}">Liste des réparations</a>
                                </li>
                                <li class="{{ request()->routeIs('reparations.create') ? 'active' : '' }}">
                                    <a href="{{ route('reparations.create') }}">Nouvelle réparation</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                </ul>
                <!-- End Sidebar -->

                <div class="clearfix"></div>

            </div>
            <!-- Sidebar -left -->
        </div>
        <!-- Left Sidebar End -->

        <!-- ============================================================== -->
        <!-- Start Page Content here -->
        <!-- ============================================================== -->

        <div class="content-page">
            <div class="content">

                <!-- Topbar Start -->
                <div class="navbar-custom">
                    <ul class="list-unstyled topbar-menu float-end mb-0">
                        <li class="dropdown notification-list d-lg-none">
                            <a class="nav-link dropdown-toggle arrow-none" data-bs-toggle="dropdown" href="#" role="button" aria-haspopup="false" aria-expanded="false">
                                <i class="ti ti-search"></i>
                            </a>
                        </li>
                    </ul>
                    <button class="button-menu-mobile open-left">
                        <i class="ti ti-menu-2"></i>
                    </button>
                    <div class="app-search dropdown d-none d-lg-block">
                        <form>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Rechercher..." id="top-search">
                                <span class="input-group-text"><i class="ti ti-search"></i></span>
                            </div>
                        </form>
                    </div>
                </div>
                <!-- end Topbar -->

                <!-- Start Content-->
                <div class="container-fluid">

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <i class="ti ti-check me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            <i class="ti ti-alert-circle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            <i class="ti ti-alert-circle me-2"></i>
                            <strong>Erreurs de validation :</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')

                </div>
                <!-- container -->

            </div>
            <!-- content -->

            <!-- Footer Start -->
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            {{ date('Y') }} © Garage Auto
                        </div>
                        <div class="col-md-6">
                            <div class="text-md-end footer-links d-none d-md-block">
                                <a href="javascript: void(0);">À propos</a>
                                <a href="javascript: void(0);">Support</a>
                                <a href="javascript: void(0);">Contact</a>
                            </div>
                        </div>
                    </div>
                </div>
            </footer>
            <!-- end Footer -->

        </div>

        <!-- ============================================================== -->
        <!-- End Page content -->
        <!-- ============================================================== -->

    </div>
    <!-- END wrapper -->

    <!-- App js -->
    <script src="{{ asset('assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
    
    @stack('scripts')

</body>
</html>
