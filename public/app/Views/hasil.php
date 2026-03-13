<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?= $id; ?>
    <table>
        <thead>
            <tr>
                <th class="text-center">Rank</th>
                <th class="text-center">ID Alternatif</th>
                <th class="text-center">Nama Lokasi</th>
                <!-- <th>Nama Alternatif</th> -->
                <th class="text-center">Outdegree</th>
                <th class="text-center">Indegree</th>
                <th class="text-center">Net</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($ranking as $row) : ?>
                <tr>
                    <td class="text-center fw-bold"><?= $row['rank']; ?></td>
                    <td class="text-center"><?= $row['id_lokasi']; ?></td>
                    <td><?= $row['nama_lokasi']; ?></td>
                    <!-- <td><.?= esc($row['nama_alternatif']); ?></td> -->
                    <td class="text-center"><?= $row['outdegree']; ?></td>
                    <td class="text-center"><?= $row['indegree']; ?></td>
                    <td class="text-center fw-bold <?= ($row['net'] >= 0 ? 'text-success' : 'text-danger'); ?>">
                        <?= $row['net']; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>