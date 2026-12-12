<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemain extends Model
{
    public const CABANG = [
        'Panjat Tebing - Lead',
        'Panjat Tebing - Speed',
        'Panjat Tebing - Boulder',
    ];

    protected $table = 'pemains';
    protected $primaryKey = 'id_pemain';
    protected $fillable = [
        'gambar', 
        'nama_pemain', 
        'cabang_olahraga', 
        'klub', 
        'usia'
        ];
}