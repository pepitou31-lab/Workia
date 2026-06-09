@extends('layouts.app')

@section('title', 'Dashboard - Workia')

@section('content')
<div class="container" style="max-width: 900px;">
    <div class="row">
        <div class="col-md-12">
            <div class="card" style="border: none; border-radius: 10px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); background: white;">
                <div class="card-body p-5">
                    <h2 style="color: #667eea; font-weight: bold; margin-bottom: 30px;">
                        Bienvenido, {{ Auth::user()->name }}! 👋
                    </h2>

                    <div class="alert alert-info" style="background: #f0f7ff; border: 1px solid #667eea; color: #333;">
                        <strong>Rol:</strong> <span style="color: #667eea; font-weight: 600;">{{ Auth::user()->role?->nombre ?? 'Sin asignar' }}</span>
                    </div>

                    <div class="row mt-5">
                        @if(Auth::user()->role?->nombre === 'candidato')
                            <!-- Panel para Candidato -->
                            <div class="col-md-6 mb-4">
                                <div class="card h-100" style="border-radius: 8px; border: 2px solid #667eea; background: #f8f9ff;">
                                    <div class="card-body text-center py-5">
                                        <h3 style="color: #667eea; margin-bottom: 15px;">📋 Mis Postulaciones</h3>
                                        <p class="text-muted">Ver el estado de tus aplicaciones</p>
                                        <button class="btn btn-primary-custom btn-primary-custom text-white mt-3">Ver</button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="card h-100" style="border-radius: 8px; border: 2px solid #667eea; background: #f8f9ff;">
                                    <div class="card-body text-center py-5">
                                        <h3 style="color: #667eea; margin-bottom: 15px;">🎯 Ofertas Disponibles</h3>
                                        <p class="text-muted">Explora nuevas oportunidades</p>
                                        <button class="btn btn-primary-custom btn-primary-custom text-white mt-3">Buscar</button>
                                    </div>
                                </div>
                            </div>

                        @elseif(Auth::user()->role?->nombre === 'empresa')
                            <!-- Panel para Empresa -->
                            <div class="col-md-6 mb-4">
                                <div class="card h-100" style="border-radius: 8px; border: 2px solid #667eea; background: #f8f9ff;">
                                    <div class="card-body text-center py-5">
                                        <h3 style="color: #667eea; margin-bottom: 15px;">➕ Nueva Oferta</h3>
                                        <p class="text-muted">Publica una nueva oportunidad</p>
                                        <button class="btn btn-primary-custom btn-primary-custom text-white mt-3">Crear</button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-4">
                                <div class="card h-100" style="border-radius: 8px; border: 2px solid #667eea; background: #f8f9ff;">
                                    <div class="card-body text-center py-5">
                                        <h3 style="color: #667eea; margin-bottom: 15px;">👥 Mis Candidatos</h3>
                                        <p class="text-muted">Revisa postulaciones recibidas</p>
                                        <button class="btn btn-primary-custom btn-primary-custom text-white mt-3">Ver</button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="col-md-12">
                                <div class="alert alert-warning">
                                    <strong>⚠️ Rol no asignado</strong> - Completa tu perfil para continuar
                                </div>
                            </div>
                        @endif
                    </div>

                    <hr class="my-5" style="border-color: #e0e0e0;">

                    <div class="row text-center">
                        <div class="col-md-4">
                            <h5 style="color: #667eea; font-weight: bold;">📊 Estadísticas</h5>
                            <p class="text-muted mt-3">Pronto verás tus estadísticas aquí</p>
                        </div>
                        <div class="col-md-4">
                            <h5 style="color: #667eea; font-weight: bold;">🔔 Notificaciones</h5>
                            <p class="text-muted mt-3">No hay notificaciones nuevas</p>
                        </div>
                        <div class="col-md-4">
                            <h5 style="color: #667eea; font-weight: bold;">⚙️ Configuración</h5>
                            <p class="text-muted mt-3">Edita tu perfil y preferencias</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
