<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

// use App\Models\Kelas;
// use App\Models\MataPelajaran;

class DashboardController extends Controller
{
    public function index()
    {
        // Total data
        $totalGuru = User::where('role', 'guru')->count();
        $totalKelas = Kelas::count();
        $totalMapel = MataPelajaran::count();

        // Absensi hari ini
        $absensiHariIni = Absensi::whereDate('tanggal', Carbon::today())->count();

        // Jadwal hari ini
        $todayName = Carbon::now()->format('l');
        $jadwalHariIni = Jadwal::with(['guru', 'kelas', 'mapel'])
            ->where('hari', $todayName)
            ->orderBy('jam_mulai')
            ->get();

        // Statistik bulan ini
        $bulanIni = Carbon::now()->month;
        $tahunIni = Carbon::now()->year;

        $statistikBulanan = [
            'tepat_waktu' => Absensi::whereMonth('tanggal', $bulanIni)
                ->whereYear('tanggal', $tahunIni)
                ->where('status_masuk', 'tepat_waktu')
                ->count(),
            'terlambat' => Absensi::whereMonth('tanggal', $bulanIni)
                ->whereYear('tanggal', $tahunIni)
                ->where('status_masuk', 'terlambat')
                ->count(),
            'lebih_awal' => Absensi::whereMonth('tanggal', $bulanIni)
                ->whereYear('tanggal', $tahunIni)
                ->where('status_pulang', 'lebih_awal')
                ->count(),
        ];

        // Data untuk chart
        $chartData = $this->getChartData($bulanIni, $tahunIni);

        return view('admin.dashboard', compact(
            'totalGuru',
            'totalKelas',
            'totalMapel',
            'absensiHariIni',
            'jadwalHariIni',
            'statistikBulanan',
            'chartData'
        ));
    }

    private function getChartData($bulan, $tahun)
    {
        $results = Absensi::select(
            DB::raw('DAY(tanggal) as hari'),
            DB::raw('COUNT(CASE WHEN status_masuk = "tepat_waktu" THEN 1 END) as tepat_waktu'),
            DB::raw('COUNT(CASE WHEN status_masuk = "terlambat" THEN 1 END) as terlambat')
        )
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan)
            ->groupBy('hari')
            ->orderBy('hari')
            ->get();

        return [
            'labels' => $results->pluck('hari')->map(function ($item) {
                return (string)$item;
            }),
            'tepat_waktu' => $results->pluck('tepat_waktu')->map(function ($item) {
                return (int)$item;
            }),
            'terlambat' => $results->pluck('terlambat')->map(function ($item) {
                return (int)$item;
            }),
        ];
    }
}
