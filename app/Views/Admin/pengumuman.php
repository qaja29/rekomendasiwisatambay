<?= $this->extend('temp_user/head_admin'); ?>
<?= $this->section('isi'); ?>
<?= $this->include('Modal_aksi/modal_pengumuman'); ?>
<!-- [ Main Content ] start -->
<div class="row">
    <!-- [ sample-page ] start -->
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <div class="row justify-content-between">
                    <div class="col-4">
                        <h5>Data Pengumuman</h5>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-primary" style="float: right;" data-bs-toggle="modal" data-bs-target="#tambah_pengumuman"><i class="ti ti-plus" style="vertical-align:middle"></i>Tambah</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('success'); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <table id="example" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Judul</th>
                            <th>File</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        foreach ($info as $inf):
                        ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= date('d-m-Y H:i', strtotime($inf['created_at'])); ?>
                                    
                                </td>
                                <td><?= esc($inf['judul']); ?></td>
                                <td>
                                    <?php if (!empty($inf['file'])): ?>
                                        <a href="<?= base_url('/pengumuman/' . $inf['file']); ?>" target="_blank"><?= $inf['file']; ?></a>
                                    <?php else: ?>
                                        <span style="color: red;"><i>Tidak Memiliki Dokumen</i></span>
                                    <?php endif ?>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#lihat_pengumuman<?= $inf['id_pengumuman']; ?>"><i class="fa fa-eye"></i></button>
                                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#edit_pengumuman<?= $inf['id_pengumuman']; ?>"><i class="fa fa-pen"></i></button>
                                    <a href="admin/hapus_pengumuman/<?= $inf['id_pengumuman']; ?>" type="button" class="btn btn-danger btn-sm" onclick="return confirm('Hapus Data?')"><i class="fa fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php
                            $i++;
                        endforeach;
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- [ sample-page ] end -->
</div>
<!-- [ Main Content ] end -->
<?= $this->endSection(); ?>