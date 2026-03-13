<style>
    .modal.fade .modal-dialog {
        transform: translateY(-50px);
        opacity: 0;
        transition: transform 0.4s ease-out, opacity 0.4s ease-out;
    }

    .modal.show .modal-dialog {
        transform: translateY(0);
        opacity: 1;
    }

    .hidden {
        display: none;
    }

    #map {
        height: 400px;
    }
</style>
<!-- Modal Tambah -->
<div class="modal fade" id="tambah_lokasi" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="<?= base_url('Proses_Admin/tambah_lokasi'); ?>" method="post">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Tambah Lokasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4" style="border-right: 2px solid black;">
                            <img src="<?= base_url('gambar/about1.jpg'); ?>" class="img-fluid" alt="..." width="700">
                            <p>Catatan : <i><sup style="color: red;">*</sup> Wajib Diisi</i></p>
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3 row">
                                <label for="nama_lokasi" class="col-sm-2 col-form-label">Nama Lokasi<sup style="color: red;"><i>*</i></sup></label>
                                <div class="col-sm-10">
                                    <input required name="nama_lokasi" type="text" class="form-control" id="nama_lokasi" placeholder="Nama Lokasi"
                                        oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                        oninput="this.setCustomValidity('')">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="jenisLokasi" class="col-sm-2 col-form-label">Jenis Lokasi<sup style="color: red;"><i>*</i></sup></label>
                                <div class="col-sm-10">
                                    <?php foreach ($jenis as $j): ?>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="jenis_lokasi" id="radio1" value="<?= $j['jenis_lokasi']; ?>">
                                            <label class="form-check-label" for="radio1"><?= $j['jenis_lokasi']; ?></label>
                                        </div>
                                    <?php endforeach ?>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="jenis_lokasi" id="radio2" value="lainnya">
                                        <label class="form-check-label" for="radio2">Jenis Lain??</label>
                                    </div>
                                    <!-- <select name="jenis_lokasi" class="form-select" id="jenisLokasi" onchange="cekLainnya()" required
                                        oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                        oninput="this.setCustomValidity('')">
                                        <option value="">- Pilih -</option>
                                        <.?php foreach ($jenis as $j): ?>
                                            <option value="<.?= $j['jenis_lokasi']; ?>"><.?= $j['jenis_lokasi']; ?></option>
                                        <.?php endforeach ?>
                                        <option value="lainnya">Jenis Lainnya??</option>
                                    </select> -->
                                    <!-- Input Teks untuk "Lainnya", disembunyikan awalnya -->
                                    <input type="text" name="jenis_lokasi_lain" id="inputLainnya" class="form-control mt-2"
                                        placeholder="Masukkan jenis lokasi" style="display: none;"
                                        oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                        oninput="this.setCustomValidity('')">
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="desa_kel" class="col-sm-2 col-form-label">Alamat<sup style="color: red;"><i>*</i></sup></label>
                                <div class="col-sm-10">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="col-sm-3">Desa/Kel</div>
                                        <div class="col-sm-9">
                                            <input type="text" name="desa_kel" required class="form-control" id="desa_kel" placeholder="Desa atau Kelurahan"
                                                oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                                oninput="this.setCustomValidity('')">
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        <div class="col-sm-3">Kecamatan</div>
                                        <div class="col-sm-9">
                                            <input type="text" name="kecamatan" required class="form-control" id="kecamatan" placeholder="Kecamatan"
                                                oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                                oninput="this.setCustomValidity('')">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3 row">
                                <label for="titik_lokasi" class="col-sm-2 col-form-label">Titik Lokasi<sup style="color: red;"><i>*</i></sup></label>
                                <div class="col-sm-10">
                                    <input name="titik_lokasi" required type="text" class="form-control" id="titik_lokasi" placeholder="Titik Lokasi Google Maps"
                                        oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                        oninput="this.setCustomValidity('')">
                                </div>
                            </div>
                            <?php foreach ($kriteria as $kr) : ?>
                                <?php if ($kr['nama_kriteria'] == 'Fasilitas'): ?>
                                    <div class="row">
                                        <label for="staticEmail" class="col-sm-2 col-form-label"><?= $kr['nama_kriteria']; ?><sup style="color: red;"><i>*</i></sup></label>
                                        <div class="col-sm-10">
                                            <div class="form-check form-check-inline">
                                                <input checked class="form-check-input" type="radio" name="fasilitas" id="radio3" value="Tidak Ada">
                                                <label class="form-check-label" for="radio3">Tidak Ada</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="fasilitas" id="radio4" value="option2">
                                                <label class="form-check-label" for="radio4">Ada</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3 row hidden" id="fasilitas">
                                        <label for="staticEmail" class="col-sm-2 col-form-label"></label>
                                        <div class="col-sm-10">
                                            <center>Pilih Fasilitas Yang Tesedia</center>
                                            <hr>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="fasilitas[]" id="inlineRadio1" value="Pos Jaga">
                                                <label class="form-check-label" for="inlineRadio1">Pos Jaga</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="fasilitas[]" id="inlineRadio1" value="Lopo/Penginapan">
                                                <label class="form-check-label" for="inlineRadio1">Lopo/Penginapan</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="fasilitas[]" id="inlineRadio1" value="MCK/Toilet">
                                                <label class="form-check-label" for="inlineRadio1">MCK/Toilet</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="fasilitas[]" id="inlineRadio1" value="Tempat Parkir">
                                                <label class="form-check-label" for="inlineRadio1">Tempat Parkir</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" name="fasilitas[]" id="inlineRadio1" value="Ruang Ganti">
                                                <label class="form-check-label" for="inlineRadio1">Ruang Ganti</label>
                                            </div>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="mb-3 row">
                                        <label for="staticEmail" class="col-sm-2 col-form-label"><?= $kr['nama_kriteria']; ?><sup style="color: red;"><i>*</i></sup></label>
                                        <div class="col-sm-10">
                                            <input name="<?= $kr['nama_kriteria']; ?>" type="text" class="form-control" id="staticEmail" value="" placeholder="<?= $kr['keterangan']; ?>">
                                        </div>
                                    </div>
                            <?php endif;
                            endforeach ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
    const radio1 = document.getElementById('radio3');
    const radio2 = document.getElementById('radio4');
    const fasilitas = document.getElementById('fasilitas');

    radio2.addEventListener('change', function() {
        fasilitas.classList.remove('hidden');
    });

    radio1.addEventListener('change', function() {
        fasilitas.classList.add('hidden');
    });


    const modalLokasi = document.getElementById('tambah_lokasi');
    modalLokasi.addEventListener('shown.bs.modal', function() {
        document.getElementById('nama_lokasi').focus();
    });
