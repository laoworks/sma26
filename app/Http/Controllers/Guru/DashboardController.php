<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Data untuk view
        $data = [];

        // ========== DEBUG: CEK USER ==========
        Log::info('=== DASHBOARD GURU DEBUG ===');
        Log::info('User ID: ' . $user->id);
        Log::info('User Name: ' . $user->name);

        // ========== CEK SEMUA JADWAL GURU ==========
        $semuaJadwal = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $user->id)
            ->get();

        Log::info('Total semua jadwal: ' . $semuaJadwal->count());
        foreach ($semuaJadwal as $j) {
            Log::info('Jadwal: ' . $j->hari . ' - ' . $j->jam_mulai . ' - ' . ($j->mapel->nama_mapel ?? 'null'));
        }

        // ========== JADWAL HARI INI ==========
        // Dapatkan hari ini
        $hariInggris = Carbon::now()->format('l'); // Monday, Tuesday, etc.
        $hariIndonesia = $this->getHariIndonesia($hariInggris);

        Log::info('Hari ini (Inggris): ' . $hariInggris);
        Log::info('Hari ini (Indonesia): ' . $hariIndonesia);

        // Coba dengan kedua format hari
        $data['jadwalHariIni'] = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $user->id)
            ->where('hari', $hariIndonesia)
            ->orderBy('jam_mulai')
            ->get();

        Log::info('Jadwal hari ini (Indonesia): ' . $data['jadwalHariIni']->count());

        // Jika tidak ada, coba dengan bahasa Inggris
        if ($data['jadwalHariIni']->count() == 0) {
            $data['jadwalHariIni'] = Jadwal::with(['kelas', 'mapel'])
                ->where('guru_id', $user->id)
                ->where('hari', $hariInggris)
                ->orderBy('jam_mulai')
                ->get();
            Log::info('Jadwal hari ini (Inggris): ' . $data['jadwalHariIni']->count());
        }

        // ========== ABSENSI HARI INI ==========
        $data['absensiHariIni'] = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', Carbon::now()->toDateString())
            ->first();

        // ========== STATISTIK BULAN INI ==========
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $hadir = Absensi::where('user_id', $user->id)
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->where('status_masuk', 'tepat_waktu')
            ->count();

        $terlambat = Absensi::where('user_id', $user->id)
            ->whereMonth('tanggal', $bulanIni)
            ->whereYear('tanggal', $tahunIni)
            ->where('status_masuk', 'terlambat')
            ->count();

        $total = $hadir + $terlambat;

        $data['statistik'] = [
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'persen_kehadiran' => $total > 0 ? round(($hadir / $total) * 100, 1) : 0
        ];

        // ========== RIWAYAT ABSENSI ==========
        $data['riwayatAbsensi'] = Absensi::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->limit(10)
            ->get();

        return view('guru.dashboard', $data);
    }

    /**
     * Konversi hari dari bahasa Inggris ke Indonesia
     */
    private function getHariIndonesia($hariInggris)
    {
        $hari = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];

        return $hari[$hariInggris] ?? $hariInggris;
    }
}
