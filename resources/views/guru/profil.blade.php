@extends('layouts.guru')

@section('title', 'Profil Saya')

@section('content')

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#28a745'
        });
    });
</script>
@endif

<div class="row">
    <div class="col-12">
        <div class="overflow-hidden border-0 shadow-sm card rounded-4">
            <div class="py-3 bg-white border-0 card-header">
                <h4 class="mb-0 fw-semibold">
                    <i class="bi bi-person-circle text-primary me-2"></i> Profil Saya
                </h4>
                <p class="mt-1 mb-0 text-muted small">Kelola informasi profil Anda</p>
            </div>
            <div class="p-4 card-body">
                <form action="{{ route('guru.profil.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Foto Profil Section -->
                        <div class="mb-4 text-center col-12 col-md-4 mb-md-0">
                            <div class="position-relative d-inline-block">
                                @if($user->foto_profil)
                                    <img src="{{ asset('storage/' . $user->foto_profil) }}"
                                         id="fotoPreview"
                                         class="border shadow-sm rounded-circle"
                                         width="150" height="150"
                                         style="object-fit: cover;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0D6EFD&color=fff&size=150&bold=true"
                                         id="fotoPreview"
                                         class="border shadow-sm rounded-circle"
                                         width="150" height="150"
                                         style="object-fit: cover;">
                                @endif
                                <label for="foto_profil" class="bottom-0 mb-2 btn btn-sm btn-primary rounded-circle position-absolute end-0 me-2" style="width: 36px; height: 36px;">
                                    <i class="bi bi-camera-fill"></i>
                                </label>
                                <input type="file" name="foto_profil" id="foto_profil" class="d-none" accept="image/*" onchange="previewImage(this)">
                            </div>
                            <div class="mt-3">
                                <h5 class="mb-1">{{ $user->name }}</h5>
                                <p class="mb-0 text-muted small">{{ $user->role ?? 'Guru' }}</p>
                            </div>
                        </div>

                        <!-- Form Data Diri -->
                        <div class="col-12 col-md-8">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                               value="{{ old('name', $user->name) }}" required>
                                    </div>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                               value="{{ old('email', $user->email) }}" required>
                                    </div>
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">NIP</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-card-text"></i></span>
                                        <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror"
                                               value="{{ old('nip', $user->nip) }}">
                                    </div>
                                    @error('nip')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">Password Baru</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                                               placeholder="Kosongkan jika tidak diubah">
                                    </div>
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-semibold">Konfirmasi Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
                                        <input type="password" name="password_confirmation" class="form-control"
                                               placeholder="Konfirmasi password baru">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <hr>
                                    <div class="gap-2 d-flex justify-content-end">
                                        <a href="{{ route('guru.dashboard') }}" class="btn btn-secondary">
                                            <i class="bi bi-arrow-left me-1"></i> Kembali
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Informasi Akun -->
<div class="mt-4 row">
    <div class="col-12">
        <div class="border-0 shadow-sm card rounded-4">
            <div class="py-3 bg-white border-0 card-header">
                <h6 class="mb-0 fw-semibold">
                    <i class="bi bi-info-circle text-primary me-2"></i> Informasi Akun
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <div class="gap-3 p-3 d-flex align-items-center bg-light rounded-3">
                            <div class="p-3 bg-primary bg-opacity-10 rounded-circle">
                                <i class="bi bi-calendar-check fs-4 text-primary"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Bergabung Sejak</div>
                                <small class="text-muted">{{ $user->created_at->format('d F Y') }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="gap-3 p-3 d-flex align-items-center bg-light rounded-3">
                            <div class="p-3 bg-success bg-opacity-10 rounded-circle">
                                <i class="bi bi-shield-check fs-4 text-success"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">Status Akun</div>
                                <small class="text-muted">
                                    @if($user->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('fotoPreview').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@endsection
