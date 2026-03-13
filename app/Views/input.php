<?= $this->extend('temp_user/header'); ?>
<?= $this->section('main'); ?>
<!-- Contact us-->
<section class="section section-wrap bg-gray-lighter novi-background bg-cover">
    <div class="section-wrap-inner">
        <div class="container container-bigger">
            <div class="row row-fix row-50">
                <div class="col-lg-8 col-xl-7">
                    <div class="section-wrap-content section-lg">
                        <h3>Kriteria Wisata</h3>
                        <hr class="divider divider-left divider-secondary">
                        <p class="big">Pilih Kriteria wisata anda</p>
                        <?php if (logged_in()) {
                            $aksi = base_url('Halaman/hitung_admin');
                            $id_cek = "";
                        } else {
                            $id_cek = '<input type="hidden" name="id_cek" value="' . uniqid('cek_', true) . '">';
                            $aksi = base_url('Halaman/hitung');
                        } ?>

                        <?php if ($validation->getErrors()) : ?>
                            <div id="alert-validasi" style="max-width:600px;margin:15px 0;padding:18px 20px;background:#ffecec;border:1px solid #f5c2c7;border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.12);font-family:Arial,Helvetica,sans-serif;transition:opacity 0.6s ease;">
                                <div style="font-weight:bold;color:#842029;margin-bottom:10px;font-size:16px;">
                                    ⚠️ Terjadi Kesalahan Input
                                </div>
                                <ul style="margin:0;padding-left:20px;color:#842029;font-size:14px;line-height:1.6;">
                                    <?php foreach ($validation->getErrors() as $error) : ?>
                                        <li>- <?= esc($error) ?>,</li>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                            <!-- <script>
                                setTimeout(function() {
                                    var alertBox = document.getElementById("alert-validasi");
                                    if (alertBox) {
                                        alertBox.style.opacity = "0";
                                        setTimeout(function() {
                                            alertBox.style.display = "none";
                                        }, 600);
                                    }
                                }, 10000);
                            </script> -->
                        <?php endif ?>

                        <form method="post" action="<?= $aksi; ?>">
                            <?= $id_cek; ?>
                            <?= csrf_field() ?>
                            <div class="row row-fix row-20">

                                <label class="form-label-outside">Kategori Wisata</label>
                                <select class="form-input" name="jenis">
                                    <option value="all" <?= set_value('jenis') == 'all' ? 'selected' : '' ?>>Semua</option>
                                    <option value="Alam" <?= set_value('jenis') == 'Alam' ? 'selected' : '' ?>>Alam</option>
                                    <option value="Budaya" <?= set_value('jenis') == 'Budaya' ? 'selected' : '' ?>>Budaya</option>
                                    <option value="Buatan" <?= set_value('jenis') == 'Buatan' ? 'selected' : '' ?>>Buatan</option>
                                    <option value="Minat Khusus" <?= set_value('jenis') == 'Minat Khusus' ? 'selected' : '' ?>>Minat Khusus</option>
                                </select>

                                <?php foreach ($kriteria as $kr): ?>

                                    <?php
                                    $field = 'sub_' . $kr['id_kriteria'];
                                    $isSelect = in_array($kr['nama_kriteria'], ['Akses', 'Jumlah Pengunjung', 'Biaya Masuk', 'Jarak Lokasi']);
                                    ?>

                                    <div class="col-md-6">
                                        <div class="form-wrap form-wrap-validation">
                                            <label class="form-label-outside">
                                                <?= $kr['nama_kriteria'] == 'Jarak Lokasi' ? $kr['nama_kriteria'] . ' (KM)' : $kr['nama_kriteria']; ?>
                                            </label>
                                            <label class="form-label-outside">(<?= $kr['keterangan']; ?>)</label>
                                            <?php if ($isSelect): ?>
                                                <select class="form-input" name="<?= $field ?>">
                                                    <option value="">-Pilih-</option>
                                                    <?php foreach ($subkriteria[$kr['id_kriteria']] as $sub): ?>
                                                        <option value="<?= $sub['id_subkriteria']; ?>" <?= set_value($field) == $sub['id_subkriteria'] ? 'selected' : '' ?>>
                                                            <?= $sub['nama_subkriteria']; ?>
                                                        </option>
                                                    <?php endforeach ?>
                                                </select>
                                            <?php elseif ($kr['nama_kriteria'] == 'Fasilitas'): ?>
                                                <?php $fasilitas = (array)set_value($field); ?>
                                                <br>
                                                <input type="checkbox" name="<?= $field ?>[]" value="Pos Jaga" <?= in_array('Pos Jaga', $fasilitas) ? 'checked' : '' ?>> Pos Jaga<br>
                                                <input type="checkbox" name="<?= $field ?>[]" value="Penginapan/Lopo" <?= in_array('Penginapan/Lopo', $fasilitas) ? 'checked' : '' ?>> Penginapan/Lopo<br>
                                                <input type="checkbox" name="<?= $field ?>[]" value="MCK/Toilet" <?= in_array('MCK/Toilet', $fasilitas) ? 'checked' : '' ?>> MCK/Toilet<br>
                                                <input type="checkbox" name="<?= $field ?>[]" value="Tempat Parkir" <?= in_array('Tempat Parkir', $fasilitas) ? 'checked' : '' ?>> Tempat Parkir<br>
                                                <input type="checkbox" name="<?= $field ?>[]" value="Ruang Ganti" <?= in_array('Ruang Ganti', $fasilitas) ? 'checked' : '' ?>> Ruang Ganti

                                            <?php else: ?>

                                                <input class="form-input" type="text" name="<?= $field ?>" value="<?= set_value($field) ?>">

                                            <?php endif ?>

                                        </div>
                                    </div>

                                <?php endforeach ?>

                            </div>
                            <div class="row row-fix row-20">
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary">Cari</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    const targetLat = -8.872345;
    const targetLng = 121.132456;

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showDistance, errorLocation);
        } else {
            alert("Browser tidak mendukung geolocation");
        }
    }

    function showDistance(position) {
        const userLat = position.coords.latitude;
        const userLng = position.coords.longitude;

        const jarak = haversine(userLat, userLng, targetLat, targetLng);

        document.getElementById("hasil").value =
            jarak.toFixed(2);
    }

    function errorLocation() {
        alert("Gagal mendapatkan lokasi user");
    }

    function haversine(lat1, lon1, lat2, lon2) {
        const R = 6371;
        const dLat = toRad(lat2 - lat1);
        const dLon = toRad(lon2 - lon1);

        const a =
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
            Math.sin(dLon / 2) * Math.sin(dLon / 2);

        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    function toRad(deg) {
        return deg * Math.PI / 180;
    }
</script>
<?= $this->endSection(); ?>