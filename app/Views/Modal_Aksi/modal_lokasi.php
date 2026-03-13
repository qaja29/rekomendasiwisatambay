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
<?php
$listFasilitas = [
    'Pos Jaga',
    'Lopo/Penginapan',
    'MCK/Toilet',
    'Tempat Parkir',
    'Ruang Ganti'
];
$listJenis = [
    'Alam',
    'Budaya',
    'Buatan',
    'Minat Khusus'
];
?>
<!-- Modal Tambah -->
<div class="modal fade" id="tambah_lokasi" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content">
            <form action="<?= base_url('Proses_Admin/tambah_lokasi'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Tambah Lokasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4" style="border-right: 2px solid black;">
                            <img src="<?= base_url('logo.png'); ?>" class="img-fluid" alt="..." width="700">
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
                                <label for="staticEmail" class="col-sm-2 col-form-label">Jenis Lokasi<sup style="color: red;"><i>*</i></sup></label>
                                <div class="col-sm-10">
                                    <?php
                                    foreach ($listJenis as $f):
                                    ?>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input jenis-lokasi"
                                                type="checkbox"
                                                name="jenis_lokasi[]"
                                                value="<?= $f; ?>">
                                            <label class="form-check-label"><?= $f; ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                    <div class="text-danger mt-2 d-none" id="errorJenisLokasi">
                                        Centang minimal 1 jenis lokasi
                                    </div>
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
                            <hr>
                            <center>Kriteria Lokasi</center>
                            <hr>
                            <?php foreach ($kriteria as $kr) : ?>
                                <?php if ($kr['nama_kriteria'] == 'Fasilitas'): ?>

                                    <div class="mb-3 row">
                                        <label class="col-sm-2 col-form-label">
                                            <?= $kr['nama_kriteria']; ?>
                                            <sup style="color:red;"><i>*</i></sup>
                                        </label>
                                        <div class="col-sm-10">
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input"
                                                    type="radio"
                                                    name="fasilitas_status"
                                                    id="fasilitas_tidak"
                                                    value="Tidak Ada"
                                                    checked>
                                                <label class="form-check-label" for="fasilitas_tidak">Tidak Ada</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input"
                                                    type="radio"
                                                    name="fasilitas_status"
                                                    id="fasilitas_ada"
                                                    value="Ada">
                                                <label class="form-check-label" for="fasilitas_ada">Ada</label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3 row d-none" id="fasilitas_detail">
                                        <label class="col-sm-2 col-form-label"></label>
                                        <div class="col-sm-10">
                                            <center>Pilih Fasilitas Yang Tersedia</center>
                                            <hr>

                                            <?php
                                            foreach ($listFasilitas as $f):
                                            ?>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"
                                                        type="checkbox"
                                                        name="fasilitas_detail[]"
                                                        value="<?= $f; ?>">
                                                    <label class="form-check-label"><?= $f; ?></label>
                                                </div>
                                            <?php endforeach; ?>
                                            <div class="text-danger mt-2 d-none" id="errorFasilitas">
                                                Centang minimal 1 Fasilitas
                                            </div>
                                        </div>
                                    </div>
                                <?php elseif ($kr['nama_kriteria'] !== 'Jumlah Pengunjung' && $kr['nama_kriteria'] !== 'Jarak Lokasi'): ?>
                                    <div class="mb-3 row">
                                        <label for="staticEmail" class="col-sm-2 col-form-label"><?= $kr['nama_kriteria']; ?><sup style="color: red;"><i>*</i></sup></label>
                                        <div class="col-sm-10">
                                            <select name="<?= $kr['id_kriteria']; ?>" class="form-control">
                                                <option value="">- Pilih -</option>

                                                <?php if (isset($sub_grup[$kr['id_kriteria']])): ?>
                                                    <?php foreach ($sub_grup[$kr['id_kriteria']] as $sub): ?>
                                                        <option value="<?= $sub['nama_subkriteria']; ?>">
                                                            <?= $sub['nama_subkriteria']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="mb-3 row">
                                        <label for="staticEmail" class="col-sm-2 col-form-label"><?= $kr['nama_kriteria']; ?><sup><?= ($kr['nama_kriteria'] !== 'Jumlah Pengunjung') ? '(orang)' : '(Km)'; ?></sup><sup style="color: red;"><i>*</i></sup></label>
                                        <div class="col-sm-10">
                                            <input name="<?= $kr['id_kriteria']; ?>" oninput="this.value = Math.round(this.value);" type="number" min="1" class="form-control" id="staticEmail" value="1" placeholder="<?= $kr['keterangan']; ?>">
                                        </div>
                                    </div>
                            <?php endif;
                            endforeach ?>
                            <div class="mb-3 row">
                                <label class="col-sm-2 col-form-label">
                                    Gambar <sup style="color:red;"><i>*</i></sup>
                                </label>
                                <div class="col-sm-10">
                                    <input
                                        required
                                        name="gambar"
                                        type="file"
                                        class="form-control"
                                        id="gambar"
                                        accept="image/*"
                                        onchange="cekGambar(this)">
                                    <small class="text-danger d-none" id="peringatanGambar">
                                        File harus berupa gambar (jpg, jpeg, png, gif, webp)
                                    </small>
                                </div>
                            </div>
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
    function cekGambar(input) {
        const file = input.files[0];
        const peringatan = document.getElementById('peringatanGambar');

        if (!file) return;

        const tipeValid = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        const maxSize = 1024 * 1024; // 1 MB

        // cek tipe
        if (!tipeValid.includes(file.type)) {
            alert('File harus berupa gambar!');
            input.value = '';
            peringatan.textContent = 'File harus berupa gambar';
            peringatan.classList.remove('d-none');
            return;
        }

        // cek ukuran
        if (file.size > maxSize) {
            alert('Ukuran gambar maksimal 1 MB!');
            input.value = '';
            peringatan.textContent = 'Ukuran gambar maksimal 1 MB';
            peringatan.classList.remove('d-none');
            return;
        }

        peringatan.classList.add('d-none');
    }
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkJenis = document.querySelectorAll('.jenis-lokasi');
        const errorJenis = document.getElementById('errorJenisLokasi');
        const form = checkJenis[0].closest('form');

        function adaJenisTercentang() {
            let checked = false;
            checkJenis.forEach(cb => {
                if (cb.checked) checked = true;
            });
            return checked;
        }

        // sembunyikan error saat user mulai mencentang
        checkJenis.forEach(cb => {
            cb.addEventListener('change', () => {
                if (adaJenisTercentang()) {
                    errorJenis.classList.add('d-none');
                }
            });
        });

        form.addEventListener('submit', function(e) {
            if (!adaJenisTercentang()) {
                e.preventDefault();
                errorJenis.classList.remove('d-none');
            }
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const radioAda = document.getElementById('fasilitas_ada');
        const radioTidak = document.getElementById('fasilitas_tidak');
        const detail = document.getElementById('fasilitas_detail');
        const checkboxes = detail.querySelectorAll('input[type="checkbox"]');
        const errorfasilitas = document.getElementById('errorFasilitas');

        function cekMinimalCheckbox() {
            let adaTercentang = false;
            checkboxes.forEach(cb => {
                if (cb.checked) adaTercentang = true;
            });
            return adaTercentang;
        }

        radioAda.addEventListener('change', () => {
            detail.classList.remove('d-none');

            // auto focus ke checkbox pertama
            if (checkboxes.length > 0) {
                checkboxes[0].focus();
            }
        });

        radioTidak.addEventListener('change', () => {
            detail.classList.add('d-none');

            // uncheck semua checkbox jika pilih "Tidak Ada"
            checkboxes.forEach(cb => cb.checked = false);
            errorfasilitas.classList.add('d-none');
        });

        // Validasi saat submit form
        const form = radioAda.closest('form');
        form.addEventListener('submit', function(e) {
            if (radioAda.checked && !cekMinimalCheckbox()) {
                e.preventDefault();
                errorfasilitas.classList.remove('d-none');
            }
        });
    });
