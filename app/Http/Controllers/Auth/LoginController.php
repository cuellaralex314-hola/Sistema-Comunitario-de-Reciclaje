<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\Rol;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Inicio y cierre de sesión (T04 / HU2 / RF02).
 */
class LoginController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Inicia la sesión y vuelve a la página que el usuario quería visitar.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // Nuevo identificador de sesión: evita la fijación de sesión.
        $request->session()->regenerate();

        $this->olvidarDestinoDeOtroRol($request);

        // Si venía de una página protegida, vuelve ahí; si no, a la página de inicio de su rol.
        return redirect()
            ->intended($request->user()->rutaDeInicio())
            ->with('status', 'Hola, '.$request->user()->name.'. Iniciaste sesión.');
    }

    /**
     * Si la página que quería visitar es de otro rol, se descarta: si no, lo
     * primero que vería después de iniciar sesión sería un error 403.
     */
    private function olvidarDestinoDeOtroRol(Request $request): void
    {
        $ruta = (string) parse_url((string) $request->session()->get('url.intended'), PHP_URL_PATH);

        $rolDeLaSeccion = match (explode('/', ltrim($ruta, '/'))[0]) {
            'admin' => Rol::ADMIN,
            'recolector' => Rol::RECOLECTOR,
            'vecino', 'publicaciones', 'solicitudes' => Rol::VECINO,
            default => null,
        };

        if ($rolDeLaSeccion !== null && $rolDeLaSeccion !== (int) $request->user()->rol_id) {
            $request->session()->forget('url.intended');
        }
    }

    /**
     * Cierra la sesión.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        // Invalida la sesión y renueva el token CSRF: la sesión anterior
        // no se puede volver a usar.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('status', 'Cerraste sesión.');
    }
}
