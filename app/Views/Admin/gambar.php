<?= $this->extend('temp_user/head_admin'); ?>
<?= $this->section('isi'); ?>
<?= $this->include('Modal_aksi/modal_galeri'); ?>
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
                    <!-- <div class="col-4">
                        <button class="btn btn-primary" id="tambahButton" style="float: right;" data-bs-toggle="modal" data-bs-target="#tambah_gambar"><i class="ti ti-plus" style="vertical-align:middle"></i>Tambah</button>
                    </div> -->
                </div>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <div class="row">
                    <!-- [ sample-page ] start -->
                    <?php foreach ($lokasi as $lok): ?>
                        <?php if ($lok['id_lokasi'] <= 9): ?>
                            <div class="col-xl-4 col-md-5">
                                <div class="card" style="width: 18rem;"> <img src="<?= base_url('foto_objek/') . $lok['gambar']; ?>" class="card-img-top" alt="..." height="200px">
                                    <div class="card-body">
                                        <h5 class="card-title"><?= $lok['nama_lokasi']; ?></h5>
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#lihat_gambar<?= $lok['id_lokasi']; ?>">Lihat Lebih Banyak</button>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?> <div class="col-xl-4 col-md-5 d-none gambar-lanjutan">
                                <div class="card" style="width: 18rem;"> <img src="<?= base_url('foto_objek/') . $lok['gambar']; ?>" class="card-img-top" alt="..." height="200px">
                                    <div class="card-body">
                                        <h5 class="card-title"><?= $lok['nama_lokasi']; ?></h5>
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#lihat_gambar<?= $lok['id_lokasi']; ?>">Lihat Lebih Banyak</button>
                                    </div>
                                </div>
                            </div>
                        <?php endif ?>
                    <?php endforeach ?>
                </div>
                <div class="row">
                    <center>
                        <button class="btn btn-warning" id="banyak">Lebih Banyak<i class="fa fa-arrow-down"></i></button>
                        <button class="btn btn-warning d-none" id="sedikit">Lebih Sedikit<i class="fa fa-arrow-up"></i></button>
                    </center>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- [ Main Content ] end -->
<script>
    const btnLainnya = document.getElementById('banyak');
    const btnSedikit = document.getElementById('sedikit');
    const gambarTambahan = document.querySelectorAll('.gambar-lanjutan');

    btnLainnya.addEventListener('click', function() {
        gambarTambahan.forEach(el => el.classList.remove('d-none'));
        btnLainnya.classList.add('d-none'); // sembunyikan tombol setelah ditekan
        btnSedikit.classList.remove('d-none'); // sembunyikan tombol setelah ditekan
    });
    btnSedikit.addEventListener('click', function() {
        gambarTambahan.forEach(el => el.classList.add('d-none'));
        btnLainnya.classList.remove('d-none'); // sembunyikan tombol setelah ditekan
        btnSedikit.classList.add('d-none'); // sembunyikan tombol setelah ditekan
    });
</script>

<?= $this->endSection(); ?>