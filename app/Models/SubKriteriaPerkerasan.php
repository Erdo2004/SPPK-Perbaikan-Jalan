<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKriteriaPerkerasan extends Model
{
    use HasFactory;

    protected $table = 'sub_kriteria_perkerasan';
    protected $primaryKey = 'id';
    public $timestamps = true; // jika tabel punya created_at & updated_at
    protected $fillable = ['Kriteria', 'bobot']; // <- PASTIKAN INI ADA
}