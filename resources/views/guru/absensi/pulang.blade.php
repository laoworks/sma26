@extends('layouts.guru')

@section('title', 'Absen Pulang')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="border-0 shadow-lg card rounded-4">
            <div class="py-3 text-center text-white card-header bg-warning rounded-top-4">
                <h4 class="mb-0"><i class="bi bi-camera me-2"></i> Absen Pulang</h4>
            </div>
            <div class="p-4 card-body">

                <!-- Informasi Jadwal Hari Ini -->
                <div class="mb-4 alert alert-info">
                    <h6 class="mb-2"><i class="bi bi-calendar-alt me-2"></i> Jadwal Hari Ini ({{ Carbon\Carbon::now()->format('l, d/m/Y') }})</h6>
                    @if($jadwalHariIni->count() > 0)
                        <table class="table mb-0 table-sm table-borderless">
                            <thead>
                                <tr>
                                    <th>Mata Pelajaran</th>
                                    <th>Kelas</th>
                                    <th>Jam</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($jadwalHariIni as $j)
                                <tr>
                                    <td>{{ $j->mapel->nama_mapel }}</td>
                                    <td>{{ $j->kelas->nama_kelas }}</td>
                                    <td>{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-2 small">
                            <i class="bi bi-clock me-1"></i> Jam pulang terakhir: <strong>{{ \Carbon\Carbon::parse($jamPulangTerakhir)->format('H:i') }}</strong>
                            <br>
                            <i class="bi bi-exclamation-triangle me-1"></i> Pulang sebelum jam <strong>{{ \Carbon\Carbon::parse($batasPulang)->format('H:i') }}</strong> akan dianggap <strong>Lebih Awal</strong>
                        </div>
                    @else
                        <p class="mb-0 text-muted">Tidak ada jadwal mengajar hari ini</p>
                    @endif
                </div>

                <!-- Informasi Absen Masuk -->
                <div class="mb-4 alert alert-secondary">
                    <i class="bi bi-clock me-2"></i>
                    Jam Masuk: <strong>{{ \Carbon\Carbon::parse($absensi->waktu_masuk)->format('H:i:s') }}</strong>
                    <br>
                    Status Masuk: <strong>{{ $absensi->status_masuk == 'tepat_waktu' ? 'Tepat Waktu' : 'Terlambat' }}</strong>
                </div>

                <form id="formAbsenPulang" enctype="multipart/form-data">
                    @csrf

                    <!-- Camera Section -->
                    <div class="mb-4 text-center">
                        <div id="camera-container" class="mb-3">
                            <video id="video" width="100%" height="auto" autoplay playsinline style="border-radius: 10px; background: #000; max-width: 400px; margin: 0 auto;"></video>
                        </div>
                        <div id="capture-container" style="display: none;" class="mb-3">
                            <canvas id="canvas" width="400" height="300" style="border-radius: 10px; width: 100%; max-width: 400px;"></canvas>
                        </div>
                        <div class="gap-2 d-flex justify-content-center">
                            <button type="button" id="capture-btn" class="btn btn-primary">
                                <i class="bi bi-camera me-2"></i> Ambil Foto
                            </button>
                            <button type="button" id="retake-btn" class="btn btn-secondary" style="display: none;">
                                <i class="bi bi-arrow-repeat me-2"></i> Foto Ulang
                            </button>
                        </div>
                        <input type="hidden" name="foto_base64" id="foto_base64">
                        <div class="mt-2 form-text">Pastikan wajah Anda terlihat jelas</div>
                    </div>

                    <button type="submit" class="py-2 btn btn-warning w-100" id="btnAbsen" disabled>
                        <i class="bi bi-check-lg me-2"></i> Konfirmasi Absen Pulang
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Inisialisasi kamera
const video = document.getElementById('video');
const canvas = document.getElementById('canvas');
const captureBtn = document.getElementById('capture-btn');
const retakeBtn = document.getElementById('retake-btn');
const cameraContainer = document.getElementById('camera-container');
const captureContainer = document.getElementById('capture-container');
const fotoBase64 = document.getElementById('foto_base64');
const submitBtn = document.getElementById('btnAbsen');
let stream = null;

// Aktifkan kamera
async function startCamera() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({
            video: {
                width: { ideal: 400 },
                height: { ideal: 300 },
                facingMode: 'user'
            }
        });
        video.srcObject = stream;
    } catch (err) {
        console.error('Error accessing camera:', err);
        Swal.fire({
            icon: 'error',
            title: 'Kamera Tidak Tersedia',
            text: 'Pastikan Anda mengizinkan akses kamera dan memiliki kamera yang terhubung.',
            confirmButtonColor: '#d33'
        });
    }
}

// Ambil foto
captureBtn.addEventListener('click', function() {
    const context = canvas.getContext('2d');
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    const imageData = canvas.toDataURL('image/jpeg', 0.8);
    fotoBase64.value = imageData;

    cameraContainer.style.display = 'none';
    captureContainer.style.display = 'block';
    captureBtn.style.display = 'none';
    retakeBtn.style.display = 'inline-block';
    submitBtn.disabled = false;

    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
});

// Foto ulang
retakeBtn.addEventListener('click', function() {
    cameraContainer.style.display = 'block';
    captureContainer.style.display = 'none';
    captureBtn.style.display = 'inline-block';
    retakeBtn.style.display = 'none';
    submitBtn.disabled = true;
    fotoBase64.value = '';
    startCamera();
});

// Submit form absen pulang
document.getElementById('formAbsenPulang').addEventListener('submit', function(e) {
    e.preventDefault();

    const imageData = fotoBase64.value;

    if (!imageData) {
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: 'Silakan ambil foto terlebih dahulu!',
            confirmButtonColor: '#d33'
        });
        return;
    }

    Swal.fire({
        title: 'Konfirmasi Absen Pulang',
        text: 'Apakah Anda yakin ingin melakukan absen pulang sekarang?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ffc107',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Absen Pulang!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Sedang Memproses...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const blob = dataURLtoBlob(imageData);
            const formData = new FormData();
            formData.append('foto', blob, 'absensi_pulang.jpg');
            formData.append('_token', '{{ csrf_token() }}');

            fetch('{{ route("guru.absensi.proses-pulang") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: '✅ Berhasil!',
                        html: `<strong>Absen Pulang Berhasil!</strong><br>
                               Status: ${data.status}<br>
                               Jam: ${data.jam}<br>
                               <small class="text-muted">${data.keterangan}</small>`,
                        confirmButtonColor: '#28a745'
                    }).then(() => {
                        window.location.href = '{{ route("guru.absensi.index") }}';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: '⚠️ Gagal Absen!',
                        html: data.message,
                        confirmButtonColor: '#d33'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Terjadi kesalahan pada server',
                    confirmButtonColor: '#d33'
                });
            });
        }
    });
});

function dataURLtoBlob(dataURL) {
    const arr = dataURL.split(',');
    const mime = arr[0].match(/:(.*?);/)[1];
    const bstr = atob(arr[1]);
    let n = bstr.length;
    const u8arr = new Uint8Array(n);
    while (n--) {
        u8arr[n] = bstr.charCodeAt(n);
    }
    return new Blob([u8arr], { type: mime });
}

startCamera();

window.addEventListener('beforeunload', function() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
    }
});
</script>

<style>
#video, #canvas {
    background-color: #000;
    border-radius: 10px;
    width: 100%;
    max-width: 400px;
    height: auto;
    margin: 0 auto;
    display: block;
}
</style>

@endsection
