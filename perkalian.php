<!DOCTYPE html>
<html>
<head>
    <title>Tabel Perkalian</title>
    <style>
        table {
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid black;
            padding: 6px 10px;
            text-align: center;
            font-weight: bold;
        }
        .putih {
            background-color: white;
        }
        .header {
            background-color: #00ff00; /* hijau terang */
        }
        .ganjil {
            background-color: #ffff66; /* kuning */
        }
        .genap {
            background-color: #00ffff; /* biru */
        }
    </style>
</head>
<body>

<h2>Latihan 1</h2>
<?php
for ($i = 1; $i <= 10; $i++) {
    if ($i % 2 == 0) {
        echo $i . " ";
    }
}
?>

<h2>Latihan 2</h2>

<table>
    <tr>
        <th class="putih">bilangan</th>
        <?php
        for ($i = 1; $i <= 10; $i++) {
            echo "<th class='header'>$i</th>";
        }
        ?>
    </tr>

    <?php
    for ($row = 1; $row <= 10; $row++) {
        echo "<tr>";
        echo "<th class='header'>$row</th>";

        for ($col = 1; $col <= 10; $col++) {
            $hasil = $row * $col;

            if ($hasil % 2 == 0) {
                $warna = "genap";
            } else {
                $warna = "ganjil";
            }

            echo "<td class='$warna'>$hasil</td>";
        }

        echo "</tr>";
    }
    ?>
</table>

</body>
</html>