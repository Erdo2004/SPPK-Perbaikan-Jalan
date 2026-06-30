<?php

namespace App\Services;

use App\Models\RuasJalan;
use App\Models\Kriteria;
use App\Models\SubKriteriaPerkerasan;
use App\Models\SubKriteriaKondisi;
use App\Models\HasilPerhitungan;
use Exception;

class VikorService
{
    public function hitung(array $jalanIds, $filterKondisi = null)
    {
        // Ambil data jalan
        $jalan = RuasJalan::whereIn('id', $jalanIds)->get();
        if ($jalan->isEmpty()) {
            return ['ranking' => collect()];
        }

        // Ambil semua data kriteria
        $kriteria = Kriteria::all()->keyBy('kode_kriteria');
        
        // Kode Kriteria (C1, C2, C3, C4)
        $kodeKriteria = ['C1', 'C2', 'C3', 'C4'];
        foreach ($kodeKriteria as $kode) {
            if (!$kriteria->has($kode)) {
                throw new Exception("Kriteria dengan kode {$kode} tidak ditemukan.");
            }
        }

        // Bobot dan jenis kriteria dari database
        $bobotKriteria = [
            'panjang_kerusakan' => $kriteria->get('C1')->bobot,
            'kondisi'           => $kriteria->get('C2')->bobot,
            'perkerasan'        => $kriteria->get('C3')->bobot,
            'lhr'               => $kriteria->get('C4')->bobot,
        ];

        $jenisKriteria = [
            'panjang_kerusakan' => $kriteria->get('C1')->jenis_kriteria,
            'kondisi'           => $kriteria->get('C2')->jenis_kriteria,
            'perkerasan'        => $kriteria->get('C3')->jenis_kriteria,
            'lhr'               => $kriteria->get('C4')->jenis_kriteria,
        ];

        // mengambil semua subkriteria perkerasan
        $subPerkerasan = SubKriteriaPerkerasan::all()->keyBy(function($item) {
            return strtolower($item->Kriteria);
        });
        $namaPerkerasan = ['Hotmix', 'Lapen', 'Beton', 'Telford', 'Tanah'];
        $bobotPerkerasan = [];
        foreach ($namaPerkerasan as $nama) {
            $key = strtolower($nama);
            if (!isset($subPerkerasan[$key])) {
                throw new Exception("Subkriteria perkerasan '{$nama}' tidak ditemukan.");
            }
            $bobotPerkerasan[$nama] = $subPerkerasan[$key]->bobot;
        }

        // mengambil semua subkriteria kondisi
        $subKondisi = SubKriteriaKondisi::all()->keyBy(function($item) {
            return strtolower($item->kriteria);
        });
        $namaKondisi = ['Sedang', 'Rusak Ringan', 'Rusak Berat'];
        $bobotKondisiRaw = [];
        foreach ($namaKondisi as $nama) {
            $key = strtolower($nama);
            if (!isset($subKondisi[$key])) {
                throw new Exception("Subkriteria kondisi '{$nama}' tidak ditemukan.");
            }
            $bobotKondisiRaw[$nama] = $subKondisi[$key]->bobot;
        }

        // Normalisasi bobot kondisi (jumlah = 1)
        $totalBobotKondisi = array_sum($bobotKondisiRaw);
        if ($totalBobotKondisi == 0) {
            throw new Exception("Total bobot subkriteria kondisi tidak boleh 0.");
        }
        $bobotKondisi = [];
        foreach ($bobotKondisiRaw as $key => $value) {
            $bobotKondisi[$key] = $value / $totalBobotKondisi;
        }

        // Kumpulkan data mentah (tanpa normalisasi min-max)
        $dataMentah = [];
        foreach ($jalan as $j) {
            $dataMentah[$j->id] = [
                'Hotmix'            => $j->Hotmix ?? 0,
                'Lapen'             => $j->Lapen ?? 0,
                'Beton'             => $j->Beton ?? 0,
                'Telford'           => $j->Telford ?? 0,
                'Tanah'             => $j->Tanah ?? 0,
                'sedang_km'         => $j->sedang_km ?? 0,
                'rusak_ringan_km'   => $j->rusak_ringan_km ?? 0,
                'rusak_berat_km'    => $j->rusak_berat_km ?? 0,
                'lhr'               => $j->lhr ?? 0,
            ];

            // Hitung panjang kerusakan berdasarkan filter
            if ($filterKondisi && $filterKondisi !== 'all') {
                $kolom = '';
                switch ($filterKondisi) {
                    case 'sedang': $kolom = 'sedang_km'; break;
                    case 'ringan': $kolom = 'rusak_ringan_km'; break;
                    case 'berat': $kolom = 'rusak_berat_km'; break;
                }
                $dataMentah[$j->id]['panjang_kerusakan_mentah'] = $dataMentah[$j->id][$kolom];
            } else {
                $dataMentah[$j->id]['panjang_kerusakan_mentah'] = 
                    $dataMentah[$j->id]['sedang_km'] + 
                    $dataMentah[$j->id]['rusak_ringan_km'] + 
                    $dataMentah[$j->id]['rusak_berat_km'];
            }
        }

        // Tentukan kolom kondisi yang akan dipakai (jika filter)
        $kolomKondisi = null;
        if ($filterKondisi && $filterKondisi !== 'all') {
            switch ($filterKondisi) {
                case 'sedang': $kolomKondisi = 'sedang_km'; break;
                case 'ringan': $kolomKondisi = 'rusak_ringan_km'; break;
                case 'berat': $kolomKondisi = 'rusak_berat_km'; break;
            }
        }

        // Hitung nilai agregat untuk setiap kriteria (langsung dari data mentah)
        $nilaiKriteria = [];
        foreach ($jalan as $j) {
            $id = $j->id;
            $data = $dataMentah[$id];

            // Skor perkerasan: jumlah (panjang jenis * bobot subkriteria)
            $skorPerkerasan = 
                $data['Hotmix'] * $bobotPerkerasan['Hotmix'] +
                $data['Lapen'] * $bobotPerkerasan['Lapen'] +
                $data['Beton'] * $bobotPerkerasan['Beton'] +
                $data['Telford'] * $bobotPerkerasan['Telford'] +
                $data['Tanah'] * $bobotPerkerasan['Tanah'];

            // Skor kondisi
            if ($kolomKondisi) {
                // Jika filter, gunakan panjang kondisi tertentu (tanpa bobot subkriteria)
                $skorKondisi = $data[$kolomKondisi];
            } else {
                // Jika tidak filter, jumlahkan dengan bobot subkriteria yang sudah dinormalisasi
                $skorKondisi = 
                    $data['sedang_km'] * $bobotKondisi['Sedang'] +
                    $data['rusak_ringan_km'] * $bobotKondisi['Rusak Ringan'] +
                    $data['rusak_berat_km'] * $bobotKondisi['Rusak Berat'];
            }

            $nilaiKriteria[$id] = [
                'perkerasan'        => $skorPerkerasan,
                'kondisi'           => $skorKondisi,
                'lhr'               => $data['lhr'],
                'panjang_kerusakan' => $data['panjang_kerusakan_mentah'],
            ];
        }

        // f* dan f- (ideal dan anti-ideal)
        $fStar = [];
        $fMin = [];
        $kriteriaList = ['perkerasan', 'kondisi', 'lhr', 'panjang_kerusakan'];
        foreach ($kriteriaList as $k) {
            $values = array_column($nilaiKriteria, $k);
            $fStar[$k] = max($values);
            $fMin[$k] = min($values);
        }

        // Hitung S (utilitas kelompok) dan R (penyesalan individu)
        $S = [];
        $R = [];
        foreach ($jalan as $j) {
            $id = $j->id;
            $s = 0;
            $r = 0;
            foreach ($kriteriaList as $k) {
                $nilai = $nilaiKriteria[$id][$k];
                $fk = $fStar[$k];
                $fmk = $fMin[$k];
                $selisih = $fk - $fmk;

                if ($selisih == 0) {
                    $normalisasi = 0;
                } else {
                    if ($jenisKriteria[$k] == 'benefit') {
                        $normalisasi = ($fk - $nilai) / $selisih;
                    } else { // cost
                        $normalisasi = ($nilai - $fmk) / $selisih;
                    }
                }
                $weighted = $bobotKriteria[$k] * $normalisasi;
                $s += $weighted;
                $r = max($r, $weighted);
            }
            $S[$id] = $s;
            $R[$id] = $r;
        }

        // Hitung Q (Indeks VIKOR)
        $Sstar = min($S);
        $Smin = max($S);
        $Rstar = min($R);
        $Rmin = max($R);
        $v = 0.5;
        $Q = [];
        foreach ($jalan as $j) {
            $id = $j->id;
            $s = $S[$id];
            $r = $R[$id];
            $q = $v * (($s - $Sstar) / (($Smin - $Sstar) ?: 1)) + 
                 (1 - $v) * (($r - $Rstar) / (($Rmin - $Rstar) ?: 1));
            $Q[$id] = $q;
        }

        // Perangkingan
        asort($Q);
        $ranking = [];
        $rank = 1;
        foreach ($Q as $id => $q) {
            $ranking[$id] = $rank++;
        }

        // Simpan ke database
        HasilPerhitungan::where('metode', 'VIKOR')->delete();

        foreach ($jalan as $j) {
            HasilPerhitungan::create([
                'alternatif_id'    => $j->id,
                'periode'          => now()->format('Y-m-d'),
                'nilai_preferensi' => $Q[$j->id],
                'peringkat'        => $ranking[$j->id],
                'metode'           => 'VIKOR',
            ]);
        }

        // Ambil data untuk ditampilkan
        $hasil = HasilPerhitungan::with('alternatif')
                    ->whereIn('alternatif_id', $jalanIds)
                    ->orderBy('peringkat')
                    ->get();

        return [
            'ranking' => $hasil->map(function($item) {
                return (object)[
                    'id'         => $item->alternatif_id,
                    'nama_jalan' => $item->alternatif->Nama_Ruas ?? 'Tidak Diketahui',
                    'skor_q'     => $item->nilai_preferensi,
                
                    'peringkat'  => $item->peringkat,
                ];
            }),
        ];
    }
}