</script>
<script>
    document.querySelectorAll('input[name="jenis_lokasi"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const inputLainnya = document.getElementById("inputLainnya");

            if (this.value === 'lainnya') {
                inputLainnya.style.display = 'block';
                inputLainnya.required = true;
            } else {
                inputLainnya.style.display = 'none';
                inputLainnya.required = false;
                inputLainnya.value = '';
            }
        });
    });
</script>
<!-- End Modal Tambah -->

<?php foreach ($lokasi as $lk): ?>
    <!-- Modal Edit -->
    <div class="modal fade" id="edit_<?= $lk['id_lokasi']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <form action="#" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Edit Lokasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4" style="border-right: 2px solid black;">
                                <img src="<?= base_url('gambar/about1.jpg'); ?>" class="img-fluid" alt="..." width="700">
                                <p>Catatan : <i><sup style="color: red;">*</sup> Wajib Diisi</i></p>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3 row">
                                    <label for="staticEmail" class="col-sm-2 col-form-label">Nama Lokasi<sup style="color: red;"><i>*</i></sup></label>
                                    <div class="col-sm-10">
                                        <input required type="text" class="form-control" id="staticEmail" value="<?= $lk['nama_lokasi']; ?>">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="staticEmail" class="col-sm-2 col-form-label">Jenis Lokasi<sup style="color: red;"><i>*</i></sup></label>
                                    <div class="col-sm-10">
                                        <select name="jenis_lokasi" class="form-select" id="jenisLokasi" onchange="cekLainnya()">
                                            <option value="">- Pilih -</option>
                                            <?php foreach ($jenis as $j): ?>
                                                <option value="<?= $j['jenis_lokasi']; ?>" <?= ($lk['jenis_lokasi'] == $j['jenis_lokasi']) ? 'selected' : ''; ?>><?= $j['jenis_lokasi']; ?></option>
                                            <?php endforeach ?>
                                            <option value="lainnya">Jenis Lainnya??</option>
                                        </select>
                                        <!-- Input Teks untuk "Lainnya", disembunyikan awalnya -->
                                        <input type="text" name="jenis_lokasi_lainnya" id="inputLainnya" class="form-control mt-2" placeholder="Masukkan jenis lokasi" style="display: none;">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="staticEmail" class="col-sm-2 col-form-label">Alamat<sup style="color: red;"><i>*</i></sup></label>
                                    <div class="col-sm-10">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="col-sm-3">Desa/Kel</div>
                                            <div class="col-sm-9">
                                                <input type="text" required class="form-control" id="desa_kel" value="<?= $lk['desa']; ?>">
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="col-sm-3">Kecamatan</div>
                                            <div class="col-sm-9">
                                                <input type="text" required class="form-control" id="kecamatan" value="<?= $lk['kecamatan']; ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php foreach ($kriteria as $kr) : ?>
                                    <div class="mb-3 row">
                                        <label for="staticEmail" class="col-sm-2 col-form-label"><?= $kr['nama_kriteria']; ?><sup style="color: red;"><i>*</i></sup></label>
                                        <div class="col-sm-10">
                                            <input type="text" class="form-control" id="staticEmail" value="<?= $lk[$kr['nama_kriteria']]; ?>">
                                        </div>
                                    </div>
                                <?php endforeach ?>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-danger" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Edit End -->
    <!-- Modal Detail -->
    <div class="modal fade" id="lihat_<?= $lk['id_lokasi']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Detail Lokasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                                            <td>
                                                <?= $lk[$kr['nama_kriteria']]; ?>
                                                <?= ($kr['nama_kriteria'] === 'Jumlah Pengunjung') ? ' Orang' : ''; ?>
                                                <?= ($kr['nama_kriteria'] === 'Jarak Lokasi') ? ' Km' : ''; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button> -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#edit_<?= $lk['id_lokasi']; ?>">Edit</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Detail End -->
<?php endforeach ?>