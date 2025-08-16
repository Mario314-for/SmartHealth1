@extends('layouts.app')

@section('content')
<style>
    .card {
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        margin-top: 2rem;
    }

    .card-header {
        background: linear-gradient(90deg, #4b6cb7 0%, #182848 100%);
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        padding: 1.2rem 2rem;
    }

    .card-body {
        padding: 2rem;
    }

    label {
        font-weight: 600;
        color: #333;
        font-size: 1rem;
    }

    input.form-control {
        border-radius: 10px;
        padding: 0.5rem 1rem;
        font-size: 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    input.form-control:focus {
        border-color: #4b6cb7;
        box-shadow: 0 0 8px rgba(75, 108, 183, 0.5);
        outline: none;
    }

    .card-footer {
        background: transparent;
        border-top: none;
        padding: 1rem 2rem;
    }

    .btn-primary {
        background: #4b6cb7;
        border-color: #4b6cb7;
        font-weight: 700;
        padding: 0.6rem 1.8rem;
        font-size: 1.1rem;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(75, 108, 183, 0.4);
        transition: background-color 0.3s ease, box-shadow 0.3s ease;
    }

    .btn-primary:hover {
        background: #182848;
        border-color: #182848;
        box-shadow: 0 6px 20px rgba(24, 40, 72, 0.7);
    }

    .btn-primary:focus {
        box-shadow: 0 0 0 0.3rem rgba(75, 108, 183, 0.5);
    }

    .btn + .btn {
        margin-left: 1rem;
    }
</style>

<div class="container">
    <div class="card">
        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf
            <div class="card-header">
                <h5 class="card-title mb-0">Agregar Nuevo Usuario</h5>
            </div>
            <div class="card-body">

                <div class="mb-4 row">
                    <label for="inputNombre" class="col-sm-2 col-form-label">Nombre</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="inputNombre" name="nombre" value="{{ old('nombre') }}" required>
                    </div>
                </div>

                <div class="mb-4 row">
                    <label for="inputCorreo" class="col-sm-2 col-form-label">Correo</label>
                    <div class="col-sm-10">
                        <input type="email" class="form-control" id="inputCorreo" name="correo" value="{{ old('correo') }}" required>
                    </div>
                </div>

                <div class="mb-4 row">
                    <label for="inputContrasena" class="col-sm-2 col-form-label">Contraseña</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="inputContrasena" name="contrasena" required>
                    </div>
                </div>

                <div class="mb-4 row">
                    <label for="inputTelefono" class="col-sm-2 col-form-label">Teléfono</label>
                    <div class="col-sm-10">
                        <input type="text" class="form-control" id="inputTelefono" name="telefono" value="{{ old('telefono') }}" required>
                    </div>
                </div>

                <div class="mb-4 row">
                    <label for="inputEdad" class="col-sm-2 col-form-label">Edad</label>
                    <div class="col-sm-10">
                        <input type="number" class="form-control" id="inputEdad" name="edad" value="{{ old('edad') }}" required>
                    </div>
                </div>

            </div>
            <div class="card-footer text-end">
                <a href="{{ route('usuarios.index') }}" class="btn btn-primary">Lista</a>
                <button class="btn btn-primary" type="submit">Guardar</button>
            </div>
        </form>
    </div>
</div>
@endsection
