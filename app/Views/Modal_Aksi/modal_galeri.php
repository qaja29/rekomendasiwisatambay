<style>
    .card-gambar {
        position: relative;
    }

    .card-tombol {
        position: absolute;
        top: 10px;
        /* jarak dari atas */
        right: 10px;
        /* jarak dari kanan */
        display: flex;
        gap: 5px;
    }
</style>
<?php foreach ($lokasi as $lok): ?>
    <!-- Lihat -->
    <div class="modal fade" id="lihat_gambar<?= $lok['id_lokasi']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
                    </div>
                    <hr>
                    <center>Galeri Wisata <?= $lok['nama_lokasi']; ?></center>
                    <hr>

                    <div class="row">
                        <?php foreach ($galeri[$lok['id_lokasi']] as $gbr): ?>
                            <div class=".col-xl-4 col-md-4">
                                <div class="card card-gambar" style="width: 18rem; position: relative;">
                                    <!-- Tombol overlay -->
                                    <div class="card-tombol d-none">
                                        <a href="<?= base_url('Proses_Admin/hapus_gambar/' . $gbr['id_gambar']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus Gambar?')"><i class="fa fa-trash"></i></a>
                                        <a class="btn btn-warning btn-sm gallery-item titled-gallery-item"
                                            href="<?= base_url('galeri/' . $gbr['nama_gambar']); ?>"
                                            data-lightbox="galeri"
                                            data-title="<?= $lok['nama_lokasi']; ?>" target="_blank">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </div>
                                    <!-- Gambar -->
                                    <img src="<?= base_url('galeri/' . $gbr['nama_gambar']); ?>" class="card-img-top" alt="..." height="200px">
                                </div>
                            </div>
                        <?php endforeach ?>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" data-bs-toggle="modal" data-bs-target="#tambah_gambar<?= $lok['id_lokasi']; ?>" class="btn btn-success">Tambah</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tambah -->
    <div class="modal fade" id="tambah_gambar<?= $lok['id_lokasi']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="<?= base_url('Proses_Admin/tambah_gambar'); ?>" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
                        </div>
                        <hr>
                        <center>Galeri Wisata <?= $lok['nama_lokasi']; ?></center>
                        <hr>
                        <?= csrf_field(); ?>
                        <div class="row mb-3">
                            <input type="hidden" name="id_lokasi" value="<?= $lok['id_lokasi']; ?>">
                            <input type="hidden" name="nama_lokasi" value="<?= $lok['nama_lokasi']; ?>">
                            <label for="gambar<?= $lok['id_lokasi']; ?>" class="form-label">Gambar</label>
                            <input type="file" name="gambar[]" id="gambar<?= $lok['id_lokasi']; ?>" class="form-control" accept="image/*" multiple required>
                            <small class="text-muted">Anda bisa memilih lebih dari satu gambar</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-warning">Reset</button>
                        <button type="submit" class="btn btn-success">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach ?>

<script>
    const cards = document.querySelectorAll('.card-gambar');

    cards.forEach(card => {
        const tombol = card.querySelector('.card-tombol');
        card.addEventListener('mouseover', function() {
            tombol.classList.remove('d-none');
        });
        card.addEventListener('mouseout', function() {
            tombol.classList.add('d-none');
        });
    });
</script>