<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HrDashboardController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\DemographicsController;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/', function () {
//     return view('dashboard');
// });
Route::get('/', [HrDashboardController::class, 'index'])->name('dashboard');


// Route::get('/dashboard', [HrDashboardController::class, 'index'])->name('dashboard');

// Route::get('/employees', [EmployeeController::class, 'employees'])->name('employees');
Route::get('/test-talenta', function () {
    $service = new \App\Services\TalentaService();
    $result = $service->request('GET', '/v2/talenta/v2/employee?limit=10&page=1');
    dd($result);
});

Route::get('/data-pegawai', [EmployeeController::class, 'employees'])->name('employees');

// HR Module Routes
Route::prefix('hr')
    ->name('hr.')
    ->group(function () {
        Route::get('/', [HrDashboardController::class, 'index'])->name('dashboard');
        Route::get('/lembur', [OvertimeController::class, 'index'])->name('overtime');
        Route::get('/demografi', [DemographicsController::class, 'index'])->name('demographics');
        Route::get('/employees', [EmployeeController::class, 'employees'])->name('employees');
    });

Route::get('/test-controller', [EmployeeController::class, 'employees'])->name('test.controller');
