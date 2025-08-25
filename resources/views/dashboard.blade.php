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

        <!-- Navigation Buttons -->
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="btn-group btn-group-lg" role="group">
                    <a href="{{ route('dinas') }}" class="btn btn-black btn-round px-5 me-2">
                        <i class="fas fa-briefcase"></i> Pegawai Dinas
                    </a>
                    <a href="{{ route('overtime') }}" class="btn btn-primary btn-round px-5 me-2">
                        <i class="fas fa-clock"></i> Lembur
                    </a>
                    <a href="{{ route('demographics') }}" class="btn btn-info btn-round px-5 me-2">
                        <i class="fas fa-users"></i> Demografi Pegawai
                    </a>
                    <a href="{{ route('employees') }}" class="btn btn-success btn-round px-5">
                        <i class="fas fa-id-card"></i> Data Pegawai
                    </a>
                </div>
            </div>
        </div>
        <br>

        <!-- CARD TOTAL COUNT -->
        <div class="row">
            <!-- Card: Total Cuti -->
            <div class="col-md-4">
                <div class="card card-round text-black" style="background-color: #FFE100;">
                    <div class="card-body text-center">
                        <h1 class="mb-0">{{ $timeOffReport['total_time_off'] ?? 0 }}</h1>
                        <p class="mb-0">Pegawai Sedang Cuti</p>
                    </div>
                </div>
            </div>

            <!-- Card: Total Terlambat -->
            <div class="col-md-4">
                <div class="card card-round text-white" style="background-color: #E43636;">
                    <div class="card-body text-center">
                        <h1 class="mb-0">{{ $lateReport['total_late'] ?? 0 }}</h1>
                        <p class="mb-0">Pegawai Terlambat</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-round bg-black text-white">
                    <div class="card-body text-center">
                        <h1 class="mb-0">{{ $lateReport['total_late'] ?? 0 }}</h1>
                        <p class="mb-0">Pegawai Lembur</p>
                    </div>
                </div>
            </div>

        </div>
        <br>

        <!-- Tabel Pegawai -->
        <div class="row">
            <!-- Pegawai Cuti -->
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Pegawai Cuti</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-secondary text-center">
                                    <tr>
                                        <th>Profile</th>
                                        <th>Nama</th>
                                        <th>Jenis Cuti</th>
                                        <th>Periode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($timeOffReport['time_off_employees'] as $employee)
                                        <tr>
                                            {{-- <td>
                                                @if ($employee['avatar'])
                                                    <img src="{{ $employee['avatar'] }}"
                                                        width="40"
                                                        style="border-radius: 50%; margin-right: 10px; vertical-align: middle;">
                                                @else
                                                    <img src="../assets/img/default-avatar.png" alt="Avatar"
                                                        width="40"
                                                        style="border-radius: 50%; margin-right: 10px; vertical-align: middle;">
                                                @endif

                                            </td> --}}
                                            <td><img src="{{ $employee['avatar'] }}" alt="{{ $employee['full_name'] }}" width="50" style="border-radius: 50%; vertical-align: middle;"></td>
                                            <td>{{ $employee['full_name'] }}</td>
                                            <td style="text-align: center;">{{ $employee['timeoff_name'] }}</td>
                                            <td style="text-align: center;">{{ $employee['schedule_date'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">Tidak ada pegawai cuti</td>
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
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-secondary">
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
                                        <tr>
                                            <td><img src="{{ $employee['avatar'] }}" alt="{{ $employee['full_name'] }}" width="50" style="border-radius: 50%; vertical-align: middle;"></td>
                                            <td>{{ $employee['full_name'] }}</td>
                                            <td>{{ $employee['shift_name'] }}</td>
                                            <td style="text-align: center;">{{ $employee['late_in'] }}</td>
                                            <td style="text-align: center;">
                                                {{ $employee['clock_in'] ? \Carbon\Carbon::parse($employee['clock_in'])->format('H:i') : '-' }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Tidak ada pegawai terlambat</td>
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

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Data dari Blade
                const employeeDistribution = @json($employeeDistribution);
                const attendanceData = @json($attendanceChart);

                // Ambil konteks canvas
                const ctx1 = document.getElementById('employeeDistributionChart');
                const ctx2 = document.getElementById('attendanceChart');

                // Chart 1: Distribusi Pegawai
                if (ctx1) {
                    new Chart(ctx1, {
                        type: 'doughnut',
                        data: {
                            labels: Object.keys(employeeDistribution),
                            datasets: [{
                                label: '# of Employees',
                                data: Object.values(employeeDistribution),
                                backgroundColor: [
                                    '#FF6384', '#36A2EB', '#FFCE56',
                                    '#4BC0C0', '#9966FF', '#F7464A',
                                    '#46BFBD', '#FDB45C', '#949FB1'
                                ],
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                }
                            }
                        }
                    });
                }

                // Chart 2: Presensi
                if (ctx2) {
                    new Chart(ctx2, {
                        type: 'pie',
                        data: {
                            labels: Object.keys(attendanceData),
                            datasets: [{
                                label: '# of Employees',
                                data: Object.values(attendanceData),
                                backgroundColor: ['#6FD195', '#5279CE'],
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
