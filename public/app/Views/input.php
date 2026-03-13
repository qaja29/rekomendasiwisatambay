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
                        <form method="post" action="<?= base_url('Halaman/hitung'); ?>">
                            <div class="row row-fix row-20">
                                <label class="form-label-outside" for="form-1-name">Kategori Wisata</label>
                                <select class="form-input" data-placeholder="All" data-minimum-results-for-search="Infinity" name="jenis">
                                    <option value="all">Semua</option>
                                    <option value="Alam">Alam</option>
                                    <option value="Budaya">Budaya</option>
                                    <option value="Buatan">Buatan</option>
                                    <option value="Minat Khusus">Minat Khusus</option>
                                </select>
                                <?php foreach ($kriteria as $kr): ?>
                                    <div class="col-md-6">
                                        <div class="form-wrap form-wrap-validation">
                                            <label class="form-label-outside" for="form-1-name"><?= ($kr['nama_kriteria'] == "Jarak Lokasi") ? $kr['nama_kriteria'] . "(KM)" : $kr['nama_kriteria']; ?></label>
                                            <label class="form-label-outside" for="form-1-name">(<?= $kr['keterangan']; ?>)</label>
                                            <?php if (
                                                $kr['nama_kriteria'] == 'Akses' || $kr['nama_kriteria'] == 'Jumlah Pengunjung' || $kr['nama_kriteria'] == "Biaya Masuk" || $kr['nama_kriteria'] == "Jarak Lokasi"
                                            ): ?>
                                                <select class="form-input" name="sub_<?= $kr['id_kriteria']; ?>" id="form-1-name">
                                                    <option value="">-Pilih-</option>
                                                    <?php foreach ($subkriteria[$kr['id_kriteria']] as $sub): ?>
                                                        <option value="<?= $sub['id_subkriteria']; ?>"><?= $sub['nama_subkriteria']; ?></option>
                                                    <?php endforeach ?>
                                                </select>
                                                <!-- <.?php elseif ($kr['nama_kriteria'] == 'Jarak Lokasi'): ?>
                                                <input class="form-input" id="hasil" type="text" name="sub_<?= $kr['id_kriteria']; ?>" readonly onclick="getLocation()" placeholder="ijikan akses untuk mengisi jarak" /> -->
                                            <?php elseif ($kr['nama_kriteria'] == 'Fasilitas'): ?>
                                                <br>
                                                <input class="col-md-2" type="checkbox" name='sub_<?= $kr['id_kriteria']; ?>[]' value="Pos Jaga" id="">Pos Jaga
                                                <br>
                                                <input class="col-md-2" type="checkbox" name='sub_<?= $kr['id_kriteria']; ?>[]' value="Penginapan/Lopo" id="">Penginapan/Lopo
                                                <br>
                                                <input class="col-md-2" type="checkbox" name='sub_<?= $kr['id_kriteria']; ?>[]' value="MCK/Toilet" id="">MCK/Toilet
                                                <br>
                                                <input class="col-md-2" type="checkbox" name='sub_<?= $kr['id_kriteria']; ?>[]' value="Tempat Parkir" id="">Tempat Parkir
                                                <br>
                                                <input class="col-md-2" type="checkbox" name='sub_<?= $kr['id_kriteria']; ?>[]' value="Ruang Ganti" id="">Ruang Ganti
                                            <?php else: ?>
                                                <input class="form-input" id="form-1-name" type="text" name="sub_<?= $kr['id_kriteria']; ?>" data-constraints="@Required" />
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