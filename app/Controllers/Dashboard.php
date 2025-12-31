<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PelangganModel;
use App\Models\TransaksiModel;
use App\Models\BarangModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $pelangganModel = new PelangganModel();
        $transaksiModel = new TransaksiModel();
        $barangModel = new BarangModel();

        $data = [
            'title' => 'Dashboard',
            'totalPelanggan' => $pelangganModel->countAll(),
            'totalTransaksi' => $transaksiModel->countAll(),
            'totalBarang' => $barangModel->countAll()
        ];

        return view('dashboard/index', $data);
    }
}
