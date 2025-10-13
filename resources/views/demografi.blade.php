@extends('layouts.app')
@section('title', 'Demografi Pegawai')
@section('content')
    <div class="page-inner">
        <!-- Header -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-body text-center">
                        <img src="{{ asset('assets/img/header/header4.png') }}" alt="Demografi Pegawai Header"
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
                        onclick="location.href='{{ route('login.pin') }}'">
                        <i class="fas fa-briefcase"></i> Pegawai Dinas
                    </button>
                    {{-- <button type="button" class="btn btn-success btn-round w-180 px-5 me-2"
                        onclick="location.href='{{ route('employees') }}'">
                        <i class="fas fa-id-card"></i> Data Pegawai
                    </button> --}}
                </p>
            </div>
        </div>
        <!-- Charts Section header -->
        <div class="row">
            <div class="col-md-12">
                <div class="card card-round">
                    <div class="card-body text-center">
                        <div class="card-header">
                            <div class="card-title flex-grow-1 text-center">Demografi Pegawai</div>
                        </div>
                        <div class="card-header d-flex justify-content-end align-items-center">
                            {{-- <button type="button" class="btn btn-primary btn-round w-180 px-5 me-2"
                                onclick="location.href='{{ route('sync-employees') }}'">
                                <i class="fas fa-sync-alt"></i> Sinkronisasi Data
                            </button> --}}
                            <button type="button" class="btn btn-primary btn-round w-180 px-5 me-2"
                                onclick="syncEmployees()">
                                <i class="fas fa-sync-alt"></i> Sinkronisasi Data
                            </button>

                        </div>
                    </div>
                </div>
            </div>
            <!-- Charts -->
            <div class="row mt-4">
                <!-- Status Karyawan -->
                <div class="col-md-6">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-title">Status Karyawan</div>
                        </div>
                        <div class="card-body d-flex flex-column align-items-center">
                            <div class="chart-container d-flex flex-column align-items-center" style="height: 300px;">
                                {{-- <button class="btn btn-primary align-self-end" id="statusMoreLink">MORE</button> --}}
                                <canvas id="statusChart"></canvas>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="#" class="text-primary" id="statusMoreLink">MORE</a>
                        </div>
                    </div>
                </div>
                <!-- Jenis Kelamin -->
                <div class="col-md-6">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-title">Jenis Kelamin</div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="height: 300px;">
                                <canvas id="genderChart"></canvas>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="#" class="text-primary" id="genderMoreLink">MORE</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <!-- Status Pernikahan -->
                <div class="col-md-6">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-title">Status Pernikahan</div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="height: 300px;">
                                <canvas id="maritalChart"></canvas>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="#" class="text-primary" id="maritalMoreLink">MORE</a>
                        </div>
                    </div>
                </div>
                <!-- Masa Kerja -->
                <div class="col-md-6">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-title">Masa Kerja</div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="height: 300px;">
                                <canvas id="tenureChart"></canvas>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="#" class="text-primary" id="tenureMoreLink">MORE</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <!-- Jabatan -->
                <div class="col-md-6">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-title">Jabatan</div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="height: 300px;">
                                <canvas id="positionChart"></canvas>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="#" class="text-primary" id="positionMoreLink">MORE</a>
                        </div>
                    </div>
                </div>
                <!-- Pendidikan -->
                <div class="col-md-6">
                    <div class="card card-round">
                        <div class="card-header">
                            <div class="card-title">Pendidikan</div>
                        </div>
                        <div class="card-body">
                            <div class="chart-container" style="height: 300px;">
                                <canvas id="educationChart"></canvas>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <a href="#" class="text-primary" id="educationMoreLink">MORE</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- === MODAL BARU: LIST AVATAR + NAMA (LINGKARAN KECIL) === -->
        <div class="modal fade" id="employeeAvatarModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="employeeAvatarModalTitle">Detail Pegawai</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="list-group" id="employeeAvatarModalBody">
                            <!-- Diisi oleh JS -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal untuk Detail Status -->
        <div class="modal fade" id="statusDetailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Status Karyawan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody id="statusDetailBody">
                                    <!-- Data akan diisi oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal untuk Detail Gender -->
        <div class="modal fade" id="genderDetailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Jenis Kelamin</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Jenis Kelamin</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody id="genderDetailBody">
                                    <!-- Data akan diisi oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal untuk Detail Pernikahan -->
        <div class="modal fade" id="maritalDetailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Status Pernikahan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Status Pernikahan</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody id="maritalDetailBody">
                                    <!-- Data akan diisi oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal untuk Detail Masa Kerja -->
        <div class="modal fade" id="tenureDetailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Masa Kerja</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Kategori</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody id="tenureDetailBody">
                                    <!-- Data akan diisi oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal untuk Detail Jabatan -->
        <div class="modal fade" id="positionDetailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Jabatan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Jabatan</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody id="positionDetailBody">
                                    <!-- Data akan diisi oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal untuk Detail Pendidikan -->
        <div class="modal fade" id="educationDetailModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Pendidikan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Tingkat Pendidikan</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody id="educationDetailBody">
                                    <!-- Data akan diisi oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Overlay Loading -->
        <div id="loading-overlay"
            style="display: none; position: fixed; top:0; left:0; width:100%; height:100%;
            background: rgba(0,0,0,0.6); z-index: 1050; justify-content:center; align-items:center;">
            <div class="text-center text-white">
                <div class="spinner-border text-light" role="status" style="width: 4rem; height: 4rem;"></div>
                <p class="mt-3 fs-5">Sinkronisasi data pegawai sedang berlangsung...</p>
            </div>
        </div>


        @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js">
            </script>
            <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@0.5.7/dist/chartjs-plugin-annotation.min.js">
            </script>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    try {
                        if (typeof ChartJSPluginAnnotation !== 'undefined') {
                            Chart.plugins.register(ChartJSPluginAnnotation);
                        }

                        // Data dari Blade
                        const statusData = @json($statusData);
                        const genderData = @json($genderData);
                        const maritalData = @json($maritalData);
                        const tenureData = @json($tenureData);
                        const positionData = @json($positionData);
                        const educationData = @json($educationData);
                        const allEmployees = @json($allEmployees); // <-- TAMBAHAN UTAMA

                        // Konfigurasi warna
                        const colors = [
                            '#27548A', '#E43636', '#198754',
                            '#ffc107', '#6f42c1', '#d63384',
                            '#fd7e14', '#6c757d', '#20c997',
                            '#428bca', '#ff99c4', '#198754',
                            '#0D6EFD', '#E43636', '#FFC107',
                            '#1c7348', '#51996f', '#59aceb'
                        ];

                        // Helper function untuk menghitung total
                        function calculateTotal(data) {
                            if (Array.isArray(data)) {
                                return data.reduce((sum, value) => sum + value, 0);
                            } else if (typeof data === 'object') {
                                return Object.values(data).reduce((sum, value) => sum + value, 0);
                            }
                            return 0;
                        }

                        // Helper function untuk format persentase
                        function formatPercentage(value, total) {
                            return total > 0 ? Math.round((value / total) * 100) + '%' : '0%';
                        }

                        // === FUNGSI FILTER ===
                        function getEmployeesByCategory(chartType, label) {
                            return allEmployees.filter(emp => {
                                switch (chartType) {
                                    case 'status':
                                        return (label === 'Permanent' && emp.employment_status === 'permanent') ||
                                            (label === 'Kontrak' && emp.employment_status === 'contract');
                                    case 'gender':
                                        return (label === 'Laki-Laki' && emp.gender === 'male') ||
                                            (label === 'Perempuan' && emp.gender === 'female');
                                    case 'marital':
                                        if (label === 'Menikah') return emp.marital_status === 'married';
                                        if (label === 'Lajang') return emp.marital_status === 'single';
                                        if (label === 'Janda') return emp.marital_status === 'widow';
                                        if (label === 'Duda') return emp.marital_status === 'widower';
                                        return false;
                                    case 'tenure':
                                        const tenureMap = {
                                            '<1 Tahun': 'less_than_1',
                                            '1-3 Tahun': '1_to_3',
                                            '3-5 Tahun': '3_to_5',
                                            '5-10 Tahun': '5_to_10',
                                            '>10 Tahun': 'more_than_10'
                                        };
                                        return emp.tenure_bucket === tenureMap[label];
                                    case 'position':
                                        return emp.position === label;
                                    case 'education':
                                        return emp.education_degree === label;
                                    default:
                                        return false;
                                }
                            });
                        }

                        // === FUNGSI TAMPILKAN AVATAR DALAM LIST (LINGKARAN KECIL) ===
                        function showEmployeeAvatars(title, employees) {
                            const body = document.getElementById('employeeAvatarModalBody');
                            const modalTitle = document.getElementById('employeeAvatarModalTitle');

                            // Hitung jumlah pegawai
                            const count = employees.length;

                            modalTitle.textContent = `${title} (${count} Pegawai)`;

                            if (count === 0) {
                                body.innerHTML = `
                                <div class="list-group-item text-center py-4">
                                    <span class="text-muted">Tidak ada data</span>
                                </div>
                            `;
                            } else {
                                body.innerHTML = employees.map(emp => `
                                <div class="list-group-item d-flex align-items-center">
                                    <img src="${emp.avatar}"
                                        alt="${emp.name}"
                                        style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; vertical-align: middle; margin-right: 12px;"
                                        onerror="this.src='{{ asset('assets/img/default-avatar.png') }}'">
                                    <span>${emp.name}</span>
                                </div>
                            `).join('');
                            }

                            new bootstrap.Modal(document.getElementById('employeeAvatarModal')).show();
                        }

                        // Status Karyawan (Doughnut Chart)
                        if (document.getElementById('statusChart')) {
                            const statusLabels = ['Permanent', 'Kontrak'];
                            const statusValues = [
                                statusData.permanent || 0,
                                statusData.contract || 0
                            ];
                            const statusTotal = calculateTotal(statusValues);
                            const statusChart = new Chart(document.getElementById('statusChart'), {
                                type: 'doughnut',
                                data: {
                                    labels: statusLabels,
                                    datasets: [{
                                        data: statusValues,
                                        backgroundColor: [colors[12], colors[8]],
                                        hoverOffset: 4,
                                        borderWidth: 0
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: {
                                            position: 'bottom'
                                        },
                                        tooltip: {
                                            callbacks: {
                                                label: function(context) {
                                                    const label = context.label || '';
                                                    const value = context.raw;
                                                    const percentage = formatPercentage(value, statusTotal);
                                                    return `${label}: ${value} (${percentage})`;
                                                }
                                            }
                                        },
                                        datalabels: {
                                            display: true,
                                            color: '#fff',
                                            font: {
                                                weight: 'bold',
                                                size: 14
                                            },
                                            formatter: function(value, context) {
                                                const percentage = formatPercentage(value, statusTotal);
                                                return percentage;
                                            },
                                            display: function(context) {
                                                return context.dataset.data[context.dataIndex] > 0;
                                            }
                                        },
                                        animation: {
                                            animateRotate: true,
                                            animateScale: true
                                        }
                                    }
                                },
                                plugins: [ChartDataLabels]
                            });

                            // Event listener untuk link "MORE" Status
                            document.getElementById('statusMoreLink').addEventListener('click', function(e) {
                                e.preventDefault();
                                const statusDetailBody = document.getElementById('statusDetailBody');
                                statusDetailBody.innerHTML = `
                                <tr>
                                    <td>Permanent</td>
                                    <td>${statusData.permanent || 0}</td>
                                </tr>
                                <tr>
                                    <td>Kontrak</td>
                                    <td>${statusData.contract || 0}</td>
                                </tr>
                            `;
                                new bootstrap.Modal(document.getElementById('statusDetailModal')).show();
                            });

                            // === EVENT ONCLICK CHART ===
                            statusChart.options.onClick = (e, elements) => {
                                if (elements.length > 0) {
                                    const label = statusLabels[elements[0].index];
                                    const employees = getEmployeesByCategory('status', label);
                                    showEmployeeAvatars(`Status: ${label}`, employees);
                                }
                            };
                        }

                        // Jenis Kelamin (Doughnut Chart)
                        if (document.getElementById('genderChart')) {
                            const genderLabels = ['Laki-Laki', 'Perempuan'];
                            const genderValues = [
                                genderData.male || 0,
                                genderData.female || 0
                            ];
                            const genderTotal = calculateTotal(genderValues);
                            const genderChart = new Chart(document.getElementById('genderChart'), {
                                type: 'doughnut',
                                data: {
                                    labels: genderLabels,
                                    datasets: [{
                                        data: genderValues,
                                        backgroundColor: [colors[9], colors[10]],
                                        hoverOffset: 4,
                                        borderWidth: 0
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: {
                                            position: 'bottom'
                                        },
                                        tooltip: {
                                            callbacks: {
                                                label: function(context) {
                                                    const label = context.label || '';
                                                    const value = context.raw;
                                                    const percentage = formatPercentage(value, genderTotal);
                                                    return `${label}: ${value} (${percentage})`;
                                                }
                                            }
                                        },
                                        datalabels: {
                                            display: true,
                                            color: '#fff',
                                            font: {
                                                weight: 'bold',
                                                size: 14
                                            },
                                            formatter: function(value, context) {
                                                const percentage = formatPercentage(value, genderTotal);
                                                return percentage;
                                            },
                                            display: function(context) {
                                                return context.dataset.data[context.dataIndex] > 0;
                                            }
                                        },
                                        animation: {
                                            animateRotate: true,
                                            animateScale: true
                                        }
                                    }
                                },
                                plugins: [ChartDataLabels]
                            });

                            // Event listener untuk link "MORE" Gender
                            document.getElementById('genderMoreLink').addEventListener('click', function(e) {
                                e.preventDefault();
                                const genderDetailBody = document.getElementById('genderDetailBody');
                                genderDetailBody.innerHTML = `
                                <tr>
                                    <td>Laki-Laki</td>
                                    <td>${genderData.male || 0}</td>
                                </tr>
                                <tr>
                                    <td>Perempuan</td>
                                    <td>${genderData.female || 0}</td>
                                </tr>
                            `;
                                new bootstrap.Modal(document.getElementById('genderDetailModal')).show();
                            });

                            // === EVENT ONCLICK CHART ===
                            genderChart.options.onClick = (e, elements) => {
                                if (elements.length > 0) {
                                    const label = genderLabels[elements[0].index];
                                    const employees = getEmployeesByCategory('gender', label);
                                    showEmployeeAvatars(`Jenis Kelamin: ${label}`, employees);
                                }
                            };
                        }

                        // Status Pernikahan (Doughnut Chart)
                        if (document.getElementById('maritalChart')) {
                            const maritalLabels = ['Menikah', 'Lajang', 'Janda', 'Duda'];
                            const maritalValues = [
                                maritalData.married || 0,
                                maritalData.single || 0,
                                maritalData.widow || 0,
                                maritalData.widower || 0
                            ];
                            const maritalTotal = calculateTotal(maritalValues);
                            const maritalChart = new Chart(document.getElementById('maritalChart'), {
                                type: 'doughnut',
                                data: {
                                    labels: maritalLabels,
                                    datasets: [{
                                        data: maritalValues,
                                        backgroundColor: [colors[11], colors[17], colors[13], colors[14]],
                                        hoverOffset: 4,
                                        borderWidth: 0
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: {
                                            position: 'bottom'
                                        },
                                        tooltip: {
                                            callbacks: {
                                                label: function(context) {
                                                    const label = context.label || '';
                                                    const value = context.raw;
                                                    const percentage = formatPercentage(value, maritalTotal);
                                                    return `${label}: ${value} (${percentage})`;
                                                }
                                            }
                                        },
                                        datalabels: {
                                            display: true,
                                            color: '#fff',
                                            font: {
                                                weight: 'bold',
                                                size: 14
                                            },
                                            formatter: function(value, context) {
                                                const percentage = formatPercentage(value, maritalTotal);
                                                return percentage;
                                            },
                                            display: function(context) {
                                                return context.dataset.data[context.dataIndex] > 0;
                                            }
                                        },
                                        animation: {
                                            animateRotate: true,
                                            animateScale: true
                                        }
                                    }
                                },
                                plugins: [ChartDataLabels]
                            });

                            // Event listener untuk link "MORE" Pernikahan
                            document.getElementById('maritalMoreLink').addEventListener('click', function(e) {
                                e.preventDefault();
                                const maritalDetailBody = document.getElementById('maritalDetailBody');
                                maritalDetailBody.innerHTML = `
                                <tr>
                                    <td>Menikah</td>
                                    <td>${maritalData.married || 0}</td>
                                </tr>
                                <tr>
                                    <td>Lajang</td>
                                    <td>${maritalData.single || 0}</td>
                                </tr>
                                <tr>
                                    <td>Janda</td>
                                    <td>${maritalData.widow || 0}</td>
                                </tr>
                                <tr>
                                    <td>Duda</td>
                                    <td>${maritalData.widower || 0}</td>
                                </tr>
                            `;
                                new bootstrap.Modal(document.getElementById('maritalDetailModal')).show();
                            });

                            // === EVENT ONCLICK CHART ===
                            maritalChart.options.onClick = (e, elements) => {
                                if (elements.length > 0) {
                                    const label = maritalLabels[elements[0].index];
                                    const employees = getEmployeesByCategory('marital', label);
                                    showEmployeeAvatars(`Status Pernikahan: ${label}`, employees);
                                }
                            };
                        }

                        // Masa Kerja (Bar Chart)
                        if (document.getElementById('tenureChart')) {
                            const tenureLabelMap = {
                                'less_than_1': '<1 Tahun',
                                '1_to_3': '1-3 Tahun',
                                '3_to_5': '3-5 Tahun',
                                '5_to_10': '5-10 Tahun',
                                'more_than_10': '>10 Tahun'
                            };
                            const tenureLabels = Object.keys(tenureData).map(key => tenureLabelMap[key] || key);
                            const tenureValues = Object.values(tenureData);
                            const tenureChart = new Chart(document.getElementById('tenureChart'), {
                                type: 'bar',
                                data: {
                                    labels: tenureLabels,
                                    datasets: [{
                                        label: 'Jumlah',
                                        data: tenureValues,
                                        backgroundColor: [colors[11], colors[12], colors[13], colors[14],
                                            colors[9]
                                        ],
                                        borderRadius: 4,
                                        borderWidth: 0
                                    }]
                                },
                                options: {
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            ticks: {
                                                precision: 0
                                            }
                                        }
                                    },
                                    plugins: {
                                        legend: {
                                            display: false
                                        },
                                        tooltip: {
                                            callbacks: {
                                                label: function(context) {
                                                    return `Jumlah: ${context.raw}`;
                                                }
                                            }
                                        },
                                        datalabels: {
                                            anchor: 'end',
                                            align: 'top',
                                            offset: -25,
                                            color: '#fff',
                                            font: {
                                                weight: 'bold',
                                                size: 14
                                            },
                                            formatter: function(value) {
                                                return value;
                                            },
                                            display: function(context) {
                                                return context.dataset.data[context.dataIndex] > 0;
                                            }
                                        }
                                    }
                                },
                                plugins: [ChartDataLabels]
                            });

                            // Event listener untuk link "MORE" Masa Kerja
                            document.getElementById('tenureMoreLink').addEventListener('click', function(e) {
                                e.preventDefault();
                                const tenureDetailBody = document.getElementById('tenureDetailBody');
                                tenureDetailBody.innerHTML = `
                                <tr>
                                    <td><1 Tahun</td>
                                    <td>${tenureData.less_than_1 || 0}</td>
                                </tr>
                                <tr>
                                    <td>1-3 Tahun</td>
                                    <td>${tenureData['1_to_3'] || 0}</td>
                                </tr>
                                <tr>
                                    <td>3-5 Tahun</td>
                                    <td>${tenureData['3_to_5'] || 0}</td>
                                </tr>
                                <tr>
                                    <td>5-10 Tahun</td>
                                    <td>${tenureData['5_to_10'] || 0}</td>
                                </tr>
                                <tr>
                                    <td>>10 Tahun</td>
                                    <td>${tenureData.more_than_10 || 0}</td>
                                </tr>
                            `;
                                new bootstrap.Modal(document.getElementById('tenureDetailModal')).show();
                            });

                            // === EVENT ONCLICK CHART ===
                            tenureChart.options.onClick = (e, elements) => {
                                if (elements.length > 0) {
                                    const label = tenureLabels[elements[0].index];
                                    const employees = getEmployeesByCategory('tenure', label);
                                    showEmployeeAvatars(`Masa Kerja: ${label}`, employees);
                                }
                            };
                        }

                        // Jabatan (Doughnut Chart)
                        if (document.getElementById('positionChart')) {
                            const positionLabels = Object.keys(positionData);
                            const positionValues = Object.values(positionData);
                            const positionTotal = calculateTotal(positionData);
                            const positionChart = new Chart(document.getElementById('positionChart'), {
                                type: 'doughnut',
                                data: {
                                    labels: positionLabels,
                                    datasets: [{
                                        data: positionValues,
                                        backgroundColor: [colors[12], colors[4], colors[16], colors[8],
                                            colors[14], colors[6], colors[5]
                                        ],
                                        hoverOffset: 4,
                                        borderWidth: 0
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: {
                                            position: 'bottom'
                                        },
                                        tooltip: {
                                            callbacks: {
                                                label: function(context) {
                                                    const label = context.label || '';
                                                    const value = context.raw;
                                                    const percentage = formatPercentage(value, positionTotal);
                                                    return `${label}: ${value} (${percentage})`;
                                                }
                                            }
                                        },
                                        datalabels: {
                                            display: true,
                                            color: '#fff',
                                            font: {
                                                weight: 'bold',
                                                size: 14
                                            },
                                            formatter: function(value, context) {
                                                const percentage = formatPercentage(value, positionTotal);
                                                return percentage;
                                            },
                                            display: function(context) {
                                                return context.dataset.data[context.dataIndex] > 0;
                                            }
                                        },
                                        animation: {
                                            animateRotate: true,
                                            animateScale: true
                                        }
                                    }
                                },
                                plugins: [ChartDataLabels]
                            });


                            function getDetailedPositionData(employees) {
                                const counts = {};
                                employees.forEach(emp => {
                                    counts[emp.position] = (counts[emp.position] || 0) + 1;
                                });
                                return counts;
                            }

                            document.getElementById('positionMoreLink').addEventListener('click', function(e) {
                                e.preventDefault();
                                const detailData = getDetailedPositionData(allEmployees);
                                const tableBody = document.getElementById('positionDetailBody');
                                tableBody.innerHTML = '';
                                Object.entries(detailData).forEach(([pos, count]) => {
                                    const row = document.createElement('tr');
                                    row.innerHTML = `<td>${pos}</td><td>${count}</td>`;
                                    tableBody.appendChild(row);
                                });
                                new bootstrap.Modal(document.getElementById('positionDetailModal')).show();
                            });

                            // === EVENT ONCLICK CHART ===
                            positionChart.options.onClick = (e, elements) => {
                                if (elements.length > 0) {
                                    const label = positionLabels[elements[0].index];
                                    const employees = getEmployeesByCategory('position', label);
                                    showEmployeeAvatars(`Jabatan: ${label}`, employees);
                                }
                            };
                        }

                        // Pendidikan (Bar Chart)
                        if (document.getElementById('educationChart')) {
                            const educationLabels = Object.keys(educationData);
                            const educationValues = Object.values(educationData);
                            const educationTotal = calculateTotal(educationData);
                            const educationChart = new Chart(document.getElementById('educationChart'), {
                                type: 'bar',
                                data: {
                                    labels: educationLabels,
                                    datasets: [{
                                        label: 'Jumlah',
                                        data: educationValues,
                                        backgroundColor: [colors[0], colors[1], colors[2], colors[3],
                                            colors[4], colors[5], colors[6], colors[7], colors[8],
                                            colors[9], colors[10], colors[11], colors[12], colors[13],
                                            colors[14]
                                        ],
                                        borderRadius: 4,
                                        borderWidth: 0
                                    }]
                                },
                                options: {
                                    maintainAspectRatio: false,
                                    scales: {
                                        y: {
                                            beginAtZero: true,
                                            ticks: {
                                                precision: 0
                                            }
                                        }
                                    },
                                    plugins: {
                                        legend: {
                                            display: false
                                        },
                                        tooltip: {
                                            callbacks: {
                                                label: function(context) {
                                                    const label = context.label || '';
                                                    const value = context.raw;
                                                    const percentage = formatPercentage(value, educationTotal);
                                                    return `${label}: ${value} (${percentage})`;
                                                }
                                            }
                                        },
                                        datalabels: {
                                            anchor: 'end',
                                            align: 'top',
                                            offset: -25,
                                            color: '#fff',
                                            font: {
                                                weight: 'bold',
                                                size: 14
                                            },
                                            formatter: function(value) {
                                                return value;
                                            },
                                            display: function(context) {
                                                return context.dataset.data[context.dataIndex] > 0;
                                            }
                                        }
                                    }
                                },
                                plugins: [ChartDataLabels]
                            });


                            function getDetailedEducationData(employees) {
                                const counts = {};
                                employees.forEach(emp => {
                                    counts[emp.education_degree] = (counts[emp.education_degree] || 0) + 1;
                                });
                                return counts;
                            }

                            document.getElementById('educationMoreLink').addEventListener('click', function(e) {
                                e.preventDefault();
                                const detailData = getDetailedEducationData(allEmployees);
                                const tableBody = document.getElementById('educationDetailBody');
                                tableBody.innerHTML = '';
                                Object.entries(detailData).forEach(([degree, count]) => {
                                    const row = document.createElement('tr');
                                    row.innerHTML = `<td>${degree}</td><td>${count}</td>`;
                                    tableBody.appendChild(row);
                                });
                                new bootstrap.Modal(document.getElementById('educationDetailModal')).show();
                            });

                            // === EVENT ONCLICK CHART ===
                            educationChart.options.onClick = (e, elements) => {
                                if (elements.length > 0) {
                                    const label = educationLabels[elements[0].index];
                                    const employees = getEmployeesByCategory('education', label);
                                    showEmployeeAvatars(`Pendidikan: ${label}`, employees);
                                }
                            };
                        }

                        // Fungsi untuk mengisi tabel detail
                        function populateDetailTable(data, tableBodyId) {
                            const tableBody = document.getElementById(tableBodyId);
                            tableBody.innerHTML = '';
                            Object.entries(data).forEach(([key, value]) => {
                                const row = document.createElement('tr');
                                row.innerHTML = `
                                <td>${key}</td>
                                <td>${value}</td>
                            `;
                                tableBody.appendChild(row);
                            });
                        }

                    } catch (error) {
                        console.error('Error initializing charts:', error);
                        alert('Terjadi kesalahan saat memuat chart: ' + error.message);
                    }
                });
            </script>
            {{-- Loading Overlay --}}
            <script>
                function syncEmployees() {
                    // Tampilkan loading
                    document.getElementById('loading-overlay').style.display = 'flex';

                    fetch("{{ route('sync-employees') }}")
                        .then(response => {
                            if (!response.ok) throw new Error("Network response was not ok");
                            return response.json();
                        })
                        .then(data => {
                            // Sembunyikan loading
                            document.getElementById('loading-overlay').style.display = 'none';

                            // Tampilkan SweetAlert sukses
                            Swal.fire({
                                icon: 'success',
                                title: 'Sinkronisasi Berhasil ✅',
                                text: `Total pegawai disinkronisasi: ${data.total_synced}`,
                                confirmButtonColor: '#3085d6',
                            }).then(() => {
                                // Refresh halaman supaya tabel ikut update
                                location.reload();
                            });
                        })
                        .catch(error => {
                            document.getElementById('loading-overlay').style.display = 'none';

                            Swal.fire({
                                icon: 'error',
                                title: 'Sinkronisasi Gagal',
                                text: error.message,
                                confirmButtonColor: '#d33',
                            });
                        });
                }
            </script>
        @endpush
    @endsection
