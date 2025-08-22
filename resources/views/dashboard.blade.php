@extends('layouts.app')

@section('title', 'Human Resources Dashboard')

@section('content')
    <div class="page-inner">
        <!-- Header -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-body text-center">
                        {{-- <h1 class="fw-bold mb-4">Human Resources Dashboard</h1> --}}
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
        <div class="row mt-4">
            <div class="col-md-12 text-center">
                <div class="btn-group btn-group-lg" role="group">
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row">
            <!-- Distribusi Pegawai -->
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Distribusi Pegawai</div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="employeeDistributionChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Diagram Presensi -->
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Presensi</div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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
                                <thead class="table-secondary" style="text-align: center;">
                                    <tr>
                                        <th>Nama</th>
                                        <th>Jenis Cuti</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Loop through employees on leave --}}
                                    @forelse ($employeesOnLeave as $employee)
                                        <tr>
                                            <td>{{ $employee['name'] }}</td>
                                            <td style="text-align: center;">{{ $employee['leave_type'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="2" class="text-center">Tidak ada pegawai cuti</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Late in / Early out -->
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Late in / Early out</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-secondary" style="text-align: center;">
                                    <tr>
                                        <th>Nama</th>
                                        <th>Unit Kerja</th>
                                        <th>Waktu Masuk</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($lateEmployees as $employee)
                                        <tr>
                                            <td>{{ $employee['name'] }}</td>
                                            <td>{{ $employee['unit'] }}</td>
                                            <td style="text-align: center;">{{ $employee['arrival_time'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">Tidak ada Late in / Early out</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pegawai Dinas -->
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Pegawai Dinas</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-secondary" style="text-align: center;">
                                    <tr>
                                        <th>Nama</th>
                                        <th>Unit Kerja</th>
                                        <th>Waktu Masuk</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($lateEmployees as $employee)
                                        <tr>
                                            <td>{{ $employee['name'] }}</td>
                                            <td>{{ $employee['unit'] }}</td>
                                            <td style="text-align: center;">{{ $employee['arrival_time'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">Tidak ada pegawai telat</td>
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
        <script>
            // Tunggu DOM sepenuhnya siap
            document.addEventListener("DOMContentLoaded", function() {
                // Data dari Blade
                const employeeDistribution = @json($employeeDistribution);
                const attendanceData = @json($attendanceChart);

                // Ambil konteks canvas
                const ctx1 = document.getElementById('employeeDistributionChart').getContext('2d');
                const ctx2 = document.getElementById('attendanceChart').getContext('2d');

                // Chart 1: Distribusi Pegawai
                new Chart(ctx1, {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(employeeDistribution),
                        datasets: [{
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

                // Chart 2: Presensi
                new Chart(ctx2, {
                    type: 'pie',
                    data: {
                        labels: Object.keys(attendanceData),
                        datasets: [{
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
            });
        </script>
    @endsection
