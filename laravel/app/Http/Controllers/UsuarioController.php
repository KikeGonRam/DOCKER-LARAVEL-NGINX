<?php

namespace App\Http\Controllers;

use App\Http\Requests\Usuario\UsuarioRequest;
use App\Models\Usuario;
use App\Services\Usuario\UsuarioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function __construct(private readonly UsuarioService $usuarios) {}

    public function index(Request $request): View
    {
        $busqueda = $request->query('search');

        return view('usuarios.index', [
            'usuarios' => $this->usuarios->pagina(is_string($busqueda) ? $busqueda : ''),
        ]);
    }

    public function create(): View
    {
        return view('usuarios.form', ['usuario' => new Usuario]);
    }

    public function store(UsuarioRequest $request): RedirectResponse
    {
        $this->usuarios->crear($request->validated());

        return $this->volver('Usuario creado correctamente');
    }

    public function show(Usuario $usuario): View
    {
        return view('usuarios.show', compact('usuario'));
    }

    public function edit(Usuario $usuario): View
    {
        return view('usuarios.form', compact('usuario'));
    }

    public function update(UsuarioRequest $request, Usuario $usuario): RedirectResponse
    {
        $this->usuarios->actualizar($usuario, $request->validated());

        return $this->volver('Usuario actualizado correctamente');
    }

    public function destroy(Usuario $usuario): RedirectResponse
    {
        $this->usuarios->eliminar($usuario);

        return $this->volver('Usuario eliminado correctamente');
    }

    private function volver(string $mensaje): RedirectResponse
    {
        return to_route('usuarios.index')->with('success', $mensaje);
    }
}
