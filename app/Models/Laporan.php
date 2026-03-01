<?php
// app/Models/Laporan.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporans';

    protected $fillable = [
        'nama_jalan',
        'panjang',
        'lhr',
        'jenis_kerusakan',
        'jenis_perkerasan',
        'deskripsi',
        'foto',
        'koordinat',
        'status',
        'catatan_admin',
        'user_id',
        'tanggal_laporan',
        'tanggal_proses',
        'tanggal_selesai'
        
        

    ];

    protected $casts = [
        'panjang' => 'decimal:2',
        'lhr' => 'integer',
        'tanggal_laporan' => 'datetime',
        'tanggal_proses' => 'datetime',
        'tanggal_selesai' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relasi ke User (pelapor)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor untuk format status
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => ['badge' => 'bg-warning', 'label' => 'Menunggu'],
            'diproses' => ['badge' => 'bg-info', 'label' => 'Diproses'],
            'selesai' => ['badge' => 'bg-success', 'label' => 'Selesai'],
            'ditolak' => ['badge' => 'bg-danger', 'label' => 'Ditolak'],
            default => ['badge' => 'bg-secondary', 'label' => 'Unknown']
        };
    }

    // Accessor untuk format tingkat kerusakan
    public function getTingkatKerusakanLabelAttribute()
    {
        return match($this->jenis_kerusakan) {
            'sedang' => ['class' => 'status-sedang', 'icon' => '🟡', 'label' => 'Sedang'],
            'rusak' => ['class' => 'status-rusak', 'icon' => '🟠', 'label' => 'Rusak'],
            'rusak_parah' => ['class' => 'status-rusak-parah', 'icon' => '🔴', 'label' => 'Rusak Parah'],
            default => ['class' => 'bg-secondary', 'icon' => '⚪', 'label' => 'Unknown']
        };
    }

    // Accessor untuk format jenis perkerasan
    public function getJenisPerkerasanLabelAttribute()
    {
        return match($this->jenis_perkerasan) {
            'hotmic' => 'Hotmix',
            'lapen' => 'Lapen (Makadam)',
            'beton' => 'Beton',
            'kerikil' => 'Kerikil',
            'tanah' => 'Tanah/Belum Tembus',
            default => 'Unknown'
        };
    }

    // Scope untuk filter
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_laporan', [$startDate, $endDate]);
    }
 

    // kolom lain

}