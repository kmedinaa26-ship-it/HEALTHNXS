<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\IngestaController;

Route::get('/', function () { return redirect('/login'); });
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::middleware(['auth'])->group(function () {
    // DASHBOARD Y SUPER ADMIN
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/personal', [SuperAdminController::class, 'staffIndex'])->name('personal.index');
    Route::post('/personal/store', [SuperAdminController::class, 'staffStore'])->name('personal.store');
    Route::post('/personal/update/{id}', [SuperAdminController::class, 'staffUpdate'])->name('personal.update');
    Route::post('/personal/verify/{id}', [SuperAdminController::class, 'verifyStaff'])->name('personal.verify');
    Route::post('/personal/assign-department/{id}', [SuperAdminController::class, 'assignDepartment'])->name('personal.assign');
    Route::get('/personal/delete/{id}', [SuperAdminController::class, 'staffDelete'])->name('personal.delete');
    
    // PACIENTES Y CAMAS
    Route::get('/pacientes', [SuperAdminController::class, 'patientsIndex'])->name('pacientes.index');
    Route::post('/pacientes/store', [SuperAdminController::class, 'patientStore'])->name('pacientes.store');
    Route::post('/pacientes/update/{id}', [SuperAdminController::class, 'patientUpdate'])->name('pacientes.update');
    Route::get('/pacientes/delete/{id}', [SuperAdminController::class, 'patientDelete'])->name('pacientes.delete');
    Route::get('/camas', [SuperAdminController::class, 'bedsIndex'])->name('camas.index');
    Route::post('/camas/store', [SuperAdminController::class, 'bedStore'])->name('camas.store');
    Route::post('/camas/assign/{id}', [SuperAdminController::class, 'bedAssign'])->name('camas.assign');
    Route::post('/camas/discharge/{id}', [SuperAdminController::class, 'bedDischarge'])->name('camas.discharge');

    // FARMACIA
    Route::get('/farmacia-control', [SuperAdminController::class, 'farmaciaControl'])->name('farmacia.control');
    Route::post('/farmacia/store', [SuperAdminController::class, 'pharmaStore'])->name('farmacia.store');
    Route::post('/farmacia/update/{id}', [SuperAdminController::class, 'pharmaUpdate'])->name('farmacia.update');
    Route::post('/farmacia/dispense', [SuperAdminController::class, 'pharmaDispense'])->name('farmacia.dispense');
    Route::get('/farmacia/delete/{id}', [SuperAdminController::class, 'pharmaDelete'])->name('farmacia.delete');

    // MÓDULOS ENTERPRISE
    Route::get('/auditoria', [SuperAdminController::class, 'auditIndex'])->name('auditoria.index');
    Route::get('/kpis', [SuperAdminController::class, 'kpisIndex'])->name('kpis.index');
    Route::get('/cumplimiento', [SuperAdminController::class, 'cumplimientoIndex'])->name('cumplimiento.index');
    
    // INGESTA
    Route::get('/ingesta', [IngestaController::class, 'index'])->name('ingesta.index');
    Route::post('/ingesta/padron', [IngestaController::class, 'uploadPadron'])->name('ingesta.padron');
});
