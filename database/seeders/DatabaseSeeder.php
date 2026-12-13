<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Pemain;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
       $this->call(UserSeeder::class);

        $pemains = [
            ['Raka Pratama', 'Panjat Tebing - Speed', 'Vertikal Climbing Club', 21],
            ['Dinda Ayu', 'Panjat Tebing - Lead', 'Tebing Nusantara', 19],
            ['Bagas Saputra', 'Panjat Tebing - Boulder', 'Cadas Muda', 23],
        ];

        Storage::disk('public')->makeDirectory('pemain');

        foreach ($pemains as $i => [$nama, $cabang, $klub, $usia]) {
            // gambar pengganti berwarna polos
            $path = 'pemain/contoh-'.($i + 1).'.png';
            $img = imagecreatetruecolor(400, 400);
            imagefill($img, 0, 0, imagecolorallocate($img, 194, 65 + $i * 40, 12));
            imagepng($img, Storage::disk('public')->path($path));

            Pemain::updateOrCreate(
                ['nama_pemain' => $nama],
                ['gambar' => $path, 'cabang_olahraga' => $cabang, 'klub' => $klub, 'usia' => $usia]
            );
        }

        foreach (Pemain::CABANG as $i => $cabang) {
            Jadwal::updateOrCreate(
                ['nama_pertandingan' => 'Kejuaraan '.$cabang],
                [
                    'cabang_olahraga' => $cabang,
                    'tanggal' => today()->addDays(7 * ($i + 1)),
                    'waktu' => '09:00',
                    'lokasi' => 'GOR Panjat Tebing Tangerang Selatan',
                ]
            );
        }
    }
}