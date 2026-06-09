@extends('layouts.app')

@section('title', 'Panel Admin - Workia')

@section('content')
<div class="container" style="max-width: 960px;">

    {{-- Encabezado --}}
    <div class="mb-4 p-4" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.1);">
        <h2 style="color:#667eea; font-weight:700; margin:0;">Panel de Administración</h2>
        <p class="text-muted mb-0 mt-1">Modera usuarios, ofertas y el contenido del sistema</p>
    </div>

    {{-- Estadísticas generales --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-top:4px solid #667eea;">
                <h1 style="color:#667eea; font-weight:700; font-size:2.5rem;">{{ $totalUsuarios }}</h1>
                <p class="text-muted mb-0">Total Usuarios</p>
                <small class="text-muted">{{ $totalCandidatos }} candidatos &bull; {{ $totalEmpresas }} empresas</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-top:4px solid #10b981;">
                <h1 style="color:#10b981; font-weight:700; font-size:2.5rem;">{{ $totalOfertas }}</h1>
                <p class="text-muted mb-0">Ofertas Totales</p>
                <small class="text-muted">{{ $ofertasActivas }} activas</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08); border-top:4px solid #f59e0b;">
                <h1 style="color:#f59e0b; font-weight:700; font-size:2.5rem;">{{ $totalPostulaciones }}</h1>
                <p class="text-muted mb-0">Postulaciones</p>
            </div>
        </div>
    </div>

    {{-- Acciones de administración --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08);">
                <h5 style="color:#667eea; font-weight:600;">Usuarios</h5>
                <p class="text-muted small mb-3">Gestionar y moderar cuentas</p>
                <a href="#" class="btn btn-sm text-white" style="background:linear-gradient(135deg,#667eea,#764ba2); border:none; border-radius:8px; padding:8px 20px;">
                    Ver Usuarios
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08);">
                <h5 style="color:#10b981; font-weight:600;">Ofertas</h5>
                <p class="text-muted small mb-3">Moderar publicaciones activas</p>
                <a href="#" class="btn btn-sm text-white" style="background:#10b981; border:none; border-radius:8px; padding:8px 20px;">
                    Ver Ofertas
                </a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 text-center" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08);">
                <h5 style="color:#f59e0b; font-weight:600;">Postulaciones</h5>
                <p class="text-muted small mb-3">Revisar actividad del sistema</p>
                <a href="#" class="btn btn-sm text-white" style="background:#f59e0b; border:none; border-radius:8px; padding:8px 20px;">
                    Ver Todo
                </a>
            </div>
        </div>
    </div>

    {{-- Últimos usuarios registrados --}}
    <div class="p-4" style="background:white; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,.08);">
        <h5 style="color:#333; font-weight:600; margin-bottom:20px;">Últimos usuarios registrados</h5>

        @foreach($ultimosUsuarios as $u)
            <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom:1px solid #f0f0f0;">
                <div>
                    <p class="mb-0 fw-semibold" style="color:#333;">{{ $u->name }}</p>
                    <small class="text-muted">{{ $u->email }}</small>
                </div>
                <div class="text-end">
                    <span class="badge rounded-pill px-3 py-2"
                        style="background:#f0f4ff; color:#667eea;">
                        {{ ucfirst($u->role?->nombre ?? 'sin rol') }}
                    </span>
                    <br><small class="text-muted">{{ $u->created_at->format('d/m/Y') }}</small>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
