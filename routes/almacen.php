<?php

use App\Http\Controllers\Almacen\AjusteController;
use App\Http\Controllers\Almacen\ArticuloController;
use App\Http\Controllers\Almacen\BuscadorController;
use App\Http\Controllers\Almacen\CatalogoController;
use App\Http\Controllers\Almacen\DirectorioActivoController;
use App\Http\Controllers\Almacen\ImagenInstitucionalController;
use App\Http\Controllers\Almacen\IngresoController;
use App\Http\Controllers\Almacen\PanelController;
use App\Http\Controllers\Almacen\ReporteController;
use App\Http\Controllers\Almacen\RequisicionController;
use Illuminate\Support\Facades\Route;

/*
| Roles: admin = Administración · staff = Guardalmacén · operator = Jefe de unidad · user = Solicitante
*/
Route::middleware('auth')->group(function () {
    Route::get('/panel', [PanelController::class, 'index'])->name('dashboard');
    Route::get('/buscar', [BuscadorController::class, 'live'])->middleware('throttle:60,1')->name('search.live');

    // Panel de control: imágenes institucionales (solo administración)
    Route::middleware('role:admin')->group(function () {
        Route::post('/settings/imagenes/{slot}', [ImagenInstitucionalController::class, 'update'])->whereIn('slot', ['logo', 'hero'])->middleware('throttle:20,1')->name('settings.imagenes.update');
        Route::post('/settings/ldap/conexion', [DirectorioActivoController::class, 'probarConexion'])->middleware('throttle:10,1')->name('settings.ldap.conexion');
        Route::post('/settings/ldap/usuario', [DirectorioActivoController::class, 'probarUsuario'])->middleware('throttle:5,1')->name('settings.ldap.usuario');
        Route::delete('/settings/imagenes/{slot}', [ImagenInstitucionalController::class, 'destroy'])->whereIn('slot', ['logo', 'hero'])->name('settings.imagenes.destroy');
    });

    // Requisiciones: cualquier usuario con unidad asignada
    Route::get('/requisiciones', [RequisicionController::class, 'index'])->name('requisiciones.index');
    Route::get('/requisiciones/nueva', [RequisicionController::class, 'create'])->name('requisiciones.create');
    Route::post('/requisiciones', [RequisicionController::class, 'store'])->name('requisiciones.store');
    Route::get('/requisiciones/{requisicion}', [RequisicionController::class, 'show'])->name('requisiciones.show');
    Route::get('/requisiciones/{requisicion}/pdf', [RequisicionController::class, 'pdf'])->name('requisiciones.pdf');
    Route::post('/requisiciones/{requisicion}/aprobar', [RequisicionController::class, 'aprobar'])->name('requisiciones.aprobar');
    Route::post('/requisiciones/{requisicion}/rechazar', [RequisicionController::class, 'rechazar'])->name('requisiciones.rechazar');
    Route::post('/requisiciones/{requisicion}/despachar', [RequisicionController::class, 'despachar'])->name('requisiciones.despachar');
    Route::post('/requisiciones/{requisicion}/anular', [RequisicionController::class, 'anular'])->name('requisiciones.anular');

    // Catálogo de artículos: consulta para todos, mantenimiento para almacén
    Route::get('/articulos', [ArticuloController::class, 'index'])->name('articulos.index');

    Route::middleware('role:admin,staff')->group(function () {
        Route::post('/articulos', [ArticuloController::class, 'store'])->name('articulos.store');
        Route::get('/articulos/captura', [ArticuloController::class, 'captura'])->name('articulos.captura');
        Route::get('/articulos/captura/buscar', [ArticuloController::class, 'buscarCodigo'])->middleware('throttle:120,1')->name('articulos.captura.buscar');
        Route::post('/articulos/{articulo}/codigo-barras', [ArticuloController::class, 'asignarCodigo'])->name('articulos.codigo-barras');
        Route::get('/articulos/{articulo}', [ArticuloController::class, 'show'])->name('articulos.show');
        Route::put('/articulos/{articulo}', [ArticuloController::class, 'update'])->name('articulos.update');
        Route::get('/articulos/{articulo}/kardex.xlsx', [ArticuloController::class, 'kardexExcel'])->name('articulos.kardex.excel');
        Route::get('/articulos/{articulo}/kardex.pdf', [ArticuloController::class, 'kardexPdf'])->name('articulos.kardex.pdf');

        Route::get('/ingresos', [IngresoController::class, 'index'])->name('ingresos.index');
        Route::get('/ingresos/nuevo', [IngresoController::class, 'create'])->name('ingresos.create');
        Route::post('/ingresos', [IngresoController::class, 'store'])->name('ingresos.store');
        Route::get('/ingresos/{ingreso}', [IngresoController::class, 'show'])->name('ingresos.show');
        Route::get('/ingresos/{ingreso}/pdf', [IngresoController::class, 'pdf'])->name('ingresos.pdf');

        Route::get('/ajustes', [AjusteController::class, 'index'])->name('ajustes.index');
        Route::get('/ajustes/nuevo', [AjusteController::class, 'create'])->name('ajustes.create');
        Route::post('/ajustes', [AjusteController::class, 'store'])->name('ajustes.store');
        Route::get('/ajustes/{ajuste}', [AjusteController::class, 'show'])->name('ajustes.show');

        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/existencias.{formato}', [ReporteController::class, 'existencias'])->whereIn('formato', ['xlsx', 'pdf'])->name('reportes.existencias');
        Route::get('/reportes/consumo.xlsx', [ReporteController::class, 'consumo'])->name('reportes.consumo');
        Route::get('/reportes/movimientos.xlsx', [ReporteController::class, 'movimientos'])->name('reportes.movimientos');

        Route::get('/configuracion/{tipo}', [CatalogoController::class, 'index'])->whereIn('tipo', CatalogoController::TIPOS)->name('catalogo.index');
        Route::post('/configuracion/{tipo}', [CatalogoController::class, 'store'])->whereIn('tipo', CatalogoController::TIPOS)->name('catalogo.store');
        Route::put('/configuracion/{tipo}/{id}', [CatalogoController::class, 'update'])->whereIn('tipo', CatalogoController::TIPOS)->name('catalogo.update');
    });
});
