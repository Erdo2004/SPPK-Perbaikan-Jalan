<?php

namespace App\Http\Controllers;

use App\Models\RuasJalan;
use Illuminate\Http\Request;

class KelolaJalanController extends Controller
{
    // ===============================
    // TAMPILKAN DATA
    // ===============================
    public function kelolaJalan()
    {
        $jalan = RuasJalan::orderBy('id', 'desc')->get();
        return view('admin.kelolaJalan', compact('jalan'));
    }

    // ===============================
    // TAMBAH DATA
    // ===============================
    public function tambahJalan(Request $request)
    {
        RuasJalan::create([
            'Nama_Ruas' => $request->Nama_Ruas,
            'Kecamatan' => $request->kecamatan,
            'Panjang_ruas' => $request->panjang,
            'Lebar_ruas' => $request->lebar,
            'Hotmix' => $request->hotmix,
            'Lapen' => $request->lapen,
            'Beton' => $request->beton,
            'Telford' => $request->telford,
            'Tanah' => $request->tanah,
            'baik_km' => $request->baik,
            'sedang_km' => $request->sedang,
            'rusak_ringan_km' => $request->ringan,
            'rusak_berat_km' => $request->berat,
            'lhr' => $request->lhr,
            'akses' => $request->akses
        ]);

        return redirect()->route('admin.kelolaJalan')
            ->with('success', 'Data jalan berhasil ditambahkan');
    }

    // ===============================
    // UPDATE DATA (FIXED)
    // ===============================
    // ===============================
// UPDATE DATA (FIXED)
// ===============================
// ===============================
// UPDATE DATA (FIXED)
// ===============================
public function updateJalan(Request $request, $id)
{
    $jalan = RuasJalan::findOrFail($id);

    $jalan->update([
        'Nama_Ruas' => $request->Nama_Ruas,
        'Kecamatan' => $request->Kecamatan,
        'Panjang_ruas' => $request->Panjang_ruas,
        'Lebar_ruas' => $request->Lebar_ruas,
        'Hotmix' => $request->Hotmix ?? 0,
        'Lapen' => $request->Lapen ?? 0,
        'Beton' => $request->Beton ?? 0,
        'Telford' => $request->Telford ?? 0,
        'Tanah' => $request->Tanah ?? 0,
        'baik_km' => $request->baik_km ?? 0,
        'sedang_km' => $request->sedang_km ?? 0,
        'rusak_ringan_km' => $request->rusak_ringan_km ?? 0,
        'rusak_berat_km' => $request->rusak_berat_km ?? 0,
        'lhr' => $request->lhr ?? 0,
        'akses' => $request->akses
    ]);

    return redirect()->route('admin.kelolaJalan')
        ->with('success', 'Data jalan berhasil diupdate');
}
    // ===============================
    // HAPUS DATA
    // ===============================
    public function hapusJalan($id)
    {
        RuasJalan::findOrFail($id)->delete();

        return redirect()->route('admin.kelolaJalan')
            ->with('success', 'Data jalan berhasil dihapus');
    }
    // ===============================
// GET DETAIL JALAN (untuk AJAX)
// ===============================
public function getDetailJalan($id)
{
    try {
        $jalan = RuasJalan::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $jalan
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Data tidak ditemukan'
        ], 404);
    }
}
}