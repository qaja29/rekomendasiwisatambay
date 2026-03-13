<?php

namespace App\Controllers;

use App\Models\lokModel;
use App\Models\kriteriaModel;
use App\Models\datlokModel;
use App\Models\alternatifModel;
use App\Models\subModel;
use App\Models\galeriModel;
use App\Models\pengumumanModel;

class Proses_Admin extends BaseController
{
    protected $kriteria_model;
    protected $lokasi_model;
    protected $datlok_model;
    protected $alternatif_model;
    protected $sub_model;
    protected $galeri_model;
    protected $pengumuman_model;

    public function __construct()
    {
        $this->kriteria_model = new kriteriaModel();
        $this->lokasi_model = new lokModel();
        $this->datlok_model = new datlokModel();
        $this->alternatif_model = new alternatifModel();
        $this->sub_model = new subModel();
        $this->galeri_model = new galeriModel();
        $this->pengumuman_model = new pengumumanModel();
        helper('text');
    }
    public function tambah_lokasi()
    {
        // ========================
        // 0. CEK ID LOKASI BERURUTAN
        // ========================
        $ids = $this->lokasi_model
            ->select('id_lokasi')
            ->orderBy('id_lokasi', 'ASC')
            ->findAll();

        $existingIds = array_column($ids, 'id_lokasi');

        // Cari id yang hilang
        $nextId = null;
        for ($i = 1; $i <= count($existingIds); $i++) {
            if (!in_array($i, $existingIds)) {
                $nextId = $i;
                break;
            }
        }

        // Jika tidak ada yang hilang, pakai max+1
        if ($nextId === null) {
            $nextId = empty($existingIds) ? 1 : max($existingIds) + 1;
        }

        // ========================
        // 1. SIMPAN LOKASI
        // ========================
        $namaLokasi = $this->request->getPost('nama_lokasi');
        $jenis      = json_encode($this->request->getPost('jenis_lokasi'));

        $folder = url_title($namaLokasi, '-', true);

        // folder untuk gambar utama lokasi
        $pathUpload = FCPATH . 'foto_objek/' . $folder;

        // folder untuk galeri
        $pathGaleri = FCPATH . 'galeri/' . $folder;

        if (!is_dir($pathUpload)) {
            mkdir($pathUpload, 0777, true);
        }
        if (!is_dir($pathGaleri)) {
            mkdir($pathGaleri, 0777, true);
        }

        // ambil file upload
        $file = $this->request->getFile('gambar');
        $namaFile = $file->getRandomName();

        // pindahkan ke foto_objek (gambar utama lokasi)
        $file->move($pathUpload, $namaFile);

        // copy juga ke folder galeri
        copy($pathUpload . '/' . $namaFile, $pathGaleri . '/' . $namaFile);

        // insert lokasi
        $this->lokasi_model->insert([
            'id_lokasi'    => $nextId,
            'nama_lokasi'  => $namaLokasi,
            'jenis_lokasi' => $jenis,
            'desa'         => $this->request->getPost('desa_kel'),
            'kecamatan'    => $this->request->getPost('kecamatan'),
            'titik_lokasi' => $this->request->getPost('titik_lokasi'),
            'gambar'       => $folder . '/' . $namaFile, // simpan path relatif
        ]);

        // insert ke tabel galeri
        $this->galeri_model->insert([
            'id_lokasi' => $nextId,
            'nama_gambar'    => $folder . '/' . $namaFile // simpan path relatif di folder "gambar"
        ]);


        $idLokasi = $nextId; // gunakan id manual

        // ========================
        // 2. SIMPAN KRITERIA
        // ========================
        $kriteria = $this->kriteria_model->findAll();
        $post = $this->request->getPost();

        foreach ($kriteria as $kr) {
            $idKriteria = $kr['id_kriteria'];
            $namaKriteria = $kr['nama_kriteria'];

            // ====== KHUSUS FASILITAS ======
            if ($namaKriteria === 'Fasilitas') {
                $status = $post['fasilitas_status'] ?? 'Tidak Ada';
                $detail = $post['fasilitas_detail'] ?? ['Tidak Ada'];
                $jumlah = count($detail);

                $bobot = ($status === 'Tidak Ada') ? 1 : (($jumlah >= 5) ? 5 : (($jumlah == 4) ? 4 : (($jumlah == 3) ? 3 : (($jumlah == 2) ? 2 : 1))));

                // simpan detail ke datlok
                $this->datlok_model->insert([
                    'id_lokasi'   => $idLokasi,
                    'id_kriteria' => $idKriteria,
                    'nilai'       => json_encode($detail)
                ]);

                // simpan bobot ke alternatif
                $this->alternatif_model->insert([
                    'id_lokasi'   => $idLokasi,
                    'id_kriteria' => $idKriteria,
                    'bobot'       => $bobot
                ]);
                continue;
            }

            // ====== JUMLAH PENGUNJUNG ======
            if ($namaKriteria === 'Jumlah Pengunjung') {
                $jp = $post[$idKriteria] ?? 0;
                $bobot = ($jp >= 300) ? 3 : (($jp >= 100) ? 2 : 1);

                // simpan nilai mentah ke datlok
                $this->datlok_model->insert([
                    'id_lokasi'   => $idLokasi,
                    'id_kriteria' => $idKriteria,
                    'nilai'       => $jp
                ]);

                // simpan bobot ke alternatif
                $this->alternatif_model->insert([
                    'id_lokasi'   => $idLokasi,
                    'id_kriteria' => $idKriteria,
                    'bobot'       => $bobot
                ]);
                continue;
            }
            if ($namaKriteria === 'Jarak Lokasi') {
                $jl = $post[$idKriteria] ?? 0;

                if ($jl > 50) {
                    $bobot = 1; // Sangat jauh
                } elseif ($jl >= 25) {
                    $bobot = 2; // Jauh
                } elseif ($jl >= 15) {
                    $bobot = 3; // Sedang
                } elseif ($jl >= 10) {
                    $bobot = 4; // Dekat
                } else {
                    $bobot = 5; // Sangat dekat
                }

                // simpan nilai mentah ke datlok
                $this->datlok_model->insert([
                    'id_lokasi'   => $idLokasi,
                    'id_kriteria' => $idKriteria,
                    'nilai'       => $jl
                ]);

                // simpan bobot ke alternatif
                $this->alternatif_model->insert([
                    'id_lokasi'   => $idLokasi,
                    'id_kriteria' => $idKriteria,
                    'bobot'       => $bobot
                ]);

                continue;
            }


            // ====== KRITERIA LAIN ======
            if (!isset($post[$idKriteria])) continue;

            $nilai = $post[$idKriteria];
            if (is_array($nilai)) $nilai = json_encode($nilai);

            $sub = $this->sub_model->where('nama_subkriteria', $nilai)->first();
            if ($sub) {
                $bobot = $sub['bobot'];
                $this->alternatif_model->insert([
                    'id_lokasi'   => $idLokasi,
                    'id_kriteria' => $idKriteria,
                    'bobot'       => $bobot
                ]);
            }

            $this->datlok_model->insert([
                'id_lokasi'   => $idLokasi,
                'id_kriteria' => $idKriteria,
                'nilai'       => $nilai
            ]);
        }

        return redirect()->back()->with('success', 'Lokasi & kriteria berhasil disimpan');
    }

