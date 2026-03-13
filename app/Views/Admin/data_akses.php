<?= $this->extend('temp_user/head_admin'); ?>
<?= $this->section('isi'); ?>
<?= $this->include('Modal_Aksi/detail_hasil'); ?>

<!-- [ Main Content ] start -->
<div class="row">
    <!-- [ sample-page ] start -->
    <div class="col-sm-12">
        <div class="card">
            <div class="card-header">
                <div class="row justify-content-between">
                    <div class="col-4">
                        <h5>Data Pengunjung</h5>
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
                            <th>ID Pengunjung</th>
                            <th>Tanggal</th>
                            <!-- <th>Aksi</th> -->
                        </tr>
                    </thead>
                    <tbody style="vertical-align: middle;">
                        <?php
                        $i = 1;
                        foreach ($hasil as $has) : ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $has['id_cek']; ?></td>
                                <td><?= date('d-m-Y', strtotime($has['created_at'])); ?></td>
                                <!-- <td class="d-flex justify-content-center">
                                    <button class="btn btn-info btn-sm" id="tambahButton" style="float: right;" data-bs-toggle="modal" data-bs-target="#detail_pengunjung<?= $has['id_cek']; ?>"><i class="ti ti-eye" style="vertical-align:middle"></i></button>
                                </td> -->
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