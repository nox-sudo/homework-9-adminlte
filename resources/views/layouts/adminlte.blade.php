<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Task 9 — AdminLTE</title>
  <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    .brand-link { background: #1a237e !important; }
    .brand-link .brand-text { color: #fff !important; font-weight: 700; }
    .brand-link .brand-image { opacity: 1; border-radius: 50%; background: #00897b; padding: 4px; }
    .nav-sidebar .nav-item .nav-link.active {
      background-color: #00897b !important;
      color: #fff !important;
    }
    .nav-sidebar .nav-item .nav-link { color: #c8cfd8; }
    .nav-sidebar .nav-item .nav-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
    .sidebar { background: #1a237e !important; }
    .main-sidebar { background: #1a237e !important; }
    .content-header h1 { font-size: 1.5rem; color: #1a237e; font-weight: 700; }
    .breadcrumb-item.active { color: #00897b; }
    .main-footer { background: #1a237e; color: rgba(255,255,255,0.7); font-size: 13px; }
    .main-footer a { color: #80cbc4; }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
      <li class="nav-item d-none d-sm-inline-block"><a href="{{ route('admin.home') }}" class="nav-link">Inicio</a></li>
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><span class="nav-link text-muted">Andrew Tran — Tecmilenio 2026</span></li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.home') }}" class="brand-link">
      <span class="brand-image img-circle elevation-3" style="background:#00897b;display:inline-flex;align-items:center;justify-content:center;width:33px;height:33px;margin-left:8px;">
        <i class="fas fa-code" style="color:#fff;font-size:14px;"></i>
      </span>
      <span class="brand-text font-weight-bold">&nbsp;Task 9</span>
    </a>
    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <div style="width:34px;height:34px;border-radius:50%;background:#00897b;display:flex;align-items:center;justify-content:center;">
            <i class="fas fa-user" style="color:#fff;font-size:14px;"></i>
          </div>
        </div>
        <div class="info">
          <a href="#" class="d-block" style="color:#fff;">Andrew Tran</a>
        </div>
      </div>
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
          <li class="nav-item">
            <a href="{{ route('admin.home') }}" class="nav-link {{ request()->routeIs('admin.home') ? 'active' : '' }}">
              <i class="nav-icon fas fa-home"></i>
              <p>Home</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.photos') }}" class="nav-link {{ request()->routeIs('admin.photos') ? 'active' : '' }}">
              <i class="nav-icon fas fa-images"></i>
              <p>Photos</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.contact') }}" class="nav-link {{ request()->routeIs('admin.contact') ? 'active' : '' }}">
              <i class="nav-icon fas fa-envelope"></i>
              <p>Contact</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content Wrapper -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>@yield('page-title', 'Dashboard')</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">Home</a></li>
              <li class="breadcrumb-item active">@yield('breadcrumb', 'Dashboard')</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <div class="content">
      <div class="container-fluid">
        @yield('content')
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer class="main-footer">
    <strong>Activity 11 &amp; Homework 9</strong> &nbsp;·&nbsp;
    <strong style="color:#80cbc4;">Andrew Tran</strong> &nbsp;·&nbsp;
    Tecmilenio 2026
    <div class="float-right d-none d-sm-inline-block">
      <b>Desarrollo de Aplicaciones Web</b>
    </div>
  </footer>

</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>
</body>
</html>
