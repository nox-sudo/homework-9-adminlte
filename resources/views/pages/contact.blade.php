@extends('layouts.adminlte')
@section('page-title', 'Contacto')
@section('breadcrumb', 'Contact')

@section('content')
<div class="row">
  <div class="col-md-4">
    <div class="card card-primary card-outline">
      <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-1"></i>Información</h3></div>
      <div class="card-body">
        <div class="callout callout-info">
          <h6><i class="fas fa-envelope mr-1"></i> Email</h6>
          <p class="mb-0">equipo.t11@tecmilenio.mx</p>
        </div>
        <div class="callout callout-success">
          <h6><i class="fas fa-map-marker-alt mr-1"></i> Campus</h6>
          <p class="mb-0">Culiacán, Sinaloa</p>
        </div>
        <div class="callout callout-warning">
          <h6><i class="fas fa-clock mr-1"></i> Horario</h6>
          <p class="mb-0">Lun – Vie, 9am – 6pm</p>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-8">
    <div class="card card-primary card-outline">
      <div class="card-header"><h3 class="card-title"><i class="fas fa-paper-plane mr-1"></i>Enviar Mensaje</h3></div>
      <div class="card-body">
        <div class="form-group">
          <label>Nombre completo</label>
          <div class="input-group">
            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
            <input type="text" class="form-control" placeholder="Tu nombre completo">
          </div>
        </div>
        <div class="form-group">
          <label>Correo electrónico</label>
          <div class="input-group">
            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
            <input type="email" class="form-control" placeholder="correo@ejemplo.com">
          </div>
        </div>
        <div class="form-group">
          <label>Mensaje</label>
          <textarea class="form-control" rows="4" placeholder="Escribe tu mensaje aquí..."></textarea>
        </div>
        <button type="button" class="btn btn-primary btn-block">
          <i class="fas fa-paper-plane mr-1"></i> Enviar mensaje
        </button>
      </div>
    </div>
  </div>
</div>
@endsection