    public function edit_lokasi($id_lokasi)
    {
        $request = $this->request;

        // ================== AMBIL DATA FORM ==================
        $nama_lokasi   = $request->getPost('nama_lokasi');
        $desa          = $request->getPost('desa_kel');
        $kecamatan     = $request->getPost('kecamatan');
        $titik_lokasi  = $request->getPost('titik_lokasi');

        // jenis lokasi (ARRAY → JSON)
        $jenis_lokasi = $request->getPost('jenis_lokasi') ?? [];
        $jenis_json   = json_encode($jenis_lokasi);

        // ================== UPDATE TABEL LOKASI ==================
        $dataLokasi = [
            'nama_lokasi'  => $nama_lokasi,
            'desa'         => $desa,
            'kecamatan'    => $kecamatan,
            'titik_lokasi' => $titik_lokasi,
            'jenis_lokasi' => $jenis_json
        ];

        // ================== UPLOAD GAMBAR (OPSIONAL) ==================
        $file = $request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $folder = url_title($nama_lokasi, '-', true);
            $pathUpload = FCPATH . 'foto_objek/' . $folder;

            if (!is_dir($pathUpload)) {
                mkdir($pathUpload, 0777, true);
            }

            // cek file lama 
            if (!empty($dataLokasi['gambar'])) {
                $oldFile = FCPATH . 'foto_objek/' . $dataLokasi['gambar'];
                if (is_file($oldFile)) {
                    unlink($oldFile); // hapus file lama 
                }
            }

            $namaBaru = $file->getRandomName();
            $file->move($pathUpload, $namaBaru);

            $dataLokasi['gambar'] = $folder . '/' . $namaBaru;
        }

