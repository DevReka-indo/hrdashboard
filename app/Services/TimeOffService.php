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

    public function getAllTimeOff($date = null)
    {
        $report = $this->getTimeOffReport(1, 50, $date);
        $cim = $this->getTimeOffCIM(1, 50, $date);
        $pending = $this->getPendingTimeOff(1, 50, $date);
        $menikah = $this->getTimeOffCM(1, 50, $date);

        $mergedEmployees = array_merge(
            $report['time_off_employees'],
            $cim['time_off_employees'],
            $pending['time_off_employees'],
            $menikah['time_off_employees']
        );

        if ($report['http_response']['success'] && $cim['http_response']['success']) {
            $response = [
                'success' => true,
                'status' => 200,
                'message' => 'Successfully get Time-Off report',
            ];
        } else {
            $response = [
                'success' => false,
                'status' => 500,
                'message' => 'Failed to get attendance summary report',
            ];
        }

        $uniqueEmployees = collect($mergedEmployees)
            ->keyBy('user_id')
            ->values()
            ->toArray();

        $pagination = $report['pagination'] ?? null;

        return [
            'http_response' => $response,
            'time_off_employees' => $uniqueEmployees,
            'total_time_off' => count($uniqueEmployees),
            'pagination' => $pagination,
        ];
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

            $userIds = array_column($data, 'user_id');

            $avatars = Employee::whereIn('user_id', $userIds)
                ->pluck('avatar', 'user_id'); // [user_id => avatar (db)]


            $data = array_map(function ($employee) use ($avatars) {
                $userId = $employee['user_id'];
                $employee['avatar'] = $avatars->get($userId) ?? null; // merge avatar data
                return $employee;
            }, $data);
        }

        return [
            'http_response' => $response,
            'time_off_employees' => $data ?? [],
            'total_time_off' => count($data),
            'pagination' => $pagination,
        ];
    }

    public function getTimeOffCIM($page = 1, $limit = 50, $date = null)
    {
        $date = $date ?? now()->format('Y-m-d');

        $query = array_filter([
            'limit'    => min($limit, 50),
            'page'     => $page,
            'date'     => $date,
            'sort'     => 'clock_in',
            'order'    => 'asc',
            'timeoff_id' => '114,81924,100016',
        ]);

        $uri = '/v2/talenta/v3/attendance/summary-report?' . http_build_query($query);

        Log::info('Talenta Attendance API Request', ['uri' => $uri]);

        $response = $this->apiService->request('GET', $uri);

        if (!($response['success'] ?? false)) {
            throw new \Exception($response['message'] ?? 'Failed to fetch Time Off report');
        }

        $data = $response['data']['data']['summary_attendance_report'] ?? [];
        $pagination = $response['data']['data']['pagination'] ?? null;

        if (!empty($data)) { //merge avatar data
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
            'time_off_employees' => $data ?? [],
            'total_time_off' => count($data),
            'pagination' => $pagination,
        ];
    }


    public function getUserIdsPendingTimeOffRequest($date = null)
    {
        $date = $date ?? now()->format('Y-m-d');

        $startRange = now()->subDays(7)->format('Y-m-d');
        $endRange = now()->addDays(7)->format('Y-m-d');

        $query = array_filter([
            'start_date' => $startRange,
            'end_date'   => $endRange,
            'status'     => 'pending',
        ]);

        $uri = '/v2/talenta/v2/time-off?' . http_build_query($query);
        Log::info('Talenta Request Time Off -> Pending', ['uri' => $uri]);

        $response = $this->apiService->request('GET', $uri);

        if (!($response['success'] ?? false)) {
            throw new \Exception($response['message'] ?? 'Failed to fetch Time Off report');
        }

        $timeOffRequests = $response['data']['data']['time_off'] ?? [];
        $userIds = [];
        $timeOffDetails = [];

        foreach ($timeOffRequests as $request) {
            $startDate = $request['start_date'];
            $endDate = $request['end_date'];

            if ($date >= $startDate && $date <= $endDate) {
                $userId = $request['user_id'];
                $userIds[] = $userId;

                $timeOffDetails[$userId] = [
                    'policy_name'  => ($request['policy_name'] ?? '') . ' (Pending)',
                    'policy_code'  => $request['policy_code'] ?? null,
                    'start_date'   => $startDate,
                    'end_date'     => $endDate,
                    'request_type' => $request['request_type'],
                    'days'         => $request['days'],
                    'reason'       => $request['reason'] ?? '',
                ];
            }
        }

        return [
            'user_ids' => $userIds,
            'total_pending' => count($userIds),
            'time_off_details' => $timeOffDetails,
        ];
    }

    public function getPendingTimeOff($page = 1, $limit = 50, $date = null, $userIds = [])
    {
        $date = $date ?? now()->format('Y-m-d');

        $timeoffDetails = []; // default: kosong

        // Ambil dari time-off pending jika $userIds tidak diberikan
        if (empty($userIds)) {
            $pendingRequest = $this->getUserIdsPendingTimeOffRequest($date);
            $userIds = $pendingRequest['user_ids'] ?? [];
            $timeoffDetails = $pendingRequest['time_off_details'] ?? []; // mapping: user_id => [policy_name, policy_code]

            // Jika tidak ada time-off pending, kembalikan kosong
            if (empty($userIds)) {
                return [
                    'http_response' => ['success' => true, 'data' => ['data' => ['summary_attendance_report' => [], 'pagination' => null]]],
                    'time_off_employees' => [],
                    'total_time_off' => 0,
                    'pagination' => null,
                ];
            }
        }

        $userIdsParam = implode(',', $userIds);

        $query = array_filter([
            'limit'    => min($limit, 50),
            'page'     => $page,
            'date'     => $date,
            'sort'     => 'clock_in',
            'order'    => 'asc',
            'user_ids' => $userIdsParam,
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
            $userIdsFromData = array_column($data, 'user_id');
            $avatars = Employee::whereIn('user_id', $userIdsFromData)->pluck('avatar', 'user_id');
            $data = array_map(function ($employee) use ($avatars, $timeoffDetails) {
                $userId = (int) $employee['user_id'];
                $employee['avatar'] = $avatars->get($userId) ?? null;
                $employee['timeoff_name'] = $timeoffDetails[$userId]['policy_name'] ?? null;
                $employee['timeoff_code'] = $timeoffDetails[$userId]['policy_code'] ?? null;

                return $employee;
            }, $data);
        }

        return [
            'http_response' => $response,
            'time_off_employees' => $data,
            'total_time_off' => count($data),
            'pagination' => $pagination,
        ];
    }

    public function getTimeOffByDateRange($startDate, $endDate , $page = 1, $limit = 50)
    {
        $startDate = \Carbon\Carbon::parse($startDate)->format('Y-m-d');
        $endDate   = \Carbon\Carbon::parse($endDate)->format('Y-m-d');

        if ($startDate > $endDate) {
            throw new \InvalidArgumentException('Start date tidak boleh melebihi end date.');
        }

        $query = array_filter([
            'limit'       => min($limit, 50),
            'page'        => $page,
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'sort'        => 'clock_in',
            'order'       => 'asc',
            'timeoff_id'  => '81922,81923,117',
        ]);

        $uri = '/v2/talenta/v3/attendance/summary-report?' . http_build_query($query);

        $response = $this->apiService->request('GET', $uri);

        if (!($response['success'] ?? false)) {
            throw new \Exception($response['message'] ?? 'Failed to fetch Time Off report');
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
            'time_off_employees' => $data ?? [],
            'total_time_off' => count($data),
            'pagination' => $pagination,
        ];


    }

    // CM = Cuti Menikah
    public function getTimeOffCM($page = 1, $limit = 50, $date = null)
    {
        $date = $date ?? now()->format('Y-m-d');

        $query = array_filter([
            'limit'    => min($limit, 50),
            'page'     => $page,
            'date'     => $date,
            'sort'     => 'clock_in',
            'order'    => 'asc',
            'timeoff_id' => '110',
        ]);

        $uri = '/v2/talenta/v3/attendance/summary-report?' . http_build_query($query);

        Log::info('Talenta Attendance API Request', ['uri' => $uri]);

        $response = $this->apiService->request('GET', $uri);

        if (!($response['success'] ?? false)) {
            throw new \Exception($response['message'] ?? 'Failed to fetch Time Off report');
        }

        $data = $response['data']['data']['summary_attendance_report'] ?? [];
        $pagination = $response['data']['data']['pagination'] ?? null;

        if (!empty($data)) { //merge avatar data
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
            'time_off_employees' => $data ?? [],
            'total_time_off' => count($data),
            'pagination' => $pagination,
        ];
    }


}
