@extends('layouts.admin')

@section('title', 'Data Absensi')

@section('content')

<div class="gap-3 mb-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center">
    <div>
        <h4 class="mb-0">Data Absensi</h4>
        <p class="mt-1 mb-0 text-muted small">Kelola absensi guru</p>
    </div>
    <div class="gap-2 d-flex">
        <a href="{{ route('admin.absensi.masuk') }}" class="btn btn-success">
            <i class="fas fa-camera me-1"></i> Absen Masuk
        </a>
        <a href="{{ route('admin.absensi.pulang') }}" class="btn btn-warning">
            <i class="fas fa-camera me-1"></i> Absen Pulang
        </a>
        <button class="btn btn-primary btnTambah">
            <i class="fas fa-plus me-1"></i> Tambah Manual
        </button>
    </div>
</div>

<div class="overflow-hidden border-0 shadow-sm card rounded-4">
    <div class="py-3 bg-white card-header">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <label class="form-label small fw-semibold">Filter Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" onchange="this.form.submit()">
            </div>
        </form>
    </div>
    <div class="p-0 card-body">
        <div class="table-responsive">
            <table class="table mb-0 align-middle table-bordered table-hover w-100" id="tableAbsensi">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th style="min-width: 180px;">Guru</th>
                        <th class="text-center" style="width: 100px;">Tanggal</th>
                        <th class="text-center" style="width: 80px;">Foto Masuk</th>
                        <th class="text-center" style="width: 110px;">Jam Masuk</th>
                        <th class="text-center" style="width: 120px;">Status Masuk</th>
                        <th class="text-center" style="width: 80px;">Foto Pulang</th>
                        <th class="text-center" style="width: 110px;">Jam Pulang</th>
                        <th class="text-center" style="width: 120px;">Status Pulang</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensi as $index => $a)
                    <tr>
                        <td class="text-center fw-bold">{{ $index + $absensi->firstItem() }}</td>

                        <td>
                            <div class="fw-semibold">{{ $a->user->name ?? 'User Tidak Ditemukan' }}</div>
                            <small class="text-muted">{{ $a->user->nip ?? '-' }}</small>
                        </td>

                        <td class="text-center">{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>

                        <td class="text-center">
                            @if($a->foto_masuk)
                                <a href="#" data-bs-toggle="modal" data-bs-target="#modalFoto"
                                   onclick="showFoto('{{ asset('storage/' . $a->foto_masuk) }}', 'Foto Masuk - {{ $a->user->name ?? 'Unknown' }}')">
                                    <img src="{{ asset('storage/' . $a->foto_masuk) }}"
                                         class="border rounded-circle"
                                         width="40" height="40"
                                         style="object-fit: cover; cursor: pointer;">
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td class="text-center">
                            <span class="px-3 py-2 border badge bg-light text-dark">
                                <i class="fas fa-clock text-primary me-1"></i>
                                {{ $a->waktu_masuk ? \Carbon\Carbon::parse($a->waktu_masuk)->format('H:i:s') : '-' }}
                            </span>
                        </td>

                        <td class="text-center">
                            @if($a->status_masuk == 'tepat_waktu')
                                <span class="px-3 py-2 text-white badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i> Tepat Waktu
                                </span>
                            @elseif($a->status_masuk == 'terlambat')
                                <span class="px-3 py-2 badge bg-warning text-dark">
                                    <i class="fas fa-clock me-1"></i> Terlambat
                                </span>
                            @else
                                <span class="px-3 py-2 text-white badge bg-secondary">
                                    <i class="fas fa-minus-circle me-1"></i> Belum
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            @if($a->foto_pulang)
                                <a href="#" data-bs-toggle="modal" data-bs-target="#modalFoto"
                                   onclick="showFoto('{{ asset('storage/' . $a->foto_pulang) }}', 'Foto Pulang - {{ $a->user->name ?? 'Unknown' }}')">
                                    <img src="{{ asset('storage/' . $a->foto_pulang) }}"
                                         class="border rounded-circle"
                                         width="40" height="40"
                                         style="object-fit: cover; cursor: pointer;">
                                </a>
                            @else
                                <span class="text-muted">-</span>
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
                                <span class="px-3 py-2 text-white badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i> Tepat Waktu
                                </span>
                            @elseif($a->status_pulang == 'lebih_awal')
                                <span class="px-3 py-2 text-white badge bg-danger">
                                    <i class="fas fa-arrow-left me-1"></i> Lebih Awal
                                </span>
                            @else
                                <span class="px-3 py-2 text-white badge bg-secondary">
                                    <i class="fas fa-minus-circle me-1"></i> Belum
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <div class="gap-2 d-flex justify-content-center">
                                <button class="btn btn-sm btn-outline-primary btnEdit" data-id="{{ $a->id }}" title="Edit">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </button>
                                <button class="btn btn-sm btn-outline-danger btnDelete" data-id="{{ $a->id }}" title="Hapus">
                                    <i class="fas fa-trash me-1"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="py-5 text-center">
                            <i class="mb-3 opacity-50 fas fa-calendar-alt fa-4x d-block text-secondary"></i>
                            <h6 class="mb-0 text-secondary">Belum ada data absensi</h6>
                            <p class="mt-1 text-muted small">Belum ada data absensi pada tanggal yang dipilih</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Form Manual -->
<div class="modal fade" id="modalAbsensi" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="border-0 shadow-lg modal-content rounded-4">
            <div class="text-white modal-header bg-primary rounded-top-4">
                <h5 class="modal-title" id="modalTitle">Tambah Absensi Manual</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formAbsensi">
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Guru <span class="text-danger">*</span></label>
                        <select class="form-select" id="user_id" name="user_id" required>
                            <option value="">Pilih Guru</option>
                            @foreach($guru as $g)
                            <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->nip ?? '-' }})</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label fw-semibold">Jam Masuk</label>
                            <input type="time" class="form-control" id="waktu_masuk" name="waktu_masuk">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label fw-semibold">Status Masuk</label>
                            <select class="form-select" id="status_masuk" name="status_masuk">
                                <option value="">Pilih Status</option>
                                <option value="tepat_waktu">Tepat Waktu</option>
                                <option value="terlambat">Terlambat</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label fw-semibold">Jam Pulang</label>
                            <input type="time" class="form-control" id="waktu_pulang" name="waktu_pulang">
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label fw-semibold">Status Pulang</label>
                            <select class="form-select" id="status_pulang" name="status_pulang">
                                <option value="">Pilih Status</option>
                                <option value="tepat_waktu">Tepat Waktu</option>
                                <option value="lebih_awal">Lebih Awal</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="save">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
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

