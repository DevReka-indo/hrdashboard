<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Arr;

class DemographicsService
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
            'headers' => [
                'User-Agent' => 'Laravel-Demographics-Service/1.0',
            ],
        ]);
    }

    /**
     * Generate Authorization Header sesuai skema Talenta (HTTP Signature)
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

    /**
     * Request ke API Talenta
     */
    private function request($method, $endpoint)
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

    /**
     * Mengambil SEMUA data karyawan dari API dengan caching
     *
     * @return array Semua data karyawan
     */
    public function getAllEmployees()
    {
        return Cache::remember('talenta_employees_full', now()->addMinutes(30), function () {
            $allEmployees = [];
            $page = 1;
            $totalPages = 1;

            do {
                $response = $this->request('GET', "/v2/talenta/v2/employee?limit=50&page={$page}&status=0");

                if (!$response['success'] ||
                    !isset($response['data']['data']) ||
                    !isset($response['data']['data']['employees'])) {

                    Log::error('DemographicsService: Failed to fetch employees', [
                        'page' => $page,
                        'response' => $response
                    ]);

                    // Jika error di halaman 1, return kosong
                    if ($page == 1) {
                        return [];
                    }
                    break;
                }

                $employees = $response['data']['data']['employees'];
                $pagination = $response['data']['data']['pagination'] ?? [];

                $allEmployees = array_merge($allEmployees, $employees);

                $totalPages = $pagination['last_page'] ?? 1;
                $page++;

                // Safety check
                if ($page > $totalPages || $page > 100) {
                    break;
                }

                // Jeda kecil antar request
                usleep(200000); // 200ms

            } while ($page <= $totalPages);

            Log::info('DemographicsService: Berhasil mengambil ' . count($allEmployees) . ' karyawan');

            return $allEmployees;
        });
    }

    /**
     * Hitung distribusi status karyawan (Permanent vs Kontrak)
     */
    public function getStatusData($employees)
    {
        $permanent = 0;
        $contract = 0;

        foreach ($employees as $emp) {
            $employment = $emp['employment'] ?? [];
            $status = $employment['employment_status'] ?? '';

            if (empty($status)) continue;

            $statusLower = strtolower($status);

            if (preg_match('/\bpermanent\b/i', $statusLower)) {
                $permanent++;
            } elseif (preg_match('/\bcontract\b/i', $statusLower)) {
                $contract++;
            }
        }

        return [
            'permanent' => $permanent,
            'contract' => $contract
        ];
    }

    /**
     * Hitung distribusi gender
     */
    public function getGenderData($employees)
    {
        $male = 0;
        $female = 0;

        foreach ($employees as $emp) {
            $personal = $emp['personal'] ?? [];
            $gender = $personal['gender'] ?? '';

            if (empty($gender)) continue;

            $genderLower = strtolower($gender);

            if (preg_match('/\bmale\b/i', $genderLower) ||
                preg_match('/\blaki\b/i', $genderLower)) {
                $male++;
            } elseif (preg_match('/\bfemale\b/i', $genderLower) ||
                     preg_match('/\bperempuan\b/i', $genderLower)) {
                $female++;
            }
        }

        return [
            'male' => $male,
            'female' => $female
        ];
    }

    /**
     * Hitung distribusi status pernikahan
     */
    public function getMaritalData($employees)
    {
        $married = 0;
        $single = 0;

        foreach ($employees as $emp) {
            $personal = $emp['personal'] ?? [];
            $maritalStatus = $personal['marital_status'] ?? '';

            if (empty($maritalStatus)) continue;

            $maritalLower = strtolower($maritalStatus);

            if (preg_match('/\bmarried\b|\bmenikah\b/i', $maritalLower)) {
                $married++;
            } elseif (preg_match('/\bsingle\b|\blajang\b|\bbelum menikah\b/i', $maritalLower)) {
                $single++;
            }
        }

        return [
            'married' => $married,
            'single' => $single
        ];
    }

    /**
     * Hitung distribusi masa kerja dengan menggunakan length_of_service
     *
     * PERBAIKAN UTAMA: Menggunakan length_of_service dari data API
     */
    public function getTenureData($employees)
    {
        $tenure = [
            'less_than_1' => 0,  // <1 Tahun
            '1_to_3' => 0,       // 1-3 Tahun
            '3_to_5' => 0,       // 3-5 Tahun
            '5_to_10' => 0,      // 5-10 Tahun
            'more_than_10' => 0  // >10 Tahun
        ];

        foreach ($employees as $emp) {
            $employment = $emp['employment'] ?? [];
            $lengthOfService = $employment['length_of_service'] ?? '';

            if (empty($lengthOfService)) continue;

            // Hitung tahun dari length_of_service
            $years = $this->calculateYearsFromLengthOfService($lengthOfService);

            // Kelompokkan ke dalam kategori
            if ($years < 1) {
                $tenure['less_than_1']++;
            } elseif ($years >= 1 && $years < 3) {
                $tenure['1_to_3']++;
            } elseif ($years >= 3 && $years < 5) {
                $tenure['3_to_5']++;
            } elseif ($years >= 5 && $years < 10) {
                $tenure['5_to_10']++;
            } else {
                $tenure['more_than_10']++;
            }
        }

        return $tenure;
    }

    /**
     * Hitung jumlah tahun dari format length_of_service
     *
     * Contoh: "18 Year 5 Month 15 Day" -> 18.46 tahun
     */
    private function calculateYearsFromLengthOfService($lengthOfService)
    {
        // Contoh format: "18 Year 5 Month 15 Day"
        preg_match('/(\d+)\s*Year/i', $lengthOfService, $yearMatch);
        preg_match('/(\d+)\s*Month/i', $lengthOfService, $monthMatch);
        preg_match('/(\d+)\s*Day/i', $lengthOfService, $dayMatch);

        $years = (int)($yearMatch[1] ?? 0);
        $months = (int)($monthMatch[1] ?? 0);
        $days = (int)($dayMatch[1] ?? 0);

        // Konversi ke tahun desimal
        return $years + ($months / 12) + ($days / 365);
    }

    /**
     * Hitung distribusi jabatan dengan pendekatan dinamis TANPA kategori "Lainnya"
     *
     * PERBAIKAN UTAMA: Menampilkan SEMUA jabatan yang ada di data
     */
    public function getPositionData($employees)
    {
        $positionCounts = [];

        foreach ($employees as $emp) {
            $employment = $emp['employment'] ?? [];
            $jobPosition = $employment['job_position'] ?? '';

            if (empty($jobPosition)) continue;

            $jobPosition = trim($jobPosition);

            if (isset($positionCounts[$jobPosition])) {
                $positionCounts[$jobPosition]++;
            } else {
                $positionCounts[$jobPosition] = 1;
            }
        }

        // Urutkan dari yang terbanyak
        arsort($positionCounts);

        // Ambil 5 jabatan teratas dan kelompokkan sisanya sebagai "Lainnya" hanya jika ada banyak jabatan
        if (count($positionCounts) > 5) {
            $topPositions = array_slice($positionCounts, 0, 5, true);
            $otherCount = array_sum(array_slice($positionCounts, 5, null, true));

            $positionData = $topPositions;

            if ($otherCount > 0) {
                $positionData['Lainnya'] = $otherCount;
            }
        } else {
            $positionData = $positionCounts;
        }

        return $positionData;
    }

    /**
     * Hitung distribusi pendidikan dengan pendekatan dinamis
     *
     * PERBAIKAN UTAMA: Menampilkan SEMUA tingkat pendidikan yang ada di data
     */
    public function getEducationData($employees)
    {
        $educationCounts = [];

        foreach ($employees as $emp) {
            $educationHistory = $emp['education']['formal_education_history'] ?? [];

            foreach ($educationHistory as $edu) {
                $level = $edu['education_degree'] ?? '';

                if (empty($level)) continue;

                $level = trim($level);

                if (isset($educationCounts[$level])) {
                    $educationCounts[$level]++;
                } else {
                    $educationCounts[$level] = 1;
                }
            }
        }

        // Urutkan dari yang terbanyak
        arsort($educationCounts);

        // Ambil 5 tingkat pendidikan teratas dan kelompokkan sisanya sebagai "Lainnya" hanya jika ada banyak tingkat
        if (count($educationCounts) > 5) {
            $topEducations = array_slice($educationCounts, 0, 5, true);
            $otherCount = array_sum(array_slice($educationCounts, 5, null, true));

            $educationData = $topEducations;

            if ($otherCount > 0) {
                $educationData['Lainnya'] = $otherCount;
            }
        } else {
            $educationData = $educationCounts;
        }

        return $educationData;
    }

    /**
     * Hitung distribusi pendidikan dengan detail penuh (untuk tabel tooltip)
     *
     * Fungsi baru untuk menyediakan data detail pendidikan
     */
    public function getDetailedEducationData($employees)
    {
        $detailedEducation = [];

        foreach ($employees as $emp) {
            $educationHistory = $emp['education']['formal_education_history'] ?? [];

            foreach ($educationHistory as $edu) {
                $level = $edu['education_degree'] ?? '';

                if (empty($level)) continue;

                $level = trim($level);

                if (isset($detailedEducation[$level])) {
                    $detailedEducation[$level]++;
                } else {
                    $detailedEducation[$level] = 1;
                }
            }
        }

        // Urutkan dari yang terbanyak
        arsort($detailedEducation);

        return $detailedEducation;
    }

    /**
     * Hitung distribusi jabatan dengan detail penuh (untuk tabel tooltip)
     *
     * Fungsi baru untuk menyediakan data detail jabatan
     */
    public function getDetailedPositionData($employees)
    {
        $detailedPositions = [];

        foreach ($employees as $emp) {
            $employment = $emp['employment'] ?? [];
            $jobPosition = $employment['job_position'] ?? '';

            if (empty($jobPosition)) continue;

            $jobPosition = trim($jobPosition);

            if (isset($detailedPositions[$jobPosition])) {
                $detailedPositions[$jobPosition]++;
            } else {
                $detailedPositions[$jobPosition] = 1;
            }
        }

        // Urutkan dari yang terbanyak
        arsort($detailedPositions);

        return $detailedPositions;
    }
}
