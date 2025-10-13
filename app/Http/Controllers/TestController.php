<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Services\AttendanceService;
use App\Services\EmployeeService;
use App\Services\LateService;
use App\Services\TimeOffService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use App\Services\OvertimeService;
use App\Services\TalentaService;

class TestController extends Controller
{
    protected $attendance;
    protected $overtime;
    protected $timeOff;
    protected $late;
    protected $talenta;

    public function __construct(OvertimeService $overtime, TimeOffService $timeOff, LateService $late, TalentaService $talenta, EmployeeService $employee)
    {
        $this->overtime = $overtime;
        $this->timeOff = $timeOff;
        $this->late = $late;
        $this->talenta = $talenta;
    }

    public function index()
    {
        //
    }

    /**
     * Simulate fetching late attendance data
     */
    // This method is used to test the late attendance functionality
    // It fetches late attendance records, paginates them, and returns a view with the data
    // It also handles filtering by status and date, and logs any errors that occur
    // The view will display the paginated late attendance records along with a summary and filter options
    // If an error occurs, it will log the error and return a view with an error message

    public function late(Request $request)
    {
        $this->attendance = app(LateService::class);

        $page = $request->get('page', 1);
        $limit = $request->get('limit', 50);
        $date = $request->get('date', now()->format('d-m-Y')); // opsional

        try {
            $result = $this->attendance->getLateReport($page, $limit, $date);
            dd($result);

            return response()->json([
                'data' => $result['employees'],
                'pagination' => $result['pagination'],
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
    }

    /**
     * Simulate fetching time off data
     */
    public function timeoff(Request $request)
    {
        $this->attendance = app(TimeOffService::class);

        $page = $request->get('page', 1);
        $limit = $request->get('limit', 50);
        $date = $request->get('date', now()->format('Y-m-d')); // opsional

        try {
            $result = $this->attendance->getTimeOffReport($page, $limit, $date);
            dd($result);

            return response()->json([
                'data' => $result['employees'],
                'pagination' => $result['pagination'],
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    'error' => $e->getMessage(),
                ],
                500,
            );
        }
        // Simulate fetching employee data
        //return view('test-timeoff');
    }

    public function testApiAll(Request $request)
    {
        // Ambil data lembur dari service
        $overtimeReport = $this->overtime->getOvertimeReport();
        $timeOffReport = $this->timeOff->getAllTimeOff();
        $lateReport = $this->late->getLateReport();
        $talentaReport = $this->talenta->getAllEmployees();
        dd([
            'overtimeReport' => $overtimeReport,
            'timeOffReport' => $timeOffReport,
            'lateReport' => $lateReport,
            // 'talentaReport' => $talentaReport,
        ]);
    }
}
