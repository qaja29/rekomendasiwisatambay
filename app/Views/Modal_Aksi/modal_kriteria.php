<!-- TAMBAH -->
<div class="modal fade" id="tambah_kriteria" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <!-- <div class="modal-header">
                <h1 class="modal-title fs-5" id="staticBackdropLabel">Tambah Kriteria</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>-->
            <form id="formKriteria" action="<?= base_url('/Proses_admin/tambah_kriteria'); ?>" method="post">
                <div class="modal-body">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn-close" aria-label="Close" type="button" data-bs-dismiss="modal"></button>
                    </div>
                    <hr>
                    <center>KRITERIA</center>
                    <hr>
                    <?= csrf_field(); ?>
                    <div class="row">
                        <div class="mb-3 col-md-5">
                            <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
                            <input type="text" class="form-control" id="nama_kriteria" name="nama_kriteria"
                                required placeholder="Masukkan nama kriteria"
                                oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                oninput="this.setCustomValidity('')" autofocus>
                        </div>
                        <div class="mb-3 col-md-5">
                            <label for="nama_kriteria" class="form-label">Jenis Kriteria</label>
                            <select class="form-control" name="jenis_kriteria" required>
                                <option value="">-Pilih-</option>
                                <option value="cost">Semakin Kecil Semakin Baik</option>
                                <option value="benefit">Semakin Besar Semakin Baik</option>
                            </select>
                        </div>

                        <div class="mb-3 col-md-5">
                            <label for="jumlah_sub" class="form-label">Jumlah Subkriteria</label>
                            <input type="number" class="form-control input-append" id="jumlah_sub" name="jumlah_sub"
                                required min="1" placeholder="Masukkan jumlah subkriteria"
                                oninvalid="this.setCustomValidity('Jumlah subkriteria minimal 1')"
                                oninput="this.setCustomValidity('')">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="jenis_kriteria" class="form-label">Keterangan Kriteria</label>
                        <textarea class="form-control" id="jenis_kriteria" name="keterangan"
                            required min="1" placeholder="Masukkan Penjelasan Mengenai kriteria"
                            oninvalid="this.setCustomValidity('Keterangan tidak boleh kosong')"
                            oninput="this.setCustomValidity('')" cols="30" rows="3"></textarea>
                    </div>

                    <div id="subkriteria_container"></div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-warning">Reset</button>
                    <button type="submit" class="btn btn-success" form="formKriteria">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- END TAMBAH -->

