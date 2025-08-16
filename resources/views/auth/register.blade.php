@extends('layouts.app')

@section('content')
<style>
    html, body {
        height: 100%;
        margin: 0;
        padding: 0;
        font-family: 'Roboto', sans-serif;
    }
</style>

<div class="d-flex flex-column justify-content-center align-items-center" style="min-height: 85vh; background: linear-gradient(to bottom right, #d9f7f5, #c3f0d6);">

    <div class="card shadow-lg rounded-3" style="max-width: 450px; width: 100%;">
        <div class="card-header text-center bg-white border-0">
            <h2 class="fw-bold text-teal-700 mb-0">SmartHealth Watch</h2>
            <p class="text-muted mb-0">Crea tu cuenta para empezar</p>
        </div>

        <div class="card-body p-4">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                {{-- Nombre --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Nombre</label>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                {{-- Confirmar Password --}}
                <div class="mb-3">
                    <label for="password-confirm" class="form-label">Confirmar contraseña</label>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                </div>

                {{-- Botón Registrarse --}}
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary py-2 fw-bold">
                        Registrarse
                    </button>
                </div>

                {{-- Link a login --}}
                <div class="text-center">
                    <a class="text-decoration-none text-primary fw-medium" href="{{ route('login') }}">
                        ¿Ya tienes cuenta? Inicia sesión
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