        $this->lokasi_model->update($id_lokasi, $dataLokasi);

        // ================== UPDATE DATA KRITERIA & ALTERNATIF ==================
        $kriteria = $this->kriteria_model->findAll();

        foreach ($kriteria as $kr) {
            $nilai = null;
            $bobot = null;

            // ===== FASILITAS =====
            if ($kr['nama_kriteria'] === 'Fasilitas') {
                $status = $request->getPost('fasilitas_status');

                if ($status === 'Tidak Ada') {
                    $nilai = json_encode(['Tidak Ada']);
                    $bobot = 1;
                } else {
                    $detail = $request->getPost('fasilitas_detail') ?? [];
                    $nilai  = json_encode($detail);
                    $jumlah = count($detail);

                    if ($jumlah >= 5) $bobot = 5;
                    elseif ($jumlah == 4) $bobot = 4;
                    elseif ($jumlah == 3) $bobot = 3;
                    elseif ($jumlah == 2) $bobot = 2;
                    else $bobot = 1;
                }
            }

            // ===== JUMLAH PENGUNJUNG =====
            elseif ($kr['nama_kriteria'] === 'Jumlah Pengunjung') {
                $jp = (int)$request->getPost($kr['id_kriteria']);
                $nilai = $jp;

                if ($jp >= 300) $bobot = 3;
                elseif ($jp >= 100) $bobot = 2;
                else $bobot = 1;
            }

            // ===== JARAK LOKASI =====
            elseif ($kr['nama_kriteria'] === 'Jarak Lokasi') {
                $jl = (int)$request->getPost($kr['id_kriteria']);
                $nilai = $jl;

                if ($jl > 50) $bobot = 1;
                elseif ($jl >= 25) $bobot = 2;
                elseif ($jl >= 15) $bobot = 3;
                elseif ($jl >= 10) $bobot = 4;
                else $bobot = 5;
            }

            // ===== KRITERIA LAIN =====
            else {
                $nilaiPost = $request->getPost($kr['id_kriteria']);
                $nilai     = $nilaiPost;

                // cari bobot dari subkriteria
                $sub = $this->sub_model->where('nama_subkriteria', $nilai)->first();
                if ($sub) {
                    $bobot = $sub['bobot'];
                }
            }

            // ===== UPDATE / INSERT datlok =====
            $cekDatlok = $this->datlok_model
                ->where('id_lokasi', $id_lokasi)
                ->where('id_kriteria', $kr['id_kriteria'])
                ->first();

            if ($cekDatlok) {
                $this->datlok_model->update($cekDatlok['id_data'], ['nilai' => $nilai]);
            } else {
                $this->datlok_model->insert([
                    'id_lokasi'   => $id_lokasi,
                    'id_kriteria' => $kr['id_kriteria'],
                    'nilai'       => $nilai
                ]);
            }

            // ===== UPDATE / INSERT alternatif =====
            $cekAlt = $this->alternatif_model
                ->where('id_lokasi', $id_lokasi)
                ->where('id_kriteria', $kr['id_kriteria'])
                ->first();

            if ($cekAlt) {
                $this->alternatif_model->update($cekAlt['id_alternatif'], ['bobot' => $bobot]);
            } else {
                $this->alternatif_model->insert([
                    'id_lokasi'   => $id_lokasi,
                    'id_kriteria' => $kr['id_kriteria'],
                    'bobot'       => $bobot
                ]);
            }
        }