<?php foreach ($kriteria as $krit): ?>

    <!-- LIHAT -->
    <!-- <div class="modal fade" id="lihat_kriteria_<?= $krit['id_kriteria']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Lihat <?= $krit['nama_kriteria']; ?></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Nama Subkriteria</th>
                                <th scope="col">Bobot</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subkriteria[$krit['id_kriteria']] as $sk): ?>
                                <tr>
                                    <td>1</td>
                                    <td><?= $sk['nama_subkriteria']; ?></td>
                                    <td><?= $sk['bobot']; ?></td>
                                    <td>
                                        <a href="#">ubah</a>
                                        <a href="#">hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Understood</button>
                </div>
            </div>
        </div>
    </div> -->
    <!-- END LIHAT -->

    <!-- UBAH -->
    <div class="modal fade" id="ubah_kriteria_<?= $krit['id_kriteria']; ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Ubah <?= $krit['nama_kriteria']; ?></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="formKriteria" action="<?= base_url('Proses_Admin/edit_kriteria/' . $krit['id_kriteria']); ?>" method="post">
                    <div class="modal-body">
                        <?= csrf_field(); ?>

                        <div class="mb-3">
                            <label for="nama_kriteria" class="form-label">Nama Kriteria</label>
                            <input type="text" class="form-control" id="nama_kriteria" name="nama_kriteria"
                                required placeholder="Masukkan nama kriteria" value="<?= $krit['nama_kriteria']; ?>"
                                oninvalid="this.setCustomValidity('Nama kriteria wajib diisi')"
                                oninput="this.setCustomValidity('')" autofocus>
                        </div>
                        <div class="mb-3 col-md-5">
                            <!-- <.?php $selected = ($krit['jenis'] === 'cost') ? 'selected' : ''; ?> -->
                            <label for="nama_kriteria" class="form-label">Jenis Kriteria</label>
                            <select class="form-control" name="jenis_kriteria" required>
                                <option value="">-Pilih-</option>
                                <option value="cost" <?= ($krit['jenis'] === 'cost') ? 'selected' : ''; ?>>Semakin Kecil Semakin Baik</option>
                                <option value="benefit" <?= ($krit['jenis'] === 'benefit') ? 'selected' : ''; ?>>Semakin Besar Semakin Baik</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan Kriteria</label>
                            <input type="text" class="form-control" id="keterangan" name="keterangan"
                                required min="1" placeholder="Masukkan jenis kriteria" value="<?= $krit['keterangan']; ?>"
                                oninvalid="this.setCustomValidity('Keterangan kriteria tidak boleh kosong')"
                                oninput="this.setCustomValidity('')">
                        </div>
                        <hr>
                        <center>Subkriteria</center>
                        <hr>
                        <?php foreach ($subkriteria[$krit['id_kriteria']] as $sk): ?>
                            <div class="row">
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="nama_subkriteria" class="form-label">Nama Subkriteria</label>
                                        <input type="text" class="form-control" id="nama_subkriteria" name="nama_subkriteria[]"
                                            required min="1" placeholder="Masukkan Nama SUbkriteria" value="<?= $sk['nama_subkriteria']; ?>"
                                            oninvalid="this.setCustomValidity('nama subkriteria tidak boleh kosong')"
                                            oninput="this.setCustomValidity('')">
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="mb-3">
                                        <label for="bobot" class="form-label">bobot Subkriteria</label>
                                        <input type="number" class="form-control" id="bobot" name="bobot[]"
                                            readonly min="1" placeholder="Masukkan Bobot Subkriteria" value="<?= $sk['bobot']; ?>"
                                            oninvalid="this.setCustomValidity('bobot subkriteria tidak boleh kosong')"
                                            oninput="this.setCustomValidity('')">
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- END UBAH -->

<?php endforeach ?>

<!-- Modal Script Tambah-->
<script>
    // Tambah Input Box
    document.getElementById('jumlah_sub').addEventListener('input', function() {
        const jumlah = parseInt(this.value);
        const container = document.getElementById('subkriteria_container');

        container.innerHTML = ''; // reset dulu semua field

        if (jumlah > 0) {
            container.innerHTML += '<hr><center>SUBKRITERIA</center><hr>'
            for (let i = 1; i <= jumlah; i++) {
                container.innerHTML += `
<div class="mb-3 row">
    <div class="col">
        <label class="form-label">Nama Subkriteria ${i}</label>
        <input type="text" class="form-control"
            name="nama_subkriteria[]" required
            placeholder="Masukkan Nama Subkriteria ${i}"
            oninvalid="this.setCustomValidity('Nama Subkriteria ${i} wajib diisi')" 
            oninput="this.setCustomValidity('')">
    </div>
    <div class="col">
        <label class="form-label">Bobot Subkriteria ${i}</label>
        <input type="number" class="form-control" min="1"
            name="bobot_subkriteria[]" required
            placeholder="Masukkan Bobot Subkriteria ${i}"
            oninvalid="this.setCustomValidity('Bobot Subkriteria ${i} wajib diisi')" 
            oninput="this.setCustomValidity('')">
    </div>
</div>`;

            }
        }
    });

    // Saat modal ditampilkan, beri fokus ke input pertama
    const modalKriteria = document.getElementById('tambah_kriteria');
    modalKriteria.addEventListener('shown.bs.modal', function() {
        document.getElementById('nama_kriteria').focus();
    });

    // Saat tombol reset ditekan
    const formKriteria = document.getElementById('formKriteria');
    formKriteria.addEventListener('reset', function() {
        document.getElementById('subkriteria_container').innerHTML = "";
        setTimeout(() => {
            document.getElementById('nama_kriteria').focus();
        }, 50);
    });
</script>

<!-- END script Tambah-->