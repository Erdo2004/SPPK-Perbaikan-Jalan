@extends('layouts.app')

@section('title', 'Hasil Perhitungan VIKOR')
@section('page-title', 'Hasil Perhitungan VIKOR')

@section('content')
<style>
/* Paksa tampilan di modal detail */
#detailJalanModal .table td,
#detailJalanModal .table th {
    color: #212529 !important;
    background-color: transparent !important;
}
#detailJalanModal .table tr {
    display: table-row !important;
    visibility: visible !important;
}
#detailJalanModal .table {
    background-color: white !important;
}
#detailJalanModal [style*="display: none"] {
    display: table-row !important;
}
</style>
<div class="alert alert-info">
    <strong>Info:</strong> Perhitungan dilakukan pada {{ $hasil['ranking']->count() }} jalan 
    dengan filter <strong>{{ $filterDisplay }}</strong>.
</div>
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <a href="{{ route('admin.prioritasJalan') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
    <div class="d-flex gap-2 align-items-center">
        @if(!empty($lastJalanIds))
        <form method="POST" action="{{ route('admin.hitungVikor') }}" class="d-flex gap-2 align-items-center">
            @csrf
            @foreach($lastJalanIds as $id)
                <input type="hidden" name="jalan_ids[]" value="{{ $id }}">
            @endforeach
            <select name="filter_kondisi" class="form-select form-select-sm" style="width: auto;">
                <option value="all" {{ $lastFilter == 'all' ? 'selected' : '' }}>Semua</option>
                <option value="sedang" {{ $lastFilter == 'sedang' ? 'selected' : '' }}>Sedang</option>
                <option value="ringan" {{ $lastFilter == 'ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                <option value="berat" {{ $lastFilter == 'berat' ? 'selected' : '' }}>Rusak Berat</option>
            </select>
            <button type="submit" class="btn btn-warning">
                <i class="bi bi-arrow-repeat me-2"></i> Hitung Ulang
            </button>
        </form>
        @endif
        <a href="{{ route('admin.hasil-pdf') }}" class="btn btn-danger">
            <i class="bi bi-file-pdf"></i> Download PDF
        </a>
    </div>
</div>

<div class="card shadow-sm">
   <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Peringkat Prioritas Jalan (Metode VIKOR)</h5>
    <div class="input-group" style="width: 250px;">
        <span class="input-group-text bg-white border-0"><i class="bi bi-search"></i></span>
        <input type="text" id="searchInput" class="form-control form-control-sm" placeholder="Cari nama jalan...">
    </div>
</div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Jalan</th>
                    <th>Nilai Preferensi (Q)</th>
                    <th>Metode</th>
                    <th>Periode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil['ranking'] as $item)
                <tr>
                    <td class="text-center">{{ $item->peringkat }}</td>
                    <td>{{ $item->nama_jalan }}</td>
                    <td>{{ number_format($item->skor_q, 5) }}</td>
                    <td>VIKOR</td>
                    <td>{{ now()->format('d/m/Y') }}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-info" 
                                onclick="showDetail({{ $item->id }})"
                                data-bs-toggle="modal" data-bs-target="#detailJalanModal">
                            <i class="bi bi-eye"></i> Detail
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL DETAIL JALAN -->
<div class="modal fade" id="detailJalanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="bi bi-info-circle me-2"></i>Detail Jalan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <!-- Informasi Umum -->
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-light fw-bold">Informasi Umum</div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr><th width="40%">Nama Jalan:</th><td id="detail_nama">-</td></tr>
                                    <tr><th>Kecamatan:</th><td id="detail_kecamatan">-</td></tr>
                                    <tr><th>Panjang:</th><td id="detail_panjang">- km</td></tr>
                                    <tr><th>Lebar:</th><td id="detail_lebar">- m</td></tr>
                                    <tr><th>LHR:</th><td id="detail_lhr">- kendaraan/hari</td></tr>
                                    <tr><th>Akses:</th><td id="detail_akses">-</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Jenis Perkerasan -->
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-header bg-light fw-bold">Jenis Perkerasan (km)</div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr><th>Hotmix:</th><td id="detail_hotmix">- km</td></tr>
                                    <tr><th>Lapen:</th><td id="detail_lapen">- km</td></tr>
                                    <tr><th>Beton:</th><td id="detail_beton">- km</td></tr>
                                    <tr><th>Telford:</th><td id="detail_telford">- km</td></tr>
                                    <tr><th>Tanah:</th><td id="detail_tanah">- km</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kondisi Jalan dengan Persentase -->
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header bg-light fw-bold">Kondisi Jalan</div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="border rounded p-2 text-center bg-success text-white">
                                            <strong>Baik</strong><hr class="my-1">
                                            <span id="detail_baik">0 km</span><br>
                                            <small id="detail_baik_persen">(0%)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border rounded p-2 text-center bg-warning">
                                            <strong>Sedang</strong><hr class="my-1">
                                            <span id="detail_sedang">0 km</span><br>
                                            <small id="detail_sedang_persen">(0%)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border rounded p-2 text-center bg-warning text-dark">
                                            <strong>Rusak Ringan</strong><hr class="my-1">
                                            <span id="detail_ringan">0 km</span><br>
                                            <small id="detail_ringan_persen">(0%)</small>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="border rounded p-2 text-center bg-danger text-white">
                                            <strong>Rusak Berat</strong><hr class="my-1">
                                            <span id="detail_berat">0 km</span><br>
                                            <small id="detail_berat_persen">(0%)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Data jalan dari controller (disisipkan sebagai JSON)
    var jalanData = @json($jalanData ?? []);

    function showDetail(id) {
        var jalan = jalanData[id];
        if (!jalan) return;

        // Helper untuk nilai aman
        const safeValue = (val, defaultValue = '-') => (val !== undefined && val !== null && val !== '') ? val : defaultValue;
        const safeNumber = (val, defaultValue = '0') => (val !== undefined && val !== null && val !== '') ? val : defaultValue;

        const panjangFloat = parseFloat(jalan.Panjang_ruas) || 0;
        const baikFloat = parseFloat(jalan.baik_km) || 0;
        const sedangFloat = parseFloat(jalan.sedang_km) || 0;
        const ringanFloat = parseFloat(jalan.rusak_ringan_km) || 0;
        const beratFloat = parseFloat(jalan.rusak_berat_km) || 0;

        document.getElementById('detail_nama').innerText = safeValue(jalan.Nama_Ruas);
        document.getElementById('detail_kecamatan').innerText = safeValue(jalan.Kecamatan);
        document.getElementById('detail_panjang').innerText = panjangFloat.toFixed(2) + ' km';
        document.getElementById('detail_lebar').innerText = (parseFloat(safeNumber(jalan.Lebar_ruas)) || 0).toFixed(2) + ' m';
        document.getElementById('detail_lhr').innerText = jalan.lhr ? parseInt(jalan.lhr).toLocaleString('id-ID') + ' kendaraan/hari' : '0 kendaraan/hari';
        document.getElementById('detail_akses').innerText = safeValue(jalan.akses);

        document.getElementById('detail_hotmix').innerText = (parseFloat(safeNumber(jalan.Hotmix)) || 0).toFixed(2) + ' km';
        document.getElementById('detail_lapen').innerText = (parseFloat(safeNumber(jalan.Lapen)) || 0).toFixed(2) + ' km';
        document.getElementById('detail_beton').innerText = (parseFloat(safeNumber(jalan.Beton)) || 0).toFixed(2) + ' km';
        document.getElementById('detail_telford').innerText = (parseFloat(safeNumber(jalan.Telford)) || 0).toFixed(2) + ' km';
        document.getElementById('detail_tanah').innerText = (parseFloat(safeNumber(jalan.Tanah)) || 0).toFixed(2) + ' km';

        document.getElementById('detail_baik').innerText = baikFloat.toFixed(2) + ' km';
        document.getElementById('detail_sedang').innerText = sedangFloat.toFixed(2) + ' km';
        document.getElementById('detail_ringan').innerText = ringanFloat.toFixed(2) + ' km';
        document.getElementById('detail_berat').innerText = beratFloat.toFixed(2) + ' km';

        if (panjangFloat > 0) {
            document.getElementById('detail_baik_persen').innerText = '(' + ((baikFloat / panjangFloat) * 100).toFixed(1) + '%)';
            document.getElementById('detail_sedang_persen').innerText = '(' + ((sedangFloat / panjangFloat) * 100).toFixed(1) + '%)';
            document.getElementById('detail_ringan_persen').innerText = '(' + ((ringanFloat / panjangFloat) * 100).toFixed(1) + '%)';
            document.getElementById('detail_berat_persen').innerText = '(' + ((beratFloat / panjangFloat) * 100).toFixed(1) + '%)';
        } else {
            document.getElementById('detail_baik_persen').innerText = '(0%)';
            document.getElementById('detail_sedang_persen').innerText = '(0%)';
            document.getElementById('detail_ringan_persen').innerText = '(0%)';
            document.getElementById('detail_berat_persen').innerText = '(0%)';
        }
    }
    document.getElementById('searchInput').addEventListener('keyup', function() {
    var input = this.value.toLowerCase();
    var rows = document.querySelectorAll('tbody tr');
    rows.forEach(function(row) {
        var namaJalan = row.cells[1].innerText.toLowerCase(); // kolom nama jalan index ke-1
        if (namaJalan.includes(input)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>
@endpush