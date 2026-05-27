@extends('layouts.guru')

@section('title', 'Dashboard Guru')

@section('content')

<!-- Welcome Section -->
<div class="flex-wrap gap-3 mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-1 fw-bold">Dashboard Guru</h4>
        <p class="mb-0 text-muted">
            <i class="bi bi-person-circle me-1"></i> Selamat datang, {{ Auth::user()->name ?? 'Guru' }} 👋
        </p>
    </div>
    <div class="text-muted">
        <i class="bi bi-calendar3 me-1"></i> {{ Carbon\Carbon::now()->format('l, d F Y') }}
    </div>
</div>

<!-- Stats Cards Row -->
<div class="mb-4 row g-3 g-md-4">

    <!-- Kehadiran Bulan Ini -->
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="overflow-hidden border-0 shadow-sm card h-100 rounded-4">
            <div class="p-3 card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="mb-1 text-muted small text-uppercase fw-semibold">Kehadiran Bulan Ini</div>
                        <h2 class="mb-0 fw-bold">{{ $statistik['persen_kehadiran'] ?? 0 }}%</h2>
                        <div class="mt-2">
                            <span class="badge bg-success bg-opacity-10 text-success">
                                <i class="bi bi-person-check me-1"></i>
                                {{ $statistik['hadir'] ?? 0 }} Hadir / {{ $statistik['terlambat'] ?? 0 }} Terlambat
                            </span>
                        </div>
                    </div>
                    <div class="p-3 bg-primary bg-opacity-10 rounded-3">
                        <i class="bi bi-calendar-check fs-2 text-primary"></i>
                    </div>
                </div>
            </div>
            <div class="bg-primary" style="height: 3px;"></div>
        </div>
    </div>



    <!-- Status Absensi -->
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="overflow-hidden border-0 shadow-sm card h-100 rounded-4">
            <div class="p-3 card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="mb-1 text-muted small text-uppercase fw-semibold">Status Absensi</div>
                        <div class="mt-1">
                            @if(isset($absensiHariIni) && $absensiHariIni && $absensiHariIni->waktu_masuk)
                                <span class="px-3 py-2 badge bg-success fs-6 rounded-pill">
                                    <i class="bi bi-check-circle me-1"></i> ✓ Hadir
                                </span>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>
                                        Jam: {{ \Carbon\Carbon::parse($absensiHariIni->waktu_masuk)->format('H:i') }}
                                    </small>
                                </div>
                            @else
                                <span class="px-3 py-2 badge bg-warning fs-6 rounded-pill">
                                    <i class="bi bi-hourglass-split me-1"></i> ⏳ Belum
                                </span>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle me-1"></i> Silakan absen masuk
                                    </small>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="p-3 bg-success bg-opacity-10 rounded-3">
                        <i class="bi bi-person-check fs-2 text-success"></i>
                    </div>
                </div>
            </div>
            <div class="bg-success" style="height: 3px;"></div>
        </div>
    </div>

</div>

<!-- AKSI CEPAT -->
<div class="mb-4 row g-3">
    <div class="col-12">
        <div class="overflow-hidden border-0 shadow-sm card rounded-4">
            <div class="p-4 card-body">
                <h6 class="mb-3 fw-semibold">
                    <i class="bi bi-lightning-charge text-primary me-2"></i> Aksi Cepat
                </h6>
                <div class="flex-wrap gap-3 d-flex">
                    @if(!isset($absensiHariIni) || !$absensiHariIni || !$absensiHariIni->waktu_masuk)
                    <a href="{{ route('guru.absensi.masuk') }}" class="px-4 btn btn-success rounded-pill">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Absen Masuk
                    </a>
                    @endif

                    @if(isset($absensiHariIni) && $absensiHariIni && $absensiHariIni->waktu_masuk && !$absensiHariIni->waktu_pulang)
                    <a href="{{ route('guru.absensi.pulang') }}" class="px-4 btn btn-warning rounded-pill">
                        <i class="bi bi-box-arrow-right me-2"></i> Absen Pulang
                    </a>
                    @endif

                    @if(isset($jadwalHariIni) && $jadwalHariIni->count() > 0)
                    <a href="{{ route('guru.jadwal') }}" class="px-4 btn btn-outline-primary rounded-pill">
                        <i class="bi bi-calendar-week me-2"></i> Lihat Jadwal
                    </a>
                    @endif

                    <a href="{{ route('guru.absensi.index') }}" class="px-4 btn btn-outline-secondary rounded-pill">
                        <i class="bi bi-clock-history me-2"></i> Riwayat Absensi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<
