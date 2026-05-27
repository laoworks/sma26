@extends('layouts.guru')

@section('title', 'Riwayat Absensi')

@section('content')

@if(session('swal_error'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: '⚠️ Gagal',
            html: '{{ session('swal_error') }}',
            confirmButtonColor: '#d33',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

@if(session('swal_success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: '✅ Berhasil',
            html: '{{ session('swal_success') }}',
            confirmButtonColor: '#28a745',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif

<div class="flex-wrap gap-2 mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h4 class="mb-0">Riwayat Absensi</h4>
        <p class="mt-1 mb-0 small text-muted">Riwayat absensi Anda</p>
    </div>
    <div class="gap-2 d-flex">
        <a href="{{ route('guru.absensi.masuk') }}" class="btn btn-success">
            <i class="bi bi-box-arrow-in-right me-1"></i> Absen Masuk
        </a>
        <a href="{{ route('guru.absensi.pulang') }}" class="btn btn-warning">
            <i class="bi bi-box-arrow-right me-1"></i> Absen Pulang
        </a>
    </div>
</div>

<div class="border-0 shadow-sm card rounded-4">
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
                    @forelse($absensi as $a)
                    <tr>
                        <td class="fw-medium">{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>

                        <!-- Foto Masuk -->
                        <td class="text-center">
                            @if($a->foto_masuk)
                                <a href="#" data-bs-toggle="modal" data-bs-target="#modalFoto"
                                   onclick="showFoto('{{ asset('storage/' . $a->foto_masuk) }}', 'Foto Masuk - {{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}')">
                                    <img src="{{ asset('storage/' . $a->foto_masuk) }}"
                                         class="border rounded-circle"
                                         width="40" height="40"
                                         style="object-fit: cover; cursor: pointer;"
                                         alt="Foto Masuk">
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <!-- Jam Masuk -->
                        <td class="text-center">{{ $a->waktu_masuk ? \Carbon\Carbon::parse($a->waktu_masuk)->format('H:i:s') : '-' }}</td>

                        <!-- Status Masuk -->
                        <td class="text-center">
                            @if($a->status_masuk == 'tepat_waktu')
                                <span class="badge bg-success">Tepat Waktu</span>
                            @elseif($a->status_masuk == 'terlambat')
                                <span class="badge bg-warning">Terlambat</span>
                            @else
                                <span class="badge bg-secondary">Belum</span>
                            @endif
                        </td>

                        <!-- Foto Pulang -->
                        <td class="text-center">
                            @if($a->foto_pulang)
                                <a href="#" data-bs-toggle="modal" data-bs-target="#modalFoto"
                                   onclick="showFoto('{{ asset('storage/' . $a->foto_pulang) }}', 'Foto Pulang - {{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}')">
                                    <img src="{{ asset('storage/' . $a->foto_pulang) }}"
                                         class="border rounded-circle"
                                         width="40" height="40"
                                         style="object-fit: cover; cursor: pointer;"
                                         alt="Foto Pulang">
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <!-- Jam Pulang -->
                        <td class="text-center">{{ $a->waktu_pulang ? \Carbon\Carbon::parse($a->waktu_pulang)->format('H:i:s') : '-' }}</td>

                        <!-- Status Pulang -->
                        <td class="text-center">
                            @if($a->status_pulang == 'tepat_waktu')
                                <span class="badge bg-success">Tepat Waktu</span>
                            @elseif($a->status_pulang == 'lebih_awal')
                                <span class="badge bg-danger">Lebih Awal</span>
                            @else
                                <span class="badge bg-secondary">Belum</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-5 text-center text-muted">
                            <i class="mb-2 bi bi-journal-bookmark-fill fa-3x d-block"></i>
                            Belum ada riwayat absensi
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- PAGINATION DENGAN BOOTSTRAP 5 -->
<div class="flex-wrap gap-2 mt-4 d-flex justify-content-between align-items-center">
    <div class="text-muted small">
        Menampilkan {{ $absensi->firstItem() ?? 0 }} sampai {{ $absensi->lastItem() ?? 0 }} dari {{ $absensi->total() ?? 0 }} data
    </div>
    <div>
        @if ($absensi->hasPages())
            <nav aria-label="Page navigation">
                <ul class="mb-0 pagination pagination-sm">
                    {{-- Previous Page Link --}}
                    @if ($absensi->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link"><i class="bi bi-chevron-left"></i> Sebelumnya</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $absensi->previousPageUrl() }}" rel="prev">
                                <i class="bi bi-chevron-left"></i> Sebelumnya
                            </a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($absensi->links()->elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $absensi->currentPage())
                                    <li class="page-item active" aria-current="page">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($absensi->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $absensi->nextPageUrl() }}" rel="next">
                                Selanjutnya <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">Selanjutnya <i class="bi bi-chevron-right"></i></span>
                        </li>
                    @endif
                </ul>
            </nav>
        @endif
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
