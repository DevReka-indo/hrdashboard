<?php

namespace App\Http\Controllers;

use App\Services\LateService;
use App\Services\OvertimeService;
use App\Services\TimeOffService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OvertimeController extends Controller
{
    /**
     * Show the Overtime Dashboard.
     *
     * @return View
     */
    protected $overtime;
    protected $timeOff;
    protected $late;

    public function __construct(OvertimeService $overtime, TimeOffService $timeOff, LateService $late)
    {
        $this->overtime = $overtime;
        $this->timeOff = $timeOff;
        $this->late = $late;
    }

    public function index(): View
    {
        // Ambil data lembur dari service
        $overtimeReport = $this->overtime->getOvertimeReport();
        $timeOffReport = $this->timeOff->getTimeOffReport();
        $lateReport = $this->late->getLateReport();
        dd([
            'overtimeReport' => $overtimeReport,
            'timeOffReport' => $timeOffReport,
            'lateReport' => $lateReport,
        ]);
        // Mock data for demonstration purposes
        // $departmentDistribution = [
        //     'Divisi Operasi' => 10,
        //     'Divisi Teknologi & QCAS' => 9,
        //     'Divisi SDM & Umum' => 3,
        //     'Divisi Pemasaran' => 4,
        //     'Divisi Logistik' => 5,
        // ];

        // $attendanceChart = [
        //     'Lembur' => 31,
        //     'Tidak Lembur' => 110,
        // ];

        // $overtimeEmployees = [
        //     ['name' => 'Joko Darwono', 'department' => 'Divisi Teknologi & QCAS', 'hours' => '4h', 'date' => '16/08/2013'],
        //     ['name' => 'Supriyadi', 'department' => 'Divisi Teknologi & QCAS', 'hours' => '8h', 'date' => '18/09/2016'],
        //     ['name' => 'Rato Tangel', 'department' => 'Divisi Teknologi & QCAS', 'hours' => '2h', 'date' => '12/06/2020'],
        //     ['name' => 'Kusuma Dewi', 'department' => 'Divisi Logistik', 'hours' => '3h', 'date' => '18/09/2016'],
        //     ['name' => 'Putu Pageh', 'department' => 'Divisi Operasi', 'hours' => '1h', 'date' => '15/08/2017'],
        //     ['name' => 'I Wayan Ferry', 'department' => 'Divisi Operasi', 'hours' => '3h', 'date' => '18/09/2016'],
        //     ['name' => 'Muhammad Satrio Nugroho', 'department' => 'Divisi Teknologi & QCAS', 'hours' => '6h', 'date' => '07/05/2016'],
        //     ['name' => 'Naswa Rana', 'department' => 'Divisi SDM & Umum', 'hours' => '5h', 'date' => '12/06/2020'],
        //     ['name' => 'Muhammad Nur Hidayat', 'department' => 'Divisi SDM & Umum', 'hours' => '3h', 'date' => '28/10/2012'],
        // ];

        // return view('overtime', compact('departmentDistribution', 'attendanceChart', 'overtimeEmployees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
