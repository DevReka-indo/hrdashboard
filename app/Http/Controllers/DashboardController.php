<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Services\LateService;
use App\Services\OvertimeService;
use App\Services\TimeOffService;
use App\Services\TalentaService;
use App\Models\Employee;
use App\Models\Dinas;

class DashboardController extends Controller
{
    protected $overtime;
    protected $timeOff;
    protected $late;
    protected $talenta;

    public function __construct(OvertimeService $overtime, TimeOffService $timeOff, LateService $late, TalentaService $talenta)
    {
        $this->overtime = $overtime;
        $this->timeOff = $timeOff;
        $this->late = $late;
        $this->talenta = $talenta;
    }

    public function index(Request $request): View
    {
        $query = Dinas::with('employee');
        // Filter by project
        // if ($request->filled('project')) {
        //     $query->where('project', 'like', '%' . $request->project . '%');
        // }

        // // Filter by date range
        // if ($request->filled('start_date')) {
        //     $query->whereDate('tanggal_berangkat', '>=', $request->start_date);
        // }
        // if ($request->filled('end_date')) {
        //     $query->whereDate('tanggal_pulang', '<=', $request->end_date);
        // }

        // $dinass = $query->get();

        // $employees = Employee::orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->get()->toArray();

        $selectedDate = $request->input('date', now()->format('Y-m-d'));

        try {
            $carbonDate = \Carbon\Carbon::parse($selectedDate);
            $formattedDate = $carbonDate->format('Y-m-d');
        } catch (\Exception $e) {
            $formattedDate = now()->format('Y-m-d');
        }

        try {
            $dinass = $query->get();
            $employees = Employee::orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->get()->toArray();

            $timeOffReport = $this->timeOff->getAllTimeOff($formattedDate);
            $lateReport = $this->late->getLateReport(1, 50, $formattedDate);
            $overtimeReport = $this->overtime->getOvertimeReport(1, 50, $formattedDate, true);

            // Pastikan data timeOffReport ada
            $timeOffEmployees = $timeOffReport['time_off_employees'] ?? [];

            // Hitung distribusi pegawai
            $employeeDistribution = $this->calculateEmployeeDistribution($timeOffEmployees);

            // Hitung data presensi
            $attendanceData = $this->calculateAttendanceData($timeOffEmployees);
            // dd(['lateReport' => $lateReport, 'timeOffReport' => $timeOffReport, 'employeeDistribution' => $employeeDistribution, 'attendanceData' => $attendanceData]);

            return view(
                'dashboard',
                [
                    'timeOffReport' => $timeOffReport,
                    'lateReport' => $lateReport,
                    'employeeDistribution' => $employeeDistribution,
                    'attendanceChart' => $attendanceData,
                    'overtimeReport' => $overtimeReport,
                    'selectedDate' => $formattedDate,
                ],
                compact('dinass', 'employees'),
            );
        } catch (\Exception $e) {
            return view(
                'dashboard',
                [
                    'timeOffReport' => ['time_off_employees' => [], 'total_time_off' => 0, 'pagination' => null],
                    'lateReport' => ['late_employees' => [], 'total_late' => 0, 'pagination' => null],
                    'employeeDistribution' => [],
                    'attendanceChart' => ['Hadir' => 0, 'Cuti' => 0],
                    'overtimeReport' => ['overtime_employees' => [], 'total_overtime' => 0, 'pagination' => null],
                    'error' => $e->getMessage(),
                ],
                compact('dinass', 'employees'),
            );
        }
    }

    private function calculateAttendanceData($employees)
    {
        $hadir = 0;
        $cuti = 0;

        foreach ($employees as $employee) {
            if ($employee['timeoff_id'] === null) {
                $hadir++;
            } else {
                $cuti++;
            }
        }

        return [
            'Hadir' => $hadir,
            'Cuti' => $cuti,
        ];
    }

    private function calculateEmployeeDistribution($employees)
    {
        $distribution = [];

        foreach ($employees as $employee) {
            $shiftName = $employee['shift_name'] ?? 'Unknown';

            if (!isset($distribution[$shiftName])) {
                $distribution[$shiftName] = 0;
            }

            $distribution[$shiftName]++;
        }

        return $distribution;
    }

    public function show($user_id)
    {
        $employee = Employee::where('user_id', $user_id)->firstOrFail();
        return response()->json([
            'full_name' => $employee->full_name,
            'position' => $employee->position,
            'department' => $employee->department,
            'employee_id' => $employee->employee_id,
        ]);
    }
}
