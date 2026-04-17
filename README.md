# Homework 9 — Integración de AdminLTE en Laravel

**Materia:** Desarrollo de Aplicaciones Web  
**Alumno:** Andrew Tran  
**Institución:** Universidad Tecmilenio — 2026

## Descripción

Extensión de la Activity 11: las vistas con herencia en Blade se integran dentro de un panel administrativo usando **AdminLTE 3**, un template Bootstrap profesional para dashboards.

## Secciones

| Ruta | Vista | Descripción |
|------|-------|-------------|
| `/admin` | Home | Dashboard con widgets y tabla de navegación |
| `/admin/photos` | Photos | Galería adaptada a tarjetas AdminLTE |
| `/admin/contact` | Contact | Formulario con componentes nativos AdminLTE |

## Instalación

```bash
git clone https://github.com/nox-sudo/homework-9-adminlte.git
cd homework-9-adminlte
composer install
cp .env.example .env
php artisan key:generate
php artisan adminlte:install --only=assets
php artisan serve
```

## Tecnologías

- Laravel 10
- AdminLTE 3 (jeroennoten/laravel-adminlte)
- Bootstrap 4
- Font Awesome 6

## Conceptos aplicados

- Integración de template externo (AdminLTE) en Laravel
- Sidebar dinámico con sección activa resaltada
- Reutilización de vistas de Activity 11 con cambios mínimos
- Componentes nativos de AdminLTE: callouts, small-boxes, input-groups
