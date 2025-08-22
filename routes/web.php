<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\DemographicsController;
use App\Http\Controllers\Dinas;
use App\Http\Controllers\DinasController;
use App\Http\Controllers\TestController;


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

Route::get('/test-talenta', function () {
    $service = new \App\Services\AttendanceService();
    $result = $service->request('GET', '/v2/talenta/v3/attendance/summary-report?limit=50&page=1&date=2025-08-21&sort=clock_in&order=asc');
    dd($result);
});


//Route::get('/test-attendance', function () {
//    $service = new \App\Services\AttendanceService();
//   $result = $service->getAttendanceSummaryReport();
//    dd($result);
//});
