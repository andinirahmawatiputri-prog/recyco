<?php
session_start();
include "koneksi.php";

/* cek login */
if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

/* ambil data user */
$id_user = $_SESSION['id_user'];

$user = mysqli_query($conn, "
    SELECT * FROM users
    WHERE id_user = '$id_user'
");

$dataUser = mysqli_fetch_assoc($user);

/* hitung total user */
$transaksi = mysqli_query($conn, "
    SELECT COUNT(*) as total_transaksi
    FROM setor_sampah
    WHERE id_user='$id_user'
");

$dataTransaksi = mysqli_fetch_assoc($transaksi);

/* hitung total berat */
$berat = mysqli_query($conn, "
    SELECT SUM(total_berat) as total_berat
    FROM setor_sampah
    WHERE id_user='$id_user'
");

$dataBerat = mysqli_fetch_assoc($berat);

/* Ambil riwayat transaksi terbaru */
$riwayat = mysqli_query($conn, "
    SELECT setor_sampah.*, jenis_sampah.nama_sampah
    FROM setor_sampah
    JOIN jenis_sampah
    ON setor_sampah.id_sampah = jenis_sampah.id_sampah
    WHERE setor_sampah.id_user='$id_user'
    ORDER BY id_setor DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard User</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background: #f5f5f5;
        }


        .content{

            margin-left:280px;
            padding:30px;

        }

        .topbar{

            display:flex;
            justify-content:space-between;
            align-items:center;

            background:linear-gradient(135deg,#9AB17A,#8CA36C);

            padding:25px 30px;

            border-radius:25px;

            margin-bottom:30px;

            box-shadow:0 5px 15px rgba(0,0,0,0.08);

        }

        .topbar h4{

            color:white;
            font-size:28px;
            font-weight:600;
            margin-bottom:8px;

        }

        .topbar p{

            color:rgba(255,255,255,0.85) !important;
            font-size:16px;
            margin:0;

        }

        .card-dashboard{

            background:white;

            padding:25px;

            border-radius:20px;

            box-shadow:0 5px 15px rgba(0,0,0,0.05);

        }

        .card-dashboard h5{

            font-size:15px;
            color:#6c757d;

        }

        .card-dashboard h3{

            font-size:28px;
            font-weight:700;

        }

        .table-card{
            background: white;
            padding: 25px;
            border-radius: 18px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-top: 30px;
        }

        .badge-status{
            padding: 8px 12px;
            border-radius: 10px;
        }

        .logo{

            display:flex;
            justify-content:center;
            align-items:center;
            margin-bottom:-20px;

        }

        .logo img{

            width:220px;
            display:block;
        }

        .mobile-user{
            display:none;
        }

        @media (max-width:768px){

            .mobile-user{
                display:block;
                position:absolute;
                top:15px;
                left:15px;
                z-index:1;
            }

            .mobile-user i{
                font-size:32px;
                color:#1B4332;
            }

        }
        

        /* Responsive */

        @media (max-width:768px){

            .sidebar{

                
                width:100%;
                min-height:auto;

                position:relative;

                padding:15px;

            }

            .logo{

                margin-bottom:15px;

            }

            .logo img{

                width:150px;

            }

            .menu{

                margin-top:10px;

            }

            .menu a{

                padding:12px;

                font-size:14px;

            }

            .content{
                margin-left:0;
                padding:70px 15px 15px 15px;
            }

            .topbar{

                padding:15px;

                flex-direction:column;
                align-items:flex-start;

                gap:10px;

            }

            .topbar h4{

                font-size:22px;

            }

            .topbar p{

                font-size:14px;

            }

            .card-dashboard{

                padding:20px;

            }

            .card-dashboard h3{

                font-size:24px;

            }

            .card-dashboard h5{

                font-size:14px;

            }

            .table-card{

                padding:20px;

            }

            .table{

                font-size:14px;

            }
            

        }
    </style>

</head>
<body>

<!-- Sidebar -->
<?php include 'sidebaruser.php'; ?>

<div class="mobile-user">
    <i class="bi bi-person-circle"></i>
</div>

<!-- Content -->
<div class="content">

    <!-- Topbar -->
    <div class="topbar">
        <div>
            <h4>Selamat Datang, <?= $dataUser['username']; ?>!</h4>
            <p>Yuk, kelola sampah menjadi lebih bernilai!</p>
        </div>
    </div>


    <!-- Card -->
    <div class="row g-4">

        <div class="col-md-4">

            <div class="card-dashboard">

                <h5>Total Saldo</h5>

                <h3>
                    Rp <?= number_format($dataUser['saldo']); ?>
                </h3>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-dashboard">

                <h5>Total Berat Sampah</h5>

                <h3>
                    <?= $dataBerat['total_berat'] ?? 0; ?> Kg
                </h3>

            </div>

        </div>

        <div class="col-md-4">

            <div class="card-dashboard">

                <h5>Total Transaksi</h5>

                <h3>
                    <?= $dataTransaksi['total_transaksi']; ?>
                </h3>

            </div>

        </div>

    </div>

    <!-- Table -->
    <div class="table-card">

        <h5 class="mb-4">
            Riwayat Transaksi
        </h5>

        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-light">

                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis Sampah</th>
                        <th>Berat</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($riwayat)) { ?>

                    <tr>

                        <td><?= $row['tanggal']; ?></td>

                        <td><?= $row['nama_sampah']; ?></td>

                        <td><?= $row['total_berat']; ?> Kg</td>

                        <td>
                            Rp <?= number_format($row['total_harga']); ?>
                        </td>

                        <td>

                            <span class="badge bg-success">
                                Berhasil
                            </span>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</div>

</body>
</html>