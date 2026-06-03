<?php

include "koneksi.php";

/* ambil flter */

$bulan = $_GET['bulan'];
$tahun = $_GET['tahun'];

/* header excel */

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Sampah.xls");

/* query data */

$data = mysqli_query($conn, "
    SELECT 
        setor_sampah.*,
        users.username
    FROM setor_sampah
    JOIN users
        ON setor_sampah.id_user = users.id_user
    WHERE MONTH(tanggal) = '$bulan'
    AND YEAR(tanggal) = '$tahun'
    ORDER BY id_setor DESC
");

?>

<table border="1">

    <tr>

        <th>No</th>
        <th>Tanggal</th>
        <th>Nasabah</th>
        <th>Berat (Kg)</th>
        <th>Total (Rp)</th>

    </tr>

    <?php
    $no = 1;

    while($row = mysqli_fetch_assoc($data)){
    ?>

    <tr>

        <td><?= $no++; ?></td>

        <td>
            <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
        </td>

        <td>
            <?= $row['username']; ?>
        </td>

        <td>
            <?= $row['total_berat']; ?>
        </td>

        <td>
            Rp <?= number_format($row['total_harga']); ?>
        </td>

    </tr>

    <?php } ?>

</table>