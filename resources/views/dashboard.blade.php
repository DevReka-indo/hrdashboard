@extends('layouts.app')

@section('title', 'Human Resources Dashboard')

@section('content')
    <div class="page-inner">
        <!-- Header -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-body text-center">
                        <img src="{{ asset('assets/img/header/header1.png') }}" alt="HR Header"
                            class="img-fluid rounded shadow-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Widget: Realtime Clock -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="glassmorphism-clock sticky-clock"
                    style="width: 300px;
                    height: 150px;
                    background: rgba(15, 15, 25, 0.164);
                    backdrop-filter: blur(0px);
            -webkit-backdrop-filter: blur(0px);
            border-radius: 20px;border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);padding: 25px;
            text-align: center;color: white;
            font-family: 'Orbitron', 'Courier New', monospace;position: fixed; top: 20px; right: 20px; z-index: 1000;">
                    <div
                        style="position: absolute; inset: 0;background: linear-gradient(45deg, rgba(30, 30, 50, 0.6), rgba(10, 10, 30, 0.5));border-radius: 20px;z-index: 0;">
                    </div>
                    <div style="position: relative; z-index: 1;">
                        <i class="fas fa-clock fa-lg mb-2"></i>
                        <h3 class="mb-0" id="realtime-clock" style="font-size: 2.5rem;">
                        </h3>
                        <h6 id="realtime-date" class="mb-0" style="font-size: 1.2rem; color: #ffffff;"></h6>
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="row">
            <div class="col-md-6 ms-auto me-auto text-center">
                <p class="demo">
                    <button type="button" class="btn btn-black btn-round w-180 px-5 me-2"
                        onclick="location.href='{{ route('login.pin') }}'">
                        <i class="fas fa-briefcase"></i> Pegawai Dinas
                    </button>
                    <button type="button" class="btn btn-info btn-round w-180 px-5 me-2"
                        onclick="location.href='{{ route('demographics') }}'">
                        <i class="fas fa-users"></i> Demografi Pegawai
                    </button>
                    {{-- <button type="button" class="btn btn-success btn-round w-180 px-5 me-2"
                        onclick="location.href='{{ route('employees') }}'">
                        <i class="fas fa-id-card"></i> Data Pegawai
                    </button> --}}
                </p>
            </div>
        </div>
        <br>

        <!-- DATE PICKER FILTER -->
        <div class="row">
            <div class="col-md-12 ms-auto me-auto">
                <div class="card card-round">
                    <div class="card-header d-flex justify-content-center align-items-center">
                        <form method="GET" class="row g-3 mb-3">
                            <!-- Label dengan gaya M3 -->
                            {{-- <div class="col-md-6 text-end">
                                <label for="date" class="form-label fw-semibold text-primary"
                                    style="font-size: 0.9rem;">
                                    <i class="fas fa-calendar-alt me-1"></i> Pilih Tanggal
                                </label>
                            </div> --}}

                            <div class="col-md-12">
                                <label for="start_date" class="form-label fw-semibold text-black">Pilih Tanggal</label>
                                <input type="date" name="date" id="date" class="form-control"
                                    value="{{ $selectedDate ?? now()->format('Y-m-d') }}"
                                    max="{{ now()->format('Y-m-d') }}">
                            </div>
                        </form>
                    </div>
                    <div class="card-header d-flex justify-content-around align-items-center">
                        <!-- Card: Total Cuti -->
                        <div class="col-md-3">
                            <div class="card card-round card-secondary" style="">
                                <div class="card-body text-center">
                                    <h1 class="mb-0">{{ $timeOffReport['total_time_off'] ?? 0 }}</h1>
                                    <p class="mb-0">Pegawai Sedang Cuti</p>
                                </div>
                            </div>
                        </div>
                        <!-- Card: Total Terlambat -->
                        <div class="col-md-3">
                            <div class="card card-round card-danger" style="">
                                <div class="card-body text-center">
                                    <h1 class="mb-0">{{ $lateReport['total_late'] ?? 0 }}</h1>
                                    <p class="mb-0">Pegawai Terlambat</p>
                                </div>
                            </div>
                        </div>
                        <!-- Card: Total Lembur -->
                        <div class="col-md-3">
                            <div class="card card-round card-black">
                                <div class="card-body text-center">
                                    <h1 class="mb-0">{{ $overtimeReport['total_overtime'] ?? 0 }}</h1>
                                    <p class="mb-0">Pegawai Lembur</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{--  <!-- TOMBOL EXPORT -->
        <div class="row mb-4">
            <div class="col-md-6 mx-auto text-center">
                <button id="exportButton" class="btn btn-success px-4 py-2">
                    <i class="fas fa-file-excel"></i> Export Data
                </button>
            </div>
        </div> --}}

        <!-- Tabel Pegawai -->
        <div class="row">
            <!-- Pegawai Cuti -->
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Pegawai Cuti</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-hover table-head-bg-secondary">
                                <thead class="table-secondary text-center sticky-header">
                                    <tr>
                                        <th>Profile</th>
                                        <th>Nama</th>
                                        <th>Jenis Cuti</th>
                                        <th>Periode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($timeOffReport['time_off_employees'] as $employee)
                                        <tr data-bs-toggle="modal" data-bs-target="#cutiDetailModal"
                                            data-full-name="{{ $employee['full_name'] }}"
                                            data-avatar="{{ $employee['avatar'] }}"
                                            data-employee-id="{{ $employee['employee_id'] }}"
                                            data-schedule-date="{{ $employee['schedule_date'] }}"
                                            data-timeoff-name="{{ $employee['timeoff_name'] }}"
                                            data-approval-line-fullname="{{ $employee['approval_line_fullname'] }}"
                                            data-approval-line-employee-id="{{ $employee['approval_line_employee_id'] }}"
                                            data-approval-line-email="{{ $employee['approval_line_email'] }}">
                                            <td>
                                                <img src="{{ $employee['avatar'] }}" alt="{{ $employee['full_name'] }}"
                                                    style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; vertical-align: middle;">
                                            </td>
                                            <td>{{ $employee['full_name'] }}</td>
                                            <td style="text-align: center;">{{ $employee['timeoff_name'] }}</td>
                                            <td style="text-align: center;">{{ $employee['schedule_date'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Tidak ada pegawai cuti</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pegawai Terlambat -->
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Pegawai Terlambat</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-hover table-head-bg-danger">
                                <thead class="table-secondary text-center sticky-header">
                                    <tr>
                                        <th>Profile</th>
                                        <th>Nama</th>
                                        <th>Shift</th>
                                        <th>Telat (menit)</th>
                                        <th>Waktu Masuk</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($lateReport['late_employees'] as $employee)
                                        <tr data-bs-toggle="modal" data-bs-target="#lateDetailModal"
                                            data-full-name="{{ $employee['full_name'] }}"
                                            data-avatar="{{ $employee['avatar'] }}"
                                            data-employee-id="{{ $employee['employee_id'] }}"
                                            data-schedule-date="{{ $employee['schedule_date'] }}"
                                            data-shift-name="{{ $employee['shift_name'] }}"
                                            data-clock-in="{{ $employee['clock_in'] }}"
                                            data-late-in="{{ $employee['late_in'] }}"
                                            data-approval-line-fullname="{{ $employee['approval_line_fullname'] }}"
                                            data-approval-line-employee-id="{{ $employee['approval_line_employee_id'] }}"
                                            data-approval-line-email="{{ $employee['approval_line_email'] }}">
                                            <td>
                                                <img src="{{ $employee['avatar'] }}" alt="{{ $employee['full_name'] }}"
                                                    style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; vertical-align: middle;">
                                            </td>
                                            <td>{{ $employee['full_name'] }}</td>
                                            <td>{{ $employee['shift_name'] }}</td>
                                            <td style="text-align: center;">{{ $employee['late_in'] }}</td>
                                            <td style="text-align: center;">
                                                {{ $employee['clock_in'] ? \Carbon\Carbon::parse($employee['clock_in'])->format('H:i') : '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak ada pegawai terlambat</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pegawai Lembur -->
            <div class="col-md-12">
                <div class="card card-rounded">
                    <div class="card-header">
                        <div class="card-title">Pegawai Lembur</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                            <table class="table table-hover table-head-bg-black">
                                <thead class="table-secondary text-center sticky-header">
                                    <tr>
                                        <th>Profile</th>
                                        <th>Nama</th>
                                        <th>Shift</th>
                                        <th>Waktu Masuk</th>
                                        <th>Waktu Pulang</th>
                                        <th>Total Lembur (jam)</th>
                                        <th>Alasan Lembur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($overtimeReport['overtime_employees'] as $employee)
                                        <tr data-bs-toggle="modal" data-bs-target="#overtimeDetailModal"
                                            data-full-name="{{ $employee['full_name'] }}"
                                            data-avatar="{{ $employee['avatar'] }}"
                                            data-employee-id="{{ $employee['employee_id'] }}"
                                            data-schedule-date="{{ $employee['schedule_date'] }}"
                                            data-shift-name="{{ $employee['shift_name'] }}"
                                            data-clock-in="{{ $employee['clock_in'] }}"
                                            data-clock-out="{{ $employee['clock_out'] }}"
                                            data-overtime-hours="{{ $employee['overtime'] }}"
                                            data-approval-line-fullname="{{ $employee['approval_line_fullname'] }}"
                                            data-approval-line-employee-id="{{ $employee['approval_line_employee_id'] }}"
                                            data-approval-line-email="{{ $employee['approval_line_email'] }}"
                                            data-reason="{{ $employee['description'] }}">
                                            <td>
                                                <img src="{{ $employee['avatar'] }}" alt="{{ $employee['full_name'] }}"
                                                    style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; vertical-align: middle;">
                                            </td>
                                            <td>{{ $employee['full_name'] }}</td>
                                            <td>{{ $employee['shift_name'] }}</td>
                                            <td style="text-align: center;">
                                                {{ $employee['clock_in'] ? \Carbon\Carbon::parse($employee['clock_in'])->format('H:i') : '-' }}
                                            </td>
                                            <td style="text-align: center;">
                                                {{ $employee['clock_out'] ? \Carbon\Carbon::parse($employee['clock_out'])->format('H:i') : '-' }}
                                            </td>
                                            <td style="text-align: center;">{{ $employee['overtime'] }}</td>
                                            <td style="text-align: center;"> {{ $employee['description'] ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center">Tidak ada pegawai lembur</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pegawai Dinas -->
    <div class="col-md-12">
        <div class="card card-rounded">
            <div class="card-header">
                <div class="card-title">Pegawai Dinas</div>
            </div>
            <div class="card-header d-flex justify-content-center align-items-center">
                <div class="col-md-3">
                    <div class="card card-round card-primary" style="">
                        <div class="card-body text-center">
                            <h1 class="mb-0">{{ $dinass->count() ?? 0 }}</h1>
                            {{-- <h1 class="mb-0">{{ $timeOffReport['total_time_off'] ?? 0 }}</h1> --}}
                            <p class="mb-0">Pegawai Sedang Dinas</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover table-head-bg-primary">
                        <thead class="table-secondary sticky-header text-center">
                            <tr>
                                <th>Profile</th>
                                <th>Nama</th>
                                <th>NIP</th>
                                <th>Organization</th>
                                <th>Project</th>
                                <th>Tujuan</th>
                                <th>Dari Tanggal</th>
                                <th>Sampai Tanggal</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dinass as $dinas)
                                <tr data-bs-toggle="modal" data-bs-target="#employeeDetailModal"
                                    data-full-name="{{ $dinas->employee->full_name }}"
                                    data-avatar="{{ $dinas->employee->avatar }}"
                                    data-employee-id="{{ $dinas->employee->employee_id }}"
                                    data-position="{{ $dinas->employee->position }}"
                                    data-department="{{ $dinas->employee->department }}"
                                    data-project="{{ $dinas->project }}" {{-- data-realisasi-biaya="{{ $dinas->realisasi_biaya }}" --}}
                                    data-tujuan-dinas="{{ $dinas->tujuan_dinas }}"
                                    data-deskripsi-dinas="{{ $dinas->deskripsi_dinas }}"
                                    data-tanggal-berangkat="{{ $dinas->tanggal_berangkat }}"
                                    data-tanggal-pulang="{{ $dinas->tanggal_pulang }}">
                                    <td>
                                        <img src="{{ $dinas->employee->avatar }}"
                                            alt="{{ $dinas->employee->full_name }}"
                                            style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; vertical-align: middle;">
                                    </td>
                                    <td>{{ $dinas->employee->full_name }}</td>
                                    <td>{{ $dinas->employee->employee_id }}</td>
                                    <td>{{ $dinas->employee->department }}</td>
                                    <td>{{ $dinas->project }}</td>
                                    <td>{{ $dinas->tujuan_dinas }}</td>
                                    <td>{{ \Carbon\Carbon::parse($dinas->tanggal_berangkat)->format('d M Y') }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($dinas->tanggal_pulang)->format('d M Y') }}</td>
                                    <td>
                                        @if ($dinas->deskripsi_dinas)
                                            @php
                                                $words = explode(' ', $dinas->deskripsi_dinas);
                                                $truncated = implode(' ', array_slice($words, 0, 5));
                                                if (count($words) > 5) {
                                                    $truncated .= ' ...';
                                                }
                                            @endphp
                                            {{ $truncated }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center">Tidak ada pegawai dinas ...</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Pegawai Dinas -->
    <div class="modal fade" id="employeeDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employeeModalTitle">Detail Pegawai Dinas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-4">
                            <img id="modalAvatar" src="" alt="Avatar"
                                style="width: 150px; height: 150px; border-radius: 10%; object-fit: cover; margin-bottom: 15px;">
                            <strong><span id="modalFullName"></span></strong>
                            <span id="modalEmployeeId"></span>
                        </div>
                        <div class="col-md-9">
                            <div class="card card-round">
                                <div class="card-body">
                                    <h5 class="card-title">Informasi Pegawai</h5>
                                    {{-- <p><strong>Nama:</strong> <span id="modalFullName"></span></p> --}}
                                    {{-- <p><strong>NIP:</strong> <span id="modalEmployeeId"></span></p> --}}
                                    <p><strong>Jabatan :</strong> <span id="modalPosition"></span></p>
                                    <p><strong>Departemen :</strong> <span id="modalDepartment"></span></p>
                                    <p><strong>Project :</strong> <span id="modalProject"></span></p>
                                    <p><strong>Tujuan Dinas :</strong> <span id="modalTujuanDinas"></span></p>
                                    <p><strong>Tanggal Berangkat :</strong> <span id="modalTanggalBerangkat"></span></p>
                                    <p><strong>Tanggal Pulang :</strong> <span id="modalTanggalPulang"></span></p>
                                    {{-- <p><strong>Realisasi Biaya :</strong> <span id="modalRealisasiBiaya"></span></p> --}}
                                    <p><strong>Deskripsi Dinas :</strong> <span id="modalDeskripsiDinas"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Pegawai Cuti -->
    <div class="modal fade" id="cutiDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cutiModalTitle">Detail Cuti Pegawai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <img id="modalCutiAvatar" src="" alt="Avatar"
                                style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 15px;">
                            <h3 class="font-weight-bold" id="modalCutiFullName"></h3>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card card-round">
                                        <div class="card-body">
                                            <h5 class="card-title">Detail Cuti</h5>
                                            <p><strong>ID Pegawai:</strong> <span id="modalCutiEmployeeId"></span></p>
                                            <p><strong>Tanggal:</strong> <span id="modalCutiScheduleDate"></span></p>
                                            <p><strong>Jenis Cuti:</strong> <span id="modalCutiTimeoffName"></span></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card card-round">
                                        <div class="card-body">
                                            <h5 class="card-title">Approval Line</h5>
                                            <p><strong>Nama:</strong> <span id="modalCutiApprovalLineFullname"></span></p>
                                            <p><strong>ID Pegawai:</strong> <span
                                                    id="modalCutiApprovalLineEmployeeId"></span></p>
                                            <p><strong>Email:</strong> <span id="modalCutiApprovalLineEmail"></span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card card-round">
                                <div class="card-body">
                                    <h5 class="card-title">Riwayat Kehadiran</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover" id="modalCutiAttendanceTable">
                                            <thead>
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <th>Jam Masuk</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Data kehadiran akan diisi secara dinamis -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Pegawai Terlambat -->
    <div class="modal fade" id="lateDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="lateModalTitle">Detail Terlambat Pegawai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <img id="modalLateAvatar" src="" alt="Avatar"
                                style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 15px;">
                            <h3 class="font-weight-bold" id="modalLateFullName"></h3>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card card-round">
                                        <div class="card-body">
                                            <h5 class="card-title">Detail Kehadiran</h5>
                                            <p><strong>ID Pegawai:</strong> <span id="modalLateEmployeeId"></span></p>
                                            <p><strong>Tanggal:</strong> <span id="modalLateScheduleDate"></span></p>
                                            <p><strong>Shift:</strong> <span id="modalLateShiftName"></span></p>
                                            <p><strong>Jam Masuk:</strong> <span id="modalLateClockIn"></span></p>
                                            <p><strong>Telat:</strong> <span id="modalLateLateIn"></span> menit</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card card-round">
                                        <div class="card-body">
                                            <h5 class="card-title">Approval Line</h5>
                                            <p><strong>Nama:</strong> <span id="modalLateApprovalLineFullname"></span></p>
                                            <p><strong>ID Pegawai:</strong> <span
                                                    id="modalLateApprovalLineEmployeeId"></span></p>
                                            <p><strong>Email:</strong> <span id="modalLateApprovalLineEmail"></span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="card card-round">
                                <div class="card-body">
                                    <h5 class="card-title">Riwayat Kehadiran</h5>
                                    <div class="table-responsive">
                                        <table class="table table-hover" id="modalLateAttendanceTable">
                                            <thead>
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <th>Jam Masuk</th>
                                                    <th>Status</th>
                                                    <th>Telat (menit)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <!-- Data kehadiran akan diisi secara dinamis -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Detail Pegawai Lembur -->
    <div class="modal fade" id="overtimeDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="overtimeModalTitle">Detail Lembur Pegawai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <img id="modalOvertimeAvatar" src="" alt="Avatar"
                                style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin-bottom: 15px;">
                            <h3 class="font-weight-bold" id="modalOvertimeFullName"></h3>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="card card-round">
                                        <div class="card-body">
                                            <h5 class="card-title">Detail Lembur</h5>
                                            <p><strong>ID Pegawai:</strong> <span id="modalOvertimeEmployeeId"></span></p>
                                            <p><strong>Tanggal:</strong> <span id="modalOvertimeScheduleDate"></span></p>
                                            <p><strong>Shift:</strong> <span id="modalOvertimeShiftName"></span></p>
                                            <p><strong>Jam Masuk:</strong> <span id="modalOvertimeClockIn"></span></p>
                                            <p><strong>Jam Pulang:</strong> <span id="modalOvertimeClockOut"></span></p>
                                            <p><strong>Total Lembur:</strong> <span id="modalOvertimeOvertimeHours"></span>
                                            </p>
                                            <p><strong>Alasan Lembur:</strong> <span id="modalOvertimeReason"></span></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card card-round">
                                        <div class="card-body">
                                            <h5 class="card-title">Approval Line</h5>
                                            <p><strong>Nama:</strong> <span id="modalOvertimeApprovalLineFullname"></span>
                                            </p>
                                            <p><strong>ID Pegawai:</strong> <span
                                                    id="modalOvertimeApprovalLineEmployeeId"></span></p>
                                            <p><strong>Email:</strong> <span id="modalOvertimeApprovalLineEmail"></span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card card-round">
                                    <div class="card-body">
                                        <h5 class="card-title">Riwayat Kehadiran</h5>
                                        <div class="table-responsive">
                                            <table class="table table-hover" id="modalOvertimeAttendanceTable">
                                                <thead>
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>Jam Masuk</th>
                                                        <th>Jam Pulang</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <!-- Data kehadiran akan diisi secara dinamis -->
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <style>
            .date-filter {
                background: #f8f9fa;
                padding: 1rem;
                border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }

            /* Membuat header tabel sticky */
            .sticky-header th {
                position: sticky;
                top: 0; /* Menempel di bagian atas container saat discroll */
                background-color: #f8f9fa; /* Warna latar belakang, sesuaikan dengan tema Anda */
                z-index: 10; /* Memastikan header berada di atas konten lain */
                box-shadow: 0 2px 4px rgba(0,0,0,0.1); /* Opsional: tambahkan bayangan agar terlihat lebih jelas */
            }

            /* Opsional: Pastikan tabel memiliki posisi relatif agar sticky bekerja dengan baik */
            .table-responsive {
                position: relative;
            }
        </style>
    @endpush

    @push('scripts')
        <!-- Font Awesome (jika belum ada) -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

        <!-- Google Fonts: Orbitron (Digital Look) -->
        <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700&display=swap" rel="stylesheet">

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Mengisi modal saat dibuka
                const employeeDetailModal = document.getElementById('employeeDetailModal');
                employeeDetailModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;

                    // Ambil data dari atribut data
                    const fullName = button.getAttribute('data-full-name');
                    const avatar = button.getAttribute('data-avatar');
                    const employeeId = button.getAttribute('data-employee-id');
                    const position = button.getAttribute('data-position');
                    const department = button.getAttribute('data-department');
                    const project = button.getAttribute('data-project');
                    const tujuanDinas = button.getAttribute('data-tujuan-dinas');
                    const deskripsiDinas = button.getAttribute('data-deskripsi-dinas');
                    const tanggalBerangkat = button.getAttribute('data-tanggal-berangkat');
                    const tanggalPulang = button.getAttribute('data-tanggal-pulang');

                    // Isi modal dengan data
                    document.getElementById('modalAvatar').src = avatar || '';
                    document.getElementById('modalFullName').textContent = fullName;
                    document.getElementById('modalEmployeeId').textContent = employeeId;
                    document.getElementById('modalPosition').textContent = position;
                    document.getElementById('modalDepartment').textContent = department;
                    document.getElementById('modalProject').textContent = project;
                    document.getElementById('modalTujuanDinas').textContent = tujuanDinas;
                    document.getElementById('modalDeskripsiDinas').textContent = deskripsiDinas;
                    document.getElementById('modalTanggalBerangkat').textContent = tanggalBerangkat ? new Date(
                        tanggalBerangkat).toLocaleDateString('id-ID') : '-';
                    document.getElementById('modalTanggalPulang').textContent = tanggalPulang ? new Date(
                        tanggalPulang).toLocaleDateString('id-ID') : '-';
                    document.getElementById("edit_berangkat").value = this.dataset.berangkat;
                    document.getElementById("edit_pulang").value = this.dataset.pulang;

                });
            });
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Modal Cuti
                const cutiDetailModal = document.getElementById('cutiDetailModal');
                cutiDetailModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;

                    // Ambil data dari atribut data pada baris tabel
                    const fullName = button.getAttribute('data-full-name');
                    const avatar = button.getAttribute('data-avatar');
                    const employeeId = button.getAttribute('data-employee-id');
                    const scheduleDate = button.getAttribute('data-schedule-date');
                    const timeoffName = button.getAttribute('data-timeoff-name');
                    const approvalLineFullname = button.getAttribute('data-approval-line-fullname');
                    const approvalLineEmployeeId = button.getAttribute('data-approval-line-employee-id');
                    const approvalLineEmail = button.getAttribute('data-approval-line-email');

                    // Isi modal dengan data
                    document.getElementById('modalCutiAvatar').src = avatar;
                    document.getElementById('modalCutiFullName').textContent = fullName;
                    document.getElementById('modalCutiEmployeeId').textContent = employeeId;
                    document.getElementById('modalCutiScheduleDate').textContent = scheduleDate;
                    document.getElementById('modalCutiTimeoffName').textContent = timeoffName;
                    document.getElementById('modalCutiApprovalLineFullname').textContent = approvalLineFullname;
                    document.getElementById('modalCutiApprovalLineEmployeeId').textContent =
                        approvalLineEmployeeId;
                    document.getElementById('modalCutiApprovalLineEmail').textContent = approvalLineEmail;

                    // Isi tabel riwayat kehadiran
                    const attendanceTableBody = document.getElementById('modalCutiAttendanceTable')
                        .querySelector('tbody');
                    attendanceTableBody.innerHTML = '';

                    // Contoh data kehadiran
                    const sampleAttendance = [{
                        date: scheduleDate,
                        clockIn: '',
                        status: 'Cuti'
                    }];

                    sampleAttendance.forEach(attendance => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${attendance.date ? new Date(attendance.date).toLocaleDateString('id-ID') : '-'}</td>
                            <td>${attendance.clockIn || '-'}</td>
                            <td>${attendance.status}</td>
                        `;
                        attendanceTableBody.appendChild(row);
                    });
                });

                // Modal Terlambat
                const lateDetailModal = document.getElementById('lateDetailModal');
                lateDetailModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;

                    // Ambil data dari atribut data pada baris tabel
                    const fullName = button.getAttribute('data-full-name');
                    const avatar = button.getAttribute('data-avatar');
                    const employeeId = button.getAttribute('data-employee-id');
                    const scheduleDate = button.getAttribute('data-schedule-date');
                    const shiftName = button.getAttribute('data-shift-name');
                    const clockIn = button.getAttribute('data-clock-in');
                    const lateIn = button.getAttribute('data-late-in');
                    const approvalLineFullname = button.getAttribute('data-approval-line-fullname');
                    const approvalLineEmployeeId = button.getAttribute('data-approval-line-employee-id');
                    const approvalLineEmail = button.getAttribute('data-approval-line-email');

                    // Isi modal dengan data
                    document.getElementById('modalLateAvatar').src = avatar;
                    document.getElementById('modalLateFullName').textContent = fullName;
                    document.getElementById('modalLateEmployeeId').textContent = employeeId;
                    document.getElementById('modalLateScheduleDate').textContent = scheduleDate;
                    document.getElementById('modalLateShiftName').textContent = shiftName;
                    document.getElementById('modalLateClockIn').textContent = clockIn ? new Date(clockIn)
                        .toLocaleTimeString('id-ID', {
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : '-';
                    document.getElementById('modalLateLateIn').textContent = lateIn || '0';
                    document.getElementById('modalLateApprovalLineFullname').textContent = approvalLineFullname;
                    document.getElementById('modalLateApprovalLineEmployeeId').textContent =
                        approvalLineEmployeeId;
                    document.getElementById('modalLateApprovalLineEmail').textContent = approvalLineEmail;

                    // Isi tabel riwayat kehadiran
                    const attendanceTableBody = document.getElementById('modalLateAttendanceTable')
                        .querySelector('tbody');
                    attendanceTableBody.innerHTML = '';

                    // Contoh data kehadiran
                    const sampleAttendance = [{
                        date: scheduleDate,
                        clockIn: clockIn ? new Date(clockIn).toLocaleTimeString('id-ID', {
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : '-',
                        status: 'Terlambat',
                        lateIn: lateIn || 0
                    }];

                    sampleAttendance.forEach(attendance => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${attendance.date ? new Date(attendance.date).toLocaleDateString('id-ID') : '-'}</td>
                            <td>${attendance.clockIn || '-'}</td>
                            <td>${attendance.status}</td>
                            <td>${attendance.lateIn} menit</td>
                        `;
                        attendanceTableBody.appendChild(row);
                    });
                });

                // Modal Lembur
                const overtimeDetailModal = document.getElementById('overtimeDetailModal');
                overtimeDetailModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;

                    // Ambil data dari atribut data pada baris tabel
                    const fullName = button.getAttribute('data-full-name');
                    const avatar = button.getAttribute('data-avatar');
                    const employeeId = button.getAttribute('data-employee-id');
                    const scheduleDate = button.getAttribute('data-schedule-date');
                    const shiftName = button.getAttribute('data-shift-name');
                    const clockIn = button.getAttribute('data-clock-in');
                    const clockOut = button.getAttribute('data-clock-out');
                    const overtimeHours = button.getAttribute('data-overtime-hours');
                    const approvalLineFullname = button.getAttribute('data-approval-line-fullname');
                    const approvalLineEmployeeId = button.getAttribute('data-approval-line-employee-id');
                    const approvalLineEmail = button.getAttribute('data-approval-line-email');

                    // Isi modal dengan data
                    document.getElementById('modalOvertimeAvatar').src = avatar;
                    document.getElementById('modalOvertimeFullName').textContent = fullName;
                    document.getElementById('modalOvertimeEmployeeId').textContent = employeeId;
                    document.getElementById('modalOvertimeScheduleDate').textContent = scheduleDate;
                    document.getElementById('modalOvertimeShiftName').textContent = shiftName;
                    document.getElementById('modalOvertimeClockIn').textContent = clockIn ? new Date(clockIn)
                        .toLocaleTimeString('id-ID', {
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : '-';
                    document.getElementById('modalOvertimeClockOut').textContent = clockOut ? new Date(clockOut)
                        .toLocaleTimeString('id-ID', {
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : '-';
                    document.getElementById('modalOvertimeOvertimeHours').textContent = overtimeHours;
                    document.getElementById('modalOvertimeApprovalLineFullname').textContent =
                        approvalLineFullname;
                    document.getElementById('modalOvertimeApprovalLineEmployeeId').textContent =
                        approvalLineEmployeeId;
                    document.getElementById('modalOvertimeApprovalLineEmail').textContent = approvalLineEmail;
                    const reason = button.getAttribute('data-reason');
                    document.getElementById('modalOvertimeReason').textContent = reason;

                    // Isi tabel riwayat kehadiran
                    const attendanceTableBody = document.getElementById('modalOvertimeAttendanceTable')
                        .querySelector('tbody');
                    attendanceTableBody.innerHTML = '';

                    // Contoh data kehadiran
                    const sampleAttendance = [{
                        date: scheduleDate,
                        clockIn: clockIn ? new Date(clockIn).toLocaleTimeString('id-ID', {
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : '-',
                        clockOut: clockOut ? new Date(clockOut).toLocaleTimeString('id-ID', {
                            hour: '2-digit',
                            minute: '2-digit'
                        }) : '-',
                        status: 'Hadir'
                    }];

                    sampleAttendance.forEach(attendance => {
                        const row = document.createElement('tr');
                        row.innerHTML = `
            <td>${attendance.date ? new Date(attendance.date).toLocaleDateString('id-ID') : '-'}</td>
            <td>${attendance.clockIn || '-'}</td>
            <td>${attendance.clockOut || '-'}</td>
            <td>${attendance.status}</td>
        `;
                        attendanceTableBody.appendChild(row);
                    });
                });

                //
            });
        </script>
    @endpush

    @push('scripts')
        <script>
            document.getElementById('date').addEventListener('change', function() {
                this.closest('form').submit();
            });
        </script>

        {{-- <script>
            document.getElementById('exportButton').addEventListener('click', function () {
                const date = document.getElementById('date').value;
                const url = "{{ route('export.dashboard') }}?date=" + date;
                window.open(url, '_blank'); // Buka di tab baru
            });
        </script> --}}

        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Cari elemen
                const clockEl = document.getElementById('realtime-clock');
                const dateEl = document.getElementById('realtime-date');

                // Cek apakah elemen ada
                if (!clockEl) {
                    console.error('Element #realtime-clock tidak ditemukan');
                    return;
                }
                if (!dateEl) {
                    console.error('Element #realtime-date tidak ditemukan');
                    return;
                }

                function updateClock() {
                    const now = new Date();

                    // Format waktu: HH:MM:SS (GMT+7)
                    const timeString = now.toLocaleTimeString('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        hour12: false,
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    });

                    // Format tanggal: Senin, 26 Agustus 2025
                    const dateString = now.toLocaleDateString('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });

                    // Update DOM
                    clockEl.textContent = timeString;
                    dateEl.textContent = dateString;
                }

                // Jalankan sekali saat load
                updateClock();

                // Update tiap detik
                setInterval(updateClock, 1000);
            });
        </script>
    @endpush


@endsection
