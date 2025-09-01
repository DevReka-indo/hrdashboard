<?php

namespace App\Http\Controllers;

use App\Models\Dinas;
use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\View\View;

class DinasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $dinass = Dinas::with('employee')->get();
        // $employees = Employee::all()->toArray(); // Ubah ini
        $employees = Employee::orderBy('first_name', 'asc')->orderBy('last_name', 'asc')->get()->toArray();

        return view('dinas', compact('dinass', 'employees'));
    }
    // public function index(): View
    // {
    //     $dinass = Dinas::with('employee')->get();
    //     // Urutkan pegawai berdasarkan nama (A-Z)
    //     $employees = Employee::all()->sortBy(function ($employee) {
    //         return $employee->first_name . ' ' . $employee->last_name;
    //     });

    //     return view('dinas', compact('dinass', 'employees'));
    // }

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
            'tanggal_berangkat' => 'required|date',
            'tanggal_pulang' => 'required|date|after_or_equal:tanggal_berangkat',
            'deskripsi_dinas' => 'nullable|string',
        ]);

        foreach ($request->employee_ids as $employeeId) {
            Dinas::create([
                'employee_id' => $employeeId,
                'tujuan_dinas' => $request->tujuan_dinas,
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
    public function update(Request $request, Dinas $dinas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy($id)
    // {
    //     try {
    //         $dinas = Dinas::findOrFail($id);
    //         $dinas->delete();

    //         return redirect()->back()->with('success', 'Data dinas berhasil dihapus');
    //     } catch (\Exception $e) {
    //         return redirect()
    //             ->back()
    //             ->with('error', 'Gagal menghapus data dinas: ' . $e->getMessage());
    //     }
    // }
    public function destroy($id)
    {
        $dinass = Dinas::findOrFail($id);
        $dinass->delete(); // soft delete
        return redirect()->route('dinas')->with('success', 'Dinas berhasil dihapus (soft delete).');
    }

    // halaman record (data soft deleted)
    public function record()
    {
        $dinass = Dinas::onlyTrashed()->get();
        return view('record', compact('dinass'));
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
}
