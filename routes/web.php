<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\DemographicsController;
use App\Http\Controllers\Dinas;
use App\Http\Controllers\DinasController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\App;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/lembur', [OvertimeController::class, 'index'])->name('overtime');
Route::get('/demografi', [DemographicsController::class, 'index'])->name('demographics');
Route::get('/data-pegawai', [EmployeeController::class, 'employees'])->name('employees');
Route::get('/dinas', [DinasController::class, 'index'])->name('dinas');
// Route::get('/employees', [EmployeeController::class, 'employees'])->name('employees');


// TEST ROUTING
Route::get('/test-controller', [EmployeeController::class, 'employees'])->name('test.controller');
Route::get('/test-late', [TestController::class, 'late'])->name('test-late');
Route::get('/test-api-all', [TestController::class, 'testApiAll'])->name('test-api-all');


use App\Services\EmployeeService;

Route::get('/sync-employees', function () {
    $service = app(EmployeeService::class);

    try {
        // Paksa sync fresh dari API
        $employees = $service->getAllEmployees(fresh: true);

        return response()->json([
            'message' => '✅ Sync berhasil!',
            'total_synced' => count($employees),
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'message' => '❌ Sync gagal',
            'error' => $e->getMessage(),
        ], 500);
    }
});

//Route::get('/test-talenta', function () {
//    $service = app(\App\Services\TimeOffService::class);
//    $result = $service->getTimeOffReport();
//    dd($result);
//});
