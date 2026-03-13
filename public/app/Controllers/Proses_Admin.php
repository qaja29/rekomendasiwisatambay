<?php

namespace App\Controllers;

use App\Models\lokModel;
use App\Models\kriteriaModel;

class Proses_Admin extends BaseController
{
    protected $kriteria_model;
    protected $lokasi_model;

    public function __construct()
    {
        $this->kriteria_model = new kriteriaModel();
        $this->lokasi_model = new lokModel();
    }
    public function tambah_lokasi()
    {
        $krit = $this->kriteria_model->findAll();
        $inp_k = [];

        foreach ($krit as $k) {
            $nama = $k['nama_kriteria'];
            $inp_k[$nama] = $this->request->getPost($nama);
        }

        dd($inp_k);
    }
}
