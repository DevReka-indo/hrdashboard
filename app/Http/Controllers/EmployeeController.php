<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Services\EmployeeService;
use Illuminate\Support\Facades\Log;
use App\Models\Employee;

class EmployeeController extends Controller
{
    protected $talenta;

    public function employees(Request $request)
    {
        $this->talenta = app(EmployeeService::class);
        $page = $request->query('page', 1);
        $limit = min($request->query('limit', 20), 20); // Maksimal 50

        $filters = [
            'search' => $request->query('search'),
            'position' => $request->query('position'),
            'unit' => $request->query('unit'),
            'status' => $request->query('status'),
        ];

        try {
            // Jika ada filter, ambil semua data lalu filter di PHP
            if ($filters['search'] || $filters['position'] || $filters['unit'] || $filters['status']) {
                $allEmployees = $this->talenta->getAllEmployees();

                $employees = collect($allEmployees)
                    ->filter(function ($emp) use ($filters) {
                        $match = true;

                        if ($filters['search']) {
                            $fullName = ($emp['personal']['first_name'] ?? '') . ' ' . ($emp['personal']['last_name'] ?? '');
                            $match = $match && stripos(strtolower($fullName), strtolower($filters['search'])) !== false;
                        }
                        if ($filters['position']) {
                            $match = $match && ($emp['employment']['job_position'] ?? '') === $filters['position'];
                        }
                        if ($filters['unit']) {
                            $match = $match && ($emp['employment']['organization_name'] ?? '') === $filters['unit'];
                        }
                        if ($filters['status']) {
                            $match = $match && ($emp['employment']['employment_status'] ?? '') === $filters['status'];
                        }

                        return $match;
                    })
                    ->values()
                    ->toArray();

                // Ekstrak jabatan dan unit untuk dropdown
                $positions = collect($allEmployees)->pluck('employment.job_position')->unique()->filter()->values()->toArray();

                $units = collect($allEmployees)->pluck('employment.organization_name')->unique()->filter()->values()->toArray();

                // Pagination manual
                $paginated = new LengthAwarePaginator(array_slice($employees, ($page - 1) * $limit, $limit), count($employees), $limit, $page, ['path' => route('employees')]);

                return view('employees', compact('paginated', 'page', 'limit', 'positions', 'units', 'filters'))->with('employees', $paginated->items())->with('pagination', $paginated->toArray());
            }

            // Jika tidak ada filter, pakai API pagination
            $result = $this->talenta->getEmployees($page, $limit, $filters);
            $employees = $result['employees'] ?? [];

            // Ekstrak jabatan dan unit untuk dropdown
            $positions = collect($employees)->pluck('employment.job_position')->unique()->filter()->values()->toArray();

            $units = collect($employees)->pluck('employment.organization_name')->unique()->filter()->values()->toArray();

            // Di dalam method employees()
            $pagination = $result['pagination'] ?? null;

            // Ubah URL API ke URL aplikasi Laravel
            if ($pagination) {
                $currentPage = $pagination['current_page'];
                $totalPages = $pagination['last_page'];

                // URL halaman sebelumnya
                $prevPage = $currentPage - 1;
                $pagination['prev_page_url'] = $prevPage >= 1 ? url('/data-pegawai?page=' . $prevPage . '&limit=' . $limit . '&search=' . urlencode(request('search')) . '&position=' . urlencode(request('position')) . '&status=' . urlencode(request('status'))) : null;

                // URL halaman berikutnya
                $nextPage = $currentPage + 1;
                $pagination['next_page_url'] = $nextPage <= $totalPages ? url('/data-pegawai?page=' . $nextPage . '&limit=' . $limit . '&search=' . urlencode(request('search')) . '&position=' . urlencode(request('position')) . '&status=' . urlencode(request('status'))) : null;
            }

            return view('employees', compact('employees', 'page', 'limit', 'positions', 'units', 'filters', 'pagination'));
        } catch (\Exception $e) {
            Log::error('Talenta API Error: ' . $e->getMessage());
            return view('employees', [
                'employees' => [],
                'page' => $page,
                'limit' => $limit,
                'positions' => [],
                'units' => [],
                'filters' => $filters,
                'pagination' => null,
            ])->with('error', 'Gagal terhubung ke API Talenta: ' . $e->getMessage());
        }
    }

    public function show($user_id)
    {
        $employee = Employee::where('user_id', $user_id)->firstOrFail();
        return response()->json([
            'full_name' => $employee->full_name,
            'position' => $employee->position,
            'department' => $employee->department,
            'employee_id' => $employee->employee_id, // NIP
        ]);
    }
}
