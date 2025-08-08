<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TalentaService

class TalentaController extends Controller
{
    protected $talenta;

    public function __construct(TalentaService $talentaService)
    {
        $this->talenta = $talentaService;
    }

    public function getEmployee()
    {
        try {
            $data = $this->talenta->request('GET', '/v2/employees');
        }

    }

    //
}
