<?php

namespace App\Http\Controllers;

use App\Services\DemographicsService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

/**
 * Class DemographicsController
 * @package App\Http\Controllers
 *
 * Controller untuk menangani tampilan dan logika terkait demografi pegawai
 */

class DemographicsController extends Controller
{
    protected $demographics;

    public function __construct(DemographicsService $demographics)
    {
        $this->demographics = $demographics;
    }

    public function index(Request $request): View
    {
        try {
            // Ambil SEMUA data karyawan dari API dengan caching
            $allEmployees = $this->demographics->getAllEmployees();

            // Logging untuk debugging
            $log = Log::channel('demographics');
            $log->info('DemographicsController: Total employees received: ' . count($allEmployees));

            // Hitung demografi menggunakan method di service
            $statusData = $this->demographics->getStatusData($allEmployees);
            $genderData = $this->demographics->getGenderData($allEmployees);
            $maritalData = $this->demographics->getMaritalData($allEmployees);
            $tenureData = $this->demographics->getTenureData($allEmployees);
            $positionData = $this->demographics->getPositionData($allEmployees);
            $educationData = $this->demographics->getEducationData($allEmployees);

            // Data detail untuk tooltip
            $detailedPositionData = $this->demographics->getDetailedPositionData($allEmployees);
            $detailedEducationData = $this->demographics->getDetailedEducationData($allEmployees);

            // Logging data demografi
            $log->info('Demographics Data:', [
                'status' => $statusData,
                'gender' => $genderData,
                'marital' => $maritalData,
                'tenure' => $tenureData,
                'position' => $positionData,
                'education' => $educationData
            ]);

            return view('demographics', [
                'statusData' => $statusData,
                'genderData' => $genderData,
                'maritalData' => $maritalData,
                'tenureData' => $tenureData,
                'positionData' => $positionData,
                'educationData' => $educationData,
                'detailedPositionData' => $detailedPositionData,
                'detailedEducationData' => $detailedEducationData
            ]);
        } catch (\Exception $e) {
            $log = Log::channel('demographics');
            $log->error('DemographicsController Error', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return view('demographics', [
                'statusData' => ['permanent' => 0, 'contract' => 0],
                'genderData' => ['male' => 0, 'female' => 0],
                'maritalData' => ['married' => 0, 'single' => 0],
                'tenureData' => [0, 0, 0, 0, 0],
                'positionData' => ['Staf' => 0, 'Lainnya' => 0],
                'educationData' => ['S1' => 0, 'D3' => 0, 'Lainnya' => 0],
                'detailedPositionData' => [],
                'detailedEducationData' => []

            ]);
        }
    }
}
