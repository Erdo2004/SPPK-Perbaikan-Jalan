<?php

namespace App\Http\Controllers;

use App\Models\RuasJalan;
use App\Models\Kriteria;
use App\Models\SubKriteriaPerkerasan;
use App\Models\SubKriteriaKondisi;
use App\Services\VikorService;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;


class PrioritasController extends Controller
{
   public function prioritasJalan()
    {
        // Ambil semua data jalan
        $jalan = RuasJalan::all();

        // Ambil daftar kecamatan unik
        $kecamatanList = RuasJalan::select('kecamatan')
            ->distinct()
            ->pluck('kecamatan');

        // Ambil data kriteria dan subkriteria
        $kriteria = Kriteria::all();
        $subPerkerasan = SubKriteriaPerkerasan::all();
        $subKondisi = SubKriteriaKondisi::all();

        return view('admin.prioritasJalan', compact(
            'jalan',
            'kecamatanList',
            'kriteria',
            'subPerkerasan',
            'subKondisi'
        ));
    }
public function hitungVikor(Request $request, VikorService $vikorService)
{
    $request->validate([
        'jalan_ids' => 'required|array',
        'jalan_ids.*' => 'exists:data_jalan,id'
    ]);

    $filterKondisi = $request->input('filter_kondisi', 'all'); // default 'all'
    $hasil = $vikorService->hitung($request->jalan_ids, $filterKondisi);

    session([
        'hasil_vikor' => $hasil,
        'last_jalan_ids' => $request->jalan_ids,
        'last_filter_kondisi' => $filterKondisi,
    ]);

    return redirect()->route('admin.HasilPerhitungan');
}
public function hasilPerhitungan()
{
    $hasil = session('hasil_vikor');
    if (!$hasil) {
        return redirect()->route('admin.prioritasJalan')
                         ->with('error', 'Belum ada perhitungan.');
    }

    $jalanIds = $hasil['ranking']->pluck('id')->toArray();
    $jalanData = RuasJalan::whereIn('id', $jalanIds)->get()->keyBy('id');

    // Ambil parameter terakhir dari session, dengan default 'all'
    $lastJalanIds = session('last_jalan_ids', []);
    $lastFilter = session('last_filter_kondisi', 'all');

    // Konversi kode filter ke teks yang bisa dibaca
    $filterDisplay = match($lastFilter) {
        'all'    => 'Semua',
        'sedang' => 'Sedang',
        'ringan' => 'Rusak Ringan',
        'berat'  => 'Rusak Berat',
        default  => 'Semua',
    };

    return view('admin.HasilPerhitungan', compact('hasil', 'jalanData', 'lastJalanIds', 'lastFilter', 'filterDisplay'));
}

public function hasilPdf()
{
    $hasil = session('hasil_vikor');
    if (!$hasil) {
        return redirect()->route('admin.prioritasJalan')
                         ->with('error', 'Belum ada data untuk diunduh.');
    }

    $pdf = Pdf::loadView('admin.hasil_pdf', compact('hasil'));
    return $pdf->download('hasil_prioritas_vikor.pdf');
}
public function filter(Request $request, VikorService $vikorService)
{
    $kondisi = $request->get('kondisi'); // nilai: 'Sedang', 'Rusak Ringan', 'Rusak Berat', atau 'Semua'

    // Ambil ID jalan berdasarkan filter kondisi
    $query = RuasJalan::query();

    if ($kondisi && $kondisi !== 'Semua') {
        // Asumsi ada kolom 'kondisi' di tabel ruas_jalan
        // Jika tidak ada, sesuaikan dengan logika penentuan kondisi (misal berdasarkan nilai maksimum kolom sedang_km, rusak_ringan_km, rusak_berat_km)
        $query->where('kondisi', $kondisi);
    }

    $jalanIds = $query->pluck('id')->toArray();

    // Jika tidak ada data, kembalikan baris kosong
    if (empty($jalanIds)) {
        return response()->json(['html' => '<tr><td colspan="4">Tidak ada data</td></tr>']);
    }

    // Hitung ulang VIKOR hanya untuk data yang difilter
    $hasil = $vikorService->hitung($jalanIds);

    // Ambil data ranking dari hasil service
    $ranking = $hasil['ranking'] ?? collect();

    // Kembalikan view parsial yang berisi baris tabel
    $html = view('partials.tabel_prioritas', compact('ranking'))->render();

    return response()->json(['html' => $html]);
}

}



  