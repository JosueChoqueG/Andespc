<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AgenciaController;
use App\Http\Controllers\Admin\OficinaController;
use App\Http\Controllers\Admin\MarcaController;
use App\Http\Controllers\Admin\ModeloController;
use App\Http\Controllers\Admin\TipoEquipoController;
use App\Http\Controllers\Admin\HardwareController;
use App\Http\Controllers\Admin\SistemaOperativoController;
use App\Http\Controllers\Admin\ResponsableController;
use App\Http\Controllers\Admin\ComputadoraController;
use App\Http\Controllers\Admin\IncidenciaController;
use App\Http\Controllers\Admin\ImpresoraController;
use App\Http\Controllers\Admin\MantenimientoController;
use App\Http\Controllers\Admin\ServicioInternetController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ContabilleteController;
use App\Http\Controllers\Admin\InformeImpresoraController;

// Página de inicio (pública)
Route::get('/', function () {
    return view('welcome');
});

// Grupo de rutas protegidas: requieren autenticación
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Recursos del panel administrativo
    Route::resource('agencias', AgenciaController::class);
    Route::resource('oficinas', OficinaController::class);
    Route::resource('marcas', MarcaController::class);
    Route::resource('modelos', ModeloController::class);
    Route::resource('tipoequipos', TipoEquipoController::class);
    Route::resource('hardwares', HardwareController::class);
    Route::resource('sistemaoperativos', SistemaOperativoController::class);
    Route::resource('responsables', ResponsableController::class);

    // 🔹 Panel de administración: rutas bajo /admin
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('computadoras/sugerencias', [ComputadoraController::class, 'sugerencias'])->name('computadoras.sugerencias');
        Route::resource('computadoras', ComputadoraController::class);
        Route::get('/incidencias/create', [IncidenciaController::class, 'create'])->name('incidencias.create');
        Route::post('/incidencias', [IncidenciaController::class, 'guardar'])->name('incidencias.guardar');
        Route::get('/incidencias', [IncidenciaController::class, 'listado'])->name('incidencias.listado');
        Route::get('/incidencias/exportar', [IncidenciaController::class, 'exportarExcel'])->name('incidencias.exportar');
        Route::get('/incidencias/{incidencia}', [IncidenciaController::class, 'show'])->name('incidencias.show');
        Route::get('/incidencias/{incidencia}/edit', [IncidenciaController::class, 'edit'])->name('incidencias.edit');
        Route::put('/incidencias/{incidencia}', [IncidenciaController::class, 'update'])->name('incidencias.update');
        Route::patch('/incidencias/{incidencia}/cambiar-estado', [IncidenciaController::class, 'cambiarEstado'])->name('incidencias.cambiar-estado');

        // CRUD IMPRESORAS
        Route::get('impresoras/sugerencias', [ImpresoraController::class, 'sugerencias'])->name('impresoras.sugerencias');
        Route::resource('impresoras', ImpresoraController::class);
        Route::resource('mantenimientos', MantenimientoController::class);
        Route::get('computadoras/{equipo}/hoja-vida', [ComputadoraController::class, 'hojaVida'])->name('computadoras.hoja-vida');
        Route::get('computadoras/{equipo}/hoja-vida/pdf', [ComputadoraController::class, 'descargarHojaVidaPDF'])->name('computadoras.hoja-vida.pdf');

        // MANTENIMIENTOS DE IMPRESORAS (renombrado)

        // HOJAS DE VIDA IMPRESORAS
        Route::get('impresoras/{id}/hoja-vida', [ImpresoraController::class, 'hojaVida'])
            ->name('impresoras.hoja-vida');
        Route::get('impresoras/{id}/hoja-vida/pdf', [ImpresoraController::class, 'descargarHojaVidaPDF'])
            ->name('impresoras.hoja-vida.pdf');
            

        // CRUD IMPRESORAS TÉRMICAS

        // MANTENIMIENTOS DE IMPRESORAS TÉRMICAS

        // HOJAS DE VIDA IMPRESORAS TÉRMICAS
            

        // CRUD CONTADORAS DE BILLETES
        Route::get('contabilletes/sugerencias', [ContabilleteController::class, 'sugerencias'])->name('contabilletes.sugerencias');
        Route::resource('contabilletes', ContabilleteController::class);

        // MANTENIMIENTOS DE CONTADORAS DE BILLETES

        // HOJAS DE VIDA CONTADORAS DE BILLETES
        Route::get('contabilletes/{id}/hoja-vida', [ContabilleteController::class, 'hojaVida'])
            ->name('contabilletes.hoja-vida');
        Route::get('contabilletes/{id}/hoja-vida/pdf', [ContabilleteController::class, 'descargarHojaVidaPDF'])
            ->name('contabilletes.hoja-vida.pdf');
            

        // 📄 INFORMES DE IMPRESORAS
        Route::get('informes-impresora', [InformeImpresoraController::class, 'index'])
            ->name('informes-impresora.index');
        Route::get('impresoras/{impresora}/informes/create', [InformeImpresoraController::class, 'create'])
            ->name('informes-impresora.create');
        Route::post('impresoras/{impresora}/informes', [InformeImpresoraController::class, 'store'])
            ->name('informes-impresora.store');
        Route::get('informes-impresora/{informesImpresora}', [InformeImpresoraController::class, 'show'])
            ->name('informes-impresora.show');
        Route::delete('informes-impresora/{informesImpresora}', [InformeImpresoraController::class, 'destroy'])
            ->name('informes-impresora.destroy');
        Route::get('informes-impresora/{informesImpresora}/pdf', [InformeImpresoraController::class, 'descargarPdf'])
            ->name('informes-impresora.pdf');
        Route::get('informes-impresora/{informesImpresora}/imprimir', [InformeImpresoraController::class, 'imprimir'])
            ->name('informes-impresora.imprimir');
        Route::get('impresoras/{impresora}/informes/historial', [InformeImpresoraController::class, 'historial'])
            ->name('informes-impresora.historial');

        // 🌐 SERVICIOS DE INTERNET
        Route::resource('servicios-internet', ServicioInternetController::class)->parameters(['servicios-internet' => 'servicio']);
        Route::get('servicios-internet-export/excel',[ServicioInternetController::class, 'exportExcel'])->name('servicios-internet.excel');
            
        // REPORTE EXCEL - EQUIPOS
        Route::get('computadoras-export/excel', [ComputadoraController::class, 'exportarExcel'])
            ->name('computadoras.exportar');

        // REPORTE EXCEL - IMPRESORAS
        Route::get('impresoras-export/excel', [ImpresoraController::class, 'exportarExcel'])
            ->name('impresoras.exportar');

        // REPORTE EXCEL - CONTADORAS DE BILLETES
        Route::get('contabilletes-export/excel', [ContabilleteController::class, 'exportarExcel'])
            ->name('contabilletes.exportar');
    });
});

require __DIR__.'/auth.php';
