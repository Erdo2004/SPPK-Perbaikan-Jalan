<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RuasJalan extends Model
{
    use HasFactory;

    // Tentukan nama tabel
    protected $table = 'data_jalan';
    
    // Tentukan primary key
    protected $primaryKey = 'id';
    
    // Tipe data primary key (auto-increment)
    protected $keyType = 'int';
    public $incrementing = true;
    
    // Tentukan kolom yang bisa diisi
    protected $fillable = [
        'Nama_Ruas',
        'Kecamatan',
        'Panjang_ruas',
        'Lebar_ruas',
        'Hotmix',
        'Lapen',
        'Beton',
        'Telford',
        'Tanah',
        'baik_km',
        'baik_persen',
        'sedang_km',
        'sedang_persen',
        'rusak_ringan_km',
        'rusak_ringan_persen',
        'rusak_berat_km',
        'rusak_berat_persen',
        'lhr',
        'akses'
    ];
    
    // Jika menggunakan timestamps (created_at, updated_at)
    public $timestamps = false; // Set false jika tabel tidak memiliki kolom timestamps
    
    // Accessor untuk mendapatkan tingkat kerusakan berdasarkan kondisi
    public function getTingkatKerusakanAttribute()
    {
        if ($this->rusak_berat_km > 0) {
            return 'Berat';
        } elseif ($this->rusak_ringan_km > 0) {
            return 'Ringan';
        } elseif ($this->sedang_km > 0) {
            return 'Sedang';
        } else {
            return 'Baik';
        }
    }
    
  
    
    // Accessor untuk format tanggal (sesuaikan dengan kolom yang ada)
    public function getTanggalLaporanAttribute()
    {
        // Jika ada kolom created_at, gunakan itu
        if (isset($this->created_at)) {
            return date('d/m/Y', strtotime($this->created_at));
        }
        // Default tanggal hari ini
        return date('d/m/Y');
    }
    
    // Hitung total panjang jalan
    public function getTotalPanjangAttribute()
    {
        return $this->Panjang_ruas;
    }
    
    // Hitung total kerusakan
    public function getTotalKerusakanAttribute()
    {
        return $this->rusak_ringan_km + $this->rusak_berat_km + $this->sedang_km;
    }
}