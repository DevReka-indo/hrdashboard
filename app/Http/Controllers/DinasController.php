<?php

namespace App\Http\Controllers;

use App\Models\Dinas;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DinasRecordExport;

class DinasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $query = Dinas::with('employee')
            ->whereDate('tanggal_pulang', '>=', today());

        // Filter by project
        if ($request->filled('project')) {
            $query->where('project', 'like', '%' . $request->project . '%');
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_berangkat', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_pulang', '<=', $request->end_date);
        }

        $dinass = $query->get();

        $employees = Employee::orderBy('first_name', 'asc')
            ->orderBy('last_name', 'asc')
            ->get()
            ->toArray();

        return view('dinas', compact('dinass', 'employees'));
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
        $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,user_id',
            'tujuan_dinas' => 'required|string|max:255',
            'project' => 'nullable|string|max:255',
            'realisasi_biaya' => 'nullable|string',
            'tanggal_berangkat' => 'required|date',
            'tanggal_pulang' => 'required|date|after_or_equal:tanggal_berangkat',
            'deskripsi_dinas' => 'nullable|string',
        ]);

        $realisasi = $request->realisasi_biaya;
        if ($realisasi) {
            $realisasi = preg_replace('/[^\d]/', '', $realisasi);
        }

        foreach ($request->employee_ids as $employeeId) {
            Dinas::create([
                'employee_id' => $employeeId,
                'tujuan_dinas' => $request->tujuan_dinas,
                'project' => $request->project,
                'realisasi_biaya' => $realisasi,
                'tanggal_berangkat' => $request->tanggal_berangkat,
                'tanggal_pulang' => $request->tanggal_pulang,
                'deskripsi_dinas' => $request->deskripsi_dinas,
            ]);
        }

        return redirect()->back()->with('success', 'Pegawai dinas berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show($user_id)
    {
        $employee = Employee::where('user_id', $user_id)->firstOrFail();
        return response()->json([
            'full_name' => $employee->full_name,
            'position' => $employee->position,
            'department' => $employee->department,
            'employee_id' => $employee->employee_id,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dinas $dinas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $dinas = Dinas::findOrFail($id);

        $request->validate([
            'employee_id' => 'required|exists:employees,user_id',
            'tujuan_dinas' => 'required|string|max:255',
            'project' => 'nullable|string|max:255',
            'realisasi_biaya' => 'nullable|string',
            'tanggal_berangkat' => 'required|date',
            'tanggal_pulang' => 'required|date|after_or_equal:tanggal_berangkat',
            'deskripsi_dinas' => 'nullable|string',
        ]);

        // Bersihkan format rupiah sebelum disimpan
        $realisasi = $request->realisasi_biaya;
        if ($realisasi) {
            // hapus "Rp", titik, spasi
            $realisasi = preg_replace('/[^\d]/', '', $realisasi);
        }

        $dinas->update([
            'employee_id' => $request->employee_id,
            'tujuan_dinas' => $request->tujuan_dinas,
            'project' => $request->project,
            'realisasi_biaya' => $realisasi,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'tanggal_pulang' => $request->tanggal_pulang,
            'deskripsi_dinas' => $request->deskripsi_dinas,
        ]);

        return redirect()->back()->with('success', 'Data dinas berhasil diupdate.');
    }

    public function bulkUpdate(Request $request)
    {
        $ids = explode(',', $request->ids);

        $data = [];

        if ($request->filled('tujuan_dinas')) {
            $data['tujuan_dinas'] = $request->tujuan_dinas;
        }
        if ($request->filled('deskripsi_dinas')) {
            $data['deskripsi_dinas'] = $request->deskripsi_dinas;
        }
        if ($request->filled('project')) {
            $data['project'] = $request->project;
        }
        if ($request->filled('realisasi_biaya')) {
            $data['realisasi_biaya'] = preg_replace('/[^0-9]/', '', $request->realisasi_biaya);
        }
        // if ($request->filled('realisasi_biaya')) {
        //     $data['realisasi_biaya'] = $request->realisasi_biaya;
        // }
        if ($request->filled('tanggal_berangkat')) {
            $data['tanggal_berangkat'] = $request->tanggal_berangkat;
        }
        if ($request->filled('tanggal_pulang')) {
            $data['tanggal_pulang'] = $request->tanggal_pulang;
        }

        if (!empty($data)) {
            \App\Models\Dinas::whereIn('id', $ids)->update($data);
        }

        return redirect()->route('dinas')->with('success', 'Group update berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy($id)
    {
        $dinass = Dinas::findOrFail($id);
        $dinass->delete(); // soft delete
        return redirect()->route('dinas')->with('success', 'Dinas berhasil direcord.');
    }

    // halaman record (data soft deleted)
    public function record(Request $request): View
    {
        $query = Dinas::onlyTrashed()->with('employee');
        // Filter by project
        if ($request->filled('project')) {
            $query->where('project', 'like', '%' . $request->project . '%');
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_berangkat', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_pulang', '<=', $request->end_date);
        }

        $dinass = $query->get();
        $employees = Employee::orderBy('first_name')->orderBy('last_name')->get()->toArray();
        return view('record', compact('dinass', 'employees'));
    }

    public function record2(Request $request): View
    {
        $query = Dinas::onlyTrashed()->with('employee');
        // Filter by project
        if ($request->filled('project')) {
            $query->where('project', 'like', '%' . $request->project . '%');
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_berangkat', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_pulang', '<=', $request->end_date);
        }

        $dinass = $query->get();
        $employees = Employee::orderBy('first_name')->orderBy('last_name')->get()->toArray();
        return view('record_lama', compact('dinass', 'employees'));
    }

    //Update untuk record
    public function updateRecord(Request $request, $id)
    {
        // $dinas = Dinas::findOrFail($id);
        // $dinas = Dinas::withTrashed()->findOrFail($id);  -> kalau mau mengambil semua data termasuk yang tidak dihapus

        $dinas = Dinas::onlyTrashed()->findOrFail($id);


        $request->validate([
            'employee_id' => 'required|exists:employees,user_id',
            'tujuan_dinas' => 'required|string|max:255',
            'project' => 'nullable|string|max:255',
            'realisasi_biaya' => 'nullable|string',
            'tanggal_berangkat' => 'required|date',
            'tanggal_pulang' => 'required|date|after_or_equal:tanggal_berangkat',
            'deskripsi_dinas' => 'nullable|string',
        ]);

        // Bersihkan format rupiah sebelum disimpan
        $realisasi = $request->realisasi_biaya;
        if ($realisasi) {
            // hapus "Rp", titik, spasi
            $realisasi = preg_replace('/[^\d]/', '', $realisasi);
        }

        $dinas->update([
            'employee_id' => $request->employee_id,
            'tujuan_dinas' => $request->tujuan_dinas,
            'project' => $request->project,
            'realisasi_biaya' => $realisasi,
            'tanggal_berangkat' => $request->tanggal_berangkat,
            'tanggal_pulang' => $request->tanggal_pulang,
            'deskripsi_dinas' => $request->deskripsi_dinas,
        ]);

        return redirect()->back()->with('success', 'Data dinas berhasil diupdate.');
    }

    //Update Bulk Record
    public function bulkUpdateRecord(Request $request)
    {
        $ids = explode(',', $request->ids);

        $data = [];

        if ($request->filled('tujuan_dinas')) {
            $data['tujuan_dinas'] = $request->tujuan_dinas;
        }
        if ($request->filled('deskripsi_dinas')) {
            $data['deskripsi_dinas'] = $request->deskripsi_dinas;
        }
        if ($request->filled('project')) {
            $data['project'] = $request->project;
        }
        if ($request->filled('realisasi_biaya')) {
            $data['realisasi_biaya'] = preg_replace('/[^0-9]/', '', $request->realisasi_biaya);
        }
        // if ($request->filled('realisasi_biaya')) {
        //     $data['realisasi_biaya'] = $request->realisasi_biaya;
        // }
        if ($request->filled('tanggal_berangkat')) {
            $data['tanggal_berangkat'] = $request->tanggal_berangkat;
        }
        if ($request->filled('tanggal_pulang')) {
            $data['tanggal_pulang'] = $request->tanggal_pulang;
        }

        if (!empty($data)) {
            \App\Models\Dinas::withTrashed()->whereIn('id', $ids)->update($data);
        }
// dd($request->all());
        return redirect()->route('record')->with('success', 'Group update berhasil!');
    }

    // restore
    public function restore($id)
    {
        $dinass = Dinas::withTrashed()->findOrFail($id);
        $dinass->restore();
        return redirect()->route('record')->with('success', 'Dinas berhasil direstore.');
    }

    // hapus permanen
    public function forceDelete($id)
    {
        $dinass = Dinas::withTrashed()->findOrFail($id);
        $dinass->forceDelete();
        return redirect()->route('record')->with('success', 'Dinas berhasil dihapus permanen.');
    }

    public function exportRecord(Request $request)
    {
        return Excel::download(new DinasRecordExport($request), 'record-dinas-' . now()->format('Y-m-d') . '.xlsx');
    }
}
