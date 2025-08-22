<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AttendanceService
{
    protected $client;
    protected $clientId;
    protected $clientSecret;
    protected $baseUrl;

    public function __construct()
    {
        $this -> clientId =  env('TALENTA_CLIENT_ID');
        $this -> clientSecret =  env('TALENTA_CLIENT_SECRET');
        $this->baseUrl = env('TALENTA_BASE_URL', 'https://api.mekari.com');

        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => ['User-Agent' => 'Laravel-Late-Client/1.0'],
        ]);
    }


    /**
     * Generate Authorization Header sesuai skema baru Talenta (HTTP Signature)
     */
    private function generateAuthorizationHeader($method, $uri)
    {
        $date = gmdate('D, d M Y H:i:s \G\M\T');
        $requestLine = strtoupper($method) . ' ' . $uri . ' HTTP/1.1';

        $stringToSign = "date: {$date}\n{$requestLine}";

        $signature = base64_encode(
            hash_hmac('sha256', $stringToSign, $this->clientSecret, true)
        );

        $authHeader = "hmac username=\"{$this->clientId}\", algorithm=\"hmac-sha256\", headers=\"date request-line\", signature=\"{$signature}\"";

        return [
            'Authorization' => $authHeader,
            'Date' => $date,
        ];
    }

    public function request($method, $endpoint)
    {
        $uri = $this->baseUrl . $endpoint;
        $headers = $this->generateAuthorizationHeader($method, $endpoint);

        try {
            $response = $this->client->request($method, $uri, [
                'headers' => $headers,
                'http_errors' => false,
            ]);

            $body = $response->getBody()->getContents();
            $decodedBody = json_decode($body, true);

            return [
                'success' => $response->getStatusCode() >= 200 && $response->getStatusCode() < 300,
                'status' => $response->getStatusCode(),
                'data' => $decodedBody ?: $body,
            ];
        } catch (\Exception $e) {
            Log::error('DemographicsService API Request Failed', [
                'method' => $method,
                'uri' => $uri,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'success' => false,
                'status' => 500,
                'message' => 'API request failed: ' . $e->getMessage(),
            ];
        }
    }

    public function getAttendanceReport($page = 1, $limit = 50, $date = null)
    {
        $date = $date ?? now()->format('Y-m-d');

        $query = array_filter([
            'limit'    => min($limit, 50),
            'page'     => $page,
            'date'     => $date,
            'sort'     => 'clock_in',
            'order'    => 'asc',
        ]);

        $uri = '/v2/talenta/v3/attendance/summary-report?' . http_build_query($query);

        Log::info('Talenta Attendance API Request', ['uri' => $uri]);

        $response = $this->request('GET', $uri);

        if (!($response['success'] ?? false)) {
            throw new \Exception($response['message'] ?? 'Failed to fetch attendance report');
        }

        return [
            'employees' => $response['data']['data']['summary_attendance_report'] ?? [],
            'pagination' => $response['data']['data']['pagination'] ?? null,
        ];
    }

}