</script>
<!-- End Modal Tambah -->
<?php foreach ($lokasi as $lk): ?>
    <?php
    $modalId = $lk['id_lokasi'];
    $jenisDB = json_decode($lk['jenis_lokasi'], true) ?? [];

    // ===== FASILITAS =====
    // ===== FASILITAS =====
    $fasilitasDB = $mapKriteria[$lk['id_lokasi']]['Fasilitas'] ?? [];

    // kalau masih JSON
    if (is_string($fasilitasDB)) {
        $fasilitasDB = json_decode($fasilitasDB, true) ?? [];
    }

    // normalisasi: array of string
    $fasilitasDB = array_map(function ($v) {
        return is_array($v) ? ($v['nama_subkriteria'] ?? '') : $v;
    }, $fasilitasDB);

    // cek apakah ADA fasilitas
    $radioAda = !empty($fasilitasDB) && !in_array('Tidak Ada', $fasilitasDB);
    ?>
    <div class="modal fade" id="edit_<?= $modalId; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <form action="<?= base_url('Proses_Admin/edit_lokasi/' . $modalId); ?>" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropLabel">Edit Lokasi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-4 border-end">
                                <img src="<?= base_url('foto_objek/' . $lk['gambar']); ?>" class="img-fluid mb-2">
                                <small><i>* Gambar boleh dikosongkan jika tidak diganti</i></small>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3 row">
                                    <label for="nama_lokasi" class="col-sm-2 col-form-label">Nama Lokasi<sup style="color: red;"><i>*</i></sup></label>
                                    <div class="col-sm-10">
                                        <input required name="nama_lokasi" type="text" class="form-control" id="nama_lokasi" placeholder="Nama Lokasi" value="<?= $lk['nama_lokasi']; ?>"
                                            oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                            oninput="this.setCustomValidity('')">
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="staticEmail" class="col-sm-2 col-form-label">Jenis Lokasi<sup style="color: red;"><i>*</i></sup></label>
                                    <div class="col-sm-10">
                                        <?php
                                        foreach ($listJenis as $j):
                                        ?>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    name="jenis_lokasi[]"
                                                    value="<?= $j; ?>"
                                                    <?= in_array($j, $jenisDB) ? 'checked' : ''; ?>>
                                                <label class="form-check-label"><?= $j; ?></label>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="desa_kel" class="col-sm-2 col-form-label">Alamat<sup style="color: red;"><i>*</i></sup></label>
                                    <div class="col-sm-10">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="col-sm-3">Desa/Kel</div>
                                            <div class="col-sm-9">
                                                <input type="text" name="desa_kel" required class="form-control" id="desa_kel" value="<?= $lk['desa']; ?>" placeholder="Desa atau Kelurahan"
                                                    oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                                    oninput="this.setCustomValidity('')">
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="col-sm-3">Kecamatan</div>
                                            <div class="col-sm-9">
                                                <input type="text" name="kecamatan" required class="form-control" id="kecamatan" value="<?= $lk['kecamatan']; ?>" placeholder="Kecamatan"
                                                    oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                                    oninput="this.setCustomValidity('')">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3 row">
                                    <label for="titik_lokasi" class="col-sm-2 col-form-label">Titik Lokasi<sup style="color: red;"><i>*</i></sup></label>
                                    <div class="col-sm-10">
                                        <input name="titik_lokasi" required type="text" class="form-control" id="titik_lokasi" value="<?= $lk['titik_lokasi']; ?>" placeholder="Titik Lokasi Google Maps"
                                            oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                            oninput="this.setCustomValidity('')">
                                    </div>
                                </div>
                                <hr>
                                <center>Kriteria Lokasi</center>
                                <hr>
                                <?php foreach ($kriteria as $kr) : ?>
                                    <?php if ($kr['nama_kriteria'] == 'Fasilitas'): ?>

                                        <div class="mb-3 row">
                                            <label class="col-sm-2 col-form-label">
                                                <?= $kr['nama_kriteria']; ?>
                                                <sup style="color:red;"><i>*</i></sup>
                                            </label>
                                            <div class="col-sm-10">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"
                                                        type="radio"
                                                        name="fasilitas_status_<?= $modalId; ?>"
                                                        id="fasilitas_tidak"
                                                        value="Tidak Ada" <?= !$radioAda ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="fasilitas_tidak">Tidak Ada</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input"
                                                        type="radio"
                                                        name="fasilitas_status_<?= $modalId; ?>"
                                                        id="fasilitas_ada"
                                                        value="Ada" <?= $radioAda ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="fasilitas_ada">Ada</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3 row <?= $radioAda ? '' : 'd-none'; ?>" id="fasilitas_detail_<?= $lk['id_lokasi']; ?>">
                                            <label class="col-sm-2 col-form-label"></label>
                                            <div class="col-sm-10">
                                                <center>Pilih Fasilitas Yang Tersedia</center>
                                                <hr>

                                                <?php
                                                foreach ($listFasilitas as $f):
                                                ?>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input"
                                                            type="checkbox"
                                                            name="fasilitas_detail[]"
                                                            value="<?= $f ?>"
                                                            <?= in_array($f, $fasilitasDB) ? 'checked' : ''; ?>>
                                                        <label class="form-check-label"><?= $f; ?></label>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php elseif ($kr['nama_kriteria'] !== 'Jumlah Pengunjung' && $kr['nama_kriteria'] !== 'Jarak Lokasi'): ?>
                                        <div class="mb-3 row">
                                            <label for="staticEmail" class="col-sm-2 col-form-label"><?= $kr['nama_kriteria']; ?><sup style="color: red;"><i>*</i></sup></label>
                                            <div class="col-sm-10">
                                                <select name="<?= $kr['id_kriteria']; ?>" class="form-control">
                                                    <option value="">- Pilih -</option>
                                                    <?php if (isset($sub_grup[$kr['id_kriteria']])): ?>
                                                        <?php foreach ($sub_grup[$kr['id_kriteria']] as $sub): ?>
                                                            <option value="<?= $sub['nama_subkriteria']; ?>"
                                                                <?= (isset($maplain[$lk['id_lokasi']][$kr['id_kriteria']]) && $maplain[$lk['id_lokasi']][$kr['id_kriteria']] === $sub['nama_subkriteria']) ? 'selected' : ''; ?>>
                                                                <?= $sub['nama_subkriteria']; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </select>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <div class="mb-3 row">
                                            <label for="staticEmail" class="col-sm-2 col-form-label"><?= $kr['nama_kriteria']; ?><sup><?= ($kr['nama_kriteria'] == 'Jumlah Pengunjung') ? '(orang)' : '(Km)'; ?></sup><sup style="color: red;"><i>*</i></sup></label>
                                            <div class="col-sm-10">
                                                <input name="<?= $kr['id_kriteria']; ?>" value="<?= $maplain[$lk['id_lokasi']][$kr['id_kriteria']] ?? 1; ?>" oninput="this.value = Math.round(this.value);" type="number" min="1" class="form-control" id="staticEmail" value="1" placeholder="<?= $kr['keterangan']; ?>">
                                            </div>
                                        </div>
                                <?php endif;
                                endforeach ?>
                                <div class="mb-3 row">
                                    <label class="col-sm-2 col-form-label">
                                        Gambar <sup style="color:red;"><i>*</i></sup>
                                    </label>
                                    <div class="col-sm-10">
                                        <input
                                            name="gambar"
                                            type="file"
                                            class="form-control"
                                            accept="image/*"
                                            onchange="cekGambar(this)">
                                        <small class="text-danger d-none" id="peringatanGambar">
                                            File harus berupa gambar (jpg, jpeg, png, gif, webp)
                                        </small>
                                    </div>
                                </div>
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

    <!-- SCRIPT FASILITAS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modalId = '<?= $lk['id_lokasi']; ?>';
            const radioAda = document.querySelector(`input[name="fasilitas_status_${modalId}"][value="Ada"]`);
            const radioTidak = document.querySelector(`input[name="fasilitas_status_${modalId}"][value="Tidak Ada"]`);
            const detail = document.getElementById('fasilitas_detail_' + modalId);


            function cekMinimalCheckbox() {
                let adaTercentang = false;
                checkboxes.forEach(cb => {
                    if (cb.checked) adaTercentang = true;
                });
                return adaTercentang;
            }

            radioAda.addEventListener('change', () => {
                detail.classList.remove('d-none');

                // auto focus ke checkbox pertama
                if (checkboxes.length > 0) {
                    checkboxes[0].focus();
                }
            });

            radioTidak.addEventListener('change', () => {
                detail.classList.add('d-none');

                // uncheck semua checkbox jika pilih "Tidak Ada"
                checkboxes.forEach(cb => cb.checked = false);
                errorfasilitas.classList.add('d-none');
            });

            // Validasi saat submit form
            const form = radioAda.closest('form');
            form.addEventListener('submit', function(e) {
                if (radioAda.checked && !cekMinimalCheckbox()) {
                    e.preventDefault();
                    errorfasilitas.classList.remove('d-none');
                }
            });
        });
    </script>

    <script>
        function cekGambar(input) {
            const file = input.files[0];
            const peringatan = document.getElementById('peringatanGambar');

            if (!file) return;

            const tipeValid = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            const maxSize = 1024 * 1024; // 1 MB

            // cek tipe
            if (!tipeValid.includes(file.type)) {
                alert('File harus berupa gambar!');
                input.value = '';
                peringatan.textContent = 'File harus berupa gambar';
                peringatan.classList.remove('d-none');
                return;
            }

            // cek ukuran
            if (file.size > maxSize) {
                alert('Ukuran gambar maksimal 1 MB!');
                input.value = '';
                peringatan.textContent = 'Ukuran gambar maksimal 1 MB';
                peringatan.classList.remove('d-none');
                return;
            }

            peringatan.classList.add('d-none');
        }
    </script>

    <!-- Modal Edit End -->
    <!-- Modal Detail -->
    <div class="modal fade" id="lihat_<?= $modalId; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="staticBackdropLabel">Detail Lokasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6" style="border-right: 2px solid black;">
                            <img src="<?= base_url('foto_objek/' . $lk['gambar']); ?>" class="img-fluid" alt="..." width="700">
                            <iframe
                                src="https://www.google.com/maps?q=<?= $lk['titik_lokasi']; ?>&hl=id&z=13&output=embed"
                                style="border:0; width:100%; height:100%; margin-top: 10px;"
                                allowfullscreen
                                loading="lazy">
                            </iframe>
                            <a href="https://www.google.com/maps/search/?api=1&query=<?= urlencode($lk['titik_lokasi']); ?>"
                                target="_blank"
                                class="btn btn-sm btn-success">
                                📌 Lihat Lokasi
                            </a>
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
                                <div class="col-md-8">
                                    <?php
                                    $jenis = json_decode($lk['jenis_lokasi'], true);
                                    echo implode(', ', $jenis);
                                    ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">Alamat</div>
                                <div class="col">:</div>
                                <div class="col-md-8">Desa/Kel. <?= $lk['desa']; ?>, Kec. <?= $lk['kecamatan']; ?></div>
                            </div>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th colspan="3" class="text-center">Detail Lokasi</th>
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
                    <!-- <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kembali</button> -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#edit_<?= $lk['id_lokasi']; ?>">Edit</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Detail End -->
<?php endforeach ?>
<script>
    function cekGambar(input) {
        const file = input.files[0];
        const peringatan = document.getElementById('peringatanGambar');

        if (!file) return;

        const tipeValid = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        const maxSize = 1024 * 1024; // 1 MB

        // cek tipe
        if (!tipeValid.includes(file.type)) {
            alert('File harus berupa gambar!');
            input.value = '';
            peringatan.textContent = 'File harus berupa gambar';
            peringatan.classList.remove('d-none');
            return;
        }

        // cek ukuran
        if (file.size > maxSize) {
            alert('Ukuran gambar maksimal 1 MB!');
            input.value = '';
            peringatan.textContent = 'Ukuran gambar maksimal 1 MB';
            peringatan.classList.remove('d-none');
            return;
        }

        peringatan.classList.add('d-none');
    }
</script>