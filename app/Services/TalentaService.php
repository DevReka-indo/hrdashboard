<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TalentaService
{
    protected $client;
    protected $clientId;
    protected $clientSecret;
    protected $baseUrl;

    public function __construct()
    {
        $this->clientId = env('TALENTA_CLIENT_ID');
        $this->clientSecret = env('TALENTA_CLIENT_SECRET');
        $this->baseUrl = env('TALENTA_BASE_URL', 'https://api.mekari.com');

        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => ['User-Agent' => 'Laravel-Attendance-Client/1.0'],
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
            Log::error('TalentaService API Request Failed', [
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

    public function getAllEmployees($limit = 50)
    {
        $allEmployees = [];
        $page = 1;

        do {
            $response = $this->request('GET', '/v2/talenta/v2/employee?limit=' . $limit . '&page=' . $page);

            if (!($response['success'] ?? false)) {
                Log::error('Failed to fetch employees', [
                    'page' => $page,
                    'error' => $response['message'] ?? 'Unknown error',
                ]);
                break;
            }

            $data = $response['data']['data'] ?? [];
            $employees = $data['employees'] ?? [];

            $allEmployees = array_merge($allEmployees, $employees);

            $pagination = $data['pagination'] ?? [];
            $currentPage = $pagination['current_page'] ?? 1;
            $lastPage = $pagination['last_page'] ?? 1;

            $page++;
        } while ($currentPage < $lastPage);

        return $allEmployees;
    }
}