        // ================== REDIRECT ==================
        return redirect()->back()->with('success', 'Data lokasi & bobot berhasil diperbarui');
    }
    public function hapus_lokasi($id_lokasi)
    {
        // ========================
        // 1. HAPUS DATA TERKAIT
        // ========================
        $this->datlok_model->where('id_lokasi', $id_lokasi)->delete();
        $this->alternatif_model->where('id_lokasi', $id_lokasi)->delete();

        // Ambil semua gambar galeri dari DB
        $galeri = $this->galeri_model->where('id_lokasi', $id_lokasi)->findAll();
        foreach ($galeri as $gbr) {
            $galeriPath = FCPATH . 'gambar/' . $gbr['gambar'];
            if (is_file($galeriPath)) {
                unlink($galeriPath);
            }
        }
        // Hapus record galeri
        $this->galeri_model->where('id_lokasi', $id_lokasi)->delete();

        // ========================
        // 2. HAPUS GAMBAR UTAMA
        // ========================
        $lokasi = $this->lokasi_model->find($id_lokasi);
        if ($lokasi) {
            $gambarPath = FCPATH . 'foto_objek/' . $lokasi['gambar'];
            if (is_file($gambarPath)) {
                unlink($gambarPath);
            }

            // hapus folder lokasi di foto_objek secara rekursif
            $folderPath = FCPATH . 'foto_objek/' . dirname($lokasi['gambar']);
            $this->deleteFolder($folderPath);

            // hapus folder lokasi di galeri secara rekursif
            $folderGaleri = FCPATH . 'galeri/' . dirname($lokasi['gambar']);
            $this->deleteFolder($folderGaleri);
        }

        // ========================
        // 3. HAPUS DATA LOKASI
        // ========================
        $this->lokasi_model->delete($id_lokasi);

        // ========================
        // 4. REDIRECT
        // ========================
        return redirect()->back()->with('success', 'Data lokasi dan semua gambar berhasil dihapus');
    }

    /**
     * Fungsi bantu untuk hapus folder beserta semua isi file/folder di dalamnya
     */
    private function deleteFolder($path)
    {
        if (is_dir($path)) {
            $files = glob($path . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                } elseif (is_dir($file)) {
                    $this->deleteFolder($file); // rekursif untuk subfolder
                }
            }
            rmdir($path);
        }
    }

    public function tambah_kriteria()
    {
        $post = $this->request->getPost();

        // 1. Simpan kriteria utama
        $idKriteria = $this->kriteria_model->insert([
            'nama_kriteria' => $post['nama_kriteria'],
            'jenis'         => $post['jenis_kriteria'],
            'keterangan'    => $post['keterangan']
        ], true);

        // 2. Simpan subkriteria sesuai jumlah
        $jumlah    = (int)$post['jumlah_sub'];
        $namaSubs  = $post['nama_subkriteria'] ?? [];
        $bobotSubs = $post['bobot_subkriteria'] ?? [];

        $subData = [];
        for ($i = 0; $i < $jumlah; $i++) {
            if (!empty($namaSubs[$i]) && !empty($bobotSubs[$i])) {
                $subData[] = [
                    'id_kriteria'      => $idKriteria,
                    'nama_subkriteria' => $namaSubs[$i],
                    'bobot'            => $bobotSubs[$i]
                ];
            }
        }

        // Insert semua subkriteria
        foreach ($subData as $row) {
            $this->sub_model->insert($row);
        }

        // 3. Cari subkriteria dengan bobot tertinggi
        $maxSub = null;
        foreach ($subData as $row) {
            if ($maxSub === null || $row['bobot'] > $maxSub['bobot']) {
                $maxSub = $row;
            }
        }

        if ($maxSub) {
            // Ambil semua lokasi yang ada
            $lokasiList = $this->lokasi_model->findAll();

            foreach ($lokasiList as $lok) {
                // Insert default ke datlok
                $this->datlok_model->insert([
                    'id_lokasi'   => $lok['id_lokasi'],
                    'id_kriteria' => $idKriteria,
                    'nilai'       => $maxSub['nama_subkriteria']
                ]);

                // Insert default ke alternatif
                $this->alternatif_model->insert([
                    'id_lokasi'   => $lok['id_lokasi'],
                    'id_kriteria' => $idKriteria,
                    'bobot'       => $maxSub['bobot']
                ]);
            }
        }
        return redirect()->back()->with('success', 'Kriteria, subkriteria, datlok & alternatif berhasil ditambahkan');
    }

    public function edit_kriteria($id_kriteria)
    {
        $post = $this->request->getPost();

        // 1. Update kriteria utama
        $dataKriteria = [
            'nama_kriteria' => $post['nama_kriteria'],
            'jenis'         => $post['jenis_kriteria'],
            'keterangan'    => $post['keterangan']
        ];
        $this->kriteria_model->update($id_kriteria, $dataKriteria);

        // 2. Ambil subkriteria lama
        $subLama = $this->sub_model
            ->where('id_kriteria', $id_kriteria)
            ->findAll();

        $namaSubs  = $post['nama_subkriteria'] ?? [];
        $bobotSubs = $post['bobot'] ?? [];

        $subData = [];

        // 3. Update subkriteria sesuai input
        for ($i = 0; $i < count($subLama); $i++) {
            if (isset($namaSubs[$i]) && isset($bobotSubs[$i])) {
                $this->sub_model->update($subLama[$i]['id_sub'], [
                    'nama_subkriteria' => $namaSubs[$i],
                    'bobot'            => $bobotSubs[$i]
                ]);

                $subData[] = [
                    'id_sub'           => $subLama[$i]['id_sub'],
                    'nama_subkriteria' => $namaSubs[$i],
                    'bobot'            => $bobotSubs[$i]
                ];
            }
        }

        // 4. Cari subkriteria dengan bobot tertinggi
        $maxSub = null;
        foreach ($subData as $row) {
            if ($maxSub === null || $row['bobot'] > $maxSub['bobot']) {
                $maxSub = $row;
            }
        }

        if ($maxSub) {
            // Ambil semua lokasi
            $lokasiList = $this->lokasi_model->findAll();

            foreach ($lokasiList as $lok) {
                // Update / Insert datlok
                $cekDatlok = $this->datlok_model
                    ->where('id_lokasi', $lok['id_lokasi'])
                    ->where('id_kriteria', $id_kriteria)
                    ->first();

                if ($cekDatlok) {
                    $this->datlok_model->update($cekDatlok['id_data'], [
                        'nilai' => $maxSub['nama_subkriteria']
                    ]);
                } else {
                    $this->datlok_model->insert([
                        'id_lokasi'   => $lok['id_lokasi'],
                        'id_kriteria' => $id_kriteria,
                        'nilai'       => $maxSub['nama_subkriteria']
                    ]);
                }

                // Update / Insert alternatif
                $cekAlt = $this->alternatif_model
                    ->where('id_lokasi', $lok['id_lokasi'])
                    ->where('id_kriteria', $id_kriteria)
                    ->first();

                if ($cekAlt) {
                    $this->alternatif_model->update($cekAlt['id_alternatif'], [
                        'bobot' => $maxSub['bobot']
                    ]);
                } else {
                    $this->alternatif_model->insert([
                        'id_lokasi'   => $lok['id_lokasi'],
                        'id_kriteria' => $id_kriteria,
                        'bobot'       => $maxSub['bobot']
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Kriteria  berhasil diperbarui');
    }

    public function hapus_kriteria($id_kriteria)
    {
        // 1. Pastikan kriteria ada
        $kriteria = $this->kriteria_model->find($id_kriteria);
        if (!$kriteria) {
            return redirect()->back()->with('error', 'Kriteria tidak ditemukan');
        }

        // 2. Hapus subkriteria terkait
        $this->sub_model->where('id_kriteria', $id_kriteria)->delete();

        // 3. Hapus data lokasi terkait
        $this->datlok_model->where('id_kriteria', $id_kriteria)->delete();

        // 4. Hapus alternatif terkait
        $this->alternatif_model->where('id_kriteria', $id_kriteria)->delete();

        // 5. Hapus kriteria utama
        $this->kriteria_model->delete($id_kriteria);

        // 6. Redirect dengan pesan sukses
        return redirect()->back()->with('success', 'Kriteria beserta subkriteria, datlok, dan alternatif berhasil dihapus');
    }

    public function tambah_gambar()
    {
        $idLokasi    = $this->request->getPost('id_lokasi');
        $nama_lokasi = $this->request->getPost('nama_lokasi');
        $files       = $this->request->getFiles();

        if ($files && isset($files['gambar'])) {
            foreach ($files['gambar'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $folder = url_title($nama_lokasi, '-', true);

                    // buat folder jika belum ada 
                    $pathUpload = FCPATH . 'galeri/' . $folder;
                    if (!is_dir($pathUpload)) {
                        mkdir($pathUpload, 0777, true);
                    }

                    // validasi tipe file (opsional)
                    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
                    if (!in_array($file->getExtension(), $allowedTypes)) {
                        continue; // skip file yang tidak sesuai
                    }

                    // generate nama file random 
                    $namaFile = $file->getRandomName();

                    // pindahkan file ke folder "gambar" 
                    $file->move($pathUpload, $namaFile);

                    // simpan ke tabel galeri dengan path relatif
                    $this->galeri_model->insert([
                        'id_lokasi' => $idLokasi,
                        'nama_gambar'    => $folder . '/' . $namaFile
                    ]);
                }
            }
        }

        return redirect()->back()->with('success', 'Gambar berhasil ditambahkan ke galeri');
    }

    public function hapus_gambar($id_gambar)
    {
        // Ambil data gambar dari DB
        $gambar = $this->galeri_model->find($id_gambar);

        if ($gambar) {
            // Path lengkap file: "gambar/<nama_lokasi>/<nama_file>"
            $filePath = FCPATH . 'galeri/' . $gambar['nama_gambar'];

            // Hapus file fisik
            if (is_file($filePath)) {
                unlink($filePath);
            }

            // Hapus record database
            $this->galeri_model->delete($id_gambar);

            // Cek apakah folder lokasi sudah kosong → hapus folder
            $folderPath = FCPATH . 'galeri/' . dirname($gambar['nama_gambar']);
            if (is_dir($folderPath)) {
                $files = glob($folderPath . '/*');
                if (empty($files)) {
                    rmdir($folderPath);
                }
            }

            return redirect()->back()->with('success', 'Gambar berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Data gambar tidak ditemukan');
    }

    public function tambah_pengumuman()
    {
        $judul      = $this->request->getPost('judul_p');
        $keterangan = $this->request->getPost('keterangan');
        $file       = $this->request->getFile('pengumuman');

        $namaFile = null;

        // Jika ada file PDF yang diupload
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // validasi tipe file
            if ($file->getExtension() === 'pdf') {
                $pathUpload = FCPATH . 'pengumuman/';
                if (!is_dir($pathUpload)) {
                    mkdir($pathUpload, 0777, true);
                }

                $namaFile = $file->getRandomName();
                $file->move($pathUpload, $namaFile);
            }
        }

        // Simpan ke database
        $this->pengumuman_model->insert([
            'judul'      => $judul,
            'keterangan' => $keterangan,
            'file'       => $namaFile // bisa null kalau tidak upload file
        ]);

        return redirect()->back()->with('success', 'Informasi berhasil ditambahkan');
    }
    public function edit_pengumuman($id_pengumuman)
    {
        $judul      = $this->request->getPost('judul_p');
        $keterangan = $this->request->getPost('keterangan');
        $file       = $this->request->getFile('pengumuman');

        // Ambil data lama
        $pengumuman = $this->pengumuman_model->find($id_pengumuman);

        $dataUpdate = [
            'judul'      => $judul,
            'keterangan' => $keterangan
        ];

        // Jika ada file baru diupload
        if ($file && $file->isValid() && !$file->hasMoved()) {
            if ($file->getExtension() === 'pdf') {
                $pathUpload = FCPATH . 'pengumuman/';
                if (!is_dir($pathUpload)) {
                    mkdir($pathUpload, 0777, true);
                }

                // Hapus file lama jika ada
                if (!empty($pengumuman['file'])) {
                    $oldFile = $pathUpload . $pengumuman['file'];
                    if (is_file($oldFile)) {
                        unlink($oldFile);
                    }
                }

                // Simpan file baru
                $namaFile = $file->getRandomName();
                $file->move($pathUpload, $namaFile);

                $dataUpdate['file'] = $namaFile;
            }
        }

        // Update database
        $this->pengumuman_model->update($id_pengumuman, $dataUpdate);

        return redirect()->back()->with('success', 'Pengumuman berhasil diperbarui');
    }
    public function hapus_pengumuman($id_pengumuman)
    {
        // Ambil data pengumuman dari DB
        $pengumuman = $this->pengumuman_model->find($id_pengumuman);

        if ($pengumuman) {
            // Jika ada file PDF lama
            if (!empty($pengumuman['file'])) {
                $filePath = FCPATH . 'pengumuman/' . $pengumuman['file'];
                if (is_file($filePath)) {
                    unlink($filePath); // hapus file fisik
                }
            }

            // Hapus record database
            $this->pengumuman_model->delete($id_pengumuman);

            return redirect()->back()->with('success', 'Pengumuman berhasil dihapus');
        }

        return redirect()->back()->with('error', 'Data pengumuman tidak ditemukan');
    }
}
