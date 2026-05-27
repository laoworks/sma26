<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\User;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AbsensiController extends Controller
{
    const BATAS_TERLAMBAT = '08:00:00';
    const BATAS_PULANG = '15:00:00';

    /**
     * Constructor - Pastikan user harus login
     */

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tanggal = $request->tanggal ?: date('Y-m-d');

        // Gunakan paginate() bukan get()
        $absensi = Absensi::with('user')
            ->whereDate('tanggal', $tanggal)
            ->orderBy('waktu_masuk')
            ->paginate(10); // 10 data per halaman

        $guru = User::where('role', 'guru')->orderBy('name')->get();

        $guruSudahAbsen = $absensi->pluck('user_id')->toArray();
        $guruBelumAbsen = $guru->filter(function ($g) use ($guruSudahAbsen) {
            return !in_array($g->id, $guruSudahAbsen);
        });

        return view('admin.absensi.index', compact('absensi', 'guru', 'guruBelumAbsen', 'tanggal'));
    }

    /**
     * Show form absen masuk dengan data jadwal.
     */
    public function formMasuk()
    {
        // Cek apakah user login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        // Cek apakah user valid
        if (!$user || !$user->id) {
            return redirect()->route('admin.dashboard')->with('error', 'User tidak ditemukan.');
        }

        $now = Carbon::now();

        // CEK APAKAH SUDAH ABSEN HARI INI
        $sudahAbsen = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $now->toDateString())
            ->first();

        if ($sudahAbsen) {
            return redirect()->route('admin.absensi.index')
                ->with('swal_error', '⚠️ Anda sudah melakukan absen masuk hari ini pada pukul ' .
                    Carbon::parse($sudahAbsen->waktu_masuk)->format('H:i:s') .
                    '. Tidak dapat absen ulang!');
        }

        $today = $now->format('l');

        // Ambil jadwal hari ini
        $jadwalHariIni = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $user->id)
            ->where('hari', $today)
            ->orderBy('jam_mulai')
            ->get();

        $adaJadwal = $jadwalHariIni->count() > 0;
        $jamMasukPertama = $adaJadwal ? $jadwalHariIni->first()->jam_mulai : null;
        $batasTerlambat = $jamMasukPertama ? Carbon::parse($jamMasukPertama)->addMinutes(15)->format('H:i:s') : self::BATAS_TERLAMBAT;

        return view('admin.absensi.masuk', compact('jadwalHariIni', 'adaJadwal', 'jamMasukPertama', 'batasTerlambat'));
    }

    /**
     * Process absen masuk.
     */
    public function prosesMasuk(Request $request)
    {
        // Cek apakah user login
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ], 401);
        }

        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $user = Auth::user();

        if (!$user || !$user->id) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.'
            ], 401);
        }

        $now = Carbon::now();
        $today = $now->format('l');
        $waktu = $now->format('H:i:s');

        // CEK APAKAH SUDAH ABSEN HARI INI
        $sudahAbsen = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $now->toDateString())
            ->first();

        if ($sudahAbsen) {
            return response()->json([
                'success' => false,
                'message' => '⚠️ Anda sudah melakukan absen masuk hari ini pada pukul ' .
                    Carbon::parse($sudahAbsen->waktu_masuk)->format('H:i:s') .
                    '. Tidak dapat absen ulang!',
                'jam_absen' => Carbon::parse($sudahAbsen->waktu_masuk)->format('H:i:s')
            ], 422);
        }

        // Ambil jadwal hari ini
        $jadwalHariIni = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $user->id)
            ->where('hari', $today)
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

        $absensi = Absensi::create([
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
        // Cek apakah user login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();
        $now = Carbon::now();
        $today = $now->format('l');

        $absensi = Absensi::where('user_id', $user->id)
            ->whereDate('tanggal', $now->toDateString())
            ->first();

        if (!$absensi) {
            return redirect()->route('admin.absensi.index')
                ->with('swal_error', '⚠️ Anda belum absen masuk hari ini! Silakan absen masuk terlebih dahulu.');
        }

        if ($absensi->waktu_pulang) {
            return redirect()->route('admin.absensi.index')
                ->with('swal_error', '⚠️ Anda sudah melakukan absen pulang hari ini pada pukul ' .
                    Carbon::parse($absensi->waktu_pulang)->format('H:i:s') .
                    '. Tidak dapat absen pulang ulang!');
        }

        $jadwalHariIni = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $user->id)
            ->where('hari', $today)
            ->orderBy('jam_mulai')
            ->get();

        $jamPulangTerakhir = $jadwalHariIni->count() > 0 ? $jadwalHariIni->last()->jam_selesai : null;
        $batasPulang = $jamPulangTerakhir ? Carbon::parse($jamPulangTerakhir)->format('H:i:s') : self::BATAS_PULANG;

        return view('admin.absensi.pulang', compact('absensi', 'jadwalHariIni', 'jamPulangTerakhir', 'batasPulang'));
    }

    /**
     * Process absen pulang.
     */
    public function prosesPulang(Request $request)
    {
        // Cek apakah user login
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.'
            ], 401);
        }

        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $user = Auth::user();

        if (!$user || !$user->id) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan.'
            ], 401);
        }

        $now = Carbon::now();
        $today = $now->format('l');
        $waktu = $now->format('H:i:s');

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
                'message' => '⚠️ Anda sudah melakukan absen pulang hari ini pada pukul ' .
                    Carbon::parse($absensi->waktu_pulang)->format('H:i:s') .
                    '. Tidak dapat absen pulang ulang!'
            ], 422);
        }

        $jadwalHariIni = Jadwal::with(['kelas', 'mapel'])
            ->where('guru_id', $user->id)
            ->where('hari', $today)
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

    /**
     * Admin: Tambah absen manual untuk guru.
     */
    public function storeManual(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'waktu_masuk' => 'nullable|date_format:H:i',
            'waktu_pulang' => 'nullable|date_format:H:i|after:waktu_masuk',
            'status_masuk' => 'nullable|in:tepat_waktu,terlambat',
            'status_pulang' => 'nullable|in:tepat_waktu,lebih_awal'
        ]);

        // Cek apakah sudah ada absensi di tanggal tersebut
        $exists = Absensi::where('user_id', $request->user_id)
            ->whereDate('tanggal', $request->tanggal)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Guru sudah memiliki absensi pada tanggal ini'
            ], 422);
        }

        $data = [
            'user_id' => $request->user_id,
            'tanggal' => $request->tanggal,
        ];

        if ($request->waktu_masuk) {
            $data['waktu_masuk'] = $request->waktu_masuk . ':00';
            $data['status_masuk'] = $request->status_masuk ?: 'tepat_waktu';
        }

        if ($request->waktu_pulang) {
            $data['waktu_pulang'] = $request->waktu_pulang . ':00';
            $data['status_pulang'] = $request->status_pulang ?: 'tepat_waktu';
        }

        $absensi = Absensi::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Data absensi berhasil ditambahkan',
            'data' => $absensi
        ]);
    }

    /**
     * Update absensi manual.
     */
    public function updateManual(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);

        $request->validate([
            'waktu_masuk' => 'nullable|date_format:H:i',
            'waktu_pulang' => 'nullable|date_format:H:i|after:waktu_masuk',
            'status_masuk' => 'nullable|in:tepat_waktu,terlambat',
            'status_pulang' => 'nullable|in:tepat_waktu,lebih_awal'
        ]);

        $data = [];

        if ($request->has('waktu_masuk') && $request->waktu_masuk) {
            $data['waktu_masuk'] = $request->waktu_masuk . ':00';
            $data['status_masuk'] = $request->status_masuk ?: 'tepat_waktu';
        }

        if ($request->has('waktu_pulang') && $request->waktu_pulang) {
            $data['waktu_pulang'] = $request->waktu_pulang . ':00';
            $data['status_pulang'] = $request->status_pulang ?: 'tepat_waktu';
        }

        $absensi->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Data absensi berhasil diupdate'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $absensi = Absensi::findOrFail($id);

        // Hapus foto jika ada
        if ($absensi->foto_masuk && Storage::disk('public')->exists($absensi->foto_masuk)) {
            Storage::disk('public')->delete($absensi->foto_masuk);
        }
        if ($absensi->foto_pulang && Storage::disk('public')->exists($absensi->foto_pulang)) {
            Storage::disk('public')->delete($absensi->foto_pulang);
        }

        $absensi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data absensi berhasil dihapus'
        ]);
    }

    /**
     * Get absensi data for AJAX.
     */
    public function show($id)
    {
        $absensi = Absensi::with('user')->findOrFail($id);
        return response()->json($absensi);
    }
}
