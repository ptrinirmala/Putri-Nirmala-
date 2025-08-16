<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RiwayatController extends Controller
{
    public function index()
    {
        // Ambil data riwayat dari model (contoh: RiwayatHewan)
        // $riwayat = RiwayatHewan::all();

        // Untuk contoh ini kita dummy data saja
        $riwayat = [
            [
                'hewan' => 'Nuri Raja Ambon',
                'tanggal_masuk' => '2025-08-07',
                'tanggal_keluar' => '2025-08-10',
                'asal' => 'Seram',
                'kondisi' => 'baik',
                'jumlah' => 1,
                'dokumentasi' => 'nuri.jpg',
            ],
            // data lain
        ];

        return view('riwayat.index', compact('riwayat'));
    }
}
