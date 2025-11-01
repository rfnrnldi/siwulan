@extends('admin.dashboard')
@section('content')
    <div class="container-xxl">

        <div class="py-3 d-flex align-items-sm-center flex-sm-row flex-column">
            <div class="flex-grow-1">
                <h4 class="fs-18 fw-semibold m-0">Dashboard Transportasi</h4>
                <p class="text-muted mb-0">Ringkasan layanan transportasi publik</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex align-items-center">
                            <div class="border border-dark rounded-2 me-2 widget-icons-sections">
                                <i data-feather="pie-chart" class="widgets-icons"></i>
                            </div>
                            <h5 class="card-title mb-0">SIWULAN</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-2 col-sm-4 col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-primary">{{ $statistics['akap']['total'] }}</h4>
                                    <p class="text-muted mb-0">Layanan AKAP</p>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-success">{{ $statistics['akdp']['total'] }}</h4>
                                    <p class="text-muted mb-0">Layanan AKDP</p>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-warning">{{ $statistics['angkot']['total'] }}</h4>
                                    <p class="text-muted mb-0">Layanan Angkot</p>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-info">{{ $statistics['brt']['total'] }}</h4>
                                    <p class="text-muted mb-0">Layanan BRT</p>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6 mb-3">
                                <div class="border-end">
                                    <h4 class="text-danger">{{ $statistics['shuttle']['total'] }}</h4>
                                    <p class="text-muted mb-0">Layanan Shuttle</p>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4 col-6 mb-3">
                                <h4 class="text-dark">{{ $totalServices }}</h4>
                                <p class="text-muted mb-0">Total Layanan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Terbaru dari Setiap Layanan -->
        @foreach ($statistics as $key => $service)
            @if ($service['recent']->count() > 0)
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="border border-{{ $service['color'] }} rounded-2 me-2 widget-icons-sections">
                                            <i data-feather="{{ $service['icon'] }}"
                                                class="widgets-icons text-{{ $service['color'] }}"></i>
                                        </div>
                                        <h5 class="card-title mb-0">{{ $service['title'] }} Terbaru</h5>
                                    </div>
                                    <a href="{{ route($key . '.index') }}" class="btn btn-sm btn-{{ $service['color'] }}">
                                        Lihat Semua
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    @foreach ($service['recent']->take(4) as $item)
                                        <div class="col-xl-3 col-lg-4 col-md-6">
                                            <div class="border rounded p-3 h-100 bg-light">
                                                @if ($key === 'akap' || $key === 'akdp')
                                                    <h6 class="text-{{ $service['color'] }} mb-2">
                                                        {{ $item->nama_po ?? 'N/A' }}</h6>
                                                    <p class="text-muted mb-2 small">{{ $item->tujuan ?? 'N/A' }}</p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small class="text-success fw-bold">Rp
                                                            {{ number_format($item->tarif ?? 0, 0, ',', '.') }}</small>
                                                        <small class="text-muted">{{ $item->kelas_bus ?? 'N/A' }}</small>
                                                    </div>
                                                @elseif($key === 'angkot')
                                                    <h6 class="text-{{ $service['color'] }} mb-2">
                                                        {{ $item->kode_trayek ?? 'N/A' }}</h6>
                                                    <p class="text-muted mb-2 small">
                                                        {{ Str::limit($item->jalur_trayek ?? 'N/A', 40) }}</p>
                                                    <small class="text-info fw-bold">{{ $item->jumlah_angkot ?? 0 }}
                                                        Unit</small>
                                                @elseif($key === 'brt')
                                                    <h6 class="text-{{ $service['color'] }} mb-2">
                                                        {{ $item->nama_jalan ?? 'N/A' }}</h6>
                                                    <p class="text-muted mb-2 small">
                                                        {{ $item->lokasi_pemberhentian_bus ?? 'N/A' }}</p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small
                                                            class="text-warning fw-bold">{{ $item->jadwal->count() ?? 0 }}
                                                            Jadwal</small>
                                                        <small
                                                            class="text-muted">{{ $item->jenis_prasarana ?? 'N/A' }}</small>
                                                    </div>
                                                @elseif($key === 'shuttle')
                                                    <h6 class="text-{{ $service['color'] }} mb-2">
                                                        {{ $item->nama_shuttle ?? 'N/A' }}</h6>
                                                    <p class="text-muted mb-2 small">{{ $item->tujuan ?? 'N/A' }}</p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <small class="text-success fw-bold">Rp
                                                            {{ number_format($item->harga_tiket ?? 0, 0, ',', '.') }}</small>
                                                        <small
                                                            class="text-muted">{{ $item->waktu_keberangkatan ?? 'N/A' }}</small>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach

        <!-- Summary Card -->
    </div>

    <!-- Chart.js Script langsung di sini -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Tunggu halaman selesai load
        window.addEventListener('load', function() {
            // Chart.js Line Chart
            const ctx = document.getElementById('transportation-chart');
            if (ctx) {
                console.log('Canvas element found, creating chart...');

                const chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                        datasets: [{
                            label: 'AKAP',
                            data: [50, 55, 57, 56, 61, {{ $statistics['akap']['total'] }}],
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13, 110, 253, 0.1)',
                            borderWidth: 3,
                            fill: false,
                            tension: 0.4,
                            pointBackgroundColor: '#0d6efd',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 5
                        }, {
                            label: 'AKDP',
                            data: [10, 12, 13, 14, 16, {{ $statistics['akdp']['total'] }}],
                            borderColor: '#198754',
                            backgroundColor: 'rgba(25, 135, 84, 0.1)',
                            borderWidth: 3,
                            fill: false,
                            tension: 0.4,
                            pointBackgroundColor: '#198754',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 5
                        }, {
                            label: 'Angkot',
                            data: [5, 6, 7, 7, 8, {{ $statistics['angkot']['total'] }}],
                            borderColor: '#ffc107',
                            backgroundColor: 'rgba(255, 193, 7, 0.1)',
                            borderWidth: 3,
                            fill: false,
                            tension: 0.4,
                            pointBackgroundColor: '#ffc107',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 5
                        }, {
                            label: 'BRT Halte',
                            data: [30, 35, 38, 40, 42, {{ $statistics['brt']['total'] }}],
                            borderColor: '#0dcaf0',
                            backgroundColor: 'rgba(13, 202, 240, 0.1)',
                            borderWidth: 3,
                            fill: false,
                            tension: 0.4,
                            pointBackgroundColor: '#0dcaf0',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 5
                        }, {
                            label: 'Shuttle',
                            data: [3, 4, 5, 6, 7, {{ $statistics['shuttle']['total'] }}],
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.1)',
                            borderWidth: 3,
                            fill: false,
                            tension: 0.4,
                            pointBackgroundColor: '#dc3545',
                            pointBorderColor: '#fff',
                            pointBorderWidth: 2,
                            pointRadius: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        aspectRatio: 2,
                        plugins: {
                            title: {
                                display: false
                            },
                            legend: {
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    padding: 15,
                                    font: {
                                        size: 12
                                    }
                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                titleColor: '#fff',
                                bodyColor: '#fff',
                                borderColor: '#ddd',
                                borderWidth: 1,
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' + context.parsed.y +
                                            ' layanan';
                                    }
                                }
                            }
                        },
                        interaction: {
                            mode: 'nearest',
                            axis: 'x',
                            intersect: false
                        },
                        scales: {
                            x: {
                                display: true,
                                title: {
                                    display: true,
                                    text: 'Periode (Bulan)',
                                    font: {
                                        size: 13,
                                        weight: 'bold'
                                    }
                                },
                                grid: {
                                    display: true,
                                    color: 'rgba(0, 0, 0, 0.1)'
                                }
                            },
                            y: {
                                display: true,
                                title: {
                                    display: true,
                                    text: 'Jumlah Layanan',
                                    font: {
                                        size: 13,
                                        weight: 'bold'
                                    }
                                },
                                grid: {
                                    display: true,
                                    color: 'rgba(0, 0, 0, 0.1)'
                                },
                                beginAtZero: true
                            }
                        }
                    }
                });

                console.log('Chart created successfully!');
            } else {
                console.error('Canvas element not found!');
            }
        });
    </script>
@endsection
