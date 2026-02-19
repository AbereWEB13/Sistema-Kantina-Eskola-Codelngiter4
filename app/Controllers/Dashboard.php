<?php

namespace App\Controllers;

use App\Models\M_Costumer;
use App\Models\M_Kategoria;
use App\Models\M_Fatin;
use App\Models\M_Produtu;
use App\Models\M_Order;
use App\Models\M_Kontraktu;
use App\Models\M_Pagamentu;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('loggedIn')) {
            // Kalau user belum login, redirect ke halaman login
            return redirect()->to('/auth/login');
        }


        $customer = new M_Costumer();
        $kategoria = new M_Kategoria();
        $fatin = new M_Fatin();
        $produto = new M_Produtu();
        $order = new M_Order();
        $kontraktu = new M_Kontraktu();
        $pagamentu = new M_Pagamentu();

        $data = [
            'total_customer'   => $customer->countAllResults(),
            'total_kategoria'  => $kategoria->countAllResults(),
            'total_fatin' => $fatin->countAllResults(),
            'total_produto' => $produto->countAllResults(),
            'total_order'     => $order->countAllResults(),
            'total_kontraktu' => $kontraktu->countAllResults(),
            'total_pagamentu' => $pagamentu->countAllResults(),
        ];

        return view('dashboard', $data);
    }
}
