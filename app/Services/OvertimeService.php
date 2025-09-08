<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\Employee;

class OvertimeService
{
    protected $apiService;

    public function __construct(TalentaService $apiService)
    {
        $this -> apiService = $apiService;
    }

    public function getOvertimeReport($page = 1, $limit = 50, $date = null, $includeOvertimeRequests = false)
    {
        try {
            $date = $date ? \Carbon\Carbon::parse($date)->format('Y-m-d') : now()->format('Y-m-d');
        } catch (\Exception $e) {
            $date = now()->format('Y-m-d');
        }

        $allOvertimeEmployees = [];
        $currentPage = 1;

        do {
            $query = array_filter([
                'limit'    => min($limit, 50),
                'page'     => $currentPage,
                'date'     => $date,
                'sort'     => 'clock_in',
                'order'    => 'asc',
                'overtime' => 'true',
            ]);

            $uri = '/v2/talenta/v3/attendance/summary-report?' . http_build_query($query);
            Log::info('Talenta Attendance API Request', ['uri' => $uri]);

            $response = $this->apiService->request('GET', $uri);

            if (!($response['success'] ?? false)) {
                throw new \Exception($response['message'] ?? 'Failed to fetch attendance report');
            }

            $data = $response['data']['data']['summary_attendance_report'] ?? [];
            $allOvertimeEmployees = array_merge($allOvertimeEmployees, $data);

            $pagination = $response['data']['data']['pagination'] ?? [];
            $lastPage = $pagination['last_page'] ?? 1;

            $currentPage++;
        } while ($currentPage <= $lastPage);

        $userIds = array_column($allOvertimeEmployees, 'user_id');
        $userIds = array_unique($userIds);

        $avatars = Employee::whereIn('user_id', $userIds)->pluck('avatar', 'user_id');

        $allOvertimeEmployees = array_map(function ($employee) use ($avatars) {
            $employee['avatar'] = $avatars->get($employee['user_id']) ?? null;
            return $employee;
        }, $allOvertimeEmployees);

        if ($includeOvertimeRequests && !empty($userIds)) {
            $year = \Carbon\Carbon::parse($date)->year;
            $month = \Carbon\Carbon::parse($date)->month;

            $overtimeRequests = $this->getBulkOvertimeRequests($userIds, $year, $month);

            $allOvertimeEmployees = array_map(function ($employee) use ($overtimeRequests) {
                $employee['overtime_requests'] = $overtimeRequests[$employee['user_id']] ?? [];
                $employee['description'] = null;

                if (!empty($employee['overtime_requests']['overtime_request']) && is_array($employee['overtime_requests']['overtime_request'])) {
                    $descriptions = array_filter(array_column($employee['overtime_requests']['overtime_request'], 'description'));

                    if (!empty($descriptions)) {
                        $employee['description'] = implode(', ', $descriptions);
                    }
                }

                return $employee;

            }, $allOvertimeEmployees);
        }

        return [
            'http_response' => $response,
            'overtime_employees' => $allOvertimeEmployees,
            'total_overtime' => count($allOvertimeEmployees),
            'pagination' => $pagination,
        ];
    }

    /**
     * Get approved overtime requests for multiple users in a specific month/year
     *
     * @param array $userIds
     * @param int $year
     * @param int $month
     * @return array [user_id => [overtime_requests]]
     */
    public function getBulkOvertimeRequests(array $userIds, $year = null, $month = null)
    {
        $year = $year ?? now()->year;
        $month = $month ?? now()->month;

        $overtimeData = [];

        foreach ($userIds as $userId) {
            $uri = "/v2/talenta/v2/overtime/{$userId}/requests?" . http_build_query([
                'year' => $year,
                'month' => $month,
                'status' => 'approved',
                'page' => 1,
                'limit' => 50,
            ]);

            Log::info('Fetching Overtime Requests', ['uri' => $uri]);

            $response = $this->apiService->request('GET', $uri);

            if ($response['success'] ?? false) {
                $overtimeData[$userId] = $response['data']['data'] ?? [];
            } else {
                $overtimeData[$userId] = [];
                Log::warning("Failed to fetch overtime for user_id: {$userId}", [
                    'message' => $response['message'] ?? 'Unknown error'
                ]);
            }

            usleep(100000);
        }

        return $overtimeData;
}

}
