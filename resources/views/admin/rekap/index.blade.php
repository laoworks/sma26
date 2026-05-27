@extends('layouts.admin')

@section('title', 'Rekap Absensi')

@section('content')

<div class="gap-3 mb-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center">
    <div>
        <h4 class="mb-0">Rekap Absensi</h4>
        <p class="mt-1 mb-0 text-muted small">Laporan kehadiran guru</p>
    </div>
    <div class="gap-2 d-flex">
        <a href="{{ route('admin.rekap.export', request()->query()) }}" class="btn btn-success">
            <i class="fas fa-file-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('admin.rekap.print', request()->query()) }}" class="text-white btn btn-info" target="_blank">
            <i class="fas fa-print me-1"></i> Print
        </a>
    </div>
</div>

<!-- Filter -->
<div class="mb-4 border-0 shadow-sm card rounded-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Bulan</label>
                <select name="bulan" class="form-select">
                    @for($i = 1; $i <= 12; $i++)
                    @php
                        $date = \Carbon\Carbon::createFromDate(null, $i, 1);
                    @endphp
                    <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                        {{ $date->format('F') }}
                    </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Tahun</label>
                <select name="tahun" class="form-select">
                    @for($i = date('Y'); $i >= date('Y')-5; $i--)
                    <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Guru</label>
                <select name="guru_id" class="form-select">
                    <option value="">Semua Guru</option>
                    @foreach($guru as $g)
                    <option value="{{ $g->id }}" {{ $guru_id == $g->id ? 'selected' : '' }}>
                        {{ $g->name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Statistik Cards -->
<div class="mb-4 row g-3">
    @if($guru_id)
    <div class="col-md-3">
        <div class="border-0 shadow-sm card h-100">
            <div class="card-body">
                <h6 class="mb-2 text-muted">Total Hari</h6>
                <h2 class="mb-0 fw-bold">{{ $statistik['total_hari'] ?? 0 }}</h2>
                <small class="text-muted">Hari kerja</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="border-0 shadow-sm card h-100">
            <div class="card-body">
                <h6 class="mb-2 text-muted">Hadir</h6>
                <h2 class="mb-0 fw-bold text-success">{{ $statistik['hadir'] ?? 0 }}</h2>
                <small class="text-muted">{{ $statistik['persen_kehadiran'] ?? 0 }}% kehadiran</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="border-0 shadow-sm card h-100">
            <div class="card-body">
                <h6 class="mb-2 text-muted">Terlambat</h6>
                <h2 class="mb-0 fw-bold text-warning">{{ $statistik['terlambat'] ?? 0 }}</h2>
                <small class="text-muted">Kali terlambat</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="border-0 shadow-sm card h-100">
            <div class="card-body">
                <h6 class="mb-2 text-muted">Pulang Lebih Awal</h6>
                <h2 class="mb-0 fw-bold text-danger">{{ $statistik['pulang_awal'] ?? 0 }}</h2>
                <small class="text-muted">Kali pulang lebih awal</small>
            </div>
        </div>
    </div>
    @else
    <div class="col-md-3">
        <div class="border-0 shadow-sm card h-100">
            <div class="card-body">
                <h6 class="mb-2 text-muted">Total Guru</h6>
                <h2 class="mb-0 fw-bold">{{ $statistik['total_guru'] ?? 0 }}</h2>
                <small class="text-muted">Guru terdaftar</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="border-0 shadow-sm card h-100">
            <div class="card-body">
                <h6 class="mb-2 text-muted">Hadir</h6>
                <h2 class="mb-0 fw-bold text-success">{{ $statistik['guru_hadir'] ?? 0 }}</h2>
                <small class="text-muted">{{ $statistik['persen_kehadiran'] ?? 0 }}% kehadiran</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="border-0 shadow-sm card h-100">
            <div class="card-body">
                <h6 class="mb-2 text-muted">Terlambat</h6>
                <h2 class="mb-0 fw-bold text-warning">{{ $statistik['guru_terlambat'] ?? 0 }}</h2>
                <small class="text-muted">Guru terlambat</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="border-0 shadow-sm card h-100">
            <div class="card-body">
                <h6 class="mb-2 text-muted">Belum Absen</h6>
                <h2 class="mb-0 fw-bold text-secondary">{{ $statistik['guru_belum_absen'] ?? 0 }}</h2>
                <small class="text-muted">Belum absen masuk</small>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Chart Section -->
<div class="mb-4 border-0 shadow-sm card rounded-4">
    <div class="py-3 bg-white card-header">
        <h6 class="mb-0 fw-semibold"><i class="fas fa-chart-line me-2"></i> Grafik Kehadiran</h6>
    </div>
    <div class="card-body">
        <canvas id="kehadiranChart" height="100"></canvas>
    </div>
</div>

<!-- Tabel Data -->
<div class="overflow-hidden border-0 shadow-sm card rounded-4">
    <div class="py-3 bg-white card-header">
        <div class="flex-wrap gap-2 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-semibold"><i class="fas fa-table me-2"></i> Detail Absensi</h6>
            <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari nama atau NIP..." style="width: 250px;">
        </div>
    </div>
    <div class="p-0 card-body">
        <div class="table-responsive">
            <table class="table mb-0 align-middle table-bordered table-hover w-100" id="tableRekap">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th class="text-center" style="width: 100px;">Tanggal</th>
                        <th style="min-width: 180px;">Nama Guru</th>
                        <th class="text-center" style="width: 120px;">NIP</th>
                        <th class="text-center" style="width: 100px;">Jam Masuk</th>
                        <th class="text-center" style="width: 120px;">Status Masuk</th>
                        <th class="text-center" style="width: 100px;">Jam Pulang</th>
                        <th class="text-center" style="width: 120px;">Status Pulang</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensi as $index => $a)
                    <tr>
                        <td class="text-center fw-bold">{{ $index + $absensi->firstItem() }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>
                        <td>
                            @if($a->user)
                                <span class="fw-semibold">{{ $a->user->name }}</span>
                            @else
                                <span class="text-danger">User tidak ditemukan (ID: {{ $a->user_id }})</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $a->user->nip ?? '-' }}</td>
                        <td class="text-center">
                            <span class="px-3 py-2 border badge bg-light text-dark">
                                <i class="fas fa-clock text-primary me-1"></i>
                                {{ $a->waktu_masuk ? \Carbon\Carbon::parse($a->waktu_masuk)->format('H:i:s') : '-' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($a->status_masuk == 'tepat_waktu')
                                <span class="px-3 py-2 text-white badge bg-success rounded-pill">
                                    <i class="fas fa-check-circle me-1"></i> Tepat Waktu
                                </span>
                            @elseif($a->status_masuk == 'terlambat')
                                <span class="px-3 py-2 badge bg-warning text-dark rounded-pill">
                                    <i class="fas fa-clock me-1"></i> Terlambat
                                </span>
                            @else
                                <span class="px-3 py-2 text-white badge bg-secondary rounded-pill">
                                    <i class="fas fa-minus-circle me-1"></i> Belum Absen
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="px-3 py-2 border badge bg-light text-dark">
                                <i class="fas fa-clock text-primary me-1"></i>
                                {{ $a->waktu_pulang ? \Carbon\Carbon::parse($a->waktu_pulang)->format('H:i:s') : '-' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($a->status_pulang == 'tepat_waktu')
                                <span class="px-3 py-2 text-white badge bg-success rounded-pill">
                                    <i class="fas fa-check-circle me-1"></i> Tepat Waktu
                                </span>
                            @elseif($a->status_pulang == 'lebih_awal')
                                <span class="px-3 py-2 text-white badge bg-danger rounded-pill">
                                    <i class="fas fa-arrow-left me-1"></i> Lebih Awal
                                </span>
                            @else
                                <span class="px-3 py-2 text-white badge bg-secondary rounded-pill">
                                    <i class="fas fa-minus-circle me-1"></i> Belum Pulang
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="py-5 text-center">
                            <i class="mb-3 opacity-50 fas fa-chart-line fa-4x d-block text-secondary"></i>
                            <h6 class="mb-0 text-secondary">Tidak ada data absensi</h6>
                            <p class="mt-1 text-muted small">Tidak ditemukan data absensi pada periode yang dipilih</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- PAGINATION dengan nomor halaman 1 2 3 ... 35 -->
@if(method_exists($absensi, 'links') && $absensi->hasPages())
<div class="flex-wrap gap-3 mt-4 d-flex justify-content-between align-items-center">
    <div class="text-muted small">
        <i class="fas fa-database me-1"></i>
        Menampilkan {{ $absensi->firstItem() }} sampai {{ $absensi->lastItem() }} dari {{ $absensi->total() }} data
    </div>
    <div>
        <nav aria-label="Page navigation">
            <ul class="mb-0 pagination pagination-sm">
                {{-- Previous Page Link --}}
                @if ($absensi->onFirstPage())
                    <li class="page-item disabled">
                        <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $absensi->previousPageUrl() }}" rel="prev">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                @endif

                {{-- Pagination Elements (1 2 3 ... 35) --}}
                @php
                    $currentPage = $absensi->currentPage();
                    $lastPage = $absensi->lastPage();
                    $start = max(1, $currentPage - 2);
                    $end = min($lastPage, $currentPage + 2);

                    if ($start > 1) {
                        echo '<li class="page-item"><a class="page-link" href="' . $absensi->url(1) . '">1</a></li>';
                        if ($start > 2) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                    }

                    for ($i = $start; $i <= $end; $i++) {
                        if ($i == $currentPage) {
                            echo '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
                        } else {
                            echo '<li class="page-item"><a class="page-link" href="' . $absensi->url($i) . '">' . $i . '</a></li>';
                        }
                    }

                    if ($end < $lastPage) {
                        if ($end < $lastPage - 1) {
                            echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
                        }
                        echo '<li class="page-item"><a class="page-link" href="' . $absensi->url($lastPage) . '">' . $lastPage . '</a></li>';
                    }
                @endphp

                {{-- Next Page Link --}}
                @if ($absensi->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $absensi->nextPageUrl() }}" rel="next">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                @else
                    <li class="page-item disabled">
                        <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
</div>
@endif

<script>
// Search/filter tabel sederhana
document.getElementById('searchInput')?.addEventListener('keyup', function() {
    var searchText = this.value.toLowerCase();
    var rows = document.querySelectorAll('#tableRekap tbody tr');

    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        if (text.includes(searchText)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    var ctx = document.getElementById('kehadiranChart');

    if (ctx) {
        var chartData = @json($chartData);

        if (chartData.labels && chartData.labels.length > 0) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.labels,
                    datasets: [
                        {
                            label: 'Tepat Waktu',
                            data: chartData.tepat_waktu,
                            borderColor: '#28a745',
                            backgroundColor: 'rgba(40, 167, 69, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Terlambat',
                            data: chartData.terlambat,
                            borderColor: '#ffc107',
                            backgroundColor: 'rgba(255, 193, 7, 0.1)',
                            tension: 0.4,
                            fill: true,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                boxWidth: 12,
                                usePointStyle: true
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1,
                                precision: 0
                            }
                        }
                    }
                }
            });
        }
    }
});
</script>
@endpush
