<!DOCTYPE html>
<html>

<head>
    <title><?= $title ?></title>
    <style>
        table {
            width: 60%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        table,
        th,
        td {
            border: 1px solid #555;
        }

        th,
        td {
            padding: 10px;
            text-align: center;
        }

        h2 {
            margin-top: 40px;
        }
    </style>
</head>

<body>

    <h1><?= $title ?></h1>

    <!-- TABEL CONCORDANCE -->
    <h2>Himpunan Concordance (C)</h2>
    <table>
        <tr>
            <th>A / A</th>
            <?php foreach ($concordance[array_key_first($concordance)] as $alt => $nilai) : ?>
                <th><?= $alt ?></th>
            <?php endforeach; ?>
        </tr>

        <?php foreach ($concordance as $a1 => $row): ?>
            <tr>
                <th><?= $a1 ?></th>
                <?php foreach ($row as $nilai): ?>
                    <td><?= $nilai ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>


    <!-- TABEL DISCORDANCE -->
    <h2>Himpunan Discordance (D)</h2>
    <table>
        <tr>
            <th>A / A</th>
            <?php foreach ($discordance[array_key_first($discordance)] as $alt => $nilai) : ?>
                <th><?= $alt ?></th>
            <?php endforeach; ?>
        </tr>

        <?php foreach ($discordance as $a1 => $row): ?>
            <tr>
                <th><?= $a1 ?></th>
                <?php foreach ($row as $nilai): ?>
                    <td><?= $nilai ?></td>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
    </table>

</body>

</html>