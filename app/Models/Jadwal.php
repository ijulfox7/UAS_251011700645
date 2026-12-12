<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwals';
    protected $primaryKey = 'id_jadwal';
    protected $fillable = ['nama_pertandingan', 'cabang_olahraga', 'tanggal', 'waktu', 'lokasi'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }
}