<?php

namespace App\Http\Controllers;

use App\Services\TalentaService;
use Illuminate\Http\Request;


class TalentaController extends Controller
{
    protected $talenta;

    public function __construct(TalentaService $talentaService)
    {
        $this->talenta = $talentaService;
    }

    public function getEmployees(Request $request)
    {
        $limit = min($request->query('limit', 20), 100);
        $page = min($request->query('page', 1), 100);

        $queryParams = http_build_query(['limit' => $limit, 'page' => $page]);
        $uri = "/v2/talenta/v2/employee?{$queryParams}";

        try {
            $data = $this->talenta->request('GET', $uri);
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getEmployee($id)
    {
        try {
            $data = $this->talenta->request('GET', "/employees/{$id}");
            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch employee data from Talenta',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
