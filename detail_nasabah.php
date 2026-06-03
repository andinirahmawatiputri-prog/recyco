<?php
session_start();
include "koneksi.php";

/* cek login */

if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

/* cek id */

if(!isset($_GET['id'])){
    header("Location: data_nasabah.php");
    exit;
}

$id = $_GET['id'];

/* query nasabah */

$query = mysqli_query($conn, "
    SELECT *
    FROM users
    WHERE id_user='$id'
");

$data = mysqli_fetch_assoc($query);

/* query transaksi nasabah */

$transaksi = mysqli_query($conn, "
    SELECT
        setor_sampah.*,
        jenis_sampah.nama_sampah
    FROM setor_sampah
    JOIN jenis_sampah
        ON setor_sampah.id_sampah = jenis_sampah.id_sampah
    WHERE setor_sampah.id_user='$id'
    ORDER BY setor_sampah.id_setor DESC
");

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Detail Nasabah</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        *{
            font-family:'Poppins', sans-serif;
        }

        body{

            background:#f5f5f5;
            padding:30px;

        }

        .wrapper{

            display:flex;
            gap:25px;

            align-items:flex-start;

        }

        /* card detail */

        .card-detail{

            width:320px;

            background:white;

            border-radius:20px;

            padding:30px;

            box-shadow:0 5px 15px rgba(0,0,0,0.05);

        }

        .profile-top{

            display:flex;
            gap:15px;

            align-items:flex-start;

            margin-bottom:35px;

        }

        .profile-icon{

            width:55px;
            height:55px;

            border-radius:50%;

            background:#e9f7ef;

            display:flex;
            align-items:center;
            justify-content:center;

            font-size:24px;

            color:#198754;

        }

        .profile-name{

            font-size:20px;
            font-weight:600;

            margin-bottom:5px;

        }

        .member{

            color:#999;
            font-size:14px;

        }

        .item{

            margin-bottom:25px;

        }

        .label{

            color:#666;
            font-weight:500;

            margin-bottom:5px;

        }

        .value{

            font-size:16px;

        }

        /* table */

        .table-box{

            flex:1;

            background:white;

            border-radius:20px;

            padding:25px;

            box-shadow:0 5px 15px rgba(0,0,0,0.05);

        }

        .table-title{

            font-size:24px;
            font-weight:600;

            margin-bottom:25px;

        }

        table{

            width:100%;

        }

        th{

            background:#f1f1f1;

            padding:15px;

            text-align:center;

        }

        td{

            background:#fafafa;

            padding:15px;

            text-align:center;

            border-bottom:8px solid white;

        }

        /* Button */

        .btn-kembali{

            margin-top:25px;

            display:inline-block;

            background:#198754;
            color:white;

            padding:12px 20px;

            border-radius:12px;

            text-decoration:none;

        }

        .btn-kembali:hover{

            background:#157347;
            color:white;

        }

       /* responsive */

        @media(max-width:992px){

            .wrapper{

                flex-direction:column;

            }

            .card-detail{

                width:100%;

            }

        }

    </style>

</head>
<body>

<div class="wrapper">

    <!-- detail nasabah -->

    <div class="card-detail">

        <div class="profile-top">

            <div class="profile-icon">
                👤
            </div>

            <div>

                <div class="profile-name">

                    <?= $data['username']; ?>

                </div>

                <div class="member">
                    Pengguna sejak
                    <?= date('d/m/Y', strtotime($data['created_at'])); ?>

                </div>

            </div>

        </div>

        <div class="item">

            <div class="label">
                Alamat
            </div>

            <div class="value">

                <?= $data['alamat']; ?>

            </div>

        </div>

        <div class="item">

            <div class="label">
                No HP
            </div>

            <div class="value">

                <?= $data['no_hp']; ?>

            </div>

        </div>

        <div class="item">

            <div class="label">
                Email
            </div>

            <div class="value">

                <?= $data['email']; ?>

            </div>

        </div>

        <a href="data_nasabah.php"
           class="btn-kembali">

            ← Kembali

        </a>

    </div>

   <!--  table detail -->

    <div class="table-box">

        <div class="table-title">

            Riwayat Transaksi

        </div>

        <div class="table-responsive">

            <table>

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jenis Sampah</th>
                        <th>No HP</th>
                        <th>Berat (Kg)</th>
                        <th>Total (Rp)</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while($row = mysqli_fetch_assoc($transaksi)){
                    ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td>

                            <?= $row['tanggal']; ?>

                        </td>

                        <td>

                            <?= $row['nama_sampah']; ?>

                        </td>

                        <td>

                            <?= $data['no_hp']; ?>

                        </td>

                        <td>

                            <?= $row['total_berat']; ?> Kg

                        </td>

                        <td>

                            Rp <?= number_format($row['total_harga']); ?>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>