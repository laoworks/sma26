<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\User;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RekapController extends Controller
{
    /**
     * Display rekap absensi
     */
    public function index(Request $request)
    {
        // Filter
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        $guru_id = $request->guru_id;

        // Data untuk filter
        $guru = User::where('role', 'guru')->orderBy('name')->get();

        // Query absensi
        $query = Absensi::with('user')
            ->whereYear('tanggal', (int)$tahun)
            ->whereMonth('tanggal', (int)$bulan);

        if ($guru_id) {
            $query->where('user_id', $guru_id);
        }

        // Paginate dengan 25 data per halaman
        $absensi = $query->orderBy('tanggal', 'asc')
            ->orderBy('waktu_masuk', 'asc')
            ->paginate(25);

        // Hitung statistik
        $statistik = $this->hitungStatistik($absensi, $guru_id);

        // Data untuk chart
        $chartData = $this->getChartData((int)$bulan, (int)$tahun, $guru_id);

        return view('admin.rekap.index', compact('absensi', 'guru', 'bulan', 'tahun', 'guru_id', 'statistik', 'chartData'));
    }

    /**
     * Hitung statistik absensi
     */
    private function hitungStatistik($absensi, $guru_id = null)
    {
        if ($guru_id) {
            // Statistik per guru
            $totalHadir = $absensi->where('status_masuk', 'tepat_waktu')->count();
            $totalTerlambat = $absensi->where('status_masuk', 'terlambat')->count();
            $totalPulangTepat = $absensi->where('status_pulang', 'tepat_waktu')->count();
            $totalPulangAwal = $absensi->where('status_pulang', 'lebih_awal')->count();
            $totalBelumPulang = $absensi->whereNull('waktu_pulang')->count();

            return [
                'total_hari' => $absensi->count(),
                'hadir' => $totalHadir,
                'terlambat' => $totalTerlambat,
                'persen_kehadiran' => $absensi->count() > 0 ? round(($totalHadir / $absensi->count()) * 100, 1) : 0,
                'pulang_tepat' => $totalPulangTepat,
                'pulang_awal' => $totalPulangAwal,
                'belum_pulang' => $totalBelumPulang,
            ];
        } else {
            // Statistik semua guru
            $totalGuru = User::where('role', 'guru')->count();
            $guruHadir = $absensi->groupBy('user_id')->count();
            $guruTerlambat = $absensi->where('status_masuk', 'terlambat')->groupBy('user_id')->count();

            return [
                'total_guru' => $totalGuru,
                'guru_hadir' => $guruHadir,
                'guru_terlambat' => $guruTerlambat,
                'guru_belum_absen' => $totalGuru - $guruHadir,
                'persen_kehadiran' => $totalGuru > 0 ? round(($guruHadir / $totalGuru) * 100, 1) : 0,
            ];
        }
    }

    /**
     * Get data untuk chart
     */
    private function getChartData($bulan, $tahun, $guru_id = null)
    {
        $query = Absensi::select(
            DB::raw('DAY(tanggal) as hari'),
            DB::raw('COUNT(CASE WHEN status_masuk = "tepat_waktu" THEN 1 END) as tepat_waktu'),
            DB::raw('COUNT(CASE WHEN status_masuk = "terlambat" THEN 1 END) as terlambat')
        )
            ->whereYear('tanggal', (int)$tahun)
            ->whereMonth('tanggal', (int)$bulan);

        if ($guru_id) {
            $query->where('user_id', $guru_id);
        }

        $results = $query->groupBy('hari')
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

    /**
     * Export rekap ke CSV
     */
    public function export(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        $guru_id = $request->guru_id;

        $query = Absensi::with('user')
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan);

        if ($guru_id) {
            $query->where('user_id', $guru_id);
        }

        $absensi = $query->orderBy('tanggal', 'asc')->get();

        // Generate CSV
        $filename = "rekap_absensi_{$bulan}_{$tahun}.csv";
        $handle = fopen('php://temp', 'w+');

        // Header CSV
        fputcsv($handle, ['No', 'Tanggal', 'Nama Guru', 'NIP', 'Jam Masuk', 'Status Masuk', 'Jam Pulang', 'Status Pulang']);

        // Data CSV
        foreach ($absensi as $index => $a) {
            fputcsv($handle, [
                $index + 1,
                Carbon::parse($a->tanggal)->format('d/m/Y'),
                $a->user->name,
                $a->user->nip ?? '-',
                $a->waktu_masuk ? Carbon::parse($a->waktu_masuk)->format('H:i:s') : '-',
                $a->status_masuk == 'tepat_waktu' ? 'Tepat Waktu' : ($a->status_masuk == 'terlambat' ? 'Terlambat' : '-'),
                $a->waktu_pulang ? Carbon::parse($a->waktu_pulang)->format('H:i:s') : '-',
                $a->status_pulang == 'tepat_waktu' ? 'Tepat Waktu' : ($a->status_pulang == 'lebih_awal' ? 'Lebih Awal' : '-'),
            ]);
        }

        rewind($handle);
        $csvContent = stream_get_contents($handle);
        fclose($handle);

        return response($csvContent, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ]);
    }

    /**
     * Print rekap
     */
    public function print(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');
        $guru_id = $request->guru_id;

        $query = Absensi::with('user')
            ->whereYear('tanggal', $tahun)
            ->whereMonth('tanggal', $bulan);

        if ($guru_id) {
            $query->where('user_id', $guru_id);
        }

        $absensi = $query->orderBy('tanggal', 'asc')->get();
        $guru = $guru_id ? User::find($guru_id) : null;

        return view('admin.rekap.print', compact('absensi', 'bulan', 'tahun', 'guru'));
    }
}
