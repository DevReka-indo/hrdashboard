<?php

use App\Http\Controllers\AuthDinasController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OvertimeController;
use App\Http\Controllers\DemographicsController;
use App\Http\Controllers\Dinas;
use App\Http\Controllers\DinasController;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\PinLoginController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\DemografiController;
use App\Services\EmployeeService;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login-pin', [PinLoginController::class, 'showLoginForm'])->name('login.pin');
Route::post('/login-pin', [PinLoginController::class, 'login'])->name('login.pin.process');
Route::post('/logout-pin', [PinLoginController::class, 'logout'])->name('logout.pin');

// Lindungi route dengan middleware langsung (Laravel 12 style)
Route::middleware([\App\Http\Middleware\PinAuth::class])->group(function () {
    Route::get('/dinas', [DinasController::class, 'index'])->name('dinas');
    Route::post('/dinas', [DinasController::class, 'store'])->name('dinas.store');
    Route::get('/dinas/create', [DinasController::class, 'create'])->name('dinas.create');
    Route::get('/dinas/{id}/edit', [DinasController::class, 'edit'])->name('dinas.edit');
    Route::put('/dinas/bulk-update', [DinasController::class, 'bulkUpdate'])->name('dinas.bulkUpdate');
    Route::put('/dinas/{id}', [DinasController::class, 'update'])->name('dinas.update');
    Route::delete('/dinas/{id}', [DinasController::class, 'destroy'])->name('dinas.destroy');
    Route::get('/employee/{user_id}', [EmployeeController::class, 'show'])->name('employee.show');
    Route::get('/data-pegawai', [EmployeeController::class, 'employees'])->name('employees');
    Route::get('/record', [DinasController::class, 'record'])->name('record');
    Route::post('/record/{id}/restore', [DinasController::class, 'restore'])->name('record.restore');
    Route::delete('/record/{id}/force', [DinasController::class, 'forceDelete'])->name('record.forceDelete');

    // Testing Development
    // Route::get('/record2', [DinasController::class, 'record2'])->name('record2');
    // Record Routes
    Route::get('/record/export', [DinasController::class, 'exportRecord'])->name('record.export');
    Route::put('/record/bulk-update', [DinasController::class, 'bulkUpdateRecord'])->name('record.bulkUpdate');
    Route::put('/record/{id}', [DinasController::class, 'updateRecord'])->name('record.update');
    // Route::get('/record/{id}/edit', [DinasController::class, 'edit'])->name('record.edit');
});

Route::get('/demografi', [DemografiController::class, 'index'])->name('demografi');

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/lembur', [OvertimeController::class, 'index'])->name('overtime');
Route::get('/demografi2_lama_gadipakai', [DemographicsController::class, 'index'])->name('demografi2_lama_gadipakai');

// Route::get('/employees', [EmployeeController::class, 'employees'])->name('employees');

// TEST ROUTING
Route::get('/test-controller', [EmployeeController::class, 'employees'])->name('test.controller');
Route::get('/test-late', [TestController::class, 'late'])->name('test-late');
Route::get('/test-api-all', [TestController::class, 'testApiAll'])->name('test-api-all');


// Route::get('/sync-employees', function () {
//     $service = app(EmployeeService::class);

//     try {
//         // Paksa sync fresh dari API
//         $employees = $service->getAllEmployees(fresh: true);
//         // Simpan atau perbarui data pegawai di database lokal
//         return redirect()->route('demografi')->with('success', 'Sinkronisasi data pegawai selesai. TOTAL PEGAWAI DISINKRONISASI: ' . count($employees) . ' Pegawai');

//         // return response()->json([
//         //     'message' => '✅ Sync berhasil!',
//         //     'total_synced' => count($employees),
//         // ]);
//     } catch (\Exception $e) {
//         return response()->json(
//             [
//                 'message' => '❌ Sync gagal',
//                 'error' => $e->getMessage(),
//             ],
//             500,
//         );
//     }
//     // return redirect()->route('demografi')->with('success', 'Sinkronisasi data pegawai selesai.', 'total_synced', count($employees));
// })->name('sync-employees');

Route::get('/sync-employees', function () {
    $service = app(EmployeeService::class);

    try {
        $employees = $service->getAllEmployees(fresh: true);

        return response()->json([
            'status' => 'success',
            'message' => '✅ Sinkronisasi data pegawai selesai.',
            'total_synced' => count($employees),
        ]);
    } catch (\Exception $e) {
        return response()->json(
            [
                'status' => 'error',
                'message' => '❌ Sync gagal',
                'error' => $e->getMessage(),
            ],
            500,
        );
    }
})->name('sync-employees');

Route::get('/test-talenta', function () {
    $service = app(\App\Services\OvertimeService::class);
    $result = $service->getOvertimeReport(1, 50, now()->format('Y-m-d'), true);
    dd($result);
});
