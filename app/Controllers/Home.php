<?php

namespace App\Controllers;

use App\Models\kriteriaModel;
use App\Models\subModel;

class Home extends BaseController
{
    protected $kriteria_model;
    protected $subkriteria_model;

    public function __construct()
    {
        $this->kriteria_model = new kriteriaModel();
        $this->subkriteria_model = new subModel();
    }

    public function index(): string
    {

        $krit = $this->kriteria_model->findAll();

        foreach ($krit as $k) {
            $subkriteria_grouped[$k['id_kriteria']] =
                $this->subkriteria_model->where('id_kriteria', $k['id_kriteria'])->orderBy('bobot', 'DESC')->findAll();
        }
        $data = [
            "judul" => 'Cek Rekomendasi',
            "sub" => "Masukan Kriteria Anda",
            "kriteria" => $krit,
            "validation" => \Config\Services::validation(),
            "subkriteria" => $subkriteria_grouped,
            'j_sub' => count($subkriteria_grouped)
        ];
        return view('input', $data);
    }

    public function input()
    {
        $request = $this->request;
        $allInput = $request->getPost();

        $bbt_sub = [];

        foreach ($allInput as $key => $value) {

            // ===============================
            // FASILITAS (checkbox array)
            // ===============================
            if (is_array($value)) {

                $jumlah = count($value);

                if ($jumlah >= 5) {
                    $bobot = 22;
                } elseif ($jumlah == 4) {
                    $bobot = 10;
                } elseif ($jumlah == 3) {
                    $bobot = 11;
                } elseif ($jumlah == 2) {
                    $bobot = 12;
                } else {
                    $bobot = 13;
                }

                // Ambil subkriteria dari DB
                $row = $this->subkriteria_model
                    ->where('id_subkriteria', $bobot)
                    ->first();

                $bbt_sub[3] = $row;
            }

            // ===============================
            // INPUT BIASA
            // ===============================
            else {

                // ===============================
                // JARAK LOKASI
                // ===============================
                if ($key === 'sub_2') {

                    $jarak = floatval($value);

                    if ($jarak > 50) {
                        $bobot = 9;
                    } elseif ($jarak >= 25 && $jarak <= 50) {
                        $bobot = 8;
                    } elseif ($jarak >= 15 && $jarak < 25) {
                        $bobot = 7;
                    } elseif ($jarak >= 10 && $jarak < 15) {
                        $bobot = 6;
                    } else {
                        $bobot = 5;
                    }
                    $row = $this->subkriteria_model
                        ->where('id_subkriteria', $bobot)
                        ->first();

                    $bbt_sub[2] = $row;
                }

                // ===============================
                // KRITERIA LAIN (select biasa)
                // ===============================
                elseif (strpos($key, 'sub_') === 0) {

                    $id_kriteria = str_replace('sub_', '', $key);

                    $row = $this->subkriteria_model->find($value);

                    $bbt_sub[$id_kriteria] = $row;
                }
            }
        }

        dd($bbt_sub);
    }
}
