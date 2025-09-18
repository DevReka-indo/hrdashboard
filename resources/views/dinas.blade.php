@extends('layouts.app')

@section('title', 'Pegawai Dinas Dashboard')

@section('content')
    <div class="page-inner">
        <!-- Header -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-body text-center">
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
                    {{-- <button type="button" class="btn btn-primary btn-round w-180 px-5 ms-2" data-bs-toggle="modal"
                        data-bs-target="#addDinasModal">
                        <i class="fas fa-plus"></i> Tambah Dinas
                    </button> --}}
                </p>
            </div>
        </div>

        <!-- Tabel Pegawai Dinas -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card card-round">
                    <!-- Card Header -->
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="card-title flex-grow-1 text-center">Daftar Pegawai Dinas</div>
                    </div>
                    <!-- Group Edit and Record Dinas Buttons -->
                    <div class="card-header d-flex justify-content-end align-items-center">
                        <button type="button" class="btn btn-warning btn-round w-180 px-5 ms-2" id="bulkEditBtn"
                            data-bs-toggle="modal" data-bs-target="#bulkEditModal" disabled>
                            <i class="fas fa-edit"></i> Group Edit
                        </button>
                        <button type="button" class="btn btn-black btn-round w-180 px-5 ms-2"
                            onclick="location.href='{{ route('record') }}'">
                            <i class="far fa-file-archive"></i> Record Dinas
                        </button>
                        <button type="button" class="btn btn-primary btn-round w-180 px-5 ms-2" data-bs-toggle="modal"
                            data-bs-target="#addDinasModal">
                            <i class="fas fa-plus"></i> Tambah Dinas
                        </button>
                    </div>
                    <!-- Filter Form -->
                    <div class="card-header d-flex justify-content-center align-items-center">
                        <form method="GET" action="{{ route('dinas') }}" class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="project" class="form-label">Filter Project</label>
                                <input type="text" name="project" id="project" value="{{ request('project') }}"
                                    class="form-control" placeholder="Cari project...">
                            </div>
                            <div class="col-md-3">
                                <label for="start_date" class="form-label">Tanggal Berangkat (Dari)</label>
                                <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}"
                                    class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label for="end_date" class="form-label">Tanggal Pulang (Sampai)</label>
                                <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}"
                                    class="form-control">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                {{-- <button type="submit" class="btn btn-primary w-100">Filter</button> --}}
                                <a href="{{ route('dinas') }}" class="btn btn-secondary w-100">Reset</a>
                            </div>
                            <button type="submit" class="btn btn-primary">Filter</button>
                            {{-- <a href="{{ route('dinas') }}" class="btn btn-secondary">Reset</a> --}}
                        </form>
                    </div>
                    <!-- Card Body with Table -->
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-head-bg-primary">
                                <thead class="table-secondary">
                                    <tr>
                                        <th>
                                            <input type="checkbox" id="selectAll">
                                        </th>
                                        <th>Profile</th>
                                        <th>Nama</th>
                                        <th>NIP</th>
                                        <th>Organization</th>
                                        <th>Project</th>
                                        <th>Tujuan</th>
                                        <th>Dari Tanggal</th>
                                        <th>Sampai Tanggal</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- @foreach ($dinass as $dinas) --}}
                                    @forelse ($dinass as $dinas)
                                        <tr>
                                            <td>
                                                <input type="checkbox" class="row-checkbox" value="{{ $dinas->id }}">
                                            </td>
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
                                            <td>
                                                <!-- HAPUS ATRIBUT data-bs-toggle="modal" data-bs-target="#employeeDetailModal" DI SINI -->
                                                <button type="button" class="btn btn-xs btn-primary" data-bs-toggle="modal"
                                                    data-bs-target="#employeeDetailModal"
                                                    data-full-name="{{ $dinas->employee->full_name }}"
                                                    data-avatar="{{ $dinas->employee->avatar }}"
                                                    data-employee-id="{{ $dinas->employee->employee_id }}"
                                                    data-position="{{ $dinas->employee->position }}"
                                                    data-department="{{ $dinas->employee->department }}"
                                                    data-project="{{ $dinas->project }}"
                                                    data-realisasi-biaya="{{ $dinas->realisasi_biaya }}"
                                                    data-tujuan-dinas="{{ $dinas->tujuan_dinas }}"
                                                    data-deskripsi-dinas="{{ $dinas->deskripsi_dinas }}"
                                                    data-tanggal-berangkat="{{ $dinas->tanggal_berangkat }}"
                                                    data-tanggal-pulang="{{ $dinas->tanggal_pulang }}">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <!-- SEBASTIAN: Tombol Edit -->
                                                <button type="button" class="btn btn-xs btn-warning editDinasBtn"
                                                    data-id="{{ $dinas->id }}"
                                                    data-employee_id="{{ $dinas->employee_id }}"
                                                    data-tujuan="{{ $dinas->tujuan_dinas }}"
                                                    data-project="{{ $dinas->project }}"
                                                    data-realisasi="{{ $dinas->realisasi_biaya }}"
                                                    data-berangkat="{{ $dinas->tanggal_berangkat?->format('Y-m-d') ?? '' }}"
                                                    data-pulang="{{ $dinas->tanggal_pulang?->format('Y-m-d') ?? '' }}"
                                                    data-deskripsi="{{ $dinas->deskripsi_dinas ?? '' }}"
                                                    data-bs-toggle="modal" data-bs-target="#editDinasModal">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <!-- SEBASTIAN: Tombol Record -->
                                                <button type="button" class="btn btn-xs btn-black"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal{{ $dinas->id }}">
                                                    <i class="fas fa-bookmark"></i>
                                                </button>


                                                <!-- Modal Konfirmasi Record -->
                                                <div class="modal fade" id="confirmDeleteModal{{ $dinas->id }}"
                                                    tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Konfirmasi Record</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Apakah Anda yakin ingin merecord data dinas ini?</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-danger"
                                                                    data-bs-dismiss="modal"
                                                                    onclick="event.stopPropagation();">Batal</button>

                                                                <form action="{{ route('dinas.destroy', $dinas->id) }}"
                                                                    method="POST" class="d-inline delete-form">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="btn btn-primary">Record</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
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
        </div>
    </div>

    <!-- Modal Tambah Dinas -->
    <div class="modal fade" id="addDinasModal" tabindex="-1" aria-hidden="true" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addDinasModalLabel">Tambah Pegawai Dinas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" action="{{ route('dinas.store') }}" id="addDinasForm">
                        @csrf
                        <div id="pegawai-container">
                            <!-- Pegawai pertama -->
                            <div class="pegawai-item mb-3">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label for="employee_id_0">Pegawai</label>
                                        <select name="employee_ids[]" id="employee_id_0" class="form-control" required>
                                            <option value="">Pilih Pegawai</option>
                                            @foreach ($employees as $employee)
                                                <option value="{{ $employee['user_id'] }}">{{ $employee['full_name'] }}
                                                    ({{ $employee['employee_id'] }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-primary mb-3" id="addPegawaiButton">
                            <i class="fas fa-plus"></i> Tambah Pegawai
                        </button>

                        <div class="mb-3">
                            <label for="tujuan_dinas">Tujuan Dinas</label>
                            <input type="text" name="tujuan_dinas" id="tujuan_dinas" class="form-control" required
                                placeholder="Masukkan tujuan dinas">
                        </div>
                        <div class="mb-3">
                            <label for="project">Project</label>
                            <input type="text" name="project" id="project" class="form-control"
                                placeholder="Masukkan nama project">
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_berangkat">Tanggal Berangkat</label>
                            <input type="date" name="tanggal_berangkat" id="tanggal_berangkat" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_pulang">Tanggal Pulang</label>
                            <input type="date" name="tanggal_pulang" id="tanggal_pulang" class="form-control"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi_dinas">Keterangan</label>
                            <textarea name="deskripsi_dinas" id="deskripsi_dinas" class="form-control" placeholder="Masukkan keterangan dinas"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="realisasi_biaya">Realisasi Biaya</label>
                            <input type="text" name="realisasi_biaya" id="realisasi_biaya" class="form-control"
                                placeholder="Masukkan jumlah biaya, misal: 1.500.000">
                        </div>

                        {{-- <div class="mb-3">
                            <label for="realisasi_biaya">Realisasi Biaya</label>
                            <input type="number" name="realisasi_biaya" id="realisasi_biaya" class="form-control"
                                step="1000.00">
                        </div> --}}
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" form="addDinasForm">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- SEBASTIAN: Modal Edit Dinas -->
    <div class="modal fade" id="editDinasModal" tabindex="-1" aria-labelledby="editDinasModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editDinasForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="editDinasModalLabel">Edit Dinas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="mb-3">
                            <label for="edit_employee_id">Pegawai</label>
                            <select class="form-control" name="employee_id" id="edit_employee_id" required>
                                @foreach ($employees as $emp)
                                    <option value="{{ $emp['user_id'] }}">{{ $emp['first_name'] }}
                                        {{ $emp['last_name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label>Tujuan Dinas</label>
                            <input type="text" name="tujuan_dinas" id="edit_tujuan" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Project</label>
                            <input type="text" name="project" id="edit_project" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Realisasi Biaya</label>
                            <input type="text" name="realisasi_biaya" id="edit_realisasi" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Tanggal Berangkat</label>
                            <input type="date" name="tanggal_berangkat" id="edit_berangkat" class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label>Tanggal Pulang</label>
                            <input type="date" name="tanggal_pulang" id="edit_pulang" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi_dinas" id="edit_deskripsi" class="form-control"></textarea>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- SEBASTIAN: Modal Bulk Edit Dinas -->
    <div class="modal fade" id="bulkEditModal" tabindex="-1">
        <div class="modal-dialog">
            <form id="bulkEditForm" method="POST" action="{{ route('dinas.bulkUpdate') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="ids" id="bulkEditIds">

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Group Edit Dinas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Tujuan Dinas</label>
                            <input type="text" name="tujuan_dinas" id="bulkTujuan" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Project</label>
                            <input type="text" name="project" id="bulkProject" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Realisasi Biaya</label>
                            <input type="text" name="realisasi_biaya" id="bulkBiaya" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Tanggal Berangkat</label>
                            <input type="date" name="tanggal_berangkat" id="bulkBerangkat" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Tanggal Pulang</label>
                            <input type="date" name="tanggal_pulang" id="bulkPulang" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi_dinas" id="bulkDeskripsi" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>



    <!-- Modal Detail Pegawai -->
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
                                    <p><strong>Realisasi Biaya :</strong> <span id="modalRealisasiBiaya"></span></p>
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

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const addPegawaiButton = document.getElementById('addPegawaiButton');
                if (!addPegawaiButton) {
                    console.error('Tombol "Tambah Pegawai" tidak ditemukan');
                    return;
                }

                let pegawaiCount = 1;

                // Ambil data pegawai dari view
                const employees = @json($employees);

                if (!Array.isArray(employees) || employees.length === 0) {
                    console.error('Data pegawai tidak tersedia');
                    return;
                }

                addPegawaiButton.addEventListener('click', function() {
                    console.log('Tombol "Tambah Pegawai" diklik');

                    const container = document.getElementById('pegawai-container');
                    if (!container) {
                        console.error('Container "pegawai-container" tidak ditemukan');
                        return;
                    }
                    console.log('Container "pegawai-container" ditemukan');

                    const newPegawai = document.createElement('div');
                    newPegawai.className = 'pegawai-item mb-3';

                    // Buat opsi dropdown dengan menggabungkan first_name dan last_name secara manual
                    let options = '<option value="">Pilih Pegawai</option>';
                    console.log('Membuat opsi dropdown untuk pegawai');

                    employees.forEach(employee => {
                        const fullName = employee.first_name + ' ' + employee.last_name;
                        console.log('Mengolah pegawai:', employee.user_id, fullName);
                        options +=
                            `<option value="${employee.user_id}">${fullName} (${employee.employee_id})</option>`;
                    });

                    console.log('Opsi dropdown dibuat:', options);

                    newPegawai.innerHTML = `
                        <div class="row">
                            <div class="col-md-12">
                                <label for="employee_id_${pegawaiCount}">Pegawai</label>
                                <select name="employee_ids[]" id="employee_id_${pegawaiCount}" class="form-control" required>
                                    ${options}
                                </select>
                            </div>
                            <div class="col-md-12 mt-2">
                                <button type="button" class="btn btn-danger btn-sm remove-pegawai">
                                <i class="fas fa-trash"></i> Hapus
                                </button>
                            </div>
                        </div>
                    `;

                    console.log('Elemen baru dibuat:', newPegawai);

                    container.appendChild(newPegawai);
                    console.log('Elemen baru ditambahkan ke container');

                    pegawaiCount++;
                });

                // Tambahkan event listener untuk tombol hapus
                document.addEventListener('click', function(event) {
                    if (event.target.classList.contains('remove-pegawai')) {
                        const item = event.target.closest('.pegawai-item');
                        if (item) {
                            item.remove();
                        }
                    }
                });

                // Pastikan untuk menghapus atribut aria-hidden saat modal ditampilkan
                const addDinasModal = document.getElementById('addDinasModal');
                if (addDinasModal) {
                    addDinasModal.addEventListener('shown.bs.modal', function() {
                        this.removeAttribute('aria-hidden');
                    });
                }
            });
        </script>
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
                    const realisasiBiaya = button.getAttribute('data-realisasi-biaya');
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
                    // document.getElementById('modalRealisasiBiaya').textContent = realisasiBiaya;
                    document.getElementById('modalRealisasiBiaya').textContent = formatRupiah(realisasiBiaya);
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
            // SEBASTIAN: fungsi format rupiah
            function formatRupiah(angka) {
                if (!angka) return "Rp. 0";
                angka = angka.toString().replace(/[^,\d]/g, "");
                let split = angka.split(",");
                let sisa = split[0].length % 3;
                let rupiah = split[0].substr(0, sisa);
                let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    let separator = sisa ? "." : "";
                    rupiah += separator + ribuan.join(".");
                }

                rupiah = split[1] !== undefined ? rupiah + "," + split[1] : rupiah;
                return "Rp. " + rupiah;
            }

            document.addEventListener("DOMContentLoaded", function() {
                // SEBASTIAN: format input saat user mengetik
                const biayaInput = document.getElementById("realisasi_biaya");
                if (biayaInput) {
                    biayaInput.addEventListener("keyup", function(e) {
                        this.value = formatRupiah(this.value);
                    });
                }
            });
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const editButtons = document.querySelectorAll(".editDinasBtn");
                const form = document.getElementById("editDinasForm");
                const editRealisasi = document.getElementById("edit_realisasi");

                editButtons.forEach(btn => {
                    btn.addEventListener("click", function() {
                        let id = this.dataset.id;
                        form.action = "/dinas/" + id; // action update

                        // Populate input dari dataset
                        document.getElementById("edit_employee_id").value = this.dataset.employee_id;
                        document.getElementById("edit_tujuan").value = this.dataset.tujuan;
                        document.getElementById("edit_project").value = this.dataset.project;

                        // Format realisasi ke rupiah jika ada
                        if (this.dataset.realisasi) {
                            editRealisasi.value = formatRupiah(this.dataset.realisasi);
                        } else {
                            editRealisasi.value = "";
                        }

                        // Tanggal otomatis terisi
                        document.getElementById("edit_berangkat").value = this.dataset.berangkat;
                        document.getElementById("edit_pulang").value = this.dataset.pulang;
                        document.getElementById("edit_deskripsi").value = this.dataset.deskripsi;
                    });
                });

                // Fungsi format rupiah
                function formatRupiah(angka) {
                    let number_string = angka.replace(/[^,\d]/g, "").toString(),
                        split = number_string.split(","),
                        sisa = split[0].length % 3,
                        rupiah = split[0].substr(0, sisa),
                        ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                    if (ribuan) {
                        let separator = sisa ? "." : "";
                        rupiah += separator + ribuan.join(".");
                    }

                    return "Rp " + rupiah + (split[1] !== undefined ? "," + split[1] : "");
                }

                // Saat user mengetik di field edit_realisasi → auto format
                editRealisasi.addEventListener("keyup", function() {
                    this.value = formatRupiah(this.value);
                });
            });
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const selectAll = document.getElementById("selectAll");
                const checkboxes = document.querySelectorAll(".row-checkbox");
                const bulkBtn = document.getElementById("bulkEditBtn");
                const bulkIds = document.getElementById("bulkEditIds");

                // Select All
                selectAll.addEventListener("change", function() {
                    checkboxes.forEach(cb => cb.checked = this.checked);
                    toggleBulkBtn();
                });

                // Enable/disable button
                checkboxes.forEach(cb => cb.addEventListener("change", toggleBulkBtn));

                function toggleBulkBtn() {
                    const selected = Array.from(checkboxes).filter(cb => cb.checked).map(cb => cb.value);
                    bulkBtn.disabled = selected.length === 0;
                    bulkIds.value = selected.join(",");
                }

                // Rupiah format di bulk modal
                const biayaInput = document.getElementById("bulkBiaya");
                biayaInput.addEventListener('input', function(e) {
                    let value = this.value.replace(/\D/g, ""); // hanya angka
                    if (value) {
                        this.value = new Intl.NumberFormat('id-ID').format(value);
                    } else {
                        this.value = "";
                    }
                });
                // biayaInput.addEventListener("input", function() {
                //     let value = this.value.replace(/[^0-9]/g, "");
                //     this.value = new Intl.NumberFormat("id-ID", {
                //         style: "currency",
                //         currency: "IDR"
                //     }).format(value);
                // });
            });
        </script>
    @endpush
@endsection