<!-- PAGINATION -->
<div class="flex-wrap gap-3 mt-4 d-flex justify-content-between align-items-center">
    <div class="text-muted small">
        <i class="fas fa-database me-1"></i>
        Menampilkan {{ $absensi->firstItem() }} sampai {{ $absensi->lastItem() }} dari {{ $absensi->total() }} data
    </div>
    <div>
        {{ $absensi->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection

@push('scripts')
<script>
function showFoto(url, title) {
    document.getElementById('modalFotoTitle').innerText = title;
    document.getElementById('modalFotoImg').src = url;
}

$(document).ready(function() {
    @if(session('swal_error'))
    Swal.fire({
        icon: 'error',
        title: '⚠️ Gagal Absen',
        html: `{{ session('swal_error') }}`,
        confirmButtonColor: '#d33',
        confirmButtonText: 'OK'
    });
    @endif

    @if(session('swal_success'))
    Swal.fire({
        icon: 'success',
        title: '✅ Berhasil',
        html: `{{ session('swal_success') }}`,
        confirmButtonColor: '#28a745',
        confirmButtonText: 'OK'
    });
    @endif

    // DataTable hanya untuk searching, tanpa pagination
    var table = $('#tableAbsensi').DataTable({
        paging: false,
        searching: true,
        ordering: true,
        info: false,
        responsive: true,
        language: {
            "search": "Cari:",
            "zeroRecords": "Tidak ada data yang cocok",
            "emptyTable": "Tidak ada data yang tersedia"
        },
        columnDefs: [
            { orderable: false, targets: [0, 3, 6, 9] },
            { className: 'text-center', targets: [0, 2, 3, 4, 5, 6, 7, 8, 9] }
        ]
    });

    var modal = new bootstrap.Modal('#modalAbsensi');
    var isSubmitting = false;

    function resetForm() {
        $('#formAbsensi')[0].reset();
        $('#id').val('');
        $('#modalTitle').text('Tambah Absensi Manual');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
    }

    $('.btnTambah').click(function() {
        resetForm();
        modal.show();
    });

    $(document).on('click', '.btnEdit', function() {
        var id = $(this).data('id');
        Swal.fire({ title: 'Memuat data...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        $.ajax({
            url: '/admin/absensi/show/' + id,
            method: 'GET',
            success: function(data) {
                Swal.close();
                resetForm();
                $('#id').val(data.id);
                $('#user_id').val(data.user_id);
                $('#tanggal').val(data.tanggal);
                $('#waktu_masuk').val(data.waktu_masuk ? data.waktu_masuk.substring(0, 5) : '');
                $('#waktu_pulang').val(data.waktu_pulang ? data.waktu_pulang.substring(0, 5) : '');
                $('#status_masuk').val(data.status_masuk);
                $('#status_pulang').val(data.status_pulang);
                $('#modalTitle').text('Edit Absensi');
                modal.show();
            },
            error: function() {
                Swal.close();
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat data' });
            }
        });
    });

    $('#formAbsensi').submit(function(e) {
        e.preventDefault();
        if (isSubmitting) return;

        var id = $('#id').val();
        var isEditMode = id !== '';
        var url = isEditMode ? '/admin/absensi/update-manual/' + id : '/admin/absensi/store-manual';
        var formData = new FormData(this);
        formData.append('_token', '{{ csrf_token() }}');

        isSubmitting = true;
        $('#save').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message, timer: 1500, showConfirmButton: false });
                modal.hide();
                setTimeout(() => location.reload(), 1500);
            },
            error: function(xhr) {
                isSubmitting = false;
                $('#save').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');
                var errorMsg = xhr.responseJSON?.message || 'Terjadi kesalahan';
                Swal.fire({ icon: 'error', title: 'Gagal', text: errorMsg });
            }
        });
    });

    $(document).on('click', '.btnDelete', function() {
        var id = $(this).data('id');
        var row = $(this).closest('tr');
        Swal.fire({
            title: 'Yakin hapus?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Menghapus...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                $.ajax({
                    url: '/admin/absensi/destroy/' + id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        Swal.fire({ icon: 'success', title: 'Terhapus!', timer: 1500, showConfirmButton: false });
                        table.row(row).remove().draw();
                    },
                    error: function() {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menghapus data' });
                    }
                });
            }
        });
    });

    $('#modalAbsensi').on('hidden.bs.modal', function() {
        resetForm();
        isSubmitting = false;
        $('#save').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');
    });
});
</script>
@endpush
