@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<!-- Welcome Section -->
<div class="flex-wrap gap-3 mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-1 fw-bold">Dashboard Admin</h4>
        <p class="mb-0 text-secondary">
            <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::now()->format('l, d F Y') }}
        </p>
    </div>
    <div>
        <span class="px-3 py-2 border badge bg-success bg-opacity-10 text-success border-success">
            <i class="bi bi-wifi me-1"></i> Sistem Online
        </span>
    </div>
</div>

<!-- Stats Cards Row -->
<div class="mb-4 row g-3">
    <!-- Total Guru -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="border shadow-sm card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="mb-1 text-secondary small text-uppercase fw-semibold">Total Guru</div>
                        <h2 class="mb-0 fw-bold">{{ $totalGuru ?? 0 }}</h2>
                        <div class="mt-2">
                            <span class="badge bg-success bg-opacity-10 text-success">
                                <i class="bi bi-person-plus me-1"></i> +2 bulan ini
                            </span>
                        </div>
                    </div>
                    <div class="p-3 rounded bg-primary bg-opacity-10">
                        <i class="bi bi-people fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Kelas -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="border shadow-sm card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="mb-1 text-secondary small text-uppercase fw-semibold">Total Kelas</div>
                        <h2 class="mb-0 fw-bold">{{ $totalKelas ?? 0 }}</h2>
                        <div class="mt-2">
                            <span class="badge bg-info bg-opacity-10 text-info">
                                <i class="bi bi-building me-1"></i> Aktif semua
                            </span>
                        </div>
                    </div>
                    <div class="p-3 rounded bg-info bg-opacity-10">
                        <i class="bi bi-door-open fs-2 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Mapel -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="border shadow-sm card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="mb-1 text-secondary small text-uppercase fw-semibold">Mata Pelajaran</div>
                        <h2 class="mb-0 fw-bold">{{ $totalMapel ?? 0 }}</h2>
                        <div class="mt-2">
                            <span class="badge bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-book me-1"></i> Kurikulum Merdeka
                            </span>
                        </div>
                    </div>
                    <div class="p-3 rounded bg-warning bg-opacity-10">
                        <i class="bi bi-journal-text fs-2 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Absensi Hari Ini -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="border shadow-sm card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="mb-1 text-secondary small text-uppercase fw-semibold">Absensi Hari Ini</div>
                        <h2 class="mb-0 fw-bold">{{ $absensiHariIni ?? 0 }}</h2>
                        <div class="mt-2">
                            <span class="badge bg-success bg-opacity-10 text-success">
                                <i class="bi bi-check-circle me-1"></i> Guru hadir
                            </span>
                        </div>
                    </div>
                    <div class="p-3 rounded bg-success bg-opacity-10">
                        <i class="bi bi-calendar-check fs-2 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Kehadiran -->
<div class="mb-4 row g-3">
    <div class="col-12 col-md-4">
        <div class="text-center border shadow-sm card h-100">
            <div class="card-body">
                <div class="p-3 mb-3 bg-success bg-opacity-10 rounded-circle d-inline-flex">
                    <i class="bi bi-check2-circle fs-2 text-success"></i>
                </div>
                <h2 class="mb-0 fw-bold">{{ $statistikBulanan['tepat_waktu'] ?? 0 }}</h2>
                <p class="mb-0 text-secondary">Tepat Waktu</p>
                <div class="mt-2 progress" style="height: 4px;">
                    <div class="progress-bar bg-success" style="width: 100%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="text-center border shadow-sm card h-100">
            <div class="card-body">
                <div class="p-3 mb-3 bg-warning bg-opacity-10 rounded-circle d-inline-flex">
                    <i class="bi bi-clock fs-2 text-warning"></i>
                </div>
                <h2 class="mb-0 fw-bold">{{ $statistikBulanan['terlambat'] ?? 0 }}</h2>
                <p class="mb-0 text-secondary">Terlambat</p>
                <div class="mt-2 progress" style="height: 4px;">
                    @php
                        $totalKehadiran = ($statistikBulanan['tepat_waktu'] ?? 0) + ($statistikBulanan['terlambat'] ?? 0);
                        $persenTerlambat = $totalKehadiran > 0 ? round(($statistikBulanan['terlambat'] / $totalKehadiran) * 100, 1) : 0;
                    @endphp
                    <div class="progress-bar bg-warning" style="width: {{ $persenTerlambat }}%"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="text-center border shadow-sm card h-100">
            <div class="card-body">
                <div class="p-3 mb-3 bg-danger bg-opacity-10 rounded-circle d-inline-flex">
                    <i class="bi bi-arrow-return-left fs-2 text-danger"></i>
                </div>
                <h2 class="mb-0 fw-bold">{{ $statistikBulanan['lebih_awal'] ?? 0 }}</h2>
                <p class="mb-0 text-secondary">Pulang Lebih Awal</p>
                <div class="mt-2 progress" style="height: 4px;">
                    @php
                        $persenPulangAwal = ($totalGuru ?? 1) > 0 ? round((($statistikBulanan['lebih_awal'] ?? 0) / ($totalGuru ?? 1)) * 100, 1) : 0;
                    @endphp
                    <div class="progress-bar bg-danger" style="width: {{ min($persenPulangAwal, 100) }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Kehadiran -->
