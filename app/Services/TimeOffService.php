<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\Employee;

class TimeOffService
{
    protected $apiService;

    public function __construct(TalentaService $apiService)
    {
        $this -> apiService = $apiService;
    }

    public function getTimeOffReport($page = 1, $limit = 50, $date = null)
    {
        $date = $date ?? now()->format('Y-m-d');

        $query = array_filter([
            'limit'    => min($limit, 50),
            'page'     => $page,
            'date'     => $date,
            'sort'     => 'clock_in',
            'order'    => 'asc',
            'timeoff_id' => '81922,81923,117',
        ]);

        $uri = '/v2/talenta/v3/attendance/summary-report?' . http_build_query($query);

        Log::info('Talenta Attendance API Request', ['uri' => $uri]);

        $response = $this->apiService->request('GET', $uri);

        if (!($response['success'] ?? false)) {
            throw new \Exception($response['message'] ?? 'Failed to fetch Time Off report');
        }

        $data = $response['data']['data']['summary_attendance_report'] ?? [];
        $pagination = $response['data']['data']['pagination'] ?? null;

        if (!empty($data)) {
            // Ambil semua user_id dari data
            $userIds = array_column($data, 'user_id');

            // Ambil avatar dari database
            $avatars = Employee::whereIn('user_id', $userIds)
                ->pluck('avatar', 'user_id'); // [user_id => avatar]

            // Tambahkan avatar ke setiap karyawan
            $data = array_map(function ($employee) use ($avatars) {
                $userId = $employee['user_id'];
                $employee['avatar'] = $avatars->get($userId) ?? null; // tambahkan avatar
                return $employee;
            }, $data);
        }

        return [
            'time_off_employees' => $data ?? [],
            'total_time_off' => count($data),
            'pagination' => $pagination,
        ];
    }

}
