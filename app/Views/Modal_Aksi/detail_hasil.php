<?php foreach ($hasil as $has): ?>
    <!-- Lihat -->
    <div class="modal fade" id="detail_pengunjung<?= $has['id_cek']; ?>" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
                    </div>
                    <hr>
                    <center>Detail Hasil Rank <?= $has['id_cek']; ?></center>
                    <hr>

                    <div class="row">
                        <table class="table table-bordered table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th class="text-center">Rank</th>
                                    <th class="text-center">Nama Lokasi</th>
                                    <th class="text-center">Outdegree</th>
                                    <th class="text-center">Indegree</th>
                                    <th class="text-center">Net</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($data_hasil[$has['id_cek']] as $row): ?>
                                    <tr>
                                        <td class="text-center fw-bold"><?= $row['rank']; ?></td>
                                        <td><?= esc($row['nama_lokasi']); ?></td>
                                        <td class="text-center"><?= $row['outdegree']; ?></td>
                                        <td class="text-center"><?= $row['indegree']; ?></td>
                                        <td class="text-center fw-bold <?= ($row['net'] >= 0 ? 'text-success' : 'text-danger'); ?>">
                                            <?= $row['net']; ?>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <!-- <button type="button" data-bs-toggle="modal" data-bs-target="#tambah_gambar<.?= $lok['id_lokasi']; ?>" class="btn btn-success">Tambah</button> -->
                </div>
            </div>
        </div>
    </div>
<?php endforeach ?>