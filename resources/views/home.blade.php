@extends('layouts.app')

@section('content')
<div class="d-flex flex-column justify-content-center align-items-center" style="min-height: 85vh; background: linear-gradient(to bottom right, #d9f7f5, #c3f0d6);">

<div class="container mt-4">
    <h2 class="mb-4 text-center">Gestión del sistema</h2>
    <div class="row g-4 justify-content-center">

        {{-- Botón Usuarios (funcional) --}}
       <div class="col-md-3">
    <div class="card text-center shadow-sm h-100">
        <div class="card-body">
            <i class="bi bi-person" style="font-size: 50px; color: #0d6efd;"></i>
            <h5 class="card-title mt-3">Usuarios</h5>
            <p class="card-text">Gestionar cuentas y permisos</p>
            <a href="{{ route('usuarios.index') }}" class="btn btn-primary btn-sm mt-2">Entrar</a>
        </div>
    </div>
</div>


        {{-- Botón Números telefónicos (solo adorno) --}}
        <div class="col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-telephone" style="font-size: 50px; color: #6c757d;"></i>
                    <h5 class="card-title mt-3">Números telefónicos</h5>
                    <p class="card-text">Visualizar contactos</p>
                    <button class="btn btn-secondary btn-sm mt-2" disabled>Entrar</button>
                </div>
            </div>
        </div>

        {{-- Botón Ritmo cardíaco diario (solo adorno) --}}
        <div class="col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-heart" style="font-size: 50px; color: #6c757d;"></i>
                    <h5 class="card-title mt-3">Ritmo cardíaco diario</h5>
                    <p class="card-text">Ver estadísticas</p>
                    <button class="btn btn-secondary btn-sm mt-2" disabled>Entrar</button>
                </div>
            </div>
        </div>

        {{-- Botón Ritmo cardíaco semanal (solo adorno) --}}
        <div class="col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-heart-pulse" style="font-size: 50px; color: #6c757d;"></i>
                    <h5 class="card-title mt-3">Ritmo cardíaco semanal</h5>
                    <p class="card-text">Ver estadísticas</p>
                    <button class="btn btn-secondary btn-sm mt-2" disabled>Entrar</button>
                </div>
            </div>
        </div>

        {{-- Botón Ritmo cardíaco mensual (solo adorno) --}}
        <div class="col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-speedometer2" style="font-size: 50px; color: #6c757d;"></i>
                    <h5 class="card-title mt-3">Ritmo cardíaco mensual</h5>
                    <p class="card-text">Ver estadísticas</p>
                    <button class="btn btn-secondary btn-sm mt-2" disabled>Entrar</button>
                </div>
            </div>
        </div>

        {{-- Botón Equipos disponibles en tienda (solo adorno) --}}
        <div class="col-md-3">
            <div class="card text-center shadow-sm h-100">
                <div class="card-body">
                    <i class="bi bi-shop" style="font-size: 50px; color: #6c757d;"></i>
                    <h5 class="card-title mt-3">Equipos en tienda</h5>
                    <p class="card-text">Visualizar stock</p>
                    <button class="btn btn-secondary btn-sm mt-2" disabled>Entrar</button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
