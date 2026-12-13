<?php

use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\EstadisticaController;
use App\Http\Controllers\Admin\ExportarEstadisticasController;
use App\Http\Controllers\Admin\PanelController;
use App\Http\Controllers\Admin\PuntoRecepcionController;
use App\Http\Controllers\Admin\SolicitudController;
use App\Http\Controllers\Admin\SugerenciaPuntoController as SugerenciaPuntoAdminController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegistroController;
use App\Http\Controllers\CategoriaResiduoController;
use App\Http\Controllers\CuentaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\PuntoVerdeController;
use App\Http\Controllers\Recolector\RetiroController;
use App\Http\Controllers\SugerenciaPuntoController;
use App\Http\Controllers\Vecino\InicioController as InicioVecinoController;
use App\Http\Controllers\Vecino\PublicacionBarrioController;
use App\Http\Controllers\Vecino\SolicitudController as SolicitudVecinoController;
use Illuminate\Support\Facades\Route;

Route::get('/', InicioController::class)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegistroController::class, 'create'])->name('register');
    Route::post('/register', [RegistroController::class, 'store'])->name('register.store');

    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::redirect('/estadisticas', '/admin/estadisticas')->name('estadisticas');

Route::middleware('auth')->group(function () {
    // Notificaciones (REC-47): cada usuario solo abre las suyas.
    Route::get('/notificaciones/{id}/abrir', [NotificacionController::class, 'abrir'])->name('notificaciones.abrir');
    Route::post('/notificaciones/leer-todas', [NotificacionController::class, 'leerTodas'])->name('notificaciones.leer-todas');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // Mi cuenta: cambiar la propia contraseña (todos los roles).
    Route::get('/cuenta', [CuentaController::class, 'edit'])->name('cuenta.edit');
    Route::put('/cuenta/contrasena', [CuentaController::class, 'actualizarContrasena'])
        ->middleware('throttle:10,1')
        ->name('cuenta.password');

    Route::get('/vecino', InicioVecinoController::class)->name('vecino.inicio');

    // Lo que publicaron todos los vecinos y sigue disponible (con foto y nota, sin direcciones).
    Route::get('/barrio/publicaciones', PublicacionBarrioController::class)->name('publicaciones.barrio');

    Route::get('/publicaciones/crear', [MaterialController::class, 'create'])->name('publications.create');
    Route::post('/publicaciones', [MaterialController::class, 'store'])->name('publications.store');
    Route::get('/publicaciones', [MaterialController::class, 'index'])->name('publications.index');
    Route::get('/publicaciones/{material}/editar', [MaterialController::class, 'edit'])
        ->middleware('can:update,material')
        ->name('publications.edit');
    Route::put('/publicaciones/{material}', [MaterialController::class, 'update'])
        ->middleware('can:update,material')
        ->name('publications.update');
    Route::delete('/publicaciones/{material}', [MaterialController::class, 'destroy'])
        ->middleware('can:delete,material')
        ->name('publications.destroy');

    // Solicitudes de retiro del vecino (T36). Cada uno ve y cancela solo las suyas.
    Route::prefix('solicitudes')->name('solicitudes.')->group(function () {
        Route::get('/', [SolicitudVecinoController::class, 'index'])->name('index');
        Route::get('/crear', [SolicitudVecinoController::class, 'create'])->name('create');
        Route::post('/', [SolicitudVecinoController::class, 'store'])->name('store');
        Route::patch('/{solicitud}/cancelar', [SolicitudVecinoController::class, 'cancelar'])->name('cancelar');
    });

    // Sugerencias de nuevos puntos verdes: quedan guardadas y se avisa a los admins.
    Route::post('/puntos-verdes/sugerencias', [SugerenciaPuntoController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('puntos-verdes.sugerencias.store');
});

Route::middleware(['auth', 'rol:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', PanelController::class)->name('panel');

    Route::middleware('can:estadisticas.ver')->group(function () {
        Route::get('/estadisticas', EstadisticaController::class)->name('estadisticas');
        Route::get('/estadisticas/exportar/csv', [ExportarEstadisticasController::class, 'csv'])->name('estadisticas.csv');
        Route::get('/estadisticas/exportar/pdf', [ExportarEstadisticasController::class, 'pdf'])->name('estadisticas.pdf');
    });

    Route::middleware('can:categorias.gestionar')->group(function () {
        Route::resource('categorias', CategoriaController::class)
            ->except(['show', 'destroy'])
            ->parameters(['categorias' => 'categoria']);
        Route::patch('/categorias/{categoria}/activar', [CategoriaController::class, 'activar'])->name('categorias.activar');
        Route::patch('/categorias/{categoria}/desactivar', [CategoriaController::class, 'desactivar'])->name('categorias.desactivar');
    });

    Route::middleware('can:usuarios.gestionar')->prefix('usuarios')->name('usuarios.')->group(function () {
        Route::get('/', [UsuarioController::class, 'index'])->name('index');
        Route::patch('/{usuario}/rol', [UsuarioController::class, 'actualizarRol'])->name('rol');
        Route::patch('/{usuario}/contrasena', [UsuarioController::class, 'restablecerContrasena'])->name('contrasena');
        Route::patch('/{usuario}/estado', [UsuarioController::class, 'cambiarEstado'])->name('estado');
    });

    Route::middleware('can:solicitudes.gestionar')->prefix('solicitudes')->name('solicitudes.')->group(function () {
        Route::get('/', [SolicitudController::class, 'index'])->name('index');
        Route::patch('/{solicitud}/asignar', [SolicitudController::class, 'asignar'])->name('asignar');
        Route::patch('/{solicitud}/reasignar', [SolicitudController::class, 'reasignar'])->name('reasignar');
        Route::patch('/{solicitud}/rechazar', [SolicitudController::class, 'rechazar'])->name('rechazar');
    });

    Route::resource('puntos-verdes', PuntoRecepcionController::class)->except(['show']);
    Route::patch('/puntos-verdes/{puntos_verde}/activar', [PuntoRecepcionController::class, 'activar'])
        ->name('puntos-verdes.activar');

    // Sugerencias de puntos verdes que envían los vecinos.
    Route::middleware('can:puntos.gestionar')->prefix('sugerencias')->name('sugerencias.')->group(function () {
        Route::get('/', [SugerenciaPuntoAdminController::class, 'index'])->name('index');
        Route::patch('/{sugerencia}/estado', [SugerenciaPuntoAdminController::class, 'cambiarEstado'])->name('estado');
    });
});

Route::middleware(['auth', 'rol:recolector'])->prefix('recolector')->name('recolector.')->group(function () {
    Route::get('/retiros', [RetiroController::class, 'index'])->name('retiros.index');
    Route::patch('/retiros/{solicitud}/completar', [RetiroController::class, 'completar'])->name('retiros.completar');
});

Route::get('/categorias', [CategoriaResiduoController::class, 'index'])->name('categories.index');

// Mapa público (REC-32): lee los puntos activos que carga el administrador.
Route::get('/puntos-verdes', PuntoVerdeController::class)->name('puntos-verdes.index');

Route::redirect('/puntos-recepcion', '/puntos-verdes')->name('puntos.index');

// Los 404 pasan por el grupo web: así la página de error conserva la sesión y el menú del usuario.
Route::fallback(fn () => abort(404));
