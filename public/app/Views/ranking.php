<?= $this->extend('temp_user/header'); ?>
<?= $this->section('main'); ?>
<!-- <?= $this->include('Modal_user/detail_lokasi'); ?> -->
<!-- Contact info-->

<section class="section section-lg bg-default text-center">
    <div class="container container-wide">
        <div class="row row-fix row-50">
            <?php foreach ($hasil as $row): ?>
                <?php if ($row['rank'] == 1) : ?>
                    <div class="col-lg-12">
                        <div class="row">
                            <!-- CARD RANK -->
                            <div class="col-md-6">
                                <div class="card mb-3 h-100">
                                    <img src="<?= base_url('/gambar/about1.jpg'); ?>" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h5 class="card-title">Rank 1</h5>
                                        <p class="card-text">
                                            <?= $row['nama_lokasi']; ?>
                                        </p>
                                        <button data-toggle="modal" data-target="#lihat_<?= $row['id_lokasi']; ?>" class="btn btn-primary">
                                            Detail Lokasi
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- CARD MAPS -->
                            <div class="col-md-6">
                                <div class="card mb-3 h-100">
                                    <div class="card-body p-0">
                                        <iframe
                                            src="https://www.google.com/maps?q=<?= $row['titik_lokasi']; ?>&hl=id&z=13&output=embed"
                                            style="border:0; width:100%; height:100%;"
                                            allowfullscreen
                                            loading="lazy">
                                        </iframe>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                <?php endif ?>
            <?php endforeach ?>
            <div class="col-lg-12">
                <table id="tabel_rank" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th class="text-center">Rank</th>
                            <!-- <th class="text-center">ID Alternatif</th> -->
                            <th class="text-center">Nama Lokasi</th>
                            <!-- <th>Nama Alternatif</th> -->
                            <th class="text-center">Outdegree</th>
                            <th class="text-center">Indegree</th>
                            <th class="text-center">Net</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($hasil as $row): ?>
                            <?php if ($row['rank'] != 1): ?>
                                <tr>
                                    <td class="text-center fw-bold"><?= $row['rank']; ?></td>
                                    <!-- <td class="text-center"><.?= $row['id_lokasi']; ?></td> -->
                                    <td><?= $row['nama_lokasi']; ?></td>
                                    <!-- <td><.?= esc($row['nama_alternatif']); ?></td> -->
                                    <td class="text-center"><?= $row['outdegree']; ?></td>
                                    <td class="text-center"><?= $row['indegree']; ?></td>
                                    <td class="text-center fw-bold <?= ($row['net'] >= 0 ? 'text-success' : 'text-danger'); ?>">
                                        <?= $row['net']; ?>
                                    </td>
                                    <td>
                                        <button data-toggle="modal" data-target="#lihat_<?= $row['id_lokasi']; ?>" class="btn btn-primary btn-sm">
                                            Detail Lokasi
                                        </button>
                                    </td>
                                </tr>
                            <?php endif ?>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection(); ?>