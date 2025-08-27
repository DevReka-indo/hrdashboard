@extends('layouts.app')

@section('title', 'Pegawai Dinas Dashboard')

@section('content')
    <div class="page-inner">
        <!-- Header -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-body text-center">
                        {{-- <h1 class="fw-bold mb-4">Pegawai Lembur Dashboard</h1> --}}
                        <img src="{{ asset('assets/img/header/header5.png') }}" alt="HR Header"
                            class="img-fluid rounded shadow-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="row">
            <div class="col-md-6 ms-auto me-auto text-center">
                <p class="demo">
                    <button type="button" class="btn btn-secondary btn-round w-180 px-5 me-2"
                        onclick="location.href='{{ route('dashboard') }}'">
                        <i class="fas fa-home"></i> Dashboard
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

        <!-- Tabel Pegawai Dinas -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Pegawai Dinas</div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Nama</th>
                                        <th>NIP</th>
                                        <th>Organization</th>
                                        <th>Tujuan</th>
                                        <th>Dari Tanggal</th>
                                        <th>Sampai Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- @forelse ($overtimeEmployees as $employee)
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
                                    @endforelse --}}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


@endsection
