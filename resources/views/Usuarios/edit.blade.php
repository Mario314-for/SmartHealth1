@extends('layouts.app')

@section('content')
<style>
    .container {
        max-width: 700px;
        margin-top: 2.5rem;
        background: #fff;
        padding: 2rem 2.5rem;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    h1 {
        font-weight: 700;
        font-size: 2.2rem;
        margin-bottom: 2rem;
        color: #222;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1.2px;
    }

    label {
        font-weight: 600;
        color: #333;
        font-size: 1rem;
    }

    input.form-control {
        border-radius: 10px;
        padding: 0.6rem 1rem;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input.form-control:focus {
        border-color: #4b6cb7;
        box-shadow: 0 0 8px rgba(75, 108, 183, 0.5);
        outline: none;
    }

    .btn-success {
        background: #28a745;
        border-color: #28a745;
        font-weight: 700;
        padding: 0.6rem 2rem;
        font-size: 1.1rem;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(40, 167, 69, 0.4);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-success:hover {
        background: #1e7e34;
        border-color: #1e7e34;
        box-shadow: 0 6px 20px rgba(30, 126, 52, 0.7);
    }

    .btn-secondary {
        background: #6c757d;
        border-color: #6c757d;
        font-weight: 600;
        padding: 0.6rem 2rem;
        font-size: 1.1rem;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(108, 117, 125, 0.4);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
        margin-left: 1rem;
        color: #fff;
        text-decoration: none;
        display: inline-block;
        line-height: 1.8;
        text-align: center;
    }

    .btn-secondary:hover {
        background: #5a6268;
        border-color: #5a6268;
        box-shadow: 0 6px 20px rgba(90, 98, 104, 0.7);
        color: #fff;
        text-decoration: none;
    }

    .form-group {
        margin-bottom: 1.8rem;
    }

    .d-flex {
        display: flex;
        justify-content: center;
        align-items: center;
    }
</style>

<div class="container">
    <h1>Editar Usuario</h1>

    <form action="{{ route('usuarios.update', $usuario->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre', $usuario->nombre) }}" required>
        </div>

        <div class="form-group">
            <label for="correo">Correo:</label>
            <input type="email" id="correo" name="correo" class="form-control" value="{{ old('correo', $usuario->correo) }}" required>
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono:</label>
            <input type="text" id="telefono" name="telefono" class="form-control" value="{{ old('telefono', $usuario->telefono) }}" required>
        </div>

        <div class="form-group">
            <label for="edad">Edad:</label>
            <input type="number" id="edad" name="edad" class="form-control" value="{{ old('edad', $usuario->edad) }}" required>
        </div>

        <div class="d-flex">
            <button type="submit" class="btn btn-success">Guardar Cambios</button>
            <a href="{{ route('usuarios.showAll') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>
@endsection
