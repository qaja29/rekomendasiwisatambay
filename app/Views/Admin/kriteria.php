<?= $this->extend('temp_user/head_admin'); ?>
<?= $this->section('isi'); ?>
<?= $this->include('Modal_aksi/modal_kriteria'); ?>

<!-- [ Main Content ] start -->
<div class="row">
    <!-- [ sample-page ] start -->
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <div class="row justify-content-between">
                    <div class="col-4">
                        <h5>Data Kriteria</h5>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-primary" id="tambahButton" style="float: right;" data-bs-toggle="modal" data-bs-target="#tambah_kriteria"><i class="ti ti-plus" style="vertical-align:middle"></i>Tambah</button>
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
                            <th>Nama Kriteria</th>
                            <th>Kode Kriteria</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody style="vertical-align: middle;">
                        <?php
                        $i = 1;
                        foreach ($kriteria as $krit) : ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $krit['nama_kriteria']; ?></td>
                                <td><?= $krit['code_kriteria']; ?></td>
                                <td><?= $krit['keterangan']; ?></td>
                                <td style="text-align: center;">
                                    <!-- <a class="btn btn-info btn-sm" href="#1" data-bs-toggle="modal" data-bs-target="#lihat_kriteria_<?= $krit['id_kriteria']; ?>"><i class="ti ti-eye" id="detBtn"></i></a> -->
                                    <a class="btn btn-warning btn-sm" href="#1" data-bs-toggle="modal" data-bs-target="#ubah_kriteria_<?= $krit['id_kriteria']; ?>"><i class="ti ti-edit" id="editBtn"></i></a>
                                    <a href="admin/delkrit/<?= $krit['id_kriteria']; ?>" onclick="return confirm('Yakin Ingin Menghapus Data Ini?');" class="btn btn-danger btn-sm"><i class="ti ti-trash"></i></a>
                                </td>
                            </tr>
                        <?php
                            $i++;
                        endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- [ sample-page ] end -->
</div>
<!-- [ Main Content ] end -->
<?= $this->endSection(); ?>