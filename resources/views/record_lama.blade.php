@extends('layouts.app')

@section('title', 'Record Pegawai Dinas (Soft Delete)')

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
                        onclick="location.href='{{ route('dinas') }}'">
                        <i class="fas fa-undo"></i> Kembali ke Dinas
                    </button>
                </p>
            </div>
        </div>

        <!-- Tabel Record Dinas (Soft Deleted) -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="card-title flex-grow-1 text-center">Daftar Record Pegawai Dinas</div>
                    </div>
                    <!-- Filter Form -->
                    <div class="card-header d-flex justify-content-center align-items-center">
                        <form method="GET" action="{{ route('record') }}" class="row g-3 mb-3">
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
                                <a href="{{ route('record') }}" class="btn btn-secondary w-100">Reset</a>

                            </div>
                            <button type="submit" class="btn btn-primary">Filter</button>
                            {{-- <a href="{{ route('record') }}" class="btn btn-secondary">Reset</a> --}}
                        </form>
                    </div>

                    <!-- Tambahkan ini di bagian card-header atau card-body -->
                    <div class="card-header d-flex justify-content-end align-items-center">
                        {{-- <div class="card-title flex-grow-1 text-center">Daftar Record Pegawai Dinas</div> --}}

                        <!-- Tombol Export -->
                        <a href="{{ route('record.export', request()->query()) }}" class="btn btn-success px-4">
                            <i class="fas fa-file-excel"></i> Export Data
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-head-bg-black">
                                <thead class="table-secondary">
                                    <tr>
                                        {{-- <th>
                                            <input type="checkbox" id="selectAll">
                                        </th> --}}
                                        <th>Profile</th>
                                        <th>Nama</th>
                                        <th>NIP</th>
                                        <th>Organization</th>
                                        <th>Proyek</th>
                                        <th>Tujuan</th>
                                        <th>Dari Tanggal</th>
                                        <th>Sampai Tanggal</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($dinass as $dinas)
                                        <tr>
                                            {{-- <td>
                                                <input type="checkbox" class="row-checkbox" value="{{ $dinas->id }}">
                                            </td> --}}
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
                                                <!-- Tombol Restore -->
                                                {{-- <form action="{{ route('record.restore', $dinas->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-xs btn-success">
                                                        <i class="fas fa-undo"></i> Restore
                                                    </button>
                                                </form> --}}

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

                                                <!-- Tombol Hapus Permanen -->
                                                <button type="button" class="btn btn-xs btn-danger" data-bs-toggle="modal"
                                                    data-bs-target="#confirmDeleteModal{{ $dinas->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                                <!-- Modal Konfirmasi Hapus Permanen -->
                                                <div class="modal fade" id="confirmDeleteModal{{ $dinas->id }}"
                                                    tabindex="-1" aria-hidden="true">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Konfirmasi Hapus Permanen</h5>
                                                                <button type="button" class="btn-close"
                                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Apakah Anda yakin ingin menghapus data dinas ini secara
                                                                    permanen?</p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Batal</button>
                                                                <form
                                                                    action="{{ route('record.forceDelete', $dinas->id) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger">Hapus
                                                                        Permanen</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center">Tidak ada record pegawai dinas ...</td>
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
                                    <p><strong>Proyek :</strong> <span id="modalProject"></span></p>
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
            // Script to handle the employee detail modal
            const employeeDetailModal = document.getElementById('employeeDetailModal');
            employeeDetailModal.addEventListener('show.bs.modal', (event) => {
                const button = event.relatedTarget;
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

                // Update the modal content
                document.getElementById('modalFullName').textContent = fullName;
                document.getElementById('modalAvatar').src = avatar;
                document.getElementById('modalEmployeeId').textContent = employeeId;
                document.getElementById('modalPosition').textContent = position;
                document.getElementById('modalDepartment').textContent = department;
                document.getElementById('modalProject').textContent = project;
                document.getElementById('modalRealisasiBiaya').textContent = formatRupiah(realisasiBiaya);
                document.getElementById('modalTujuanDinas').textContent = tujuanDinas;
                document.getElementById('modalDeskripsiDinas').textContent = deskripsiDinas;
                document.getElementById('modalTanggalBerangkat').textContent = tanggalBerangkat;
                document.getElementById('modalTanggalPulang').textContent = tanggalPulang;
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
    @endpush
@endsection
