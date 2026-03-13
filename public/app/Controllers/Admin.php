<?php

namespace App\Controllers;

use App\Models\kriteriaModel;
use App\Models\subModel;
use App\Models\lokModel;

class Admin extends BaseController
{
    protected $kriteria_model;
    protected $subkriteria_model;
    protected $lokasi_model;

    public function __construct()
    {
        $this->kriteria_model = new kriteriaModel();
        $this->subkriteria_model = new subModel();
        $this->lokasi_model = new lokModel();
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
            ->join('kriteria_lokasi', 'lokasi.id_lokasi=kriteria_lokasi.id_lokasi')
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

        $data = [
            'judul' => 'Lokasi Wisata',
            'sub' => 'Data Master',
            'lokasi' => $lokasi_all,
            'kriteria' => $kriteria,
            'subkriteria' => $subkriteria,
            'jenis' => $lokasi_filtered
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
        $data = [
            'judul' => 'Galery',
            'sub' => 'Data Master',
            'lokasi' => $lok
        ];
        return view('Admin/gambar', $data);
    }
    public function pengumuman(): string
    {
        $data = [
            'judul' => 'Pengumuman',
            'sub' => 'Data Master',
        ];
        return view('Admin/pengumuman', $data);
    }
    public function logout()
    {
        $session = session();
        // Hapus data sesi login
        $session->remove('login');

        // Redirect ke halaman login dengan pesan logout berhasil
        echo ("<script>alert('Logout Berhasil');window.location.href='" . base_url('login') . "'</script>");
    }
}
