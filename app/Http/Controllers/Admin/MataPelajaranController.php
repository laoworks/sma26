<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataPelajaran;
use Illuminate\Http\Request;

class MataPelajaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mapel = MataPelajaran::orderBy('nama_mapel', 'asc')->get();
        return view('admin.mapel.index', compact('mapel'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:100|unique:mata_pelajaran,nama_mapel',
            'kkm' => 'required|integer|min:0|max:100'
        ]);

        MataPelajaran::create([
            'nama_mapel' => $request->nama_mapel,
            'kkm' => $request->kkm
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data mata pelajaran berhasil ditambahkan'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        return response()->json($mapel);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $mapel = MataPelajaran::findOrFail($id);

        $request->validate([
            'nama_mapel' => 'required|string|max:100|unique:mata_pelajaran,nama_mapel,' . $id,
            'kkm' => 'required|integer|min:0|max:100'
        ]);

        $mapel->update([
            'nama_mapel' => $request->nama_mapel,
            'kkm' => $request->kkm
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data mata pelajaran berhasil diupdate'
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mapel = MataPelajaran::findOrFail($id);
        $mapel->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data mata pelajaran berhasil dihapus'
        ]);
    }
}
