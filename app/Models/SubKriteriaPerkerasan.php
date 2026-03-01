<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKriteriaPerkerasan extends Model
{
    use HasFactory;

    protected $table = 'sub_kriteria_perkerasan'; // jika nama tabel tidak jamak
    protected $fillable = ['Kriteria', 'bobot']; // kolom yang boleh diisi massal
}