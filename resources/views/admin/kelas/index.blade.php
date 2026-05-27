@extends('layouts.admin')

@section('title', 'Data Kelas')

@section('content')

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="mb-0">Data Kelas</h4>
        <p class="text-muted small mb-0 mt-1">Kelola data kelas sekolah</p>
    </div>
    <button class="btn btn-primary btnTambah">
        <i class="fas fa-plus me-1"></i> Tambah Kelas
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tableKelas">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Nama Kelas</th>
                        <th>Jurusan</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kelas as $index => $k)
                    <tr>
                        <td class="text-center fw-bold">{{ $index + 1 }}</td>
                        <td class="fw-medium">{{ $k->nama_kelas }}</td>
                        <td>{{ $k->jurusan }}</td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-primary btnEdit" data-id="{{ $k->id }}" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btnDelete" data-id="{{ $k->id }}" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($kelas->count() == 0)
        <div class="text-center py-5 text-muted">
            <i class="fas fa-building fa-4x mb-3 d-block text-secondary opacity-50"></i>
            <h6 class="text-secondary mb-0">Belum ada data kelas</h6>
            <p class="small mt-1">Klik tombol "Tambah Kelas" untuk menambahkan</p>
        </div>
        @endif
    </div>
</div>

<!-- Modal Form -->
<div class="modal fade" id="modalKelas" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="modalTitle">Tambah Kelas</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formKelas">
                <div class="modal-body">
                    <input type="hidden" id="id" name="id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_kelas" name="nama_kelas" placeholder="Contoh: X IPA 1, XI IPS 2" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jurusan <span class="text-danger">*</span></label>
                        <select class="form-select" id="jurusan" name="jurusan" required>
                            <option value="">Pilih Jurusan</option>
                            <option value="IPA">IPA</option>
                            <option value="IPS">IPS</option>
                            <option value="Bahasa">Bahasa</option>
                        </select>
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
    var modal = new bootstrap.Modal('#modalKelas');
    var isSubmitting = false;

    function resetForm() {
        $('#formKelas')[0].reset();
        $('#id').val('');
        $('#modalTitle').text('Tambah Kelas');
        $('.is-invalid').removeClass('is-invalid');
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
            url: '/admin/kelas/show/' + id,
            method: 'GET',
            success: function(data) {
                Swal.close();
                resetForm();
                $('#id').val(data.id);
                $('#nama_kelas').val(data.nama_kelas);
                $('#jurusan').val(data.jurusan);
                $('#modalTitle').text('Edit Kelas');
                modal.show();
            },
            error: function() {
                Swal.close();
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat data kelas' });
            }
        });
    });

    // Submit Form
    $('#formKelas').submit(function(e) {
        e.preventDefault();
        if (isSubmitting) return;

        var nama_kelas = $('#nama_kelas').val().trim();
        var jurusan = $('#jurusan').val();
        var id = $('#id').val();
        var isEditMode = id !== '';

        if (!nama_kelas) {
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Nama kelas wajib diisi' });
            $('#nama_kelas').focus();
            return;
        }

        if (!jurusan) {
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Jurusan wajib dipilih' });
            $('#jurusan').focus();
            return;
        }

        var formData = new FormData(this);
        formData.append('_token', '{{ csrf_token() }}');
        var url = isEditMode ? '/admin/kelas/update/' + id : '/admin/kelas/store';

        isSubmitting = true;
        $('#save').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                });
                modal.hide();
                setTimeout(() => location.reload(), 1500);
            },
            error: function(xhr) {
                isSubmitting = false;
                $('#save').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');

                var errorMsg = 'Terjadi kesalahan';
                if (xhr.status === 422 && xhr.responseJSON?.errors) {
                    errorMsg = Object.values(xhr.responseJSON.errors).flat()[0];
                } else if (xhr.responseJSON?.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire({ icon: 'error', title: 'Gagal', text: errorMsg });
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
                    url: '/admin/kelas/destroy/' + id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Terhapus!',
                            timer: 1500,
                            showConfirmButton: false
                        });
                        row.remove();
                    },
                    error: function() {
                        Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal menghapus data' });
                    }
                });
            }
        });
    });

    $('#modalKelas').on('hidden.bs.modal', function() {
        resetForm();
        isSubmitting = false;
        $('#save').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');
    });
});
</script>
@endpush
