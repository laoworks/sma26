@extends('layouts.admin')

@section('title', 'Data Guru')

@section('content')

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h4 class="mb-0">Data Guru</h4>
        <p class="text-muted small mb-0 mt-1">Kelola data guru sekolah</p>
    </div>
    <button class="btn btn-primary btnTambah">
        <i class="fas fa-plus me-1"></i> Tambah Guru
    </button>
</div>

<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="tableGuru">
                <thead class="bg-light">
                    <tr>
                        <th class="text-center" style="width: 60px;">Foto</th>
                        <th>Nama</th>
                        <th class="d-none d-md-table-cell">NIP</th>
                        <th class="d-none d-lg-table-cell">Email</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($guru as $g)
                    <tr>
                        <td class="text-center">
                            <img src="{{ $g->foto_profil ? asset('storage/'.$g->foto_profil) : 'https://ui-avatars.com/api/?name='.urlencode($g->name).'&background=0D6EFD&color=fff&size=40' }}"
                                 class="rounded-circle" width="40" height="40" alt="Foto" style="object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-medium">{{ $g->name }}</div>
                            <small class="text-muted d-md-none">{{ $g->nip ?? '-' }}</small>
                            <small class="text-muted d-lg-none d-md-inline d-none">{{ $g->email }}</small>
                        </td>
                        <td class="d-none d-md-table-cell">{{ $g->nip ?? '-' }}</td>
                        <td class="d-none d-lg-table-cell">{{ $g->email }}</td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center">
                                <button class="btn btn-sm btn-outline-primary btnEdit" data-id="{{ $g->id }}" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger btnDelete" data-id="{{ $g->id }}" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="fas fa-chalkboard-user fa-4x mb-3 d-block text-secondary opacity-50"></i>
                            <h6 class="text-secondary mb-0">Belum ada data guru</h6>
                            <p class="text-muted small mt-1">Klik tombol "Tambah Guru" untuk menambahkan</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalGuru" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="modalTitle">Tambah Guru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formGuru">
                <div class="modal-body">
                    <input type="hidden" id="id">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" placeholder="Masukkan nama lengkap" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIP</label>
                        <input type="text" class="form-control" id="nip" placeholder="Masukkan NIP">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" placeholder="nama@email.com" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold" id="passwordLabel">Password <span class="text-danger">*</span></label>
                        <input type="password" class="form-control" id="password" placeholder="Masukkan password">
                        <div class="form-text" id="passwordHelp">Minimal 6 karakter</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Profil</label>
                        <input type="file" class="form-control" id="foto" accept="image/jpeg,image/jpg,image/png">
                        <div class="form-text">Format: JPG, PNG (Max 2MB)</div>
                        <div id="preview" class="mt-3 text-center"></div>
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
$(function() {
    var table = $('#tableGuru').DataTable({
        responsive: {
            details: {
                display: $.fn.dataTable.Responsive.display.modal({
                    header: function(row) {
                        var data = row.data();
                        return 'Detail ' + data[1];
                    }
                }),
                renderer: $.fn.dataTable.Responsive.renderer.tableAll()
            }
        },
        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json"
        },
        columnDefs: [
            { orderable: false, targets: [0, 4] },
            { className: 'text-center', targets: [0, 4] }
        ],
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]]
    });

    var modal = new bootstrap.Modal('#modalGuru');
    var isSubmitting = false;

    function resetToAddMode() {
        $('#formGuru')[0].reset();
        $('#id').val('');
        $('#preview').html('');
        $('#passwordLabel').html('Password <span class="text-danger">*</span>');
        $('#passwordHelp').text('Minimal 6 karakter');
        $('#password').prop('required', true);
        $('#password').attr('placeholder', 'Masukkan password');
        $('#modalTitle').text('Tambah Guru');
        $('.is-invalid').removeClass('is-invalid');
    }

    function setToEditMode() {
        $('#passwordLabel').html('Password <span class="text-muted fw-normal">(kosongkan jika tidak diubah)</span>');
        $('#passwordHelp').text('Isi hanya jika ingin mengganti password');
        $('#password').prop('required', false);
        $('#password').attr('placeholder', 'Kosongkan jika tidak ingin mengubah password');
        $('#modalTitle').text('Edit Guru');
    }

    $('#foto').on('change', function(e) {
        var file = e.target.files[0];
        if (file) {
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({ icon: 'error', title: 'File terlalu besar', text: 'Ukuran maksimal 2MB' });
                $(this).val('');
                return;
            }
            var validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
            if (!validTypes.includes(file.type)) {
                Swal.fire({ icon: 'error', title: 'Format tidak valid', text: 'Hanya JPG, JPEG, PNG' });
                $(this).val('');
                return;
            }
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#preview').html('<img src="' + e.target.result + '" class="rounded-circle border" width="80" height="80" style="object-fit: cover;">');
            };
            reader.readAsDataURL(file);
        }
    });

    $(document).on('click', '.btnTambah', function() {
        resetToAddMode();
        modal.show();
    });

    $(document).on('click', '.btnEdit', function() {
        var id = $(this).data('id');
        Swal.fire({ title: 'Memuat data...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
        $.ajax({
            url: '/admin/guru/show/' + id,
            method: 'GET',
            success: function(data) {
                Swal.close();
                resetToAddMode();
                setToEditMode();
                $('#id').val(data.id);
                $('#name').val(data.name);
                $('#nip').val(data.nip);
                $('#email').val(data.email);
                if (data.foto_profil) {
                    $('#preview').html('<img src="/storage/' + data.foto_profil + '" class="rounded-circle border" width="80" height="80" style="object-fit: cover;">');
                }
                modal.show();
            },
            error: function() {
                Swal.close();
                Swal.fire({ icon: 'error', title: 'Gagal', text: 'Gagal memuat data guru' });
            }
        });
    });

    $('#formGuru').on('submit', function(e) {
        e.preventDefault();
        if (isSubmitting) return;

        var name = $('#name').val().trim();
        var email = $('#email').val().trim();
        var password = $('#password').val();
        var isEditMode = $('#id').val() !== '';

        if (!name) {
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Nama wajib diisi' });
            $('#name').focus();
            return;
        }

        if (!email) {
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Email wajib diisi' });
            $('#email').focus();
            return;
        }

        if (!isEditMode && !password) {
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Password wajib diisi' });
            $('#password').focus();
            return;
        }

        if (password && password.length < 6) {
            Swal.fire({ icon: 'error', title: 'Validasi', text: 'Password minimal 6 karakter' });
            $('#password').focus();
            return;
        }

        var formData = new FormData(this);
        formData.append('_token', '{{ csrf_token() }}');
        var url = isEditMode ? '/admin/guru/update' : '/admin/guru/store';

        isSubmitting = true;
        $('#save').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: response.message || 'Data tersimpan', timer: 1500, showConfirmButton: false });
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
                Swal.fire({ title: 'Menghapus...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                $.ajax({
                    url: '/admin/guru/delete',
                    type: 'POST',
                    data: { id: id, _token: '{{ csrf_token() }}' },
                    success: function() {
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

    $('#modalGuru').on('hidden.bs.modal', function() {
        resetToAddMode();
        isSubmitting = false;
        $('#save').prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan');
    });
});
</script>
@endpush
