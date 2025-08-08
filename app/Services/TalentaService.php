<?php

namespace App\Services;

use GuzzleHttp\Client;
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
        $this->baseUrl = env('TALENTA_BASE_URL');

        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'headers' => [
                'User-Agent' => 'Laravel-Talenta-Client/1.0',
            ]
        ]);
    }

    /**
     * Generate HMAC Signature
     */
    private function generateSignature($method, $uri, $date, $contentType = '', $contentMD5 = '')
    {
        $stringToSign = strtoupper($method) . "\n" .
                        $contentMD5 . "\n" .
                        $contentType . "\n" .
                        $date . "\n" .
                        $uri;

        $hash = hash_hmac('sha256', $stringToSign, $this->clientSecret, true);
        return base64_encode($hash);
    }

    /**
     * Generate Authorization Header
     */
    private function generateAuthorizationHeader($method, $uri, $date, $contentType = '', $contentMD5 = '')
    {
        $signature = $this->generateSignature($method, $uri, $date, $contentType, $contentMD5);
        return "HMAC {$this->clientId}:{$signature}";
    }

    /**
     * Make Request to Talenta API
     */
    public function request($method, $endpoint, $data = null)
    {
        $uri = $endpoint;
        $date = gmdate('D, d M Y H:i:s \G\M\T'); // RFC 1123

        $options = [
            'headers' => [
                'Date' => $date,
            ],
        ];

        $contentMD5 = '';
        $contentType = '';

        if ($data) {
            if (in_array(strtoupper($method), ['POST', 'PUT', 'PATCH'])) {
                $body = json_encode($data);
                $contentMD5 = base64_encode(md5($body, true));
                $contentType = 'application/json';

                $options['json'] = $data;
                $options['headers']['Content-Type'] = $contentType;
                $options['headers']['Content-MD5'] = $contentMD5;
            }
        }

        $authHeader = $this->generateAuthorizationHeader(
            $method,
            $uri,
            $date,
            $contentType,
            $contentMD5
        );

        $options['headers']['Authorization'] = $authHeader;

        try {
            $response = $this->client->request(strtoupper($method), $uri, $options);
            return json_decode($response->getBody(), true);
        } catch (\Exception $e) {
            Log::error('Talenta API Error: ' . $e->getMessage());
            throw $e;
        }
    }
}