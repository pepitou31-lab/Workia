@extends('layouts.app')

@section('title', 'Mi Panel - Workia')

@section('content')
<div class="container" style="max-width: 960px;">

    {{-- Encabezado --}}
    <div class="mb-4 p-4" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.1);">
        <h2 style="color:#667eea; font-weight:700; margin:0;">
            Bienvenido/a, {{ $user->name }}
        </h2>
        <p class="text-muted mb-0 mt-1">Panel de Candidato &mdash; gestiona tus postulaciones y busca empleo</p>
    </div>

    {{-- Estadísticas --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-top:4px solid #667eea;">
                <h1 style="color:#667eea; font-weight:700; font-size:2.5rem;">{{ $totalPostulaciones }}</h1>
                <p class="text-muted mb-0">Total Postulaciones</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-top:4px solid #f59e0b;">
                <h1 style="color:#f59e0b; font-weight:700; font-size:2.5rem;">{{ $pendientes }}</h1>
                <p class="text-muted mb-0">Pendientes</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-top:4px solid #10b981;">
                <h1 style="color:#10b981; font-weight:700; font-size:2.5rem;">{{ $aceptadas }}</h1>
                <p class="text-muted mb-0">Aceptadas</p>
            </div>
        </div>
    </div>

    {{-- Acciones rápidas --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="p-4" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-left:4px solid #667eea;">
                <h5 style="color:#667eea; font-weight:600;">Buscar Empleos</h5>
                <p class="text-muted small mb-3">Explora ofertas por categoría, ubicación y salario</p>
                <a href="#" class="btn btn-sm text-white" style="background:linear-gradient(135deg,#667eea,#764ba2); border:none; border-radius:8px; padding:8px 20px;">
                    Ver Ofertas
                </a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-4" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-left:4px solid #10b981;">
                <h5 style="color:#10b981; font-weight:600;">Mi Perfil</h5>
                <p class="text-muted small mb-3">Actualiza tu CV y datos de contacto</p>
                <a href="#" class="btn btn-sm text-white" style="background:#10b981; border:none; border-radius:8px; padding:8px 20px;">
                    Editar Perfil
                </a>
            </div>
        </div>
    </div>

    {{-- Últimas postulaciones --}}
    <div class="p-4" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08);">
        <h5 style="color:#333; font-weight:600; margin-bottom:20px;">Mis últimas postulaciones</h5>

        @forelse($postulaciones as $p)
            <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom:1px solid #f0f0f0;">
                <div>
                    <p class="mb-0 fw-semibold" style="color:#333;">{{ $p->oferta->titulo }}</p>
                    <small class="text-muted">{{ $p->oferta->empresa->nombre ?? '—' }} &bull; {{ $p->created_at->format('d/m/Y') }}</small>
                </div>
                <span class="badge rounded-pill px-3 py-2"
                    style="background:{{ $p->estado === 'aceptado' ? '#d1fae5' : ($p->estado === 'rechazado' ? '#fee2e2' : '#fef3c7') }};
                           color:{{ $p->estado === 'aceptado' ? '#065f46' : ($p->estado === 'rechazado' ? '#991b1b' : '#92400e') }};">
                    {{ ucfirst($p->estado) }}
                </span>
            </div>
        @empty
            <p class="text-muted text-center py-4 mb-0">Aún no has aplicado a ninguna oferta. ¡Empieza a buscar!</p>
        @endforelse
    </div>

</div>
@endsection
