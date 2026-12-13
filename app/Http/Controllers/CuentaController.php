<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\CambiarContrasenaRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * La cuenta de quien inició sesión: cambiar su propia contraseña.
 */
class CuentaController extends Controller
{
    public function edit(): View
    {
        return view('cuenta.edit');
    }

    public function actualizarContrasena(CambiarContrasenaRequest $request): RedirectResponse
    {
        $request->session()->regenerate();
        $request->user()->cambiarContrasena($request->validated('password'), $request->session()->getId());

        return redirect()
            ->route('cuenta.edit')
            ->with('status', 'Tu contraseña se cambió. Cerramos tu sesión en los demás dispositivos.');
    }
}
