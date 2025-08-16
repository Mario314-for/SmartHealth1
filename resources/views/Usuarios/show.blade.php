@extends('layouts.app')

@section('content')
<style>
    .table-wrapper {
        overflow-x: auto;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        border-radius: 12px;
        background: #fff;
        padding: 1rem;
        margin-top: 1.5rem;
    }

    table {
        border-collapse: separate !important;
        border-spacing: 0 12px !important;
        min-width: 800px;
    }

    thead th {
        background: linear-gradient(90deg, #a4abbdff 0%, #a0a1a1ff 100%);
        color: white;
        font-weight: 700;
        position: sticky;
        top: 0;
        z-index: 10;
        padding: 12px 20px;
        border-radius: 12px 12px 0 0;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        text-align: center;
    }

    tbody tr {
        background: #f9fafd;
        border-radius: 12px;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        cursor: default;
    }

    tbody tr:hover {
        background: #e6f0ff;
        box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        transform: translateY(-3px);
    }

    tbody td {
        vertical-align: middle !important;
        padding: 14px 20px;
        text-align: center;
        font-size: 0.95rem;
        color: #444;
    }

    /* Botón volver */
    .btn-secondary {
        background: #6c757d;
        border-color: #6c757d;
        font-weight: 600;
        padding: 0.6rem 1.8rem;
        font-size: 1rem;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(108, 117, 125, 0.4);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
        margin-top: 1.5rem;
        display: inline-block;
    }
    .btn-secondary:hover {
        background: #5a6268;
        border-color: #5a6268;
        box-shadow: 0 6px 20px rgba(90, 98, 104, 0.7);
        text-decoration: none;
        color: #fff;
    }

    h1 {
        font-weight: 700;
        font-size: 2.3rem;
        margin-bottom: 1.8rem;
        color: #222;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1.2px;
    }
</style>

<div class="container">
    <h1>Tabla Completa de Usuarios</h1>

    <div class="table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Contraseña</th>
                    <th>Teléfono</th>
                    <th>Edad</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->id }}</td>
                        <td>{{ $usuario->nombre }}</td>
                        <td>{{ $usuario->correo }}</td>
                        <td>{{ $usuario->contrasena }}</td>
                        <td>{{ $usuario->telefono }}</td>
                        <td>{{ $usuario->edad }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Volver</a>
</div>
@endsection