<div class="mb-4 row g-3">
    <div class="col-12">
        <div class="border shadow-sm card">
            <div class="bg-white card-header">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-graph-up me-2"></i> Statistik Kehadiran Bulan Ini
                    <span class="badge bg-light text-secondary ms-2">{{ \Carbon\Carbon::now()->format('F Y') }}</span>
                </h6>
            </div>
            <div class="card-body">
                <canvas id="kehadiranChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Jadwal Hari Ini -->
<div class="mb-4 row g-3">
    <div class="col-12">
        <div class="border shadow-sm card">
            <div class="flex-wrap gap-2 bg-white card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-calendar-week me-2"></i> Jadwal Hari Ini ({{ \Carbon\Carbon::now()->format('l, d/m/Y') }})
                </h6>
                <a href="{{ route('admin.jadwal.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-arrow-right me-1"></i> Kelola Jadwal
                </a>
            </div>
            <div class="p-0 card-body">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle table-hover">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 100px;">Jam</th>
                                <th>Mata Pelajaran</th>
                                <th>Kelas</th>
                                <th>Guru</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($jadwalHariIni ?? [] as $j)
                            <tr>
                                <td class="text-center">
                                    <span class="px-3 py-2 border badge bg-light text-dark">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}
                                    </span>
                                    <i class="mx-1 bi bi-arrow-right text-secondary small"></i>
                                    <span class="px-3 py-2 border badge bg-light text-dark">
                                        {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                                    </span>
                                </td>
                                <td class="fw-semibold">{{ $j->mapel->nama_mapel }}<br><small class="text-secondary">KKM: {{ $j->mapel->kkm }}</small></td>
                                <td>{{ $j->kelas->nama_kelas }} - {{ $j->kelas->jurusan }}</td>
                                <td>{{ $j->guru->name }}<br><small class="text-secondary">{{ $j->guru->nip ?? '-' }}</small></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="py-5 text-center text-secondary">
                                    <i class="mb-2 bi bi-calendar-x fs-1 d-block"></i>
                                    <h6 class="fw-semibold">Tidak ada jadwal hari ini</h6>
                                    <p class="mb-0 small">Selamat beristirahat! 🎉</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity & System Info -->
<div class="row g-3">
    <div class="col-12 col-md-6">
        <div class="border shadow-sm card h-100">
            <div class="bg-white card-header">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-clock-history me-2"></i> Aktivitas Terbaru
                </h6>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="px-0 py-3 border-0 list-group-item">
                        <div class="gap-3 d-flex">
                            <div class="p-2 bg-success bg-opacity-10 rounded-circle" style="width: 40px; height: 40px;">
                                <i class="text-center bi bi-person-plus text-success d-block"></i>
                            </div>
                            <div>
                                <strong>Admin</strong> menambahkan guru baru
                                <br><small class="text-secondary">5 menit yang lalu</small>
                            </div>
                        </div>
                    </div>
                    <div class="px-0 py-3 border-0 list-group-item">
                        <div class="gap-3 d-flex">
                            <div class="p-2 bg-info bg-opacity-10 rounded-circle" style="width: 40px; height: 40px;">
                                <i class="text-center bi bi-calendar-check text-info d-block"></i>
                            </div>
                            <div>
                                <strong>Absensi</strong> telah diperbarui
                                <br><small class="text-secondary">1 jam yang lalu</small>
                            </div>
                        </div>
                    </div>
                    <div class="px-0 py-3 border-0 list-group-item">
                        <div class="gap-3 d-flex">
                            <div class="p-2 bg-warning bg-opacity-10 rounded-circle" style="width: 40px; height: 40px;">
                                <i class="text-center bi bi-building text-warning d-block"></i>
                            </div>
                            <div>
                                <strong>Kelas X IPA 1</strong> jadwal diperbarui
                                <br><small class="text-secondary">3 jam yang lalu</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="border shadow-sm card h-100">
            <div class="bg-white card-header">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-info-circle me-2"></i> Ringkasan Sistem
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="gap-3 p-3 rounded d-flex align-items-center bg-light">
                            <i class="bi bi-check-circle fs-3 text-success"></i>
                            <div>
                                <div class="fw-semibold">Absensi</div>
                                <small class="text-secondary">Sistem aktif</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="gap-3 p-3 rounded d-flex align-items-center bg-light">
                            <i class="bi bi-shield-check fs-3 text-primary"></i>
                            <div>
                                <div class="fw-semibold">Role Access</div>
                                <small class="text-secondary">RBAC aktif</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="gap-3 p-3 rounded d-flex align-items-center bg-light">
                            <i class="bi bi-clock-history fs-3 text-warning"></i>
                            <div>
                                <div class="fw-semibold">Monitoring</div>
                                <small class="text-secondary">Real-time</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="gap-3 p-3 rounded d-flex align-items-center bg-light">
                            <i class="bi bi-database fs-3 text-info"></i>
                            <div>
                                <div class="fw-semibold">Backup</div>
                                <small class="text-secondary">Otomatis</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('kehadiranChart').getContext('2d');
    var chartData = @json($chartData ?? []);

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
                        backgroundColor: 'rgba(40, 167, 69, 0.05)',
                        borderWidth: 2,
                        pointBackgroundColor: '#28a745',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Terlambat',
                        data: chartData.terlambat,
                        borderColor: '#ffc107',
                        backgroundColor: 'rgba(255, 193, 7, 0.05)',
                        borderWidth: 2,
                        pointBackgroundColor: '#ffc107',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { position: 'top', labels: { boxWidth: 12, usePointStyle: true } },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 }, grid: { color: 'rgba(0,0,0,0.05)' } },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endpush
