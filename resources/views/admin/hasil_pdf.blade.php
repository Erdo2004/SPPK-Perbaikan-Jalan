<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Hasil Perhitungan VIKOR</title>

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            line-height:1.5;
        }

        h2,h3,h4{
            margin-bottom:5px;
        }

        h2,h3{
            text-align:center;
        }

        table{
            border-collapse:collapse;
            width:100%;
            margin-top:10px;
            margin-bottom:15px;
        }

        th,td{
            border:1px solid #000;
            padding:5px;
        }

        th{
            background:#eaeaea;
            text-align:center;
        }

        .text-center{
            text-align:center;
        }

        .text-left{
            text-align:left;
        }

        .section{
            margin-top:20px;
        }

        .justify{
            text-align:justify;
        }

        .sub-table{
            margin-top:5px;
            margin-bottom:5px;
            width:90%;
            margin-left:auto;
            margin-right:auto;
        }
        .sub-table th{
            background:#f0f0f0;
        }
    </style>
</head>
<body>

    <h2>LAPORAN HASIL PERHITUNGAN</h2>
    <h3>METODE VIKOR</h3>

    <hr>

    <div class="section">
        <h4>A. Deskripsi Perhitungan</h4>

        <p class="justify">
            Metode VIKOR (VlseKriterijumska Optimizacija I Kompromisno Resenje)
            merupakan metode pengambilan keputusan multikriteria yang digunakan
            untuk menentukan alternatif terbaik berdasarkan solusi kompromi.
            Pada sistem ini metode VIKOR digunakan untuk menentukan prioritas
            perbaikan jalan berdasarkan kriteria yang telah ditentukan.
        </p>

        <p>
            Tahapan perhitungan yang dilakukan meliputi:
        </p>

        <ol>
            <li>Pembentukan matriks keputusan.</li>
            <li>Normalisasi nilai kriteria.</li>
            <li>Menentukan nilai terbaik (f*) dan terburuk (f-).</li>
            <li>Menghitung Utility Measure (S).</li>
            <li>Menghitung Regret Measure (R).</li>
            <li>Menghitung Indeks VIKOR (Q).</li>
            <li>Melakukan perangkingan berdasarkan nilai Q terkecil.</li>
        </ol>
    </div>

    {{-- BOBOT KRITERIA DAN SUB BOBOT --}}
    @if(isset($kriterias))
    <div class="section">
        <h4>B. Bobot Kriteria dan Sub Bobot</h4>

        {{-- 1. Bobot utama kriteria --}}
        <h5>B.1 Bobot Kriteria</h5>
        <table>
            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th>Kriteria</th>
                    <th width="20%">Bobot</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kriterias as $index => $kriteria)
                <tr>
                    <td class="text-center">{{ $index+1 }}</td>
                    <td>{{ $kriteria->nama_kriteria }}</td>
                    <td class="text-center">{{ $kriteria->bobot }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- 2. Sub bobot per kriteria --}}
        <h5>B.2 Sub Bobot Kriteria</h5>
        @foreach($kriterias as $index => $kriteria)
            <p><strong>{{ $index+1 }}. {{ $kriteria->nama_kriteria }}</strong></p>
            @if(isset($kriteria->subKriterias) && $kriteria->subKriterias->count() > 0)
                <table class="sub-table">
                    <thead>
                        <tr>
                            <th width="10%">No</th>
                            <th>Sub Kriteria</th>
                            <th width="25%">Bobot Sub</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kriteria->subKriterias as $subIdx => $sub)
                        <tr>
                            <td class="text-center">{{ $subIdx+1 }}</td>
                            <td>{{ $sub->nama_sub_kriteria }}</td>
                            <td class="text-center">{{ $sub->bobot_sub }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p style="margin-left:20px; font-style:italic;">Tidak ada sub‑kriteria untuk kriteria ini.</p>
            @endif
            <br>
        @endforeach
    </div>
    @endif

    {{-- HASIL NILAI Q --}}
    <div class="section">
        <h4>C. Hasil Perhitungan Nilai Q (Index VIKOR)</h4>

        <table>
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Jalan</th>
                    <th width="15%">Nilai Q</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil['ranking'] as $index => $item)
                <tr>
                    <td class="text-center">{{ $index+1 }}</td>
                    <td>{{ $item->nama_jalan }}</td>
                    <td class="text-center">
                        {{ number_format($item->skor_q ?? 0,5) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- RANKING --}}
    <div class="section">
        <h4>D. Ranking Prioritas Perbaikan Jalan</h4>

        <table>
            <thead>
                <tr>
                    <th width="10%">Peringkat</th>
                    <th>Nama Jalan</th>
                    <th width="20%">Nilai Q</th>
                    <th width="20%">Periode</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil['ranking'] as $item)
                <tr>
                    <td class="text-center">{{ $item->peringkat }}</td>
                    <td>{{ $item->nama_jalan }}</td>
                    <td class="text-center">
                        {{ number_format($item->skor_q,5) }}
                    </td>
                    <td class="text-center">
                        {{ now()->format('d/m/Y') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- KESIMPULAN --}}
    <div class="section">
        <h4>E. Kesimpulan</h4>

        <p class="justify">
            Berdasarkan hasil perhitungan menggunakan metode VIKOR terhadap
            {{ count($hasil['ranking']) }} alternatif jalan yang dianalisis,
            diperoleh urutan prioritas perbaikan jalan berdasarkan nilai
            indeks VIKOR (Q).
        </p>

        <p class="justify">
            Jalan yang memperoleh prioritas tertinggi adalah
            <strong>{{ $hasil['ranking']->first()->nama_jalan }}</strong>
            dengan nilai Q sebesar
            <strong>{{ number_format($hasil['ranking']->first()->skor_q,5) }}</strong>.
            Nilai tersebut merupakan nilai kompromi terbaik sehingga jalan
            tersebut direkomendasikan sebagai prioritas utama dalam pelaksanaan
            perbaikan jalan.
        </p>

        <p class="justify">
            Semakin kecil nilai Q yang diperoleh suatu alternatif,
            maka semakin tinggi tingkat prioritas alternatif tersebut untuk
            dipilih sebagai solusi terbaik berdasarkan seluruh kriteria yang
            digunakan dalam proses pengambilan keputusan.
        </p>
    </div>

</body>
</html>