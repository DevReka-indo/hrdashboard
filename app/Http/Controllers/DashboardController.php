<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Services\AttendanceService;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    protected $attendance;

    /**
     * Show the HR Dashboard.
     *
     * @return View
     */
    public function index(Request $request)
    {
        $this->attendance = app(AttendanceService::class);

        $page   = $request->get('page', 1);
        $limit  = $request->get('limit', 50);
        $date   = $request->get('date', now()->format('Y-m-d')); // opsional

        try {
            $result = $this->attendance->getAttendanceReport($page, $limit, $date);

            return response()->json([
                'data'       => $result['employees'],
                'pagination' => $result['pagination'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
        // Mock data for demonstration purposes
        // $employeeDistribution = [
        //     'Divisi Operasi' => 93,
        //     'Divisi Teknologi & QCAS' => 85,
        //     'Divisi SDM & Umum' => 26,
        //     'Divisi Pemasaran' => 43,
        //     'Divisi Logistik' => 53,
        // ];

        // $attendanceChart = [
        //     'Hadir' => 110,
        //     'Cuti' => 11,
        // ];

        // $employeesOnLeave = [['name' => 'Anastasya Risna T.', 'leave_type' => 'Cuti Tahunan'], ['name' => 'Gloria Grace Tanama', 'leave_type' => 'Cuti Tahunan'], ['name' => 'Nabila Alkhonsa', 'leave_type' => 'Cuti Tahunan'], ['name' => 'Dhoddy Cahya', 'leave_type' => 'Cuti Tahunan'], ['name' => 'Faqih Fansuri', 'leave_type' => 'Cuti Tahunan'], ['name' => 'Denny Ibnu', 'leave_type' => 'Cuti Tahunan'], ['name' => 'Muhammad Sultan', 'leave_type' => 'Cuti Tahunan'], ['name' => 'Muhammad Satrio Nugroho', 'leave_type' => 'Cuti Tahunan'], ['name' => 'Putu Pageh', 'leave_type' => 'Cuti Tahunan']];

        // $lateEmployees = [['name' => 'Dhoddy Cahya', 'unit' => 'Divisi Teknologi & QCAS', 'arrival_time' => '07:40'], ['name' => 'Anggi Susanto', 'unit' => 'Divisi Logistik', 'arrival_time' => '08:00'], ['name' => 'Galih Dantri Nugroho', 'unit' => 'Divisi SDM & Umum', 'arrival_time' => '07:50'], ['name' => 'Adam Mahyudi', 'unit' => 'Divisi Teknologi & QCAS', 'arrival_time' => '07:52']];

        // // dd($employeesOnLeave);

        // return view('dashboard', compact('employeeDistribution', 'attendanceChart', 'employeesOnLeave', 'lateEmployees'));
    }
}
