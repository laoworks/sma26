<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    const BATAS_TERLAMBAT = '08:00:00';
    const BATAS_PULANG = '15:00:00';

    /**
     * Display a listing of absensi guru.
     */
    public function index()
    {
        $user = Auth::user();

        $absensi = Absensi::where('user_id', $user->id)
            ->orderBy('tanggal', 'desc')
            ->paginate(10);

        return view('guru.absensi.index', compact('absensi'));
    }

    /**
     * Show form absen masuk.
     */
    public function formMasuk()
    {
        $user = Auth::user();
        $today = Carbon::now()->toDateString();

        // CEK SUDAH ABSEN HARI INI
        $sudahAbsen = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($sudahAbsen) {
            return redirect()->route('guru.absensi.index')
                ->with('swal_error', 'Anda sudah melakukan absen masuk hari ini pada pukul ' .
                    Carbon::parse($sudahAbsen->waktu_masuk)->format('H:i:s') .
                    '. Tidak dapat absen ulang!');
        }

        // Ambil jadwal hari ini
        $todayName = Carbon::now()->format('l');
        $jadwalHariIni = \App\Models\Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $user->id)
            ->where('hari', $todayName)
            ->orderBy('jam_mulai')
            ->get();

        $adaJadwal = $jadwalHariIni->count() > 0;
        $jamMasukPertama = $adaJadwal ? $jadwalHariIni->first()->jam_mulai : null;
        $batasTerlambat = $jamMasukPertama ? Carbon::parse($jamMasukPertama)->addMinutes(15)->format('H:i:s') : self::BATAS_TERLAMBAT;

        return view('guru.absensi.masuk', compact('jadwalHariIni', 'adaJadwal', 'jamMasukPertama', 'batasTerlambat'));
    }

    /**
     * Process absen masuk.
     */
    public function prosesMasuk(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $user = Auth::user();
        $now = Carbon::now();
        $waktu = $now->format('H:i:s');

        // CEK SUDAH ABSEN HARI INI
        $sudahAbsen = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $now->toDateString())
            ->exists();

        if ($sudahAbsen) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absen masuk hari ini. Tidak dapat absen ulang!'
            ], 422);
        }

        // Tentukan status berdasarkan jadwal
        $todayName = $now->format('l');
        $jadwalHariIni = \App\Models\Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $user->id)
            ->where('hari', $todayName)
            ->first();

        if ($jadwalHariIni) {
            $jamMulai = $jadwalHariIni->jam_mulai;
            $batasTerlambat = Carbon::parse($jamMulai)->addMinutes(15)->format('H:i:s');
            $statusMasuk = $waktu <= $batasTerlambat ? 'tepat_waktu' : 'terlambat';
            $keterangan = "Jadwal: " . $jadwalHariIni->mapel->nama_mapel . " - Kelas " . $jadwalHariIni->kelas->nama_kelas;
        } else {
            $statusMasuk = $waktu <= self::BATAS_TERLAMBAT ? 'tepat_waktu' : 'terlambat';
            $keterangan = "Tidak ada jadwal";
        }

        $statusText = $statusMasuk == 'tepat_waktu' ? 'Tepat Waktu' : 'Terlambat';

        // Upload foto
        $fotoPath = $request->file('foto')->store('absensi/masuk', 'public');

        Absensi::create([
            'user_id' => $user->id,
            'tanggal' => $now->toDateString(),
            'waktu_masuk' => $now,
            'foto_masuk' => $fotoPath,
            'status_masuk' => $statusMasuk,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ Absen masuk berhasil!',
            'status' => $statusText,
            'jam' => $now->format('H:i:s'),
            'keterangan' => $keterangan
        ]);
    }

    /**
     * Show form absen pulang.
     */
    public function formPulang()
    {
        $user = Auth::user();
        $today = Carbon::now()->toDateString();

        // Cari absensi hari ini
        $absensi = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $today)
            ->first();

        if (!$absensi) {
            return redirect()->route('guru.absensi.index')
                ->with('swal_error', '⚠️ Anda belum absen masuk hari ini! Silakan absen masuk terlebih dahulu.');
        }

        if ($absensi->waktu_pulang) {
            return redirect()->route('guru.absensi.index')
                ->with('swal_error', 'Anda sudah melakukan absen pulang hari ini pada pukul ' .
                    Carbon::parse($absensi->waktu_pulang)->format('H:i:s') .
                    '. Tidak dapat absen pulang ulang!');
        }

        // Ambil jadwal hari ini
        $todayName = Carbon::now()->format('l');
        $jadwalHariIni = \App\Models\Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $user->id)
            ->where('hari', $todayName)
            ->get();

        $jamPulangTerakhir = $jadwalHariIni->count() > 0 ? $jadwalHariIni->last()->jam_selesai : null;
        $batasPulang = $jamPulangTerakhir ? Carbon::parse($jamPulangTerakhir)->format('H:i:s') : self::BATAS_PULANG;

        return view('guru.absensi.pulang', compact('absensi', 'jadwalHariIni', 'jamPulangTerakhir', 'batasPulang'));
    }

    /**
     * Process absen pulang.
     */
    public function prosesPulang(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $user = Auth::user();
        $now = Carbon::now();
        $waktu = $now->format('H:i:s');

        // Cari absensi hari ini
        $absensi = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $now->toDateString())
            ->first();

        if (!$absensi) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ Anda belum absen masuk hari ini! Silakan absen masuk terlebih dahulu.'
            ], 422);
        }

        if ($absensi->waktu_pulang) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah melakukan absen pulang hari ini. Tidak dapat absen pulang ulang!'
            ], 422);
        }

        // Tentukan status berdasarkan jadwal
        $todayName = $now->format('l');
        $jadwalHariIni = \App\Models\Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $user->id)
            ->where('hari', $todayName)
            ->get();

        if ($jadwalHariIni->count() > 0) {
            $jamSelesaiTerakhir = $jadwalHariIni->last()->jam_selesai;
            $batasPulang = Carbon::parse($jamSelesaiTerakhir)->format('H:i:s');
            $statusPulang = $waktu >= $batasPulang ? 'tepat_waktu' : 'lebih_awal';
            $keterangan = "Jadwal terakhir: " . $jadwalHariIni->last()->mapel->nama_mapel . " - Kelas " . $jadwalHariIni->last()->kelas->nama_kelas;
        } else {
            $statusPulang = $waktu >= self::BATAS_PULANG ? 'tepat_waktu' : 'lebih_awal';
            $keterangan = "Tidak ada jadwal";
        }

        $statusText = $statusPulang == 'tepat_waktu' ? 'Tepat Waktu' : 'Lebih Awal';

        // Upload foto
        $fotoPath = $request->file('foto')->store('absensi/pulang', 'public');

        $absensi->update([
            'waktu_pulang' => $now,
            'foto_pulang' => $fotoPath,
            'status_pulang' => $statusPulang
        ]);

        return response()->json([
            'success' => true,
            'message' => '✅ Absen pulang berhasil!',
            'status' => $statusText,
            'jam' => $now->format('H:i:s'),
            'keterangan' => $keterangan
        ]);
    }
}
