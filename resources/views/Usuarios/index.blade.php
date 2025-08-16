@extends('layouts.app')

@section('content') 

<style>
    .table-wrapper {
        overflow-x: auto;
        box-shadow: 0 8px 24px rgba(0,0,0,0.15);
        border-radius: 12px;
        background: #fff;
        padding: 1rem;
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

    .btn-sm {
        padding: 6px 12px;
        font-size: 0.85rem;
        border-radius: 6px;
        font-weight: 600;
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-warning {
        background: #f9a825;
        border-color: #f9a825;
        color: #fff;
        box-shadow: 0 2px 8px rgb(249 168 37 / 0.4);
    }
    .btn-warning:hover {
        background: #f57f17;
        border-color: #f57f17;
        box-shadow: 0 4px 14px rgb(245 127 23 / 0.7);
    }

    .btn-danger {
        background: #e53935;
        border-color: #e53935;
        color: #fff;
        box-shadow: 0 2px 8px rgb(229 57 53 / 0.4);
    }
    .btn-danger:hover {
        background: #b71c1c;
        border-color: #b71c1c;
        box-shadow: 0 4px 14px rgb(183 28 28 / 0.7);
    }

    .btn i {
        margin-right: 6px;
        vertical-align: middle;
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

    .button-group {
        display: flex;
        justify-content: center;
        gap: 12px;
        margin-bottom: 2rem;
    }

    .btn-primary {
        background: #4b6cb7;
        border-color: #4b6cb7;
        font-weight: 600;
        box-shadow: 0 3px 10px rgb(75 108 183 / 0.4);
        transition: background-color 0.3s ease;
    }
    .btn-primary:hover {
        background: #182848;
        border-color: #182848;
        box-shadow: 0 5px 18px rgb(24 40 72 / 0.7);
    }
</style>
<div class="d-flex flex-column justify-content-center align-items-center" style="min-height: 85vh; background: linear-gradient(to bottom right, #d9f7f5, #c3f0d6);">

<div class="container">
    <h1>Lista de Usuarios</h1>

    <div class="button-group">
        <a href="{{ route('usuarios.create') }}" class="btn btn-primary px-4 py-2">
            <i class="fas fa-user-plus"></i> Agregar
        </a>
        <a href="{{ route('usuarios.showAll') }}" class="btn btn-success px-4 py-2">
            <i class="fas fa-table"></i> Visualizar tabla completa
        </a>
    </div>

    <div class="table-wrapper">
    @if ($usuarios->isEmpty())
        <div class="text-center my-3">
            <span class="badge text-bg-danger p-3 fs-6">
                No existen registros en la tabla materiales
            </span>
        </div>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Contraseña</th>
                    <th>Teléfono</th>
                    <th>Edad</th>
                    <th>Acciones</th>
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
                        <td>
                            <a href="{{ route('usuarios.edit', $usuario->id) }}" class="btn btn-warning btn-sm" title="Editar usuario">
                                <i class="fas fa-edit"></i> Editar
                            </a>

                            <form action="{{ route('usuarios.destroy', $usuario->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar usuario" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                                    <i class="fas fa-trash-alt"></i> Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Links de paginación --}}
        <div class="d-flex justify-content-center mt-3">
            {{ $usuarios->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
@endsection
