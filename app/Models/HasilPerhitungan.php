<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilPerhitungan extends Model
{
    protected $table = 'hasil_perhitungan';

    protected $fillable = [
        'skripsi_id',
        'nilai_q',
        'ranking'
    ];

    public function RuasJalan()
    {
        return $this->belongsTo(RuasJalan::class, 'RuasJalan_id');
    }
}