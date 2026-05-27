@extends('layouts.admin')

@section('title', 'Data Jadwal')

@section('content')

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="mb-0">Data Jadwal</h4>
        <p class="text-muted small mb-0 mt-1">Kelola jadwal mengajar guru</p>
    </div>
    <button class="btn btn-primary btnTambah">
        <i class="fas fa-plus me-1"></i> Tambah Jadwal
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tableJadwal">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Guru</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jadwal as $index => $j)
                    <tr>
                        <td class="text-center fw-bold">{{ $index + 1 }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $j->hari }}</span>
                        </td>
                        <td>
                            {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} -
                            {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}
                        </td>
                        <td>{{ $j->guru->name }}<br><small class="text-muted">{{ $j->guru->nip ?? '-' }}</small></td>
                        <td>{{ $j->kelas->nama_kelas }}</td>
                        <td>{{ $j->mapel->nama_mapel }}<br><small class="text-muted">KKM: {{ $j->mapel->kkm }}</small></td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-primary btnEdit" data-id="{{ $j->id }}" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btnDelete" data-id="{{ $j->id }}" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($jadwal->count() == 0)
        <div class="text-center py-5 text-muted">
            <i class="fas fa-calendar-alt fa-4x mb-3 d-block text-secondary opacity-50"></i>
            <h6 class="text-secondary mb-0">Belum ada data jadwal</h6>
            <p class="small mt-1">Klik tombol "Tambah Jadwal" untuk menambahkan</p>
        </div>
        @endif
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalJadwal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="modalTitle">Tambah Jadwal</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formJadwal">
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Hari <span class="text-danger">*</span></label>
                        <select class="form-select" id="hari" name="hari" required>
                            <option value="">Pilih Hari</option>
                            @foreach($hari as $h)
                            <option value="{{ $h }}">{{ $h }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" id="jam_mulai" name="jam_mulai" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" class="form-control" id="jam_selesai" name="jam_selesai" required>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Guru <span class="text-danger">*</span></label>
                        <select class="form-select" id="guru_id" name="guru_id" required>
                            <option value="">Pilih Guru</option>
                            @foreach($guru as $g)
                            <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->nip ?? '-' }})</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kelas <span class="text-danger">*</span></label>
                        <select class="form-select" id="kelas_id" name="kelas_id" required>
                            <option value="">Pilih Kelas</option>
                            @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }} - {{ $k->jurusan }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mata Pelajaran <span class="text-danger">*</span></label>
                        <select class="form-select" id="mapel_id" name="mapel_id" required>
                            <option value="">Pilih Mata Pelajaran</option>
                            @foreach($mapel as $m)
                            <option value="{{ $m->id }}">{{ $m->nama_mapel }} (KKM: {{ $m->kkm }})</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback"></div>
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

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Inisialisasi DataTable
    var table = $('#tableJadwal').DataTable({
        responsive: true,
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
        },
        columnDefs: [
            { orderable: false, targets: [0, 6] },
            { className: 'text-center', targets: [0, 6] }
        ],
        pageLength: 10
    });

    var modal = new bootstrap.Modal('#modalJadwal');
    var isSubmitting = false;

    function resetForm() {
        $('#formJadwal')[0].reset();
        $('#id').val('');
        $('#modalTitle').text('Tambah Jadwal');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');
    }

    // Tombol Tambah
    $('.btnTambah').click(function() {
        resetForm();
        modal.show();
    });

    // Tombol Edit
    $(document).on('click', '.btnEdit', function() {
        var id = $(this).data('id');

        Swal.fire({
            title: 'Memuat data...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            url: '/admin/jadwal/show/' + id,
            method: 'GET',
            success: function(data) {
                Swal.close();
                resetForm();
                $('#id').val(data.id);
                $('#hari').val(data.hari);

                // Format jam: ambil HH:MM saja (potong detik)
                $('#jam_mulai').val(data.jam_mulai ? data.jam_mulai.substring(0, 5) : '');
                $('#jam_selesai').val(data.jam_selesai ? data.jam_selesai.substring(0, 5) : '');

                $('#guru_id').val(data.guru_id);
                $('#kelas_id').val(data.kelas_id);
                $('#mapel_id').val(data.mapel_id);
                $('#modalTitle').text('Edit Jadwal');
                modal.show();
            },
            error: function(xhr) {
                Swal.close();
                var errorMsg = 'Gagal memuat data jadwal';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire({ icon: 'error', title: 'Gagal', text: errorMsg });
            }
        });
    });

    // Submit Form (TAMBAH & UPDATE)
    $('#formJadwal').submit(function(e) {
        e.preventDefault();
        if (isSubmitting) return;

        // Reset validasi
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').text('');

        // Validasi client-side
        var hari = $('#hari').val();
        var jam_mulai = $('#jam_mulai').val();
        var jam_selesai = $('#jam_selesai').val();
        var guru_id = $('#guru_id').val();
        var kelas_id = $('#kelas_id').val();
        var mapel_id = $('#mapel_id').val();
        var id = $('#id').val();
        var isEditMode = id !== '';

        if (!hari) {
            $('#hari').addClass('is-invalid');
            $('#hari').siblings('.invalid-feedback').text('Hari wajib dipilih');
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Hari wajib dipilih' });
            return;
        }

        if (!jam_mulai) {
            $('#jam_mulai').addClass('is-invalid');
            $('#jam_mulai').siblings('.invalid-feedback').text('Jam mulai wajib diisi');
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Jam mulai wajib diisi' });
            return;
        }

        if (!jam_selesai) {
            $('#jam_selesai').addClass('is-invalid');
            $('#jam_selesai').siblings('.invalid-feedback').text('Jam selesai wajib diisi');
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Jam selesai wajib diisi' });
            return;
        }

        if (jam_mulai >= jam_selesai) {
            $('#jam_selesai').addClass('is-invalid');
            $('#jam_selesai').siblings('.invalid-feedback').text('Jam selesai harus lebih dari jam mulai');
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Jam selesai harus lebih dari jam mulai' });
            return;
        }

        if (!guru_id) {
            $('#guru_id').addClass('is-invalid');
            $('#guru_id').siblings('.invalid-feedback').text('Guru wajib dipilih');
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Guru wajib dipilih' });
            return;
        }

        if (!kelas_id) {
            $('#kelas_id').addClass('is-invalid');
            $('#kelas_id').siblings('.invalid-feedback').text('Kelas wajib dipilih');
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Kelas wajib dipilih' });
            return;
        }

        if (!mapel_id) {
            $('#mapel_id').addClass('is-invalid');
            $('#mapel_id').siblings('.invalid-feedback').text('Mata pelajaran wajib dipilih');
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Mata pelajaran wajib dipilih' });
            return;
        }

        var formData = new FormData(this);
        formData.append('_token', '{{ csrf_token() }}');

        // Tentukan URL dan method spoofing untuk update
        var url = isEditMode ? '/admin/jadwal/update/' + id : '/admin/jadwal/store';

        // PENTING: Untuk update, tambahkan _method=PUT
        if (isEditMode) {
            formData.append('_method', 'PUT');
        }

        isSubmitting = true;
        $('#save').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    modal.hide();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: response.message });
                    isSubmitting = false;
                    $('#save').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');
                }
            },
            error: function(xhr) {
                isSubmitting = false;
                $('#save').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');

                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                    var errorMessages = [];
                    $.each(xhr.responseJSON.errors, function(field, messages) {
                        var input = $('[name="' + field + '"]');
                        input.addClass('is-invalid');
                        input.siblings('.invalid-feedback').text(messages[0]);
                        errorMessages.push(messages[0]);
                    });
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: errorMessages.join('\n')
                    });
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON.message });
                } else {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: 'Terjadi kesalahan pada server' });
                }
            }
        });
    });

    // Tombol Hapus
    $(document).on('click', '.btnDelete', function() {
        var id = $(this).data('id');
        var row = $(this).closest('tr');

        Swal.fire({
            title: 'Yakin hapus?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Menghapus...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: '/admin/jadwal/destroy/' + id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Terhapus!',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            table.row(row).remove().draw();
                        } else {
                            Swal.fire({ icon: 'error', title: 'Gagal', text: response.message });
                        }
                    },
                    error: function() {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menghapus data' });
                    }
                });
            }
        });
    });

    // Reset form saat modal ditutup
    $('#modalJadwal').on('hidden.bs.modal', function() {
        resetForm();
        isSubmitting = false;
        $('#save').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');
    });
});
</script>
@endpush
