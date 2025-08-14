@extends('layouts.app')

@section('title', 'Data Pegawai')

@section('content')
    <div class="page-inner">
        <!-- Header -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-body text-center">
                        {{-- <h1 class="fw-bold mb-4">Data Pegawai</h1> --}}
                        <img src="{{ asset('assets/img/header/header3.png') }}" alt="Data Pegawai Header"
                            class="img-fluid rounded shadow-sm">
                    </div>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="row">
            <div class="col-md-12 text-center">
                <div class="btn-group btn-group-lg" role="group">
                    <a href="{{ route('hr.overtime') }}" class="btn btn-primary btn-round px-5 me-2">
                        <i class="fas fa-clock"></i> Lembur
                    </a>
                    <a href="{{ route('hr.demographics') }}" class="btn btn-info btn-round px-5 me-2">
                        <i class="fas fa-users"></i> Demografi Pegawai
                    </a>
                    <a href="{{ route('hr.employees') }}" class="btn btn-success btn-round px-5">
                        <i class="fas fa-id-card"></i> Data Pegawai
                    </a>
                </div>
            </div>
        </div>

        <!-- Employee Table -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card card-round">
                    <!-- Filter Form -->
                    <div class="card-body">
                        <form method="GET" action="{{ route('hr.employees') }}" class="row g-3">
                            <div class="col-md-3">
                                <input type="text" name="search" class="form-control" placeholder="Cari nama..."
                                    value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="position" class="form-control">
                                    <option value="">Semua Jabatan</option>
                                    @foreach ($positions as $position)
                                        <option value="{{ $position }}"
                                            {{ request('position') == $position ? 'selected' : '' }}>{{ $position }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select name="unit" class="form-control">
                                    <option value="">Semua Unit</option>
                                    @foreach ($units as $unit)
                                        <option value="{{ $unit }}"
                                            {{ request('unit') == $unit ? 'selected' : '' }}>{{ $unit }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select name="status" class="form-control">
                                    <option value="">Semua Status</option>
                                    <option value="Contract" {{ request('status') == 'Contract' ? 'selected' : '' }}>
                                        Contract</option>
                                    <option value="Permanent" {{ request('status') == 'Permanent' ? 'selected' : '' }}>
                                        Permanent</option>
                                </select>
                            </div>
                            <div class="col-md-1">
                                <button type="submit" class="btn btn-primary btn-round w-100">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </form>
                    </div>
                    {{-- Tabel Pegawai --}}
                    <div class="card-body">
                        @if (session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if (isset($employees) && count($employees) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Foto</th>
                                            <th>Nama</th>
                                            <th>ID Karyawan</th>
                                            <th>Jabatan</th>
                                            <th>Unit</th>
                                            <th>Masa Kerja</th>
                                            <th>Mulai Bekerja</th>
                                            <th>Email</th>
                                            <th>No. Telepon</th>
                                            <th>Alamat</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($employees as $emp)
                                            @php
                                                $personal = $emp['personal'] ?? [];
                                                $employment = $emp['employment'] ?? [];
                                                $accessRole = $emp['access_role']['name'] ?? '-';
                                                $fullName = trim(
                                                    ($personal['first_name'] ?? '') .
                                                        ' ' .
                                                        ($personal['last_name'] ?? ''),
                                                );
                                                $avatar = $personal['avatar'] ?? null;
                                                $mobilePhone = $personal['mobile_phone'] ?? '-';
                                                $address = $personal['address'] ?? '-';
                                            @endphp
                                            <tr>
                                                <td>
                                                    @if ($avatar)
                                                        <img src="{{ $avatar }}" alt="Avatar"
                                                            class="rounded-circle" width="40" height="40"
                                                            style="object-fit: cover;">
                                                    @else
                                                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center"
                                                            style="width:40px;height:40px;font-size:0.9rem;">
                                                            {{ strtoupper(substr($personal['first_name'] ?? 'N', 0, 1)) }}
                                                        </div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <strong>{{ $fullName ?: '-' }}</strong>
                                                </td>
                                                <td><strong>{{ $employment['employee_id'] ?? '-' }}</strong></td>
                                                <td>{{ $employment['job_position'] ?? '-' }}</td>
                                                <td>{{ $employment['organization_name'] ?? '-' }}</td>
                                                <td>{{ $employment['length_of_service'] ?? '-' }}</td>
                                                <td>
                                                    @if (!empty($employment['join_date']))
                                                        {{ \Carbon\Carbon::parse($employment['join_date'])->format('d M Y') }}
                                                    @else
                                                        -
                                                    @endif
                                                </td>
                                                <td>{{ $personal['email'] ?? '-' }}</td>
                                                <td>{{ $mobilePhone }}</td>
                                                <td>{{ $address }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $employment['employment_status'] == 'Permanent' ? 'primary' : 'success' }} text-white">
                                                        {{ $employment['employment_status'] ?? 'Unknown' }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            @if (isset($pagination))
                                <div class="d-flex justify-content-center mt-4">
                                    <ul class="pagination pg-primary">
                                        @if ($pagination['prev_page_url'])
                                            <li class="page-item">
                                                <a class="page-link"
                                                    href="{{ $pagination['prev_page_url'] }}&search={{ urlencode(request('search')) }}&position={{ urlencode(request('position')) }}&status={{ urlencode(request('status')) }}"
                                                    aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                        @else
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" aria-label="Previous">
                                                    <span aria-hidden="true">&laquo;</span>
                                                </a>
                                            </li>
                                        @endif

                                        <li class="page-item active">
                                            <a class="page-link" href="#">{{ $pagination['current_page'] }}</a>
                                        </li>

                                        @if ($pagination['next_page_url'])
                                            <li class="page-item">
                                                <a class="page-link"
                                                    href="{{ $pagination['next_page_url'] }}&search={{ urlencode(request('search')) }}&position={{ urlencode(request('position')) }}&status={{ urlencode(request('status')) }}"
                                                    aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        @else
                                            <li class="page-item disabled">
                                                <a class="page-link" href="#" aria-label="Next">
                                                    <span aria-hidden="true">&raquo;</span>
                                                </a>
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            @endif
                        @else
                            <div class="alert alert-info text-center">
                                Tidak ada data karyawan ditemukan atau gagal mengambil data dari Talenta.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
