@extends('layouts.adminlte')
@section('page-title', 'Galería de Fotos')
@section('breadcrumb', 'Photos')

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card card-success card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-images mr-2"></i>Galería de Fotos — Portafolio</h3>
        <div class="card-tools">
          <span class="badge badge-success">6 fotos</span>
        </div>
      </div>
      <div class="card-body">
        <div class="row">
          @php
          $photos = [
            ['icon'=>'fa-sun','color'=>'warning','title'=>'Amanecer en Culiacán','cat'=>'Naturaleza','desc'=>'Paisaje urbano al amanecer'],
            ['icon'=>'fa-city','color'=>'primary','title'=>'Centro Histórico','cat'=>'Ciudad','desc'=>'Arquitectura colonial'],
            ['icon'=>'fa-water','color'=>'info','title'=>'Mazatlán','cat'=>'Playa','desc'=>'Costa del Pacífico'],
            ['icon'=>'fa-leaf','color'=>'success','title'=>'Desierto de Sonora','cat'=>'Naturaleza','desc'=>'Paisaje desértico'],
            ['icon'=>'fa-mountain','color'=>'secondary','title'=>'Valle de Topia','cat'=>'Paisaje','desc'=>'Sierra Madre Occidental'],
            ['icon'=>'fa-moon','color'=>'dark','title'=>'Nocturna Culiacán','cat'=>'Urbano','desc'=>'Ciudad de noche'],
          ];
          @endphp
          @foreach($photos as $ph)
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="card card-widget widget-user-2 shadow-sm">
              <div class="widget-user-header text-white" style="background: linear-gradient(135deg, #1a237e, #1565c0); height: 80px; display:flex; align-items:center; justify-content:center;">
                <i class="fas {{ $ph['icon'] }} fa-2x"></i>
              </div>
              <div class="card-footer p-0">
                <ul class="nav flex-column">
                  <li class="nav-item px-3 pt-2 pb-1">
                    <strong>{{ $ph['title'] }}</strong><br>
                    <small class="text-muted">{{ $ph['desc'] }}</small>
                  </li>
                  <li class="nav-item px-3 pb-2">
                    <span class="badge badge-{{ $ph['color'] }}">{{ $ph['cat'] }}</span>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
