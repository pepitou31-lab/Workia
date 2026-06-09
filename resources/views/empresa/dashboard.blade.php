@extends('layouts.app')

@section('title', 'Panel Empresa - Workia')

@section('content')
<div class="container" style="max-width: 960px;">

    {{-- Encabezado --}}
    <div class="mb-4 p-4" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.1);">
        <h2 style="color:#667eea; font-weight:700; margin:0;">
            {{ $empresa->nombre ?? $user->name }}
        </h2>
        <p class="text-muted mb-0 mt-1">Panel de Empresa &mdash; publica ofertas y revisa candidatos</p>

        @unless($empresa)
            <div class="alert alert-warning mt-3 mb-0" style="border-radius:8px;">
                <strong>Completa tu perfil de empresa</strong> para publicar ofertas.
                <a href="#" class="alert-link ms-2">Configurar ahora</a>
            </div>
        @endunless
    </div>

    {{-- Estadísticas --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-top:4px solid #667eea;">
                <h1 style="color:#667eea; font-weight:700; font-size:2.5rem;">{{ $totalOfertas }}</h1>
                <p class="text-muted mb-0">Ofertas Publicadas</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-top:4px solid #10b981;">
                <h1 style="color:#10b981; font-weight:700; font-size:2.5rem;">{{ $ofertasActivas }}</h1>
                <p class="text-muted mb-0">Activas</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-top:4px solid #f59e0b;">
                <h1 style="color:#f59e0b; font-weight:700; font-size:2.5rem;">{{ $totalPostulantes }}</h1>
                <p class="text-muted mb-0">Total Postulantes</p>
            </div>
        </div>
    </div>

    {{-- Acciones rápidas --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="p-4" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-left:4px solid #667eea;">
                <h5 style="color:#667eea; font-weight:600;">Nueva Oferta</h5>
                <p class="text-muted small mb-3">Publica una nueva vacante laboral</p>
                <a href="#" class="btn btn-sm text-white" style="background:linear-gradient(135deg,#667eea,#764ba2); border:none; border-radius:8px; padding:8px 20px;">
                    Crear Oferta
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-left:4px solid #f59e0b;">
                <h5 style="color:#f59e0b; font-weight:600;">Perfil de Empresa</h5>
                <p class="text-muted small mb-3">Actualiza la información de tu empresa</p>
                <a href="#" class="btn btn-sm text-white" style="background:#f59e0b; border:none; border-radius:8px; padding:8px 20px;">
                    Editar Perfil
                </a>
            </div>
        </div>
    </div>

    {{-- Mis ofertas --}}
    <div class="p-4" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08);">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 style="color:#333; font-weight:600; margin:0;">Mis últimas ofertas</h5>
            <a href="#" class="btn btn-sm" style="background:#f0f4ff; color:#667eea; border:none; border-radius:8px;">Ver todas</a>
        </div>

        @forelse($ultimasOfertas as $oferta)
            <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom:1px solid #f0f0f0;">
                <div>
                    <p class="mb-0 fw-semibold" style="color:#333;">{{ $oferta->titulo }}</p>
                    <small class="text-muted">{{ $oferta->ubicacion }} &bull; {{ $oferta->categoria }}</small>
                </div>
                <div class="text-end">
                    <span class="badge rounded-pill px-3 py-2 me-2"
                        style="background:{{ $oferta->estado === 'activa' ? '#d1fae5' : '#fee2e2' }};
                               color:{{ $oferta->estado === 'activa' ? '#065f46' : '#991b1b' }};">
                        {{ ucfirst($oferta->estado) }}
                    </span>
                    <small class="text-muted">{{ $oferta->postulaciones_count }} postulante(s)</small>
                </div>
            </div>
        @empty
            <p class="text-muted text-center py-4 mb-0">No tienes ofertas publicadas aún. ¡Crea la primera!</p>
        @endforelse
    </div>

</div>
@endsection
