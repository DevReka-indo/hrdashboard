@extends('layouts.app')

@section('title', 'Pegawai Lembur Dashboard')

@section('content')
    <div class="page-inner">
        <!-- Header -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-body text-center">
                        {{-- <h1 class="fw-bold mb-4">Pegawai Lembur Dashboard</h1> --}}
                        <img src="{{ asset('assets/img/header/header2.png') }}" alt="HR Header"
                            class="img-fluid rounded shadow-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="btn-group btn-group-lg" role="group">
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-round px-5 me-2">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                    <a href="{{ route('dinas') }}" class="btn btn-black btn-round px-5 me-2">
                        <i class="fas fa-briefcase"></i> Pegawai Dinas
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

        <!-- Charts -->
        <div class="row mt-4">
            <!-- Departemen Pegawai Lembur -->
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Departemen Pegawai Lembur</div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="departmentDistributionChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jumlah Pegawai Lembur -->
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Jumlah Pegawai Lembur</div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="attendanceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Pegawai Lembur -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Pegawai Lembur</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Nama</th>
                                        <th>Bagian</th>
                                        <th>Jam Lembur</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($overtimeEmployees as $employee)
                                        <tr>
                                            <td>{{ $employee['name'] }}</td>
                                            <td>{{ $employee['department'] }}</td>
                                            <td>{{ $employee['hours'] }}</td>
                                            <td>{{ $employee['date'] }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">Tidak ada pegawai lembur</td>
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
            document.addEventListener("DOMContentLoaded", function() {
                // Data dari Blade
                const departmentData = @json($departmentDistribution);
                const attendanceData = @json($attendanceChart);

                // Ambil konteks canvas
                const ctx1 = document.getElementById('departmentDistributionChart');
                const ctx2 = document.getElementById('attendanceChart');

                if (!ctx1 || !ctx2) {
                    console.error('Canvas tidak ditemukan!');
                    return;
                }

                // Konversi ke 2D context
                const chart1 = ctx1.getContext('2d');
                const chart2 = ctx2.getContext('2d');

                // Chart 1: Departemen Pegawai Lembur
                new Chart(chart1, {
                    type: 'doughnut',
                    data: {
                        labels: Object.keys(departmentData),
                        datasets: [{
                            data: Object.values(departmentData),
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

                // Chart 2: Jumlah Pegawai Lembur
                new Chart(chart2, {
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
    @endpush
@endsection
