@extends('layouts.app')

@section('title', 'Iniciar Sesión - Workia')

@section('content')
<div class="card-auth">
    <h2 class="text-center mb-4" style="color: #667eea; font-weight: bold;">Iniciar Sesión</h2>
    
    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                   id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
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

        <button type="submit" class="btn btn-primary-custom btn-primary-custom w-100 text-white mb-3">
            Iniciar Sesión
        </button>
    </form>

    <hr>
    <p class="text-center text-muted">
        ¿No tienes cuenta? 
        <a href="{{ route('register') }}" style="color: #667eea; text-decoration: none; font-weight: 600;">
            Regístrate aquí
        </a>
    </p>
</div>
@endsection
