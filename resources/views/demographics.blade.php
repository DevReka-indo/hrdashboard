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

        <!-- Charts -->
        <div class="row mt-4">
            <!-- Status Karyawan -->
            <div class="col-md-6">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">Status Karyawan</div>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="height: 300px;">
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

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-annotation@0.5.7/dist/chartjs-plugin-annotation.min.js"></script>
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
                    const detailedPositionData = @json($detailedPositionData);
                    const detailedEducationData = @json($detailedEducationData);

                    // Tambahkan logging untuk debugging
                    console.log('Status Data:', statusData);
                    console.log('Gender Data:', genderData);
                    console.log('Marital Data:', maritalData);
                    console.log('Tenure Data:', tenureData);
                    console.log('Position Data:', positionData);
                    console.log('Education Data:', educationData);

                    // Pastikan data tidak kosong
                    if (Object.keys(statusData).length === 0 && statusData.constructor === Object) {
                        console.error('Status Data kosong!');
                    }
                    if (Object.keys(genderData).length === 0 && genderData.constructor === Object) {
                        console.error('Gender Data kosong!');
                    }

                    // Konfigurasi warna
                    /*
                    const colors = [
                        '#0d6efd', '#dc3545', '#198754',
                        '#ffc107', '#6f42c1', '#d63384',
                        '#fd7e14', '#6c757d', '#20c997'
                    ];
                    */

                    const colors = [
                        '#27548A', '#E43636', '#198754',
                        '#ffc107', '#6f42c1', '#d63384',
                        '#fd7e14', '#6c757d', '#20c997'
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
                                    backgroundColor: [colors[0], colors[1]],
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
                                    animation:  {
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
                                    backgroundColor: [colors[0], colors[2]],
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
                                    animation:  {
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
                    }

                    // Status Pernikahan (Doughnut Chart)
                    if (document.getElementById('maritalChart')) {
                        const maritalLabels = ['Menikah', 'Lajang'];
                        const maritalValues = [
                            maritalData.married || 0,
                            maritalData.single || 0
                        ];
                        const maritalTotal = calculateTotal(maritalValues);

                        const maritalChart = new Chart(document.getElementById('maritalChart'), {
                            type: 'doughnut',
                            data: {
                                labels: maritalLabels,
                                datasets: [{
                                    data: maritalValues,
                                    backgroundColor: [colors[0], colors[1]],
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
                                    animation:  {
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
                            `;
                            new bootstrap.Modal(document.getElementById('maritalDetailModal')).show();
                        });
                    }

                    // Masa Kerja (Bar Chart) - Perbaikan utama disini
                    if (document.getElementById('tenureChart')) {
                        // Mapping untuk label yang lebih deskriptif
                        const tenureLabelMap = {
                            'less_than_1': '<1 Tahun',
                            '1_to_3': '1-3 Tahun',
                            '3_to_5': '3-5 Tahun',
                            '5_to_10': '5-10 Tahun',
                            'more_than_10': '>10 Tahun'
                        };

                        // Ekstrak labels dan values dari tenureData
                        const tenureLabels = Object.keys(tenureData).map(key => tenureLabelMap[key] || key);
                        const tenureValues = Object.values(tenureData);

                        const tenureChart = new Chart(document.getElementById('tenureChart'), {
                            type: 'bar',
                            data: {
                                labels: tenureLabels,
                                datasets: [{
                                    label: 'Jumlah',
                                    data: tenureValues,
                                    backgroundColor: colors[0],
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
                    }

                    // Jabatan (Doughnut Chart) - Tampilkan SEMUA jabatan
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
                                    backgroundColor: colors.slice(0, positionLabels.length),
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
                                    animation:  {
                                        animateRotate: true,
                                        animateScale: true
                                    }
                                }
                            },
                            plugins: [ChartDataLabels]
                        });
                    }

                    // Pendidikan (Bar Chart) - Tampilkan SEMUA tingkat pendidikan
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
                                    backgroundColor: colors[0],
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

                    // Event listener untuk link "MORE" Jabatan
                    document.getElementById('positionMoreLink').addEventListener('click', function(e) {
                        e.preventDefault();
                        populateDetailTable(detailedPositionData, 'positionDetailBody');
                        new bootstrap.Modal(document.getElementById('positionDetailModal')).show();
                    });

                    // Event listener untuk link "MORE" Pendidikan
                    document.getElementById('educationMoreLink').addEventListener('click', function(e) {
                        e.preventDefault();
                        populateDetailTable(detailedEducationData, 'educationDetailBody');
                        new bootstrap.Modal(document.getElementById('educationDetailModal')).show();
                    });

                } catch (error) {
                    console.error('Error initializing charts:', error);
                    alert('Terjadi kesalahan saat memuat chart: ' + error.message);
                }
            });
        </script>
    @endpush
@endsection
