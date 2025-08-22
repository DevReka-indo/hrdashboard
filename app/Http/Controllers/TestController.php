<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use App\Services\AttendanceService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;

class TestController extends Controller
{
    protected $attendance;


    public function index(): View
    {
        return view('test-late');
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
    }

    /**
     * Simulate fetching time off data
     */
    public function timeoff(Request $request): View
    {
        // Simulate fetching employee data
        return view('test-timeoff');
    }
}
