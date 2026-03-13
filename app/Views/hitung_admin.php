<?= $this->extend('temp_user/header'); ?>
<?= $this->section('main'); ?>
<section class="section section-lg bg-default text-center">
    <div class="container container-xl">
        <center>
            <h5>PERHITUNGAN ELECTRE</h5>
        </center>
        <div class="row row-fix row-50">
            <div class="col">
                <center>
                    <h6>Pengkodean</h6>
                </center>
                <table class="table table-bordered table-striped table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kriteria</th>
                            <th>Kode</th>
                            <!-- <th>Tipe</th>
                            <th>Keterangan</th> -->
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($kriteria as $key => $k) : ?>
                            <tr>
                                <td><?= $key + 1 ?></td>
                                <td><?= esc($k['nama_kriteria']) ?></td>
                                <td><?= $k['code_kriteria']?></td>
                                <!-- <td><?= $k['jenis']?></td>
                                <td><?= $k['keterangan']?></td> -->
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="col">
                <center>
                    <h6>Bobot User</h6>
                </center>
                <table class="table table-bordered table-striped table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Subkriteria</th>
                            <th>Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sub_bobot as $sb): ?>
                            <tr>
                                <td><?= esc($sb['nama_kriteria']); ?></td>
                                <td><?= esc($sb['nama_subkriteria']); ?></td>
                                <td><?= esc($sb['nilai']); ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="col">
                <center>
                    <h6>Bobot Kriteria (W)</h6>
                </center>
                <table class="table table-bordered table-striped table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Bobot</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        foreach ($nilai_w as $sw): ?>
                            <tr>
                                <td>C<?= $i; ?></td>
                                <td><?= number_format($sw, 3); ?></td>
                            </tr>
                        <?php
                            $i++;
                        endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="col">
                <center>
                    <h6>Normalisasi</h6>
                </center>
                <p style="background-color: red; color: black;">
                    Rumus: <strong>r<sub>ij</sub> = x<sub>ij</sub> / √(Σ x<sub>ij</sub><sup>2</sup>)</strong>
                </p>
                <table class="table table-bordered table-striped table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php
                            // ambil jumlah kriteria dari baris pertama 
                            $jumlahKriteria = count($normalisasi[1]);
                            for ($j = 1; $j <= $jumlahKriteria; $j++): ?>
                                <th>C<?= $j; ?></th>
                            <?php endfor ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($normalisasi as $i => $row): ?>
                            <tr>
                                <td>A<?= $i; ?></td>
                                <?php foreach ($row as $val): ?>
                                    <td><?= number_format($val, 3); ?></td>
                                <?php endforeach ?>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="col">
                <center>
                    <h6>Matriks Terbobot</h6>
                </center>
                <p style="background-color: red; color: black;">
                    Rumus: <strong>v<sub>ij</sub> = w<sub>j</sub> × r<sub>ij</sub></strong>
                </p>
                <table class="table table-bordered table-striped table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php
                            // ambil jumlah kriteria dari baris pertama 
                            $jumlahBbt = count($m_terbobot[1]);
                            for ($j = 1; $j <= $jumlahBbt; $j++): ?>
                                <th>C<?= $j; ?></th>
                            <?php endfor ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($m_terbobot as $i => $row): ?>
                            <tr>
                                <td>A<?= $i; ?></td>
                                <?php foreach ($row as $val): ?>
                                    <td><?= number_format($val, 3); ?></td>
                                <?php endforeach ?>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-auto">
                <center>
                    <h6>Himpunan Concordance</h6>
                </center>
                <p style="background-color: red; color: black;">
                    Rumus: <strong>C(i,j) = { k ∈ K | v<sub>ik</sub> ≥ v<sub>jk</sub> }</strong>
                </p>
                <table class="table table-bordered table-striped table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php for ($j = 1; $j <= count($h_corcondance); $j++): ?>
                                <th>A<?= $j; ?></th>
                            <?php endfor ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($h_corcondance as $i => $row): ?>
                            <tr>
                                <td>A<?= $i + 1; ?></td>
                                <?php foreach ($row as $set): ?>
                                    <td>
                                        <?php if (is_array($set)) {
                                            echo implode(', ', $set);
                                        } elseif (is_string($set)) {
                                            echo $set; // langsung tampilkan string 
                                        } else {
                                            echo '-';
                                        } ?>
                                    </td>
                                <?php endforeach ?>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-auto">
                <center>
                    <h6>Concordance</h6>
                </center>
                <p style="background-color: red; color: black;">
                    Rumus: <strong>c(i,j) = Σ w<sub>k</sub> untuk semua k ∈ C(i,j)</strong>
                </p>
                <table class="table table-bordered table-striped table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php for ($j = 1; $j <= count($corcondance); $j++): ?>
                                <th>A<?= $j; ?></th>
                            <?php endfor ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($corcondance as $i => $row): ?>
                            <tr>
                                <td>A<?= $i + 1; ?></td>
                                <?php foreach ($row as $set): ?>
                                    <td>
                                        <?php if (is_string($set)) {
                                            echo $set;
                                        } else {
                                            echo number_format($set, 3);
                                        } ?>
                                    </td>
                                <?php endforeach ?>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-auto">
                <center>
                    <h6>Himpunan Discordance</h6>
                </center>
                <p style="background-color: red; color: black;">
                    Rumus: <strong>D(i,j) = { k ∈ K | v<sub>ik</sub> &lt; v<sub>jk</sub> }</strong>
                </p>
                <table class="table table-bordered table-striped table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php for ($j = 1; $j <= count($h_discordance); $j++): ?>
                                <th>A<?= $j; ?></th>
                            <?php endfor ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($h_discordance as $i => $row): ?>
                            <tr>
                                <td>A<?= $i + 1; ?></td>
                                <?php foreach ($row as $set): ?>
                                    <td>
                                        <?php if (is_array($set)) {
                                            echo implode(', ', $set);
                                        } elseif (is_string($set)) {
                                            echo $set; // langsung tampilkan string 
                                        } else {
                                            echo '-';
                                        } ?>
                                    </td>
                                <?php endforeach ?>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-auto">
                <center>
                    <h6>Discordance</h6>
                </center>
                <p style="background-color: red; color: black;">
                    Rumus: <strong>d(i,j) = max(|v<sub>ik</sub> - v<sub>jk</sub>| pada D(i,j)) / max(|v<sub>ik</sub> - v<sub>jk</sub>| pada semua kriteria)</strong>
                </p>
                <table class="table table-bordered table-striped table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>Alternatif</th>
                            <?php for ($j = 1; $j <= count($discordance); $j++): ?>
                                <th>A<?= $j; ?></th>
                            <?php endfor ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($discordance as $i => $row): ?>
                            <tr>
                                <td>A<?= $i + 1; ?></td>
                                <?php foreach ($row as $set): ?>
                                    <td>
                                        <?php if (is_string($set)) {
                                            echo $set;
                                        } else {
                                            echo number_format($set, 3);
                                        } ?>
                                    </td>
                                <?php endforeach ?>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-auto">
                <center>
                    <h6>Treshodl</h6>
                </center>
                <p style="background-color: red; color: black;">
                    Rumus Threshold Concordance: <strong>C* = (Σ c(i,j)) / (m(m-1))</strong><br>
                    Rumus Threshold Discordance: <strong>D* = (Σ d(i,j)) / (m(m-1))</strong>
                </p>
                <table class="table table-bordered table-striped table-dark" style="width:100%">
                    <thead>
                        <tr>
                            <th>Treshold</th>
                            <th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($treshold as $i => $row): ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= $row; ?></td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-sm">
                    <?php foreach ($dominance as $namaMatriks => $matrix): ?>
                        <center>
                            <h6>Dominance</h6>
                        </center>
                        <p style="background-color: red; color: black;">
                            Rumus:
                            <?php if ($namaMatriks == 'Fij'): ?>
                                F(i,j) = 1 jika c(i,j) ≥ C*, else 0
                            <?php elseif ($namaMatriks == 'Gij'): ?>
                                G(i,j) = 1 jika d(i,j) ≤ D*, else 0
                            <?php else: ?>
                                E(i,j) = F(i,j) * G(i,j)
                            <?php endif ?>
                            <small style="background-color: black; color: white;"><?= $namaMatriks; ?></small>
                        </p>
                        <table class="table table-bordered table-striped table-dark" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Alternatif</th>
                                    <?php for ($j = 1; $j <= count($matrix); $j++): ?>
                                        <th>A<?= $j; ?></th>
                                    <?php endfor ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($matrix as $i => $row): ?>
                                    <tr>
                                        <td>A<?= $i; ?></td>
                                        <?php foreach ($row as $val): ?>
                                            <td><?= $val; ?></td>
                                        <?php endforeach ?>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-sm">
                        <center>
                            <h6>Data Lokasi Berdasarkan Rank</h6>
                        </center>
                        <p style="background-color: red; color: black;">
                            Rumus:
                            <br> Outdegree(A<sub>i</sub>) = Σ E(i,j)
                            <br> Indegree(A<sub>i</sub>) = Σ E(j,i)
                            <br> Net(A<sub>i</sub>) = Outdegree(A<sub>i</sub>) - Indegree(A<sub>i</sub>)
                        </p>
                        <table class="table table-bordered table-striped table-dark" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Alternatif</th>
                                    <th>Outdegree</th>
                                    <th>Indegree</th>
                                    <th>Net Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rank as $row): ?>
                                    <tr>
                                        <td><?= $row['rank']; ?></td>
                                        <td>A<?= $row['id_alternatif']; ?></td>
                                        <td><?= $row['outdegree']; ?></td>
                                        <td><?= $row['indegree']; ?></td>
                                        <td><?= $row['net']; ?></td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-auto">
                        <center>
                            <h6>Data Lokasi Berdasarkan Rank</h6>
                        </center>
                        <table class="table table-bordered table-striped table-dark" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Rank</th>
                                    <th>Nama Lokasi</th>
                                    <th>Outdegree</th>
                                    <th>Indegree</th>
                                    <th>Net Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rank_akhir as $row): ?>
                                    <tr>
                                        <td><?= $row['rank']; ?></td>
                                        <td><?= esc($row['nama_lokasi']); ?></td>
                                        <td><?= $row['outdegree']; ?></td>
                                        <td><?= $row['indegree']; ?></td>
                                        <td><?= $row['net']; ?></td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
</section>
<?= $this->endSection(); ?>