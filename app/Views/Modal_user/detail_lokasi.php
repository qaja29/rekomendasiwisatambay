<?php foreach ($lokasi as $lk): ?>
    <!-- Modal -->
    <div class="modal fade" id="lihat_<?= $lk['id_lokasi']; ?>" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <!-- <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button> -->
                    <h5 class="modal-title" id="staticBackdropLabel">Detail Lokasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6" style="border-right: 2px solid black;">
                            <div class="row">
                                <img src="<?= base_url('foto_objek/' . $lk['gambar']); ?>" class="img-fluid" alt="..." width="700">
                                <br>
                                <br>
                                <br>
                                <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($lk['titik_lokasi']); ?>"
                                    target="_blank"
                                    class="btn btn-sm btn-success">
                                    📌 Lihat Lokasi
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h4 style="text-transform: uppercase; font-family: 'Lilita One', serif;
                                font-weight: 400;
                                font-style: normal;">
                                <center><u><?= $lk['nama_lokasi']; ?></u></center>
                            </h4>
                            <div class="row">
                                <div class="col-md-4">Jenis Lokasi</div>
                                <div class="col">:</div>
                                <div class="col-md-6"><?php
                                                        $jenis = json_decode($lk['jenis_lokasi'], true);
                                                        echo implode(', ', $jenis);
                                                        ?></div>
                                <div class="col-md-4">Alamat</div>
                                <div class="col">:</div>
                                <div class="col-md-6">Desa/Kel. <?= $lk['desa']; ?>, Kec. <?= $lk['kecamatan']; ?></div>
                            </div>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th colspan="3">
                                            <center>Detail Lokasi</center>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody style="font-weight: bold;">
                                    <?php foreach ($kriteria as $kr): ?>
                                        <tr>
                                            <td><?= $kr['nama_kriteria']; ?></td>
                                            <td>:</td>
                                            <td>
                                                <?php
                                                // ===== FASILITAS (ARRAY) =====
                                                if ($kr['nama_kriteria'] === 'Fasilitas') {

                                                    $fasilitas = $mapKriteria[$lk['id_lokasi']]['Fasilitas'] ?? ['Tidak Ada'];

                                                    if (in_array('Tidak Ada', $fasilitas)) {
                                                        echo 'Tidak Ada';
                                                    } else {
                                                        echo implode(', ', $fasilitas);
                                                    }

                                                    // ===== KRITERIA LAIN (SINGLE) =====
                                                } elseif ($kr['nama_kriteria'] === "Jarak Lokasi") {
                                                    echo $maplain[$lk['id_lokasi']][$kr['id_kriteria']] . ' Km' ?? '-';
                                                } elseif ($kr['nama_kriteria'] === "Jumlah Pengunjung") {
                                                    echo $maplain[$lk['id_lokasi']][$kr['id_kriteria']] . ' Orang' ?? '-';
                                                } else {
                                                    echo $maplain[$lk['id_lokasi']][$kr['id_kriteria']] ?? '-';
                                                }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
                </div>
            </div>
        </div>
    </div>





    <!-- <div class="modal fade" id="lihat_<?= $lk['id_lokasi']; ?>" data-backdrop="static" data-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Detail Lokasi</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6" style="border-right: 2px solid black;">
                            <img src="<?= base_url('gambar/about1.jpg'); ?>" class="img-fluid" alt="..." width="700">
                        </div>
                        <div class="col-md-6">
                            <h4 style="text-transform: uppercase; font-family: 'Lilita One', serif;
                                font-weight: 400;
                                font-style: normal;">
                                <center><u><?= $lk['nama_lokasi']; ?></u></center>
                            </h4>
                            <div class="row">
                                <div class="col-md-3">Jenis Lokasi</div>
                                <div class="col">:</div>
                                <div class="col-md-8"><?= $lk['jenis_lokasi']; ?></div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">Alamat</div>
                                <div class="col">:</div>
                                <div class="col-md-8">Desa/Kel. <?= $lk['desa']; ?>, Kec. <?= $lk['kecamatan']; ?></div>
                            </div>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th colspan="3">
                                            <center>Detail Lokasi</center>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody style="font-weight: bold;">
                                    <?php foreach ($kriteria as $kr): ?>
                                        <tr>
                                            <td><?= $kr['nama_kriteria']; ?></td>
                                            <td>:</td>
                                            <td>000000</td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button> --
                    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#edit_<?= $lk['id_lokasi']; ?>">Edit</button>
                </div>
            </div>
        </div>
    </div> -->
<?php endforeach ?>