<!-- Tambah -->
<div class="modal fade" id="tambah_pengumuman" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form action="<?= base_url('Proses_Admin/tambah_pengumuman'); ?>" method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
                    </div>
                    <hr>
                    <center>Masukan Informasi/Pengumuman</center>
                    <hr>
                    <?= csrf_field(); ?>
                    <div class="row mb-3">
                        <label for="" class="form-label">Judul</label>
                        <input type="text" class="form-control" name="judul_p"
                            required min="1" placeholder="Masukkan Judul Pengumuman"
                            oninvalid="this.setCustomValidity('Judul pengumuman tidak boleh kosong')"
                            oninput="this.setCustomValidity('')" autofocus>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="form-label">Isi</label>
                        <textarea class="form-control" id="jenis_kriteria" name="keterangan"
                            required min="1" placeholder="Masukkan Isi Pengumuman"
                            oninvalid="this.setCustomValidity('Isi pengumuman tidak boleh kosong')"
                            oninput="this.setCustomValidity('')" cols="30" rows="3"></textarea>
                    </div>
                    <div class="row mb-3">
                        <label for="" class="form-label">File (Opsional)</label>
                        <input type="file" name="pengumuman"
                            class="form-control" accept="application/pdf,.pdf">
                        <span>**<i>Masukan file jika ada</i></span>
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
<?php foreach ($info as $inf): ?>
    <!-- EDIT -->
    <div class="modal fade" id="edit_pengumuman<?= $inf['id_pengumuman']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="<?= base_url('Proses_Admin/edit_pengumuman/' . $inf['id_pengumuman']); ?>" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
                        </div>
                        <hr>
                        <center>Edit Informasi/Pengumuman</center>
                        <hr>
                        <?= csrf_field(); ?>
                        <div class="row mb-3">
                            <label for="" class="form-label">Judul</label>
                            <input type="text" class="form-control" name="judul_p"
                                required min="1" placeholder="Masukkan Judul Pengumuman"
                                oninvalid="this.setCustomValidity('Judul pengumuman tidak boleh kosong')"
                                oninput="this.setCustomValidity('')" value="<?= $inf['judul']; ?>" autofocus>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="form-label">Isi</label>
                            <textarea class="form-control" id="jenis_kriteria" name="keterangan"
                                required min="1" placeholder="Masukkan Isi Pengumuman"
                                oninvalid="this.setCustomValidity('Isi pengumuman tidak boleh kosong')"
                                oninput="this.setCustomValidity('')" cols="30" rows="3"><?= $inf['keterangan']; ?></textarea>
                        </div>
                        <div class="row mb-3">
                            <label for="" class="form-label">File (Opsional)</label>
                            <input type="file" name="pengumuman"
                                class="form-control" accept="application/pdf,.pdf">
                            <span>**<i>Pilih file jika ingin mengubah</i></span>
                            <?php if (!empty($inf['file'])): ?>
                                <div class="row">
                                    <div class="col-sm-5">
                                        <a href="<?= base_url('/pengumuman/' . $inf['file']); ?>" target="_blank" class="btn btn-primary btn-sm mt-3">Lihat File Sebelumnya</a>
                                    </div>
                                </div>
                            <?php else: ?>
                                <span>**<i>Masukan file jika ada</i></span>
                            <?php endif ?>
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
    <!-- LIHAT -->
    <div class="modal fade" id="lihat_pengumuman<?= $inf['id_pengumuman']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="<?= base_url('Proses_Admin/edit_pengumuman/' . $inf['id_pengumuman']); ?>" method="post" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
                        </div>
                        <hr>
                        <center>Lihat Informasi/Pengumuman</center>
                        <hr>
                        <?= csrf_field(); ?>
                        <div class="row">
                            <p class="text-end"><i>Tanggal : <?= date('d-m-Y H:i', strtotime($inf['created_at'])); ?></i></p>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-md-3">
                                        <h5>Judul</h5>
                                    </div>
                                    <div class="col-md-2">
                                        <h5>:</h5>
                                    </div>
                                    <div class="col-md-auto">
                                        <p><?= esc($inf['judul']); ?></p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3">
                                        <h5>Isi :</h5>
                                    </div>
                                    <div class="col-md-2">
                                        <h5>:</h5>
                                    </div>
                                    <div class="col-md-auto">
                                        <p><?= esc($inf['keterangan']); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <?php if (!empty($inf['file'])): ?>
                                <div class="mt-3">
                                    <h6>Preview Dokumen:</h6>
                                    <!-- <embed src="<.?= base_url('pengumuman/' . $inf['file']); ?>"
                                        type="application/pdf"
                                        width="100%"
                                        height="600px" /> -->
                                    <!-- alternatif pakai iframe -->
                                    <iframe src="<?= base_url('pengumuman/' . $inf['file']); ?>"
                                        width="100%" height="600px"></iframe>
                                </div>
                            <?php else: ?>
                                <p class="text-muted"><i>Tidak ada file terlampir</i></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#edit_pengumuman<?= $inf['id_pengumuman']; ?>">Edit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endforeach ?>