<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\IT\CrmController;
use App\Http\Controllers\Records\PatientsController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\VisitsController;
use App\Models\Location;
use App\Models\PatientArchive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/health-check', function () {
    return response()->json(['status' => 'ok'], 200);
})->middleware('throttle:10,1');

Route::get('/login', function () {
    return view('login');
});
Route::get('logout', function (Request $request) {
    auth()->logout();
    $request->session()->invalidate();

    return redirect()->route('login');
})->name('logout');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::middleware(['auth', 'active_users'])->group(function () {
    Route::post('/location/switch', function (Request $request) {
        $request->validate([
            'location_code' => 'required|exists:locations,code',
        ]);

        $location = Location::where('code', $request->location_code)->first();
        session([
            'current_location_id' => $location?->id,
            'current_location_code' => $location?->code,
        ]);

        return redirect()->back();
    });

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::match(['GET', 'POST'], '/whoami', [AuthController::class, 'whoami'])->name('whoami');

    Route::get('/radiology/{path}', function (Request $request, $path) {
        return response()->file(storage_path('app/radiology/'.$path));
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'profile'])->name('user-profile');
    Route::post('/profile', [DashboardController::class, 'changePassword']);

    include __DIR__.'/web/doctors.php';
    include __DIR__.'/web/nurses.php';
    include __DIR__.'/web/records.php';
    include __DIR__.'/web/it.php';
    include __DIR__.'/web/laboratory.php';
    include __DIR__.'/web/rad.php';
    include __DIR__.'/web/phm.php';
    include __DIR__.'/web/dis.php';
    include __DIR__.'/web/nhi.php';
    include __DIR__.'/web/billing.php';
    include __DIR__.'/web/iam.php';
    include __DIR__.'/web/finance.php';

    Route::get('/patient-history/{patient}', [PatientsController::class, 'medicalHistory'])->name('patient.medical-history');
    Route::match(['GET', 'POST'], '/dropbox', [CrmController::class, 'dropbox'])->name('dropbox');
    Route::get('/dropbox/{entry}', [CrmController::class, 'downloadMedia'])->name('dropbox.download');
    Route::get('/inv', [InventoryController::class, 'getInventory']);

    Route::get('visit-report/{visit}', [VisitsController::class, 'generateReport'])->name('generate-visit-report');

    Route::inertia('/resources', 'Resources')->name('resources');
    Route::inertia('/resources/NHIS-Portals', 'Resources/NHIS')->name('resource.nhis');
    Route::post('/resources/NHIS-Portals', function (Request $request) {
        $file = $request->file('portals');
        $file->storeAs('nhis-portals.xlsx');

        dispatch(function () {
            Artisan::call('parse-nhis-portals');
        })->delay(5);

        return to_route('resource.nhis');
    });

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('diagnoses', [ReportsController::class, 'diagnosisReports'])->name('diagnoses');
        Route::get('insurance-activity', [ReportsController::class, 'insuranceReports'])->name('insurance');
        Route::post('diagnoses', [ReportsController::class, 'diagnosisReports'])->name('diagnoses');
    });

    Route::get('patient-archives/{file}', function (Request $request, PatientArchive $file) {
        return response()->file(storage_path('app/'.$file->file_url));
    });
});
