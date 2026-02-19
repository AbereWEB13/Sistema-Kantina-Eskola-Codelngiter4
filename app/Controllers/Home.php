<?php

namespace App\Controllers;

use App\Models\M_Fatin;
use App\Models\M_Produtu; // tambahkan model produk

class Home extends BaseController
{
    public function index()
    {
        // Ambil data dari tabel Fatin
        $modelFatin = new M_Fatin();
        $data['fatin'] = $modelFatin->findAll();

        // Ambil data dari tabel Produtu
        $modelProdutu = new M_Produtu();
        $data['produtu'] = $modelProdutu->findAll();

        // Kirim semua data ke view
        return view('home', $data);
    }
}
