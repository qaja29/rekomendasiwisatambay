<?php

namespace App\Controllers;

use App\Models\kriteriaModel;
use App\Models\subModel;
use App\Models\alternatifModel;
use App\Models\lokModel;
use App\Models\hasilModel;
use App\Models\datlokModel;
use App\Models\pengumumanModel;
use App\Models\galeriModel;
use App\Models\kInpModel;

class Halaman extends BaseController
{

    protected $kriteria_model;
    protected $subkriteria_model;
    protected $alternatif_model;
    protected $lokasi_model;
    protected $hasil_model;
    protected $datlok_model;
    protected $galeri_model;
    protected $kinput;

    protected $pengumuman_model;

    public function __construct()
    {
        $this->kriteria_model = new kriteriaModel();
        $this->subkriteria_model = new subModel();
        $this->alternatif_model = new alternatifModel();
        $this->lokasi_model = new lokModel();
        $this->hasil_model = new hasilModel();
        $this->datlok_model = new datlokModel();
        $this->pengumuman_model = new pengumumanModel();
        $this->galeri_model = new galeriModel();
        $this->kinput = new kInpModel();
    }

    public function index(): string
    {
        $krit = $this->kriteria_model->findAll();

        foreach ($krit as $k) {
            $subkriteria_grouped[$k['id_kriteria']] =
                $this->subkriteria_model->where('id_kriteria', $k['id_kriteria'])->orderBy('bobot', 'DESC')->findAll();
        }
        $data = [
            "judul" => 'Home',
            "kriteria" => $krit,
            "subkriteria" => $subkriteria_grouped,
            'j_sub' => count($subkriteria_grouped)
        ];
        return view('index', $data);
    }
    public function tentang(): string
    {
        $data = [
            "judul" => 'Tentang',
            "sub" => "Who We Are"
        ];
        return view('about', $data);
    }
    public function contact(): string
    {

        $pengumuman = $this->pengumuman_model->findAll();
        $data = [
            "judul" => 'Informasi',
            "sub" => "Papan Pengumuman Dan Informasi",
            'info' => $pengumuman
        ];
        return view('contacts', $data);
    }
    public function galery(): string
    {
        // data awal (id 1–6)
        $lok_awal = $this->lokasi_model
            ->where('id_lokasi <=', 6)
            ->findAll();

        // cek tombol view all ditekan atau tidak
        $showAll = $this->request->getGet('all');

        $lok_lanjutan = [];
        if ($showAll) {
            $lok_lanjutan = $this->lokasi_model
                ->where('id_lokasi >', 6)
                ->findAll();
        }

        $data = [
            'judul' => 'Galery',
            'sub'   => 'Choose Your Tour',
            'lok_awal' => $lok_awal,
            'lok_lanjutan' => $lok_lanjutan,
            'showAll' => $showAll
        ];

        return view('galery', $data);
    }
    public function detail_gambar($id_lokasi)
    {
        $galeri = $this->galeri_model
            ->where('id_lokasi', $id_lokasi)
            ->findAll();
        $lokasi = $this->lokasi_model->where('id_lokasi', $id_lokasi)->first();
        $data = [
            'judul' => 'Galery',
            'sub'   => 'Choose Your Tour',
            'galeri' => $galeri,
            'lokasi' => $lokasi
        ];
        return view('detgal', $data);
    }
    public function login(): string
    {
        $data = [
            "judul" => 'Login',
            "sub" => "LOGIN ADMIN"
        ];
        return view('login', $data);
    }

