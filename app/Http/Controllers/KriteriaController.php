<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KriteriaController extends Controller
{
    // Menampilkan halaman utama
    public function kelolaKriteria()
    {
        $kriteriaData = Kriteria::orderBy('kode_kriteria', 'asc')->get();
        $totalBobot = Kriteria::sum('bobot');
        
        return view('admin.kelolaKriteria', compact('kriteriaData', 'totalBobot'));
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_kriteria' => 'required|string|max:10|unique:kriteria,kode_kriteria',
            'nama_kriteria' => 'required|string|max:100',
            'jenis_kriteria' => 'required|in:benefit,cost',
            'bobot' => 'required|numeric|min:0|max:1'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validasi gagal!');
        }

        try {
            // Cek total bobot
            $totalBobotSekarang = Kriteria::sum('bobot');
            if (($totalBobotSekarang + $request->bobot) > 1) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Total bobot tidak boleh melebihi 1.00!');
            }

            Kriteria::create([
                'kode_kriteria' => strtoupper($request->kode_kriteria),
                'nama_kriteria' => $request->nama_kriteria,
                'jenis_kriteria' => $request->jenis_kriteria,
                'bobot' => $request->bobot
            ]);

            return redirect()->route('admin.kelolaKriteria')
                ->with('success', 'Kriteria berhasil ditambahkan!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Untuk mendapatkan data edit (AJAX)
    public function edit($id)
    {
        try {
            $kriteria = Kriteria::findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $kriteria->id,
                    'kode_kriteria' => $kriteria->kode_kriteria,
                    'nama_kriteria' => $kriteria->nama_kriteria,
                    'jenis_kriteria' => $kriteria->jenis_kriteria,
                    'bobot' => $kriteria->bobot
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }
    }

    // Update data
    public function update(Request $request, $id)
{
    $kriteria = Kriteria::find($id);
    $kriteria->nama_kriteria = $request->nama_kriteria;
    $kriteria->jenis_kriteria = $request->jenis_kriteria;
    $kriteria->bobot = $request->bobot;
    $kriteria->save();
    
    return redirect('/kelolaKriteria')->with('success', 'Data berhasil diupdate');
}
    // Hapus data
    public function destroy($id)
    {
        try {
            $kriteria = Kriteria::findOrFail($id);
            $kriteria->delete();

            return redirect()->route('admin.kelolaKriteria')
                ->with('success', 'Kriteria berhasil dihapus!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
}