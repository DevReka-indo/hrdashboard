@extends('layouts.app')

@section('title', 'Data Pegawai')

@section('content')
    <div class="page-inner">
        <!-- Header -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-body text-center">
                        <img src="{{ asset('assets/img/header/header3.png') }}" alt="Data Pegawai Header"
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
                    <button type="button" class="btn btn-black btn-round w-180 px-5 me-2"
                        onclick="location.href='{{ route('dinas') }}'">
                        <i class="fas fa-briefcase"></i> Pegawai Dinas
                    </button>
                    <button type="button" class="btn btn-info btn-round w-180 px-5 me-2"
                        onclick="location.href='{{ route('demographics') }}'">
                        <i class="fas fa-users"></i> Demografi Pegawai
                    </button>
                </p>
            </div>
        </div>

        <!-- Employee Table -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card card-round">
                    <!-- Filter Form -->
                    <div class="card-body">
                        <form method="GET" action="{{ route('employees') }}" class="row g-3">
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
                                            <th>Organization</th>
                                            {{-- <th>Masa Kerja</th> --}}
                                            {{-- <th>Mulai Bekerja</th> --}}
                                            <th>Email</th>
                                            <th>No. Telepon</th>
                                            {{-- <th>Alamat</th> --}}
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
                                            <tr data-bs-toggle="modal" data-bs-target="#employeeDetailModal"
                                                data-employee-id="{{ $emp['user_id'] }}"
                                                data-employee="{{ json_encode($emp) }}">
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
                                                {{-- <td>{{ $employment['length_of_service'] ?? '-' }}</td> --}}
                                                {{-- <td>
                                                    @if (!empty($employment['join_date']))
                                                        {{ \Carbon\Carbon::parse($employment['join_date'])->format('d M Y') }}
                                                    @else
                                                        -
                                                    @endif
                                                </td> --}}
                                                <td>{{ $personal['email'] ?? '-' }}</td>
                                                <td>{{ $mobilePhone }}</td>
                                                {{-- <td>{{ $address }}</td> --}}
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

    <!-- Detail Employee Modal -->
    <div class="modal fade" id="employeeDetailModal" tabindex="-1" aria-labelledby="employeeDetailModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="employeeDetailModalLabel">Detail Pegawai</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="text-center mb-3">
                                <div class="avatar-container">
                                    <div class="avatar-img rounded"
                                        style="width:250px; height:250px; background-color:#f8f9fa; display:flex; align-items:center; justify-content:center;">
                                        <img id="employeeAvatar" src="" alt="Foto Pegawai"
                                            class="rounded-circle w-100 h-100 object-fit-cover">
                                        <span id="avatarInitials" class="text-muted d-none"
                                            style="font-size:2rem;"></span>
                                    </div>
                                    <h4 class="mt-2" id="employeeFullName">Nama Pegawai</h4>
                                    <p class="text-muted" id="employeeIdPersonal">ID: 123456</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <h5 class="mb-3">Informasi Pribadi</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">Nama</th>
                                    <td id="personalFullName">-</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td id="personalEmail">-</td>
                                </tr>
                                <tr>
                                    <th>No. Telepon</th>
                                    <td id="personalPhone">-</td>
                                </tr>
                                <tr>
                                    <th>Alamat</th>
                                    <td id="personalAddress">-</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td id="personalBirthDate">-</td>
                                </tr>
                                <tr>
                                    <th>Jenis Kelamin</th>
                                    <td id="personalGender">-</td>
                                </tr>
                                <tr>
                                    <th>Agama</th>
                                    <td id="personalReligion">-</td>
                                </tr>
                                <tr>
                                    <th>Status Pernikahan</th>
                                    <td id="personalMaritalStatus">-</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h5 class="mb-3">Informasi Pekerjaan</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th>ID Karyawan</th>
                                <td id="employeeId">-</td>
                            </tr>
                            <tr>
                                <th width="30%">Jabatan</th>
                                <td id="jobPosition">-</td>
                            </tr>
                            <tr>
                                <th>Unit</th>
                                <td id="organizationName">-</td>
                            </tr>
                            <tr>
                                <th>Masa Kerja</th>
                                <td id="lengthOfService">-</td>
                            </tr>
                            <tr>
                                <th>Mulai Bekerja</th>
                                <td id="joinDate">-</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span id="employmentStatus" class="badge"></span>
                                </td>
                            </tr>

                        </table>
                    </div>

                    {{-- <div class="mt-4">
                        <h5 class="mb-3">Informasi KTP</h5>
                        <table class="table table-borderless">
                            <tr>
                                <th>Nomor Identitas</th>
                                <td id="identityNumber">-</td>
                            </tr>
                            <tr>
                                <th>Jenis Identitas</th>
                                <td id="identityType">-</td>
                            </tr>
                            <tr>
                                <th>Tanggal Kadaluarsa</th>
                                <td id="expiredDateIdentity">-</td>
                            </tr>
                        </table>
                    </div> --}}
                    <!-- Di bagian Pendidikan di modal -->
                    <!-- Pendidikan Formal -->
                    <!-- Di bagian Pendidikan di modal -->
                </div>
            </div>
        </div>


        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const employeeDetailModal = document.getElementById('employeeDetailModal');
                    employeeDetailModal.addEventListener('show.bs.modal', function(event) {
                        const button = event.relatedTarget;
                        const employee = JSON.parse(button.getAttribute('data-employee'));

                        // Ambil data dari employee
                        const personal = employee.personal || {};
                        const employment = employee.employment || {};
                        const accessRole = employee.access_role || {};

                        // Set data ke modal
                        const fullName = `${personal.first_name || ''} ${personal.last_name || ''}`.trim();
                        document.getElementById('employeeFullName').textContent = fullName;
                        document.getElementById('employeeIdPersonal').textContent =
                            `ID: ${employment.employee_id || '-'}`;

                        // Set avatar
                        // Dalam event 'show.bs.modal'
                        const avatarImg = document.getElementById('employeeAvatar');
                        if (personal.avatar) {
                            avatarImg.src = personal.avatar;
                            avatarImg.classList.remove('d-none');
                            document.getElementById('avatarInitials').classList.add('d-none');
                        } else {
                            avatarImg.classList.add('d-none');
                            document.getElementById('avatarInitials').classList.remove('d-none');
                            document.getElementById('avatarInitials').textContent = fullName ? fullName.charAt(0)
                                .toUpperCase() : 'N';
                        }

                        // Set personal info
                        document.getElementById('personalFullName').textContent = fullName || '-';
                        document.getElementById('personalEmail').textContent = personal.email || '-';
                        document.getElementById('personalPhone').textContent = personal.mobile_phone || '-';
                        document.getElementById('personalAddress').textContent = personal.address || '-';
                        document.getElementById('personalBirthDate').textContent = personal.birth_date ? new Date(
                            personal.birth_date).toLocaleDateString('id-ID', {
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        }) : '-';
                        document.getElementById('personalGender').textContent = personal.gender || '-';
                        document.getElementById('personalReligion').textContent = personal.religion || '-';
                        document.getElementById('personalMaritalStatus').textContent = personal.marital_status ||
                            '-';

                        // Set job info
                        document.getElementById('employeeId').textContent = `${employment.employee_id || '-'}`;
                        document.getElementById('jobPosition').textContent = employment.job_position || '-';
                        document.getElementById('organizationName').textContent = employment.organization_name ||
                            '-';
                        document.getElementById('lengthOfService').textContent = employment.length_of_service ||
                            '-';
                        document.getElementById('joinDate').textContent = employment.join_date ? new Date(employment
                            .join_date).toLocaleDateString('id-ID', {
                            day: 'numeric',
                            month: 'long',
                            year: 'numeric'
                        }) : '-';
                        document.getElementById('employmentStatus').textContent = employment.employment_status ||
                            'Unknown';
                        document.getElementById('employmentStatus').className =
                            `badge bg-${employment.employment_status === 'Permanent' ? 'primary' : 'success'}`;

                        // Set KTP info
                        document.getElementById('identityNumber').textContent = personal.identity_number || '-';
                        document.getElementById('identityType').textContent = personal.identity_type || '-';
                        document.getElementById('expiredDateIdentity').textContent = personal
                            .expired_date_identity_id || '-';
                    });
                });
            </script>
        @endpush
    @endsection
