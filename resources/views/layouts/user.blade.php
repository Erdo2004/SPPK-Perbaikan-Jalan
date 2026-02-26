<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya</title>
    <!-- Bootstrap CSS sederhana -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f5f5;
            padding: 20px;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .laporan-card {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #ffc107;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .status-badge {
            font-size: 12px;
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-block;
        }
        .status-pending { background: #fff3cd; color: #856404; }
        .status-diproses { background: #cce5ff; color: #004085; }
        .status-selesai { background: #d4edda; color: #155724; }
        .status-ditolak { background: #f8d7da; color: #721c24; }
        .text-muted { color: #6c757d; font-size: 13px; }
        hr { margin: 15px 0; border: 0; border-top: 1px solid #eee; }
        .btn-sm {
            padding: 4px 10px;
            font-size: 13px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
            margin-left: 5px;
            border: 1px solid transparent;
        }
        .btn-outline-secondary {
            border-color: #6c757d;
            color: #6c757d;
            background: white;
        }
        .btn-outline-primary {
            border-color: #0d6efd;
            color: #0d6efd;
            background: white;
        }
        .btn-outline-danger {
            border-color: #dc3545;
            color: #dc3545;
            background: white;
        }
        .btn-outline-secondary:hover,
        .btn-outline-primary:hover,
        .btn-outline-danger:hover {
            color: white;
        }
        .btn-outline-secondary:hover { background: #6c757d; }
        .btn-outline-primary:hover { background: #0d6efd; }
        .btn-outline-danger:hover { background: #dc3545; }
        .btn-primary {
            background: #0d6efd;
            color: white;
            padding: 8px 16px;
            border-radius: 4px;
            text-decoration: none;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="container">
        <h3 class="mb-4">Laporan Saya</h3>
        
        @forelse($laporan ?? [] as $item)
            <div class="laporan-card">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="mb-0">{{ $item->nama_jalan }}</h5>
                    @php
                        if($item->status == 'pending') $badgeClass = 'status-pending';
                        elseif($item->status == 'diproses') $badgeClass = 'status-diproses';
                        elseif($item->status == 'selesai') $badgeClass = 'status-selesai';
                        else $badgeClass = 'status-ditolak';
                    @endphp
                    <span class="status-badge {{ $badgeClass }}">{{ ucfirst($item->status) }}</span>
                </div>
                
                <div class="text-muted mb-2">
                    {{ \Carbon\Carbon::parse($item->created_at)->format('d/m/Y') }} • 
                    {{ ucfirst(str_replace('_', ' ', $item->jenis_kerusakan)) }} • 
                    {{ $item->panjang }} m
                </div>
                
                <p class="mb-2">{{ Str::limit($item->deskripsi, 100) }}</p>
                
                @if($item->catatan_admin)
                    <div class="small text-primary bg-light p-2 rounded">
                        <strong>Catatan:</strong> {{ $item->catatan_admin }}
                    </div>
                @endif
                
                <hr>
                
                <div class="d-flex justify-content-between align-items-center">
                    <small class="text-muted">{{ \Carbon\Carbon::parse($item->updated_at)->diffForHumans() }}</small>
                    <div>
                        <!-- LINK LANGSUNG - TANPA ROUTE NAME -->
                        <a href="/laporan/{{ $item->id }}" class="btn-sm btn-outline-secondary">Detail</a>
                        
                        @if($item->status == 'pending')
                            <a href="/laporan/{{ $item->id }}/edit" class="btn-sm btn-outline-primary">Edit</a>
                            
                            <form method="POST" action="/laporan/{{ $item->id }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus laporan ini?')">Hapus</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5 bg-white rounded">
                <p class="text-muted mb-3">Belum ada laporan</p>
                <a href="/buatLaporan" class="btn-primary">Buat Laporan Baru</a>
            </div>
        @endforelse
    </div>
</body>
</html>