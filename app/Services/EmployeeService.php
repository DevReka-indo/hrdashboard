<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class EmployeeService
{
    protected $client;
    protected $clientId;
    protected $clientSecret;

    public function __construct()
    {
        $this->clientId = env('TALENTA_CLIENT_ID');
        $this->clientSecret = env('TALENTA_CLIENT_SECRET');

        $this->client = new \GuzzleHttp\Client([
            'base_uri' => env('TALENTA_BASE_URL', 'https://api.mekari.com'),
            'headers' => ['User-Agent' => 'Laravel-Talenta-Client/1.0'],
        ]);
    }

    /**
     * Generate Authorization Header sesuai skema baru Talenta (HTTP Signature)
     */
    private function generateAuthorizationHeader($method, $uri)
    {
        $date = gmdate('D, d M Y H:i:s \G\M\T');

        $url = parse_url($uri);
        $path = $url['path'] ?? '/';
        $query = isset($url['query']) ? '?' . $url['query'] : '';
        $fullPath = $path . $query;

        $requestLine = strtoupper($method) . ' ' . $fullPath . ' HTTP/1.1';

        $signingString = "date: {$date}\n{$requestLine}";

        Log::debug('Talenta API - Signing String', ['signing_string' => $signingString]);

        $signature = hash_hmac('sha256', $signingString, $this->clientSecret, true);
        $base64Signature = base64_encode($signature);

        $authHeader = "hmac username=\"{$this->clientId}\", algorithm=\"hmac-sha256\", headers=\"date request-line\", signature=\"{$base64Signature}\"";

        Log::debug('Talenta API - Generated Headers', [
            'date' => $date,
            'request_line' => $requestLine,
            'authorization' => $authHeader,
        ]);

        return [
            'Authorization' => $authHeader,
            'Date' => $date,
        ];
    }

    /**
     * Request ke API Talenta
     */
    public function request($method, $endpoint, $data = null)
    {
        $uri = $endpoint;

        $headers = $this->generateAuthorizationHeader($method, $uri);

        Log::debug('Talenta API - Final Request', [
            'method' => $method,
            'uri' => $uri,
            'headers' => $headers,
            'body' => $data,
        ]);

        try {
            $response = $this->client->request($method, $uri, [
                'headers' => $headers,
                'json' => $data ?? null,
                'http_errors' => false,
            ]);

            $body = $response->getBody()->getContents();

            Log::debug('Talenta API - Full Response Body', [
                'status' => $response->getStatusCode(),
                'body' => json_decode($body, true) ?: $body,
            ]);

            return [
                'success' => true,
                'status' => $response->getStatusCode(),
                'data' => json_decode($body, true) ?: $body,
            ];
        } catch (\Exception $e) {
            Log::error('Talenta API Request Failed', [
                'method' => $method,
                'uri' => $uri,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => $e->getCode(),
                'message' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get employees with filtering support
     *
     * @param int $page
     * @param int $limit
     * @param array $filters ['search' => '', 'status' => '', 'organization_name' => '']
     * @return array
     * @throws \Exception
     */
    public function getEmployees($page = 1, $limit = 50, $filters = [])
    {
        $uri = '/v2/talenta/v2/employee?limit=' . min($limit, 50) . "&page={$page}";

        if (!empty($filters['search'])) {
            $uri .= '&q=' . urlencode($filters['search']);
        }
        if (!empty($filters['status'])) {
            $uri .= '&employment_status=' . urlencode($filters['status']);
        }
        if (!empty($filters['unit'])) {
            $uri .= '&organization_name=' . urlencode($filters['unit']);
        }

        Log::error('Talenta API Request URI', ['uri' => $uri]);

        $response = $this->request('GET', $uri);

        if (isset($response['success']) && !$response['success']) {
            throw new \Exception($response['message'] ?? 'Failed to fetch employees');
        }

        return [
            'employees' => $response['data']['data']['employees'] ?? [],
            'pagination' => $response['data']['data']['pagination'] ?? null,
        ];
    }

    public function getAllEmployees($fresh = false)
    {
        if (!$fresh) {
            return Cache::remember('talenta.all_employees', 3600, function () {
                return $this->fetchAllEmployeesFromApi();
            });
        }

        return $this->fetchAllEmployeesFromApi();
    }

    private function fetchAllEmployeesFromApi()
    {
        $allEmployees = [];
        $page = 1;
        $perPage = 50;

        do {
            $result = $this->getEmployees($page, $perPage);
            $employees = $result['employees'] ?? [];

            $allEmployees = array_merge($allEmployees, $employees);

            $total = $result['pagination']['total'] ?? 0;
            $fetched = count($allEmployees);

            $page++;
        } while ($fetched < $total && $page <= 10);

        return $allEmployees;
    }
}