    public function login_akses()
    {
        $session = session();

        // Cek apakah session login sedang berjalan
        if ($session->get('login')) {
            // Jika sudah login, langsung redirect ke halaman admin
            return redirect()->to(base_url('admin'));
        }

        // Mengambil input dari form
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Validasi login
        if ($email == 'ilkomalens@gmail.com' && $password == "admin") {
            // Set session login
            $session->set('login', true);

            // Redirect ke halaman admin dengan alert
            echo ("<script>alert('Login Berhasil');window.location.href='" . base_url('admin') . "'</script>");
        } else {
            // Redirect kembali jika login gagal
            echo ("<script>alert('Email atau Password Salah');window.history.go(-1);</script>");
        }
    }
    public function bobot_sub()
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
                // KRITERIA LAIN (select biasa)
                // ===============================
                if (strpos($key, 'sub_') === 0) {

                    $id_kriteria = str_replace('sub_', '', $key);

                    $row = $this->subkriteria_model->find($value);

                    $bbt_sub[$id_kriteria] = $row;
                }
            }
        }
        return $bbt_sub;
    }

    public function nilai_W()
    {
        $kriteria = $this->kriteria_model->findAll();

        // Ambil bobot subkriteria dari user
        $bobot = $this->bobot_sub();

        // Hitung total bobot
        $ttl_bbt = 0;
        foreach ($bobot as $item) {
            $ttl_bbt += $item['bobot'];
        }

        if ($ttl_bbt == 0) {
            echo "Tidak ada bobot yang dipilih!";
            return [];
        }

        // Array untuk simpan bobot normalisasi
        $hasil = [];

        foreach ($kriteria as $krit) {

            $id = $krit['id_kriteria'];

            if (!isset($bobot[$id])) {
                $hasil[$id] = 0; // opsional bisa null
                continue;
            }

            // Normalisasi bobot
            $hasil[$id] = $bobot[$id]['bobot'] / $ttl_bbt;
        }

        return $hasil;
    }


    public function normalisasi()
    {
        $jenis = $this->request->getPost('jenis');


        $kriteria = $this->kriteria_model->findAll();
        if ($jenis !== 'all') {
            $lokasi = $this->lokasi_model
                ->like('jenis_lokasi', '"' . $jenis . '"')
                ->findAll();
        } else {
            $lokasi = $this->lokasi_model->findAll();
        }

        // Ambil semua nilai dari tabel nilai
        $alternatif = $this->alternatif_model->findAll();

        // Susun matrix keputusan berbentuk: nilaiMatrix[alternatif][kriteria] = nilai
        $nilaiMatrix = [];

        foreach ($alternatif as $row) {
            $nilaiMatrix[$row['id_lokasi']][$row['id_kriteria']] = $row['bobot'];
        }

        $normalisasi = [];

        foreach ($kriteria as $krit) {
            $id_k = $krit['id_kriteria'];

            // Ambil semua nilai kolom (kriteria ini)
            $kolomNilai = array_column($nilaiMatrix, $id_k);

            // Hitung akar jumlah kuadrat (pembagi)
            $pembagi = sqrt(array_sum(array_map(fn($n) => pow($n, 2), $kolomNilai)));

            // Hindari error jika pembagi = 0
            if ($pembagi == 0) {
                $pembagi = 1;
            }

            // Hitung normalisasi tiap alternatif
            foreach ($lokasi as $lok) {
                $id_lok = $lok['id_lokasi'];
                $normalisasi[$id_lok][$id_k] = $nilaiMatrix[$id_lok][$id_k] / $pembagi;
            }
        }

        return $normalisasi;
    }

    public function matriksTerbobot()
    {
        $normalisasi = $this->normalisasi(); // Rij
        $bobot = $this->nilai_W(); // Wj

        $hasil = [];

        foreach ($normalisasi as $alt_id => $nilaiKriteria) {
            foreach ($nilaiKriteria as $id_kriteria => $nilaiRij) {

                // Hitung Vij = Rij * Wj
                $hasil[$alt_id][$id_kriteria] = $nilaiRij * $bobot[$id_kriteria];
            }
        }

        return $hasil;
    }

    public function himpunanConcordance()
    {
        $V = $this->matriksTerbobot();
        $kriteria = array_keys(current($V));
        $alternatif = array_keys($V);

        $concordanceSet = [];

        foreach ($alternatif as $i) {
            foreach ($alternatif as $j) {

                if ($i == $j) {
                    $concordanceSet[$i][$j] = "-";
                    continue;
                }

                $set = [];

                foreach ($kriteria as $k) {

                    if ($V[$i][$k] >= $V[$j][$k]) {
                        $set[] = $k;
                    }
                }

                $concordanceSet[$i][$j] = $set;
            }
        }

        return $concordanceSet;
    }

    public function concordance()
    {
        $V = $this->matriksTerbobot(); // nilai terbobot Vij
        $W = $this->nilai_W(); // bobot kriteria

        $alternatif = array_keys($V);
        $kriteria   = array_keys($W);

        $concordance = [];

        foreach ($alternatif as $i) {
            foreach ($alternatif as $j) {

                if ($i == $j) {
                    $concordance[$i][$j] = "-";
                    continue;
                }

                $sumC = 0;

                foreach ($kriteria as $k) {

                    // Jika Ai >= Aj pada kriteria ke-k
                    if ($V[$i][$k] >= $V[$j][$k]) {
                        $sumC += $W[$k];
                    }
                }

                $concordance[$i][$j] = round($sumC, 4);
            }
        }

        return $concordance;
    }

    public function himpunanDiscordance()
    {
        $V = $this->matriksTerbobot();
        $alternatif = array_keys($V);

        $himpunan = [];

        foreach ($alternatif as $i) {
            foreach ($alternatif as $j) {

                if ($i == $j) {
                    $himpunan[$i][$j] = "-";
                    continue;
                }

                $list = [];

                foreach ($V[$i] as $k => $nilai_i) {
                    $nilai_j = $V[$j][$k];

                    // Masukan kriteria ke himpunan jika Ai < Aj
                    if ($nilai_i < $nilai_j) {
                        $list[] = $k; // bisa ganti dengan nama kriteria
                    }
                }

                $himpunan[$i][$j] = $list;
            }
        }

        return $himpunan;
    }

    public function discordance()
    {
        $V = $this->matriksTerbobot();
        $alternatif = array_keys($V);

        $discordance = [];

        foreach ($alternatif as $i) {
            foreach ($alternatif as $j) {

                // Diagonal (A vs A)
                if ($i == $j) {
                    $discordance[$i][$j] = "-";
                    continue;
                }

                $numerator = [];
                $denominator = [];

                foreach ($V[$i] as $k => $nilai_i) {

                    $nilai_j = $V[$j][$k];
                    $diff = abs($nilai_i - $nilai_j);

                    $denominator[] = $diff;

                    // Kriteria masuk jika Ai < Aj
                    if ($nilai_i < $nilai_j) {
                        $numerator[] = $diff;
                    }
                }

                // Jika denominator kosong → hindari error
                $maxDen = !empty($denominator) ? max($denominator) : 0;
                $maxNum = !empty($numerator) ? max($numerator) : 0;

                // Rumus discordance
                if ($maxDen == 0) {
                    $discordance[$i][$j] = 0;
                } else {
                    $discordance[$i][$j] = round($maxNum / $maxDen, 4);
                }
            }
        }

        return $discordance;
    }

    public function threshold()
    {
        $C = $this->concordance();
        $D = $this->discordance();

        $sumC = 0;
        $countC = 0;

        $sumD = 0;
        $countD = 0;

        foreach ($C as $row) {
            foreach ($row as $value) {
                if ($value !== "-") {
                    $sumC += $value;
                    $countC++;
                }
            }
        }

        foreach ($D as $row) {
            foreach ($row as $value) {
                if ($value !== "-") {
                    $sumD += $value;
                    $countD++;
                }
            }
        }

        $Cstar = round($sumC / $countC, 4);
        $Dstar = round($sumD / $countD, 4);

        return [
            'C*' => $Cstar,
            'D*' => $Dstar
        ];
    }

    public function dominance()
    {
        $C = $this->concordance();
        $D = $this->discordance();
        $T = $this->threshold();

        $Cstar = $T['C*'];
        $Dstar = $T['D*'];

        $F = [];
        $G = [];

        foreach ($C as $i => $row) {
            foreach ($row as $j => $cij) {

                if ($cij === "-") {
                    $F[$i][$j] = "-";
                    continue;
                }
                if ($cij >= $Cstar) {
                    $F[$i][$j] = 1;
                } else {
                    $F[$i][$j] = 0;
                }
                // $F[$i][$j] = ($cij >= $Cstar) ? 1 : 0;
            }
        }

        foreach ($D as $i => $row) {
            foreach ($row as $j => $dij) {

                if ($dij === "-") {
                    $G[$i][$j] = "-";
                    continue;
                }

                $G[$i][$j] = ($dij >= $Dstar) ? 1 : 0;
            }
        }

        $alternatif = array_keys($C);

        // =============================
        // 1. Bangun matriks Eij = Fij * Gij
        // =============================

        $E = [];

        foreach ($alternatif as $i) {
            foreach ($alternatif as $j) {

                if ($i === $j) {
                    $E[$i][$j] = "-";
                    continue;
                }

                // Jika data tidak tersedia
                if (!isset($F[$i][$j]) || !isset($G[$i][$j]) || $F[$i][$j] === "-" || $G[$i][$j] === "-") {
                    $E[$i][$j] = "-";
                    continue;
                }

                // Perkalian logika AND
                $E[$i][$j] = ($F[$i][$j] == 1 && $G[$i][$j] == 1) ? 1 : 0;
            }
        }

        return [
            "Fij" => $F,
            "Gij" => $G,
            "Eij" => $E
        ];
    }

    public function rankingAkhir()
    {
        // Ambil matriks Fij dan Gij
        $dom = $this->dominance();
        // $F = $dom['Fij'];
        // $G = $dom['Gij'];
        $E = $dom['Eij'];

        // Ambil key alternatif dari matriks concordance
        $C = $this->concordance();
        $alternatif = array_keys($C);

        // =============================
        // 1. Bangun matriks Eij = Fij * Gij
        // =============================

        // $E = [];

        // foreach ($alternatif as $i) {
        //     foreach ($alternatif as $j) {

        //         if ($i === $j) {
        //             $E[$i][$j] = "-";
        //             continue;
        //         }

        //         // Jika data tidak tersedia
        //         if (!isset($F[$i][$j]) || !isset($G[$i][$j]) || $F[$i][$j] === "-" || $G[$i][$j] === "-") {
        //             $E[$i][$j] = "-";
        //             continue;
        //         }

        //         // Perkalian logika AND
        //         $E[$i][$j] = ($F[$i][$j] == 1 && $G[$i][$j] == 1) ? 1 : 0;
        //     }
        // }

        // =============================
        // 2. Hitung outdegree, indegree
        // =============================

        $out = [];
        $in = [];

        foreach ($alternatif as $i) {
            $out[$i] = 0;
            $in[$i]  = 0;

            foreach ($alternatif as $j) {
                if ($i == $j) continue;

                if ($E[$i][$j] === 1) $out[$i]++;
                if ($E[$j][$i] === 1) $in[$i]++;
            }
        }

        // =============================
        // 3. Hitung net score
        // =============================

        $net = [];
        foreach ($alternatif as $i) {
            $net[$i] = $out[$i] - $in[$i];
        }

        // =============================
        // 4. Bentuk array ranking
        // =============================

        $ranking = [];
        foreach ($alternatif as $i) {
            $ranking[] = [
                'id_alternatif' => $i,
                'outdegree'     => $out[$i],
                'indegree'      => $in[$i],
                'net'           => $net[$i]
            ];
        }

        // =============================
        // 5. Urutkan ranking
        // =============================

        usort($ranking, function ($a, $b) {
            // urutkan berdasarkan outdegree (DESC)
            if ($a['outdegree'] !== $b['outdegree']) {
                return $b['outdegree'] <=> $a['outdegree'];
            }
            // lalu berdasarkan net score (DESC)
            if ($a['net'] !== $b['net']) {
                return $b['net'] <=> $a['net'];
            }
            // jika masih sama, urut berdasarkan ID kecil -> besar
            return $a['id_alternatif'] <=> $b['id_alternatif'];
        });

        // =============================
        // 6. Gabungkan dengan nama alternatif (Model)
        // =============================

        $result = [];
        foreach ($ranking as $rank => $row) {
            $alt = $this->alternatif_model->find($row['id_alternatif']);

            $result[] = [
                'rank'          => $rank + 1,
                'id_alternatif' => $row['id_alternatif'],
                'nama_alternatif' => $alt['nama_alternatif'] ?? ('Alt ' . $row['id_alternatif']),
                'outdegree'     => $row['outdegree'],
                'indegree'      => $row['indegree'],
                'net'           => $row['net']
            ];
        }

        return $result;
    }
    private function inptK($id_cek, $postData)
    {
        foreach ($postData as $key => $value) {

            if (strpos($key, 'sub_') === 0 && !empty($value)) {

                $id_kriteria = str_replace('sub_', '', $key);

                if (is_array($value)) {

                    $this->kinput->insert([
                        'id_cek' => $id_cek,
                        'id_kriteria' => $id_kriteria,
                        'id_subkriteria' => null,
                        'keterangan' => json_encode($value)
                    ]);
                } else {

                    $this->kinput->insert([
                        'id_cek' => $id_cek,
                        'id_kriteria' => $id_kriteria,
                        'id_subkriteria' => $value,
                        'keterangan' => ''
                    ]);
                }
            }
        }
    }
    public function hitung()
    {
        $krit = $this->kriteria_model->findAll();

        foreach ($krit as $k) {
            $subkriteria_grouped[$k['id_kriteria']] =
                $this->subkriteria_model->where('id_kriteria', $k['id_kriteria'])->orderBy('bobot', 'DESC')->findAll();
        }
        $data = [
            "judul" => 'Input',
            "sub" => "Masukan Kriteria Anda",
            "kriteria" => $krit,
            "validation" => \Config\Services::validation(),
            "subkriteria" => $subkriteria_grouped,
            'j_sub' => count($subkriteria_grouped)
        ];

        $postData = $this->request->getPost();
        $id_cek = $postData['id_cek'];

        $kriteria = $this->kriteria_model->findAll();
        $rules = [];

        foreach ($kriteria as $kr) {

            $field = 'sub_' . $kr['id_kriteria'];

            if ($kr['nama_kriteria'] == 'Fasilitas') {

                $rules[$field] = [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Minimal pilih satu fasilitas'
                    ]
                ];
            } else {

                $rules[$field] = [
                    'rules' => 'required',
                    'errors' => [
                        'required' => $kr['nama_kriteria'] . ' wajib dipilih'
                    ]
                ];
            }
        }

        if (!$this->validate($rules)) {
            return view('input', $data, [
                'validation' => $this->validator->listErrors()
            ]);
        }


        $this->inptK($id_cek, $postData);
        $ranking = $this->rankingAkhir();
        foreach ($ranking as $row) {
            $alt = $this->alternatif_model->find($row['id_alternatif']);

            if (!$alt) continue;

            $this->hasil_model->insert([
                'id_cek'     => $id_cek,
                'id_lokasi'  => $alt['id_alternatif'],
                'rank'       => $row['rank'],
                'outdegree'  => $row['outdegree'],
                'indegree'   => $row['indegree'],
                'net'        => $row['net'],
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        return redirect()->to('rank_hasil/' . $id_cek);
    }
    // public function hasil($id_cek)
    // {
    //     // $id_cek = $this->request->getGet($id_cek);
    //     $data = ['id' => $id_cek];
    //     $data['ranking'] = $this->hasil_model
    //         ->select('hasil_ranking.*, lokasi.nama_lokasi')
    //         ->join('lokasi', 'lokasi.id_lokasi = hasil_ranking.id_lokasi')
    //         ->join('alternatif', 'alternatif.id_lokasi=hasil_ranking.id_lokasi')
    //         ->join('subkriteria', 'subkriteria.bobot=alternatif.bobot')
    //         ->where('hasil_ranking.id_cek', $id_cek)
    //         ->orderBy('rank', 'ASC')
    //         ->groupBy('rank')
    //         ->findAll();


    //     return view('hasil', $data);
    // }
    public function rank_hasil($id_cek)
    {
        $hasil = $this->hasil_model
            ->distinct()
            ->select('hasil_ranking.*, lokasi.*,subkriteria.*')
            ->join('lokasi', 'lokasi.id_lokasi = hasil_ranking.id_lokasi')
            ->join('alternatif', 'alternatif.id_lokasi=hasil_ranking.id_lokasi')
            ->join('subkriteria', 'subkriteria.bobot=alternatif.bobot')
            ->where('hasil_ranking.id_cek', $id_cek)
            ->orderBy('rank', 'ASC')
            ->groupBy('rank')
            ->findAll();

        $lokasi = $this->lokasi_model
            ->join('data_kriteria_lokasi', 'lokasi.id_lokasi=data_kriteria_lokasi.id_lokasi')
            ->findAll();
        $kriteria = $this->kriteria_model->findAll();
        $id_kriteria = array_column($kriteria, 'id_kriteria');

        $subkriteria = $this->subkriteria_model->whereIn('id_kriteria', $id_kriteria)->findAll();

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
        $kinput = $this->kinput->findAll();
        $data = [
            "judul" => 'Hasil',
            "sub" => "Rekomendasi",
            "id" => $id_cek,
            "hasil" => $hasil,
            "lokasi" => $lokasi,
            'kriteria' => $kriteria,
            'subkriteria' => $subkriteria,
            'mapKriteria' => $mapKriteria,
            'maplain' => $maplain,
            'kinput' => $kinput
        ];
        return view('ranking', $data);
    }
    public function hitung_admin()
    {
        $krit = $this->kriteria_model->findAll();

        foreach ($krit as $k) {
            $subkriteria_grouped[$k['id_kriteria']] =
                $this->subkriteria_model->where('id_kriteria', $k['id_kriteria'])->orderBy('bobot', 'DESC')->findAll();
        }
        $data = [
            "judul" => 'Input',
            "sub" => "Masukan Kriteria Anda",
            "kriteria" => $krit,
            "validation" => \Config\Services::validation(),
            "subkriteria" => $subkriteria_grouped,
            'j_sub' => count($subkriteria_grouped)
        ];
        
        $kriteria = $this->kriteria_model->findAll();
        $rules = [];

        foreach ($kriteria as $kr) {

            $field = 'sub_' . $kr['id_kriteria'];

            if ($kr['nama_kriteria'] == 'Fasilitas') {

                $rules[$field] = [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Minimal pilih satu fasilitas'
                    ]
                ];
            } else {

                $rules[$field] = [
                    'rules' => 'required',
                    'errors' => [
                        'required' => $kr['nama_kriteria'] . ' wajib dipilih'
                    ]
                ];
            }
        }

        if (!$this->validate($rules)) {
            return view('input', $data, [
                'validation' => $this->validator->listErrors()
            ]);
        }

        $bbt_sub = $this->bobot_sub();
        $nw = $this->nilai_W();

        // bbt_sub
        $sub_bobot = [];
        foreach ($bbt_sub as $id_kriteria => $row) {
            $kriteria = $this->kriteria_model
                ->select('nama_kriteria')
                ->where('id_kriteria', $id_kriteria)
                ->first();
            $sub_bobot[$id_kriteria] =
                [
                    'nama_kriteria' => $kriteria['nama_kriteria'] ?? '',
                    'nama_subkriteria' => $row['nama_subkriteria'] ?? '',
                    'nilai' => $row['bobot'] ?? 0
                ];
        }
        // nilai_w
        $bbt_krit = [];
        $bbt_sub = $this->bobot_sub();
        $sub_bobot = [];
        foreach ($bbt_sub as $id_kriteria => $row) {
            $kriteria = $this->kriteria_model->select('nama_kriteria')->where('id_kriteria', $id_kriteria)->first();
            $sub_bobot[$id_kriteria] = [
                'nama_kriteria' => $kriteria['nama_kriteria'] ?? '',
                'nama_subkriteria' => $row['nama_subkriteria'] ?? '-', // ambil dari bobot_sub 
                'nilai' => $row['bobot'] ?? 0 // gunakan kolom bobot 
            ];
        }

        $rank = [];
        $ranking = $this->rankingAkhir();

        foreach ($ranking as $value) {
            // // Ambil data alternatif berdasarkan id_alternatif
            // $alt = $this->alternatif_model->find($value['id_alternatif']);

            // // Ambil nama lokasi berdasarkan id_lokasi dari alternatif
            // $lokasi = null;
            // if (!empty($alt['id_lokasi'])) {
            $lokasiRow = $this->lokasi_model
                ->select('nama_lokasi')
                // ->join('lokasi', 'lokasi.id_lokasi=alternatif.id_lokasi')
                ->where('id_lokasi', $value['id_alternatif'])
                ->first();
            $lokasi = $lokasiRow['nama_lokasi'] ?? '';
            // }

            $rank[] = [
                'id_alternatif' => 'A' . $value['id_alternatif'],
                'nama_lokasi' => $lokasi,
                'rank'        => $value['rank'],
                'outdegree'   => $value['outdegree'],
                'indegree'    => $value['indegree'],
                'net'         => $value['net'],
            ];
        }
        $data = [
            "judul" => 'Hasil',
            "sub" => "Hasil Perhitungan ELECTRE",
            'kriteria' => $this->kriteria_model->findAll(),
            'bobot' => $bbt_sub,
            'sub_bobot' => $sub_bobot,
            'nilai_w' => $nw,
            'normalisasi' => $this->normalisasi(),
            'm_terbobot' => $this->matriksTerbobot(),
            'h_corcondance' => $this->himpunanConcordance(),
            'corcondance' => $this->concordance(),
            'h_discordance' => $this->himpunanDiscordance(),
            'discordance' => $this->discordance(),
            'treshold' => $this->threshold(),
            'dominance' => $this->dominance(),
            'rank' => $ranking,
            'rank_akhir' => $rank
        ];
        // d($data);
        return view('hitung_admin', $data);
    }
}
