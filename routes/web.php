<?php

use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\AbsensiController as GuruAbsensiController;
use App\Http\Controllers\Guru\ProfileController as GuruProfileController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MataPelajaranController;
use App\Http\Controllers\Admin\AbsensiController;
use App\Http\Controllers\Admin\RekapController;
use App\Http\Controllers\GuruController;

Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/guru/dashboard', [GuruDashboardController::class, 'index'])->name('guru.dashboard');
});

/*
|--------------------------------------------------------------------------
| KEPSEK
|--------------------------------------------------------------------------
*/
Route::get('/kepala-sekolah/dashboard', function () {
    return view('kepala-sekolah.dashboard');
})->name('kepsek.dashboard');

/*
|--------------------------------------------------------------------------
| OPERATOR
|--------------------------------------------------------------------------
*/
Route::prefix('operator')->name('operator.')->group(function () {

    Route::view('/dashboard', 'operator.dashboard')->name('dashboard');
    Route::view('/guru', 'operator.guru')->name('guru');
    Route::view('/kelas', 'operator.kelas')->name('kelas');
    Route::view('/mata-pelajaran', 'operator.mapel')->name('mapel');
    Route::view('/jadwal', 'operator.jadwal')->name('jadwal');
    Route::view('/absensi', 'operator.absensi')->name('absensi');
    Route::view('/rekap', 'operator.rekap')->name('rekap');
    Route::view('/profil', 'operator.profil')->name('profil');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data Guru
    Route::get('/guru', [GuruController::class, 'index'])->name('guru.index');
    Route::get('/guru/show/{id}', [GuruController::class, 'show'])->name('guru.show');
    Route::post('/guru/store', [GuruController::class, 'store'])->name('guru.store');
    Route::post('/guru/update', [GuruController::class, 'update'])->name('guru.update');
    Route::post('/guru/delete', [GuruController::class, 'delete'])->name('guru.delete');

    // Data Kelas
    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::get('/kelas/show/{id}', [KelasController::class, 'show'])->name('kelas.show');
    Route::post('/kelas/store', [KelasController::class, 'store'])->name('kelas.store');
    Route::post('/kelas/update/{id}', [KelasController::class, 'update'])->name('kelas.update');
    Route::delete('/kelas/destroy/{id}', [KelasController::class, 'destroy'])->name('kelas.destroy');

    // Data Mata Pelajaran
    Route::get('/mapel', [MataPelajaranController::class, 'index'])->name('mapel.index');
    Route::get('/mapel/show/{id}', [MataPelajaranController::class, 'show'])->name('mapel.show');
    Route::post('/mapel/store', [MataPelajaranController::class, 'store'])->name('mapel.store');
    Route::post('/mapel/update/{id}', [MataPelajaranController::class, 'update'])->name('mapel.update');
    Route::delete('/mapel/destroy/{id}', [MataPelajaranController::class, 'destroy'])->name('mapel.destroy');

    // Data Jadwal
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('/jadwal/show/{id}', [JadwalController::class, 'show'])->name('jadwal.show');
    Route::post('/jadwal/store', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::put('/jadwal/update/{id}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::delete('/jadwal/destroy/{id}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

    // Data Absensi
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/masuk', [AbsensiController::class, 'formMasuk'])->name('absensi.masuk');
    Route::post('/absensi/masuk', [AbsensiController::class, 'prosesMasuk'])->name('absensi.proses-masuk');
    Route::get('/absensi/pulang', [AbsensiController::class, 'formPulang'])->name('absensi.pulang');
    Route::post('/absensi/pulang', [AbsensiController::class, 'prosesPulang'])->name('absensi.proses-pulang');
    Route::post('/absensi/store-manual', [AbsensiController::class, 'storeManual'])->name('absensi.store-manual');
    Route::post('/absensi/update-manual/{id}', [AbsensiController::class, 'updateManual'])->name('absensi.update-manual');
    Route::delete('/absensi/destroy/{id}', [AbsensiController::class, 'destroy'])->name('absensi.destroy');
    Route::get('/absensi/show/{id}', [AbsensiController::class, 'show'])->name('absensi.show');

    // Data Rekap
    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
    Route::get('/rekap/export', [RekapController::class, 'export'])->name('rekap.export');
    Route::get('/rekap/print', [RekapController::class, 'print'])->name('rekap.print');
});

/*
|--------------------------------------------------------------------------
| GURU
|--------------------------------------------------------------------------
*/
Route::prefix('guru')->name('guru.')->middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');

    // Jadwal (halaman view saja untuk sementara)
    Route::view('/jadwal', 'guru.jadwal')->name('jadwal');

    // Absensi
    Route::get('/absensi', [GuruAbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/absensi/masuk', [GuruAbsensiController::class, 'formMasuk'])->name('absensi.masuk');
    Route::post('/absensi/masuk', [GuruAbsensiController::class, 'prosesMasuk'])->name('absensi.proses-masuk');
    Route::get('/absensi/pulang', [GuruAbsensiController::class, 'formPulang'])->name('absensi.pulang');
    Route::post('/absensi/pulang', [GuruAbsensiController::class, 'prosesPulang'])->name('absensi.proses-pulang');

    // Profil
    Route::view('/profil', 'guru.profil')->name('profil');
});


Route::prefix('guru')->name('guru.')->middleware('auth')->group(function () {
    // ... route yang sudah ada ...

    // Profil
    Route::get('/profil', [GuruProfileController::class, 'index'])->name('profil');
    Route::put('/profil', [GuruProfileController::class, 'update'])->name('profil.update');
});

require __DIR__ . '/auth.php';
