<?= $this->extend('temp_user/head_admin'); ?>
<?= $this->section('isi'); ?>
<!-- [ Main Content ] start -->
<div class="row">
    <!-- [ sample-page ] start -->
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <div class="row justify-content-between">
                    <div class="col-4">
                        <h5>Galeri Wisata</h5>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-primary" id="tambahButton" style="float: right;" data-bs-toggle="modal" data-bs-target="#tambah_kriteria"><i class="ti ti-plus" style="vertical-align:middle"></i>Tambah</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- [ sample-page ] start -->
                    <!-- <.?php for ($i = 1; $i >= $lokasi; $i++): ?> -->
                    <?php foreach ($lokasi as $lok): ?>
                        <div class="col-xl-4 col-md-5">
                            <div class="card" style="width: 18rem;">
                                <img src="<?= base_url('foto_objek/') . $lok['nama_lokasi'] . '.jpg'; ?>" class="card-img-top" alt="..." height="200px">
                                <div class="card-body">
                                    <h5 class="card-title"><?= $lok['nama_lokasi']; ?></h5>
                                    <!-- <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p> -->
                                    <a href="#" class="btn btn-primary">Lihat Lebih Banyak</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach ?>
                    <!-- <.?php endfor ?> -->
                    <!-- [ sample-page ] end -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- [ Main Content ] end -->
<?= $this->endSection(); ?>