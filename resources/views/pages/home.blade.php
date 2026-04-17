@extends('layouts.adminlte')
@section('page-title', 'Home')
@section('breadcrumb', 'Home')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-home mr-2"></i>Bienvenido al Panel Administrativo</h3>
      </div>
      <div class="card-body">
        <p class="text-muted">Este panel integra las vistas de la Activity 11 dentro de AdminLTE. Cada sección hereda el layout de AdminLTE pero mantiene su propio contenido.</p>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-lg-4 col-6">
    <div class="small-box bg-info">
      <div class="inner"><h3>3</h3><p>Secciones activas</p></div>
      <div class="icon"><i class="fas fa-layer-group"></i></div>
      <a href="{{ route('admin.home') }}" class="small-box-footer">Ver más <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-4 col-6">
    <div class="small-box bg-success">
      <div class="inner"><h3>6</h3><p>Fotos en galería</p></div>
      <div class="icon"><i class="fas fa-images"></i></div>
      <a href="{{ route('admin.photos') }}" class="small-box-footer">Ver galería <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-4 col-6">
    <div class="small-box bg-warning">
      <div class="inner"><h3>1</h3><p>Formulario de contacto</p></div>
      <div class="icon"><i class="fas fa-envelope"></i></div>
      <a href="{{ route('admin.contact') }}" class="small-box-footer">Ir a contacto <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header"><h3 class="card-title">Navegación del sitio</h3></div>
      <div class="card-body p-0">
        <table class="table table-striped">
          <thead><tr><th>Sección</th><th>URL</th><th>Descripción</th><th>Estado</th></tr></thead>
          <tbody>
            <tr><td><i class="fas fa-home text-primary mr-1"></i> Home</td><td><code>/admin</code></td><td>Página principal del panel</td><td><span class="badge badge-success">Activo</span></td></tr>
            <tr><td><i class="fas fa-images text-success mr-1"></i> Photos</td><td><code>/admin/photos</code></td><td>Galería de fotos del portafolio</td><td><span class="badge badge-success">Activo</span></td></tr>
            <tr><td><i class="fas fa-envelope text-warning mr-1"></i> Contact</td><td><code>/admin/contact</code></td><td>Formulario de contacto</td><td><span class="badge badge-success">Activo</span></td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
