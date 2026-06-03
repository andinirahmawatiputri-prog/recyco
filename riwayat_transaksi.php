<?php
session_start();
include "koneksi.php";

/* cek login */
if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

/* cek role user */
if($_SESSION['role'] != 'user'){
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

/* Ambil data riwayat dari tabel setor_sampah */
$riwayat = mysqli_query($conn, "
    SELECT 
        setor_sampah.*,
        jenis_sampah.nama_sampah
    FROM setor_sampah
    JOIN jenis_sampah
    ON setor_sampah.id_sampah = jenis_sampah.id_sampah
    WHERE setor_sampah.id_user='$id_user'
    ORDER BY setor_sampah.id_setor DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Transaksi</title>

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
            background:#f5f5f5;
        }

        .content{
            margin-left:280px;
            padding:30px;
        }
        .topbar{
            background:linear-gradient(135deg,#9AB17A,#7F9565);
            color:white;
            padding:20px;
            border-radius:15px;
            margin-bottom:30px;
            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .topbar h4{
            color:white;
            font-weight:600;
            margin-bottom:5px;
            font-size:28px;
        }

        .topbar p{
            color:rgba(255,255,255,0.85);
            margin:0;
            font-size:15px;
        }

        .table-card{
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);
        }

        .table thead{
            background:#198754;
            color:white;
        }

        .badge-status{
            padding:8px 14px;
            border-radius:10px;
            font-size:13px;
        }

        @media (max-width:768px){

            .mobile-user{
                display:block;
                position:absolute;
                top:15px;
                left:15px;
                z-index:9997;
            }

            .mobile-user i{
                font-size:32px;
                color:#1B4332;
            }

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
                padding:15px;
                padding-top:70px;
            }

            .topbar{
                padding:15px;
            }

            .topbar h4{
                font-size:22px;
            }

            .topbar p{
                font-size:14px;
            }

            .table-card{
                padding:20px;
            }

            .table{
                font-size:14px;
            }

            .table th,
            .table td{
                white-space:nowrap;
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
        <!-- TOPBAR -->
    <div class="topbar">

        <h4>
            Riwayat Transaksi
        </h4>

        <p class="mb-0">
            Lihat seluruh riwayat transaksi setor sampah Anda
        </p>

    </div>

    <div class="table-card">


        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead>

                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jenis Sampah</th>
                        <th>Berat</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                    </tr>

                </thead>

                <tbody>

                <?php
                $no = 1;

                while($row = mysqli_fetch_assoc($riwayat)) {
                ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td>
                            <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
                        </td>

                        <td>
                            <?= $row['nama_sampah']; ?>
                        </td>

                        <td>
                            <?= $row['total_berat']; ?> Kg
                        </td>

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

</body>
</html>