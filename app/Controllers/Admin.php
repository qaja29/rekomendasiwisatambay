<?php

namespace App\Controllers;

use App\Models\kriteriaModel;
use App\Models\subModel;
use App\Models\lokModel;
use App\Models\datlokModel;
use App\Models\galeriModel;
use App\Models\pengumumanModel;
use App\Models\hasilModel;
use App\Models\kInpModel;


class Admin extends BaseController
{
    protected $kriteria_model;
    protected $subkriteria_model;
    protected $lokasi_model;
    protected $datlok_model;
    protected $galeri_model;
    protected $penmgumuman_model;
    protected $hasil_model;
    protected $kInput;

    public function __construct()
    {
        $this->kriteria_model = new kriteriaModel();
        $this->subkriteria_model = new subModel();
        $this->lokasi_model = new lokModel();
        $this->datlok_model = new datlokModel();
        $this->galeri_model = new galeriModel();
        $this->penmgumuman_model = new pengumumanModel();
        $this->hasil_model = new hasilModel();
        $this->kInput = new kInpModel();
    }


    //Untuk Tampilan

    public function index(): string
    {
        $data = [
            'judul' => 'Dashboard',
            'j_krit' => $this->kriteria_model->countAllResults(),
            'j_sub' => $this->subkriteria_model->countAllResults(),
            'j_lok' => $this->lokasi_model->countAllResults()
        ];
        return view('Admin/index', $data);
    }
    public function Lokasi(): string
    {
        $kriteria = $this->kriteria_model->findAll();
        $id_kriteria = array_column($kriteria, 'id_kriteria');

        $subkriteria = $this->subkriteria_model->whereIn('id_kriteria', $id_kriteria)->findAll();

        // Ambil semua lokasi
        $lokasi_all = $this->lokasi_model
            // ->join('kriteria_lokasi', 'lokasi.id_lokasi=kriteria_lokasi.id_lokasi')
            ->orderBy('nama_lokasi', 'ASC')
            ->findAll();

        // Filter untuk mendapatkan satu lokasi per jenis
        $lokasi_filtered = [];
        $jenis_terpilih = [];

        foreach ($lokasi_all as $lok) {
            if (!in_array($lok['jenis_lokasi'], $jenis_terpilih)) {
                $lokasi_filtered[] = $lok;
                $jenis_terpilih[] = $lok['jenis_lokasi'];
            }
        }
        foreach ($kriteria as $k) {
            $subkriteria_grouped[$k['id_kriteria']] =
                $this->subkriteria_model->where('id_kriteria', $k['id_kriteria'])->findAll();
        }
        //     $lokasi = $this->lokasi_model->findAll();
        // $kriteria = $this->kriteria_model->findAll();

        $dataKriteria = $this->datlok_model
            ->select('data_kriteria_lokasi.*, kriteria.nama_kriteria')
            ->join('kriteria', 'kriteria.id_kriteria = data_kriteria_lokasi.id_kriteria')
            ->findAll();

        // mapping: [id_lokasi][nama_kriteria] => nilai
        $mapKriteria = [];
        $maplain = [];
        foreach ($dataKriteria as $dk) {
            $mapKriteria[$dk['id_lokasi']][$dk['nama_kriteria']] =
                json_decode($dk['nilai'], true);
            $maplain[$dk['id_lokasi']][$dk['id_kriteria']] = $dk['nilai'];
        }
        $data = [
            'judul' => 'Lokasi Wisata',
            'sub' => 'Data Master',
            'lokasi' => $lokasi_all,
            'kriteria' => $kriteria,
            'subkriteria' => $subkriteria,
            'jenis' => $lokasi_filtered,
            'sub_grup' => $subkriteria_grouped,
            'mapKriteria' => $mapKriteria,
            'maplain' => $maplain
        ];

        return view('Admin/lokasi', $data);
    }

    public function kriteria(): string
    {
        $kriteria = $this->kriteria_model->findAll();
        $subkriteria_grouped = [];

        foreach ($kriteria as $k) {
            $subkriteria_grouped[$k['id_kriteria']] =
                $this->subkriteria_model->where('id_kriteria', $k['id_kriteria'])->findAll();
        }

        $data = [
            'judul' => 'Kriteria',
            'sub' => 'Data Master',
            'kriteria' => $kriteria,
            'subkriteria' => $subkriteria_grouped
        ];

        return view('Admin/kriteria', $data);
    }

    public function foto(): string
    {
        $lok = $this->lokasi_model->findAll();
        $galeri = [];
        foreach ($lok as $lokasi) {
            $galeri[$lokasi['id_lokasi']] = $this->galeri_model
                ->where('id_lokasi', $lokasi['id_lokasi'])
                ->findAll();
        }
        $data = [
            'judul' => 'Galery',
            'sub' => 'Data Master',
            'lokasi' => $lok,
            'galeri' => $galeri
        ];
        return view('Admin/gambar', $data);
    }
    public function pengumuman(): string
    {
        $info = $this->penmgumuman_model->findAll();
        $data = [
            'judul' => 'Pengumuman',
            'sub' => 'Data Master',
            'info' => $info
        ];
        return view('Admin/pengumuman', $data);
    }
    public function data_akses()
    {
        $hasil = $this->hasil_model->groupBy('id_cek')->findAll();

        $datsil = [];
        $kinput = [];
        foreach ($hasil as $row) {
            $datsil[$row['id_cek']] = $this->hasil_model
                ->join('lokasi', 'lokasi.id_lokasi=hasil_ranking.id_lokasi')
                ->where('id_cek', $row['id_cek'])
                ->findAll();
            $kinput[$row['id_cek']] = $this->kInput
                ->join('kriteria', 'kriteria.id_kriteria=kriteria_lokasi.Id_kriteria')
                ->join('subkriteria', 'subkriteria.id_subkriteria=kriteria_lokasi.id_subkriteria')
                ->where('id_cek', $row['id_cek'])
                ->findAll();
        }

        $data = [
            'judul'     => 'Pengunjung',
            'sub'       => 'Data Master',
            'hasil'     => $hasil,
            'data_hasil'=> $datsil,
            'kinput'    => $kinput
        ];
        return view('Admin/data_akses', $data);
    }
}
