<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DemografiController extends Controller
{
    public function index()
    {
        // Data agregat tetap dipakai untuk chart
        $statusData = [
            'permanent' => Employee::where('employment_status', 'Permanent')->count(),
            'contract' => Employee::where('employment_status', 'Contract')->count(),
        ];

        $genderData = [
            'male' => Employee::where('gender', 'Male')->count(),
            'female' => Employee::where('gender', 'Female')->count(),
        ];

        $maritalData = [
            'married' => Employee::where('marital_status', 'Married')->count(),
            'single' => Employee::where('marital_status', 'Single')->count(),
            'widow' => Employee::where('marital_status', 'Widow')->count(),
            'widower' => Employee::where('marital_status', 'Widower')->count(),
        ];

        $now = Carbon::now();
        $tenureData = [
            'less_than_1' => Employee::where('join_date', '>=', $now->copy()->subYear())->count(),
            '1_to_3' => Employee::whereBetween('join_date', [$now->copy()->subYears(3), $now->copy()->subYear()])->count(),
            '3_to_5' => Employee::whereBetween('join_date', [$now->copy()->subYears(5), $now->copy()->subYears(3)])->count(),
            '5_to_10' => Employee::whereBetween('join_date', [$now->copy()->subYears(10), $now->copy()->subYears(5)])->count(),
            'more_than_10' => Employee::where('join_date', '<=', $now->copy()->subYears(10))->count(),
        ];

        $positionData = Employee::select('position')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('position')
            ->orderByDesc('total')
            ->pluck('total', 'position')
            ->toArray();

        $educationData = Employee::select(
            DB::raw("CASE
                WHEN education_degree IS NULL OR education_degree = ''
                THEN 'Data Kosong'
                WHEN education_degree LIKE '%Junior%' THEN 'SMP'
                WHEN education_degree LIKE '%Vocational%' THEN 'SMK'
                WHEN education_degree LIKE '%Senior%' THEN 'SMA'
                WHEN education_degree LIKE '%Degree 1%' THEN 'D1'
                WHEN education_degree LIKE '%Degree 2%' THEN 'D2'
                WHEN education_degree LIKE '%Degree 3%' THEN 'D3'
                WHEN education_degree LIKE '%Degree 4%' THEN 'D4'
                WHEN education_degree LIKE '%Bachelor%' THEN 'S1'
                WHEN education_degree LIKE '%Master%' THEN 'S2'
                WHEN education_degree LIKE '%Doctorate%' THEN 'S3'
                ELSE education_degree
            END as degree"),
            DB::raw('COUNT(*) as total')
        )
            ->groupBy('degree')
            ->orderByDesc('total')
            ->pluck('total', 'degree')
            ->toArray();

        $detailedPositionData = $positionData;
        $detailedEducationData = $educationData;

        $allEmployees = Employee::select(
            'first_name',
            'avatar',
            'employment_status',
            'gender',
            'marital_status',
            'join_date',
            'position',
            'education_degree'
        )->get()->transform(function ($emp) {
            // Gunakan first_name saja
            $name = $emp->first_name ?? '–';
            $avatar = $emp->avatar ? $emp->avatar : asset('assets/img/default-avatar.png');

            // Normalisasi pendidikan
            $degree = 'Data Kosong';
            if (!empty($emp->education_degree)) {
                $ed = $emp->education_degree;
                if (str_contains($ed, 'Junior')) $degree = 'SMP';
                elseif (str_contains($ed, 'Vocational')) $degree = 'SMK';
                elseif (str_contains($ed, 'Senior')) $degree = 'SMA';
                elseif (str_contains($ed, 'Degree 1')) $degree = 'D1';
                elseif (str_contains($ed, 'Degree 2')) $degree = 'D2';
                elseif (str_contains($ed, 'Degree 3')) $degree = 'D3';
                elseif (str_contains($ed, 'Degree 4')) $degree = 'D4';
                elseif (str_contains($ed, 'Bachelor')) $degree = 'S1';
                elseif (str_contains($ed, 'Master')) $degree = 'S2';
                elseif (str_contains($ed, 'Doctorate')) $degree = 'S3';
                else $degree = $ed;
            }

            $now = Carbon::now();
            if ($emp->join_date) {
                $joinDate = Carbon::parse($emp->join_date);

                if ($joinDate >= $now->copy()->subYear()) {
                    $tenure = 'less_than_1';
                } elseif ($joinDate->between($now->copy()->subYears(3), $now->copy()->subYear())) {
                    $tenure = '1_to_3';
                } elseif ($joinDate->between($now->copy()->subYears(5), $now->copy()->subYears(3))) {
                    $tenure = '3_to_5';
                } elseif ($joinDate->between($now->copy()->subYears(10), $now->copy()->subYears(5))) {
                    $tenure = '5_to_10';
                } else {
                    $tenure = 'more_than_10';
                }
            } else {
                // Jika join_date NULL, masukkan ke kategori default (misal: less_than_1 atau more_than_10)
                $tenure = 'less_than_1';
            }

            return [
                'name' => $name,
                'avatar' => $avatar,
                'employment_status' => $emp->employment_status === 'Permanent' ? 'permanent' : 'contract',
                'gender' => strtolower($emp->gender ?? ''),
                'marital_status' => strtolower($emp->marital_status ?? ''),
                'tenure_bucket' => $tenure,
                'position' => $emp->position ?? 'Tidak Diketahui',
                'education_degree' => $degree,
            ];
        })->toArray();
        //dd($allEmployees);

        return view('demografi', compact(
            'statusData',
            'genderData',
            'maritalData',
            'tenureData',
            'positionData',
            'educationData',
            'allEmployees',
            'detailedPositionData',
            'detailedEducationData'
        ));
    }
}
