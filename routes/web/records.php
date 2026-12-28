<?php

use App\Http\Controllers\Antenatal;
use App\Http\Controllers\AppointmentsController;
use App\Http\Controllers\Records\AdmissionsController;
use App\Http\Controllers\Records\HistoryController;
use App\Http\Controllers\Records\PatientsController;
use Illuminate\Support\Facades\Route;

Route::name('records.')->prefix('/records')->middleware(['role:record|admin', 'datalog'])->group(function () {
    Route::match(['get', 'post'], '/patients', [PatientsController::class, 'index'])->name('patients');
    Route::match(['get', 'post'], '/patients/{patient}', [PatientsController::class, 'show'])->name('patient');
    Route::match(['get', 'post'], '/patients/{patient}/edit', [PatientsController::class, 'edit'])->name('patient.edit');
    Route::match(['get', 'post'], '/new', [PatientsController::class, 'create'])->name('patients.new');
    Route::match(['get', 'post'], '/check-out/{visit}', [PatientsController::class, 'checkOut'])->name('force-check-out');
    Route::match(['get', 'post'], '/patients/{patient}/anc-profile', [PatientsController::class, 'createAncProfile'])->name('patient.anc-profile');

    Route::get('/fetch-history', [HistoryController::class, 'getHistory'])->name('get-history');
    Route::prefix('/visit-history')->group(function () {
        Route::get('/', [HistoryController::class, 'index'])->name('history');
        Route::get('/{visit}', [HistoryController::class, 'show'])->name('show-history');
    });

    // Admissions
    Route::prefix('admissions')->name('admissions')->group(function () {
        Route::get('/', [AdmissionsController::class, 'index']);
        Route::get('/{admission}', [AdmissionsController::class, 'show'])->name('.show');
    });

    // Antenatal
    Route::get('/antenatal/new/{patient}', [Antenatal::class, 'create'])->name('new-anc');
    Route::post('/antenatal/new/{patient}', [Antenatal::class, 'create'])->name('new-anc');

    Route::match(['GET', 'DELETE'], '/antenatal/{profile}/close', [Antenatal::class, 'closeProfile'])->name('close-anc');

    // Visits
    Route::get('/create-visit/{patient}', [PatientsController::class, 'checkIn'])->name('start-visit');

    // Appointments
    Route::prefix('/appointments')->name('appointments')->group(function () {
        Route::get('/', [AppointmentsController::class, 'index']);
        Route::get('/{appointment}', [AppointmentsController::class, 'show'])->name('.show');
    });

    Route::post('/patients-archive/{patient}', [PatientsController::class, 'saveArchiveDocument'])->name('save-to-archive');
    Route::get('/patients-archive/{patient}', [PatientsController::class, 'fetchArchiveDocuments'])->name('fetch-archive');
    Route::get('/patients-archive/{patient}/{archive}', [PatientsController::class, 'showArchiveDocument'])->name('show-archive');
});
