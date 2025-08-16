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
            <p class="text-muted mb-0">Inicia sesión para continuar</p>
        </div>

        <div class="card-body p-4">
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus>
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

                {{-- Remember Me --}}
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label" for="remember">Recuérdame</label>
                </div>

                {{-- Botón Login --}}
                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-primary py-2 fw-bold">
                        Entrar
                    </button>
                </div>

                {{-- Forgot Password --}}
                @if (Route::has('password.request'))
                    <div class="text-center">
                        <a class="text-decoration-none text-primary fw-medium" href="{{ route('password.request') }}">
                            ¿Olvidaste tu contraseña?
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
