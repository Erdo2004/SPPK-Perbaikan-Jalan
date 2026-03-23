<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKriteriaKondisi extends Model
{
    use HasFactory;

    protected $table = 'sub_kriteria_kondisi';
    protected $fillable = ['kriteria', 'bobot'];
    public $timestamps = true;
}