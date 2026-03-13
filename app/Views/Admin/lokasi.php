<?= $this->extend('temp_user/head_admin'); ?>
<?= $this->section('isi'); ?>
<?= $this->include('Modal_aksi/modal_lokasi'); ?>
<!-- [ Main Content ] start -->
<div class="row">
    <!-- [ sample-page ] start -->
    <div class="col-sm-12" id="mainCol">
        <div class="card">
            <div class="card-header">
                <div class="row justify-content-between">
                    <div class="col-4">
                        <h5>Data Lokasi Wisata</h5>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-primary" style="float: right;" data-bs-toggle="modal" data-bs-target="#tambah_lokasi"><i class="ti ti-plus" style="vertical-align:middle"></i>Tambah</button>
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
                            <th>Nama Lokasi</th>
                            <th>Jenis Lokasi</th>
                            <!-- <th>Gambar</th> -->
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody style="vertical-align: middle;">
                        <?php
                        $i = 1;
                        foreach ($lokasi as $lok) : ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $lok['nama_lokasi']; ?></td>
                                <td>
                                    <?php
                                    $jenis = json_decode($lok['jenis_lokasi'], true);
                                    echo implode(', ', $jenis);
                                    ?>
                                </td>
                                <!-- <td style="text-align: center;">
                                    <a href="<?= base_url('gambar/about1.jpg'); ?>" data-fancybox="gallery" data-caption="Gambar Preview">
                                        <img src="<?= base_url('gambar/about1.jpg'); ?>" class="img-fluid" style="cursor: pointer;" width="100">
                                    </a>
                                </td> -->
                                <td style="text-align: center;">
                                    <a class="btn btn-info btn-sm" href="#<?= $lok['id_lokasi']; ?>" data-bs-toggle="modal" data-bs-target="#lihat_<?= $lok['id_lokasi']; ?>"><i class="ti ti-eye"></i></a>
                                    <a class="btn btn-warning btn-sm" href="#<?= $lok['id_lokasi']; ?>" data-bs-toggle="modal" data-bs-target="#edit_<?= $lok['id_lokasi']; ?>"><i class="ti ti-edit"></i></a>
                                    <a href="admin/dellok/<?= $lok['id_lokasi']; ?>" onclick="return confirm('Yakin Ingin Menghapus data?');" class="btn btn-danger btn-sm"><i class="ti ti-trash"></i></a>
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