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

    public function getOvertimeReport($page = 1, $limit = 50, $date = null)
    {
        $date = $date ?? now()->format('Y-m-d');

        $query = array_filter([
            'limit'    => min($limit, 50),
            'page'     => $page,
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
        $pagination = $response['data']['data']['pagination'] ?? null;

        if (!empty($data)) {
            $userIds = array_column($data, 'user_id');

            $avatars = Employee::whereIn('user_id', $userIds)
                ->pluck('avatar', 'user_id');

            $data = array_map(function ($employee) use ($avatars) {
                $userId = $employee['user_id'];
                $employee['avatar'] = $avatars->get($userId) ?? null;
                return $employee;
            }, $data);
        }

        return [
            'http_response' => $response,
            'overtime_employees' => $data,
            'total_overtime' => count($data),
            'pagination' => $pagination,
        ];
    }

}
