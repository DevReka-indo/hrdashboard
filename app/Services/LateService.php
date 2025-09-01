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

        $query = array_filter([
            'limit'    => min($limit, 50),
            'page'     => $page,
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

        //filter late_in > 0
        $rawData = $response['data']['data']['summary_attendance_report'] ?? [];
        $filteredLateEmployees = array_filter($rawData, function ($employee) {
            return isset($employee['late_in']) && is_numeric($employee['late_in']) && $employee['late_in'] > 0;
        });

        if(!empty($filteredLateEmployees)) {
            $userIds = array_column($filteredLateEmployees, 'user_id');

            $avatars = Employee::whereIn('user_id', $userIds)
                ->pluck('avatar', 'user_id');

            $filteredLateEmployees = array_map(function ($employee) use ($avatars) {
                $userId = $employee['user_id'];
                $employee['avatar'] = $avatars->get($userId) ?? null;
                return $employee;
            }, $filteredLateEmployees);
        }

        return [
            'http_response' => $response,
            'late_employees' => $filteredLateEmployees ?? [],
            'total_late' => count($filteredLateEmployees),
            'pagination' => $response['data']['data']['pagination'] ?? null,
        ];
    }

}
