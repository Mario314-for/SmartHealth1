<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::paginate(2);
        return view('usuarios.index', ['usuarios' => $usuarios]);
    }

    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
         $request->validate([
    'nombre' => 'required|string|max:255',
    'correo' => 'required|email|unique:usuarios,correo',
    'contrasena' => 'required|string',
    'telefono' => 'required|string|max:20',
    'edad' => 'required|integer|min:0',
]);

$usuario = new Usuario();
$usuario->nombre = $request->nombre;
$usuario->correo = $request->correo;
$usuario->contrasena = $request->contrasena;  // SIN hash
$usuario->telefono = $request->telefono;
$usuario->edad = $request->edad;
$usuario->save();

return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente');

    }

    // Si quieres mostrar todos los usuarios en otra vista
    public function show()
    {
        $usuarios = Usuario::all();
        return view('usuarios.show', compact('usuarios'));
    }

    public function edit(string $id)
    {
        $usuario = Usuario::findOrFail($id);
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, string $id)
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:255',
            'correo' => ['required', 'email', Rule::unique('usuarios', 'correo')->ignore($usuario->id)],
            'contrasena' => 'nullable|string|min:6|confirmed',
            'telefono' => 'required|string|max:20',
            'edad' => 'required|integer|min:0',
        ]);

        $usuario->nombre = $request->nombre;
        $usuario->correo = $request->correo;
        $usuario->telefono = $request->telefono;
        $usuario->edad = $request->edad;

        if ($request->filled('contrasena')) {
            $usuario->contrasena = Hash::make($request->contrasena);
        }

        $usuario->save();

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
    }

    // Opcional: eliminar usuario
    public function destroy(string $id)
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente');
    }
}
