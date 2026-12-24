<?php

use App\Http\Controllers\LabController;
use Illuminate\Support\Facades\Route;

Route::prefix('/lab')->name('lab.')->middleware(['role:lab', 'datalog'])->group(function () {
    Route::get('/history', [LabController::class, 'history'])->name('history');
    Route::get('/anc', function () {
        $user = auth()->user();

        return view('lab.ancs', compact('user'));
    })->name('antenatals');
    // Route::match(['get', 'post'], 'test/{visit}', [LabController::class, 'test'])->name('take-test');

    Route::match(['get', 'post'], 'tests/{visit}', [LabController::class, 'viewTests'])->name('view-tests');
    Route::get('tests/{visit}/results', [LabController::class, 'testResults'])->name('test-results');
    Route::match(['get'], 'report/{patient}', [LabController::class, 'testReport'])->name('report-test');
    Route::match(['get'], 'report/{patient}/{type}/{id}', [LabController::class, 'getTestReport'])
        ->name('show-test-report');
    Route::match(['get', 'post'], 'anc-test/{profile}', [LabController::class, 'antenatalBooking'])->name('test-anc');

    // Route::match(['get', 'post'], 'anc-test/{visit}', [LabController::class, 'testAnc'])->name('test-anc');

    // Route::get('/anc-booking/{profile}', [LabController::class, 'anc'])->name('anc-booking');
    Route::match(['get', 'post'], '/anc-booking/{profile}', [LabController::class, 'ancBooking'])->name('submit-anc-booking');

    Route::get('/admissions', [LabController::class, 'admissions'])->name('admissions');
    Route::get('/admissions/{admission}', [LabController::class, 'viewAdmissionTests'])->name('admission-test');
});
