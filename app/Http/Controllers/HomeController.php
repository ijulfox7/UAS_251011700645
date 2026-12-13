<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Pemain;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'jadwals' => Jadwal::whereDate('tanggal', '>=', today('Asia/Jakarta')->toDateString())
                ->orderBy('tanggal')->orderBy('waktu')->get(),
            'pemains' => Pemain::orderBy('nama_pemain')->get(),
        ]);
    }
}