@extends('layouts.app')

@section('title', 'Registrarse - Workia')

@section('content')
<div class="card-auth">
    <h2 class="text-center mb-4" style="color: #667eea; font-weight: bold;">Crear Cuenta</h2>
    
    <form method="POST" action="{{ route('register') }}">
        @csrf
        
        <div class="mb-3">
            <label for="name" class="form-label">Nombre Completo</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                   id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                   id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="userType" class="form-label">Tipo de Registro</label>
            <select class="form-control @error('userType') is-invalid @enderror" 
                    id="userType" name="userType" required>
                <option value="">-- Selecciona una opción --</option>
                <option value="candidato" {{ old('userType') == 'candidato' ? 'selected' : '' }}>
                    👤 Candidato (Busco Empleo)
                </option>
                <option value="empresa" {{ old('userType') == 'empresa' ? 'selected' : '' }}>
                    🏢 Empresa (Publico Ofertas)
                </option>
            </select>
            @error('userType')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                   id="password" name="password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                   id="password_confirmation" name="password_confirmation" required>
            @error('password_confirmation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary-custom btn-primary-custom w-100 text-white mb-3">
            Registrarse
        </button>
    </form>

    <hr>
    <p class="text-center text-muted">
        ¿Ya tienes cuenta? 
        <a href="{{ route('login') }}" style="color: #667eea; text-decoration: none; font-weight: 600;">
            Inicia sesión
        </a>
    </p>
</div>
@endsection
