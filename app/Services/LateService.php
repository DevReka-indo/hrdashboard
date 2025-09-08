<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\Employee;

class LateService
{
    protected $apiService;

    public function __construct(TalentaService $apiService)
    {
        $this -> apiService = $apiService;
    }

    public function getLateReport($page = 1, $limit = 50, $date = null)
    {
        $date = $date ?? now()->format('Y-m-d');

        $allLateEmployees = [];

        $currentPage = 1;
        do {
            $query = array_filter([
                'limit'    => min($limit, 50),
                'page'     => $currentPage,
                'date'     => $date,
                'sort'     => 'clock_in',
                'order'    => 'desc',
                'clock_in' => 'lci',
            ]);

            $uri = '/v2/talenta/v3/attendance/summary-report?' . http_build_query($query);

            Log::info('Talenta Attendance API Request', ['uri' => $uri]);

            $response = $this->apiService->request('GET', $uri);

            if (!($response['success'] ?? false)) {
                throw new \Exception($response['message'] ?? 'Failed to fetch late attendance report');
            }

            $rawData = $response['data']['data']['summary_attendance_report'] ?? [];
            $filteredLateEmployees = array_filter($rawData, function ($employee) {
                return isset($employee['late_in']) && is_numeric($employee['late_in']) && $employee['late_in'] > 0;
            });

            $allLateEmployees = array_merge($allLateEmployees, $filteredLateEmployees);

            $pagination = $response['data']['data']['pagination'] ?? [];
            $lastPage = $pagination['last_page'] ?? 1;

            $currentPage++;
        } while ($currentPage <= $lastPage);

        $userIds = array_column($allLateEmployees, 'user_id');
        $userIds = array_unique($userIds);

        $avatars = Employee::whereIn('user_id', $userIds)
            ->pluck('avatar', 'user_id');

        $allLateEmployees = array_map(function ($employee) use ($avatars) {
            $employee['avatar'] = $avatars->get($employee['user_id']) ?? null;
            return $employee;
        }, $allLateEmployees);

        return [
            'http_response' => $response,
            'late_employees' => $allLateEmployees,
            'total_late' => count($allLateEmployees),
            'pagination' => $pagination,
        ];
    }

}
