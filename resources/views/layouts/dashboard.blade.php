<!DOCTYPE html>

<!-- =========================================================
* Sneat - Bootstrap 5 HTML Admin Template - Pro | v1.0.0
==============================================================

* Product Page: https://themeselection.com/products/sneat-bootstrap-html-admin-template/
* Created by: ThemeSelection
* License: You must have a valid license purchased in order to legally use the theme for your project.
* Copyright ThemeSelection (https://themeselection.com)

=========================================================
 -->
<!-- beautify ignore:start -->
<html
  lang="en"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{asset('assets/')}}/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>Dashboard</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{asset('assets/')}}/img/favicon/favicon.ico" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{asset('assets/')}}/vendor/fonts/boxicons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{asset('assets/')}}/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{asset('assets/')}}/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{asset('assets/')}}/css/demo.css" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{asset('assets/')}}/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <link rel="stylesheet" href="{{asset('assets/')}}/vendor/libs/apex-charts/apex-charts.css" />
    <link href='http://fonts.googleapis.com/css?family=Roboto' rel='stylesheet' type='text/css'>

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="{{asset('assets/')}}/vendor/js/helpers.js"></script>

    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{asset('assets/')}}/js/config.js"></script>
  </head>
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      background-color: #f5f7fa !important;
      color: #222 !important;
    }
    .card, .navbar, .footer, .layout-menu, .content-wrapper, .dropdown-menu {
      background-color: #fff !important;
      color: #222 !important;
    }
    .table {
      color: #222 !important;
    }
    .bg-info, .bg-secondary, .bg-footer-theme {
      background-color: #e3f2fd !important;
      color: #1976d2 !important;
    }
    .btn, .form-control, .form-select {
      background-color: #fff !important;
      color: #222 !important;
      border-color: #b0bec5 !important;
    }
    .btn:hover, .form-control:focus, .form-select:focus {
      background-color: #e3f2fd !important;
      color: #1976d2 !important;
    }
    .menu-inner .menu-item.active > .menu-link {
      background: #e3f2fd !important;
      color: #1976d2 !important;
    }
    .alert {
      background: #fff !important;
      color: #d32f2f !important;
      border-color: #b0bec5 !important;
    }
  </style>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo d-flex align-items-center justify-content-between">
            <a href="index.html" class="app-brand-link">
                <span class="app-brand-text demo menu-text fw-bolder ">Laboratorium Kimia</span>
          </div>
          <div class="menu-inner-shadow"></div>
          <ul class="menu-inner py-1">
            @if(auth()->check())
              <li class="menu-item {{ request()->is('home') ? 'active' : '' }}">
                  <a href="{{ url('/home') }}" class="menu-link d-flex justify-content-between align-items-center">
                      <div><i class="fa-solid fa-house menu-icon me-2"></i>Dashboard</div>
                      <i class="fa-solid fa-house menu-icon"></i>
                  </a>
              </li>
              @if (Auth::user()->roles == 'admin' || Auth::user()->roles == 'super admin')
              <li class="menu-item {{ request()->is('asisten') ? 'active' : '' }}">
                  <a href="{{ url('/asisten') }}" class="menu-link d-flex justify-content-between align-items-center">
                      <div><i class="fa-solid fa-user-tie menu-icon me-2"></i>Asisten</div>
                      <i class="fa-solid fa-user-tie menu-icon"></i>
                  </a>
              </li>
              <li class="menu-item {{ request()->is('laboratorium') ? 'active' : '' }}">
                  <a href="{{ url('/laboratorium') }}" class="menu-link d-flex justify-content-between align-items-center">
                      <div><i class="fa-solid fa-flask menu-icon me-2"></i>Laboratorium</div>
                      <i class="fa-solid fa-flask menu-icon"></i>
                  </a>
              </li>
              <li class="menu-item {{ request()->is('user') ? 'active' : '' }}">
                  <a href="{{ url('/user') }}" class="menu-link d-flex justify-content-between align-items-center">
                      <div><i class="fa-solid fa-users menu-icon me-2"></i>Data User</div>
                      <i class="fa-solid fa-users menu-icon"></i>
                  </a>
              </li>
              <li class="menu-item {{ request()->is('tahun_akademik') ? 'active' : '' }}">
                  <a href="{{ url('/tahun_akademik') }}" class="menu-link d-flex justify-content-between align-items-center">
                      <div><i class="fa-regular fa-calendar-alt menu-icon me-2"></i>Tahun akademik</div>
                      <i class="fa-regular fa-calendar-alt menu-icon"></i>
                  </a>
              </li>
              @endif
              {{-- Jadwal selalu di bagian paling bawah --}}
              <li class="menu-item {{ request()->is('jadwal') ? 'active' : '' }} mt-3">
                  <a href="{{ url('/jadwal') }}" class="menu-link d-flex justify-content-between align-items-center">
                      <div><i class="fa-solid fa-calendar-days menu-icon me-2"></i>Jadwal</div>
                      <i class="fa-solid fa-calendar-days menu-icon"></i>
                  </a>
              </li>
              @if (Auth::user()->roles == 'asisten')
              {{-- Hapus menu Tukar Jadwal Asisten collapsible agar tidak muncul di sidebar --}}
              @endif
            @endif
          </ul>
        </aside>
        <!-- / Menu -->
        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
            id="layout-navbar"
          >
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- Notifikasi Broadcast -->
                @if(auth()->check())
                  @php
                    $broadcastNotifications = auth()->user()->notifications()->where('type', 'App\\Notifications\\BroadcastPesanNotification')->orderBy('created_at', 'desc')->take(5)->get();
                    $unreadCount = auth()->user()->unreadNotifications()->where('type', 'App\\Notifications\\BroadcastPesanNotification')->count();
                  @endphp
                  <li class="nav-item dropdown">
                    <a class="nav-link position-relative" href="#" id="broadcastDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fa-solid fa-bell"></i>
                      @if($unreadCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{$unreadCount}}</span>
                      @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="broadcastDropdown" style="min-width: 300px;">
                      <li class="dropdown-header">Broadcast Pesan</li>
                      @forelse($broadcastNotifications as $notif)
                        <li class="dropdown-item small">
                          <i class="fa-solid fa-message me-1"></i> {{$notif->data['pesan']}}
                          <br><small class="text-muted">{{ $notif->created_at->diffForHumans() }}</small>
                        </li>
                      @empty
                        <li class="dropdown-item text-muted">Tidak ada pesan broadcast</li>
                      @endforelse
                    </ul>
                  </li>
                @endif
                <!-- /Notifikasi Broadcast -->
                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      <img src="{{asset('assets/')}}/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" />
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    @if(auth()->check())
                      <li>
                        <a class="dropdown-item" href="#">
                          <div class="d-flex">
                            <div class="flex-shrink-0 me-3">
                              <div class="avatar avatar-online">
                                <img src="{{asset('assets/')}}/img/avatars/2.png" alt class="w-px-40 h-auto rounded-circle" />
                              </div>
                            </div>
                            <div class="flex-grow-1">
                              <span class="fw-semibold d-block">{{Auth::user()->name}}</span>
                              <small class="text-muted">{{Auth::user()->roles}}</small>
                            </div>
                          </div>
                        </a>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                      </li>
                      @if (Auth::user()->roles == 'asisten')
                      <li>
                        <a class="dropdown-item" href="/profil">
                          <i class="fa-solid fa-user me-2"></i>
                          <span class="align-middle">My Profile</span>
                        </a>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                      </li>
                      @endif
                      <li>
                        <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault();
                                      document.getElementById('logout-form').submit();">
                         <i class="fa-solid fa-right-from-bracket me-2"></i>
                         {{ __('Logout') }}
                     </a>
                     <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                         @csrf
                     </form>

                      </li>
                    @endif
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container mt-4">
                @yield('content')
            </div>
            </div>
            <!-- / Content -->

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                <!-- Left -->
                <div class="mb-2 mb-md-0">
                  <span class="footer-text fw-bold text-primary">&copy; 2025 Obby Rizki (211001077)</span>
                </div>
                <!-- / Left -->

                <!-- Right -->
                <div>
                  <a href="#!" class="text-white me-4">
                    <i class="fab fa-facebook-f"></i>
                  </a>
                  <a href="#!" class="text-white me-4">
                    <i class="fab fa-twitter"></i>
                  </a>
                  <a href="#!" class="text-white me-4">
                    <i class="fab fa-google"></i>
                  </a>
                  <a href="#!" class="text-white">
                    <i class="fab fa-linkedin-in"></i>
                  </a>
                </div>
                <!-- / Right -->
              </div>
            </footer>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{asset('assets/')}}/vendor/libs/jquery/jquery.js"></script>
    <script src="{{asset('assets/')}}/vendor/libs/popper/popper.js"></script>
    <script src="{{asset('assets/')}}/vendor/js/bootstrap.js"></script>
    <script src="{{asset('assets/')}}/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="{{asset('assets/')}}/vendor/js/menu.js"></script>
    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="{{asset('assets/')}}/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="{{asset('assets/')}}/js/main.js"></script>

    <!-- Page JS -->
    <script src="{{asset('assets/')}}/js/dashboards-analytics.js"></script>

    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
