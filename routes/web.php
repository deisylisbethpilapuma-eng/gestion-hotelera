<?php

use App\Http\Controllers\ArqueoCajaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ComprobanteController;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\PisoController;
use App\Http\Controllers\RecepcionController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\TipoPagoController;
use App\Models\ArqueoCaja;
use App\Models\Habitacion;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas Web - Sistema de Gestión Hotelera
|--------------------------------------------------------------------------
*/

// =========================================================================
// 1. AUTENTICACIÓN
// =========================================================================
Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.post')
    ->middleware(['guest', 'throttle:10,1']);

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// =========================================================================
// 2. RUTAS PROTEGIDAS DEL PANEL ADMINISTRATIVO Y PMS HOTELERO
// =========================================================================
Route::middleware(['auth'])->group(function () {

    # Panel Principal / Home
    Route::get('/', fn () => redirect()->route('admin.home'))->name('dashboard');
    Route::get('/home', function () {
        $cajaAbierta = ArqueoCaja::where('estado', ArqueoCaja::ESTADO_ABIERTO)->latest('id')->first();
        $conteos = [
            'disponibles' => Habitacion::where('estado', Habitacion::ESTADO_DISPONIBLE)->count(),
            'ocupadas' => Habitacion::where('estado', Habitacion::ESTADO_OCUPADO)->count(),
            'limpieza_mantenimiento' => Habitacion::whereIn('estado', [
                Habitacion::ESTADO_LIMPIEZA,
                Habitacion::ESTADO_MANTENIMIENTO,
            ])->count(),
            'caja_actual' => $cajaAbierta ? (float) $cajaAbierta->monto_esperado_efectivo : 0.0,
            'caja_abierta' => (bool) $cajaAbierta,
        ];

        return view('dashboard', compact('conteos'));
    })->name('admin.home');

    # Control de Cajas (Arqueos & Aperturas)
    Route::post('/control-cajas/{arqueo}/cerrar', [ArqueoCajaController::class, 'cerrar'])
        ->name('admin.control_cajas.cerrar');
    Route::post('/control-cajas/{arqueo}/movimiento', [ArqueoCajaController::class, 'registrarMovimiento'])
        ->name('admin.control_cajas.movimiento');
    Route::resource('control-cajas', ArqueoCajaController::class)
        ->parameters(['control-cajas' => 'arqueo'])
        ->names('admin.control_cajas');

    # Boletas & Notas de Venta
    Route::post('/comprobantes/{comprobante}/estado', [ComprobanteController::class, 'cambiarEstado'])
        ->name('admin.comprobantes.estado');
    Route::resource('comprobantes', ComprobanteController::class)
        ->parameters(['comprobantes' => 'comprobante'])
        ->names('admin.comprobantes');

    # Tipos de Pago (Yape / Plin / Tarjetas / Bancos)
    Route::resource('tipos-pago', TipoPagoController::class)
        ->parameters(['tipos-pago' => 'tipoPago'])
        ->names('admin.tipos_pago');

    # Clientes & Huéspedes
    Route::get('/clientes/buscar-documento', [ClienteController::class, 'buscarDocumento'])
        ->name('admin.clientes.buscar');
    Route::resource('clientes', ClienteController::class)
        ->parameters(['clientes' => 'cliente'])
        ->names('admin.clientes');

    # Gestión Hotelera - Pisos / Niveles
    Route::resource('pisos', PisoController::class)
        ->parameters(['pisos' => 'piso'])
        ->names('admin.pisos');

    # Gestión Hotelera - Categorías
    Route::resource('categorias', CategoriaController::class)
        ->parameters(['categorias' => 'categoria'])
        ->names('admin.categorias');

    # Gestión Hotelera - Habitaciones
    Route::resource('habitaciones', HabitacionController::class)
        ->parameters(['habitaciones' => 'habitacion'])
        ->names('admin.habitaciones');

    # Gestión Hotelera - Calendario y Reservas
    Route::get('/calendario', [ReservaController::class, 'calendario'])->name('admin.calendario');
    Route::post('/reservas/{reserva}/check-in', [ReservaController::class, 'pasarACheckIn'])->name('admin.reservas.checkin');
    Route::resource('reservas', ReservaController::class)
        ->parameters(['reservas' => 'reserva'])
        ->names('admin.reservas');

    # Gestión Hotelera - Recepción & Ocupación / Hospedajes
    Route::get('/recepcion', [RecepcionController::class, 'index'])->name('admin.recepcion.index');
    Route::post('/recepcion/check-in', [RecepcionController::class, 'checkin'])->name('admin.recepcion.checkin');
    Route::post('/recepcion/{recepcion}/check-out', [RecepcionController::class, 'checkout'])->name('admin.recepcion.checkout');
    Route::post('/recepcion/habitacion/{habitacion}/terminar-limpieza', [RecepcionController::class, 'terminarLimpieza'])->name('admin.recepcion.terminar_limpieza');
    Route::post('/recepcion/habitacion/{habitacion}/cambiar-estado', [RecepcionController::class, 'cambiarEstado'])->name('admin.recepcion.cambiar_estado');

    Route::get('/recepciones', [RecepcionController::class, 'reservas'])->name('admin.recepciones.index');
    Route::get('/recepciones/{recepcion}', [RecepcionController::class, 'show'])->name('admin.recepciones.show');
});
