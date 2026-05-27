<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    /**
     * HALAMAN LIST GURU (INDEX)
     */
    public function index()
    {
        $guru = User::where('role', 'guru')
            ->latest()
            ->get();

        return view('admin.guru.index', compact('guru'));
    }

    /**
     * DASHBOARD ADMIN (STATISTIK)
     */
    public function dashboard()
    {
        return view('admin.dashboard', [
            'totalGuru' => User::whereRaw('LOWER(role) = ?', ['guru'])->count(),
            'totalKelas' => 0,
            'totalMapel' => 0,
        ]);
    }

    /**
     * SHOW DATA (AJAX EDIT)
     */
    public function show($id)
    {
        $guru = User::where('role', 'guru')->findOrFail($id);

        return response()->json($guru);
    }

    /**
     * STORE GURU
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'nip' => 'nullable',
            'password' => 'required|min:6',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'nip' => $request->nip,
            'role' => 'guru',
            'password' => Hash::make($request->password),
            'is_active' => 1,
        ];

        if ($request->hasFile('foto')) {
            $data['foto_profil'] = $request->file('foto')->store('guru', 'public');
        }

        $guru = User::create($data);

        return response()->json([
            'status' => true,
            'message' => 'Guru berhasil ditambahkan',
            'data' => $guru
        ]);
    }

    /**
     * UPDATE GURU
     */
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:users,id',
            'email' => 'required|email|unique:users,email,' . $request->id,
        ]);

        $guru = User::where('role', 'guru')->findOrFail($request->id);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'nip' => $request->nip,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('foto')) {

            if ($guru->foto_profil) {
                Storage::disk('public')->delete($guru->foto_profil);
            }

            $data['foto_profil'] = $request->file('foto')->store('guru', 'public');
        }

        $guru->update($data);

        return response()->json([
            'status' => true,
            'message' => 'Guru berhasil diupdate'
        ]);
    }

    /**
     * DELETE GURU
     */
    public function delete(Request $request)
    {
        $guru = User::where('role', 'guru')->findOrFail($request->id);

        if ($guru->foto_profil) {
            Storage::disk('public')->delete($guru->foto_profil);
        }

        $guru->delete();

        return response()->json([
            'status' => true,
            'message' => 'Guru berhasil dihapus'
        ]);
    }
}
