<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HasilPerhitungan extends Model
{
    use HasFactory;

    protected $table = 'hasil_perhitungan';
    protected $fillable = [
        'alternatif_id',
        'periode',
        'nilai_preferensi',
        'peringkat',
        'metode',
    ];

    // Relasi ke RuasJalan (data_jalan)
    public function alternatif()
    {
        return $this->belongsTo(RuasJalan::class, 'alternatif_id');
    }
}