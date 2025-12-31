<?php namespace App\Controllers;
use App\Models\BarangModel;
use App\Models\PelangganModel;
use App\Models\TransaksiModel;

class Search extends BaseController
{
  public function index()
  {
    $q = trim($this->request->getGet('q'));
    if (empty($q)) return view('search/index', ['q' => '', 'results' => []]);

    $barang = (new BarangModel())->like('nama_barang', $q)->findAll(10);
    $pelanggan = (new PelangganModel())->like('nama', $q)->findAll(10);
    $transaksi = (new TransaksiModel())->like('pelanggan_id', $q)->orLike('id', $q)->findAll(10);

    return view('search/index', [
      'q' => $q,
      'results' => compact('barang','pelanggan','transaksi')
    ]);
  }
}