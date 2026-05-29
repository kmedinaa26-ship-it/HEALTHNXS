<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\MedicoAController;
use App\Http\Controllers\MedicoBController;
use App\Http\Controllers\MedicoCController;
use App\Http\Controllers\RecepcionistaController;
use App\Http\Controllers\EnfermeraController;
use App\Http\Controllers\FarmaciaController;
use App\Http\Controllers\AdminFinancieroController;
use App\Http\Controllers\LaboratorioController;
use App\Http\Controllers\ImagenologiaController;
use App\Http\Controllers\ChatbotController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [AuthController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'reset'])->name('password.update');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/pacientes', [SuperAdminController::class, 'patientsIndex']);
    Route::get('/camas', [SuperAdminController::class, 'bedsIndex']);
    Route::get('/personal', [SuperAdminController::class, 'staffIndex']);
    Route::get('/especialidades', [SuperAdminController::class, 'specialtiesIndex']);
    Route::get('/aseguradoras', [SuperAdminController::class, 'insurancesIndex']);
    Route::get('/auditoria', [SuperAdminController::class, 'auditsIndex']);
    Route::post('/chatbot', [ChatbotController::class, 'chat']);

    Route::prefix('medico-a')->group(function () {
        Route::get('/dashboard', [MedicoAController::class, 'dashboard']);
        Route::post('/referir', [MedicoAController::class, 'referPatient']);
        Route::post('/farmacia', [MedicoAController::class, 'sendToPharmacy']);
        Route::post('/cargo', [MedicoAController::class, 'generateCharge']);
    });
    Route::prefix('medico-b')->group(function () {
        Route::get('/dashboard', [MedicoBController::class, 'dashboard']);
        Route::post('/referir', [MedicoBController::class, 'referPatient']);
        Route::post('/aprobar/{id}', [MedicoBController::class, 'approvePrescription']);
    });
    Route::prefix('medico-c')->group(function () {
        Route::get('/dashboard', [MedicoCController::class, 'dashboard']);
    });
    Route::prefix('recepcion')->group(function () {
        Route::get('/dashboard', [RecepcionistaController::class, 'dashboard']);
        Route::get('/admitir', [RecepcionistaController::class, 'admitView']);
        Route::post('/admitir', [RecepcionistaController::class, 'admitPatient']);
        Route::get('/altas', [RecepcionistaController::class, 'dischargeView']);
        Route::post('/alta/{id}', [RecepcionistaController::class, 'dischargePatient']);
        Route::get('/espera', [RecepcionistaController::class, 'waitingRoom']);
        Route::post('/espera', [RecepcionistaController::class, 'addToWaiting']);
        Route::post('/llamar/{id}', [RecepcionistaController::class, 'callPatient']);
    });
    Route::prefix('enfermera')->group(function () {
        Route::get('/dashboard', [EnfermeraController::class, 'dashboard']);
        Route::get('/signos', [EnfermeraController::class, 'vitalsView']);
        Route::post('/signos-vitales', [EnfermeraController::class, 'saveVitals']);
        Route::get('/tareas', [EnfermeraController::class, 'tasksView']);
        Route::post('/tarea-completada/{id}', [EnfermeraController::class, 'completeTask']);
    });
    Route::prefix('farmacia')->group(function () {
        Route::get('/dashboard', [FarmaciaController::class, 'dashboard']);
        Route::get('/catalogo', [FarmaciaController::class, 'catalogoView']);
        Route::post('/catalogo', [FarmaciaController::class, 'addMedicine']);
        Route::get('/entradas', [FarmaciaController::class, 'entradasView']);
        Route::post('/entrada-almacen', [FarmaciaController::class, 'addStock']);
        Route::get('/surtir', [FarmaciaController::class, 'surtirView']);
        Route::post('/surtir/{id}', [FarmaciaController::class, 'dispense']);
        Route::get('/kardex', [FarmaciaController::class, 'kardexView']);
        Route::get('/proveedores', [FarmaciaController::class, 'proveedoresView']);
        Route::post('/proveedores', [FarmaciaController::class, 'addSupplier']);
    });
    Route::prefix('finanzas')->group(function () {
        Route::get('/dashboard', [AdminFinancieroController::class, 'dashboard']);
        Route::post('/movimiento', [AdminFinancieroController::class, 'storeMovement']);
    });
    Route::prefix('laboratorio')->group(function () {
        Route::get('/dashboard', [LaboratorioController::class, 'dashboard']);
        Route::post('/solicitar', [LaboratorioController::class, 'requestStudy']);
        Route::post('/resultado/{id}', [LaboratorioController::class, 'uploadResult']);
        Route::post('/no-elaborado/{id}', [LaboratorioController::class, 'markNotDone']);
        Route::post('/farmacia', [LaboratorioController::class, 'sendToPharmacy']);
    });
    Route::prefix('imagenologia')->group(function () {
        Route::get('/dashboard', [ImagenologiaController::class, 'dashboard']);
        Route::post('/solicitar', [ImagenologiaController::class, 'requestStudy']);
        Route::post('/resultado/{id}', [ImagenologiaController::class, 'uploadResult']);
        Route::post('/no-elaborado/{id}', [ImagenologiaController::class, 'markNotDone']);
        Route::post('/farmacia', [ImagenologiaController::class, 'sendToPharmacy']);
    });
});