<!-- Riwayat Absensi Terbaru -->
<div class="row g-3">
    <div class="col-12">
        <div class="overflow-hidden border-0 shadow-sm card rounded-4">
            <div class="py-3 bg-white border-0 card-header">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-clock-history text-primary me-2"></i> Riwayat Absensi Terbaru
                </h6>
            </div>
            <div class="p-0 card-body">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th>Tanggal</th>
                                <th class="text-center">Foto Masuk</th>
                                <th class="text-center">Jam Masuk</th>
                                <th class="text-center">Status Masuk</th>
                                <th class="text-center">Foto Pulang</th>
                                <th class="text-center">Jam Pulang</th>
                                <th class="text-center">Status Pulang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($riwayatAbsensi) && $riwayatAbsensi->count() > 0)
                                @foreach($riwayatAbsensi as $r)
                                <tr>
                                    <td class="fw-medium">{{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}</td>

                                    <!-- Foto Masuk -->
                                    <td class="text-center">
                                        @if($r->foto_masuk)
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#modalFoto"
                                               onclick="showFoto('{{ asset('storage/' . $r->foto_masuk) }}', 'Foto Masuk - {{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}')">
                                                <img src="{{ asset('storage/' . $r->foto_masuk) }}"
                                                     class="border rounded-circle"
                                                     width="40" height="40"
                                                     style="object-fit: cover; cursor: pointer;">
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="text-center">{{ $r->waktu_masuk ? \Carbon\Carbon::parse($r->waktu_masuk)->format('H:i:s') : '-' }}</td>

                                    <td class="text-center">
                                        @if($r->status_masuk == 'tepat_waktu')
                                            <span class="badge bg-success">Tepat Waktu</span>
                                        @elseif($r->status_masuk == 'terlambat')
                                            <span class="badge bg-warning">Terlambat</span>
                                        @else
                                            <span class="badge bg-secondary">Belum</span>
                                        @endif
                                    </td>

                                    <!-- Foto Pulang -->
                                    <td class="text-center">
                                        @if($r->foto_pulang)
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#modalFoto"
                                               onclick="showFoto('{{ asset('storage/' . $r->foto_pulang) }}', 'Foto Pulang - {{ \Carbon\Carbon::parse($r->tanggal)->format('d/m/Y') }}')">
                                                <img src="{{ asset('storage/' . $r->foto_pulang) }}"
                                                     class="border rounded-circle"
                                                     width="40" height="40"
                                                     style="object-fit: cover; cursor: pointer;">
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="text-center">{{ $r->waktu_pulang ? \Carbon\Carbon::parse($r->waktu_pulang)->format('H:i:s') : '-' }}</td>

                                    <td class="text-center">
                                        @if($r->status_pulang == 'tepat_waktu')
                                            <span class="badge bg-success">Tepat Waktu</span>
                                        @elseif($r->status_pulang == 'lebih_awal')
                                            <span class="badge bg-danger">Lebih Awal</span>
                                        @else
                                            <span class="badge bg-secondary">Belum</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="py-5 text-center text-muted">
                                        <i class="mb-3 opacity-50 bi bi-journal-bookmark-fill fs-1 d-block text-secondary"></i>
                                        <h6 class="fw-semibold">Belum ada riwayat absensi</h6>
                                        <p class="mb-0 small">Silakan lakukan absen terlebih dahulu</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk perbesar foto -->
<div class="modal fade" id="modalFoto" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="text-white modal-header bg-primary">
                <h5 class="modal-title" id="modalFotoTitle">Foto Absensi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="text-center modal-body">
                <img id="modalFotoImg" src="" class="rounded img-fluid" style="max-height: 500px;">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function showFoto(url, title) {
    document.getElementById('modalFotoTitle').innerText = title;
    document.getElementById('modalFotoImg').src = url;
}
</script>

@endsection
