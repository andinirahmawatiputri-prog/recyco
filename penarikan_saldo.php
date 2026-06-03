<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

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

/* ambil data user */

$user = mysqli_query($conn, "
    SELECT * FROM users
    WHERE id_user='$id_user'
");

$dataUser = mysqli_fetch_assoc($user);

/* ambil data riwayat */

$riwayat = mysqli_query($conn, "
    SELECT * FROM penarikan_saldo
    WHERE id_user='$id_user'
    ORDER BY id_penarikan DESC
");

/* proses penarikan */

if(isset($_POST['tarik'])){

    $nominal = $_POST['nominal'];
    $metode  = $_POST['metode'];
    $tanggal = date('Y-m-d');

    /* cek saldo tidak cukup */
    if($nominal > $dataUser['saldo']){

        echo "
        <script>

            document.addEventListener('DOMContentLoaded', function(){

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Saldo tidak mencukupi!',
                    confirmButtonColor: '#dc3545'
                });

            });

        </script>
        ";

    }else{

        /* Simpan penarikan */
        $insert = mysqli_query($conn, "
           INSERT INTO penarikan_saldo
            (
                id_user,
                tanggal,
                nominal,
                metode
            )
            VALUES
            (
                '$id_user',
                '$tanggal',
                '$nominal',
                '$metode'
            )
        ");

        if($insert){

          /* kurangi saldo */
            mysqli_query($conn, "
                UPDATE users
                SET saldo = saldo - '$nominal'
                WHERE id_user='$id_user'
            ");

            echo "
            <script>

                document.addEventListener('DOMContentLoaded', function(){

                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Penarikan saldo berhasil!',
                        confirmButtonColor: '#198754'
                    }).then(() => {

                        window.location='penarikan_saldo.php';

                    });

                });

            </script>
            ";

        }

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Penarikan Saldo</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>

        *{
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f5f5f5;
        }

        /* content */

        .content{

            margin-left:280px;
            padding:30px;

        }

        .topbar{

            background:linear-gradient(
                135deg,
                #9AB17A,
                #7F9565
            );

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

        }

        .topbar p{

            color:rgba(255,255,255,0.85);
            margin:0;

        }

        .card-box{
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);
            height:100%;
        }

        .saldo-box{
            background:#198754;
            color:white;
            padding:20px;
            border-radius:15px;
            margin-bottom:30px;
        }

        .saldo-box h2{
            font-weight:700;
        }

        .form-control,
        .form-select{
            padding:12px;
            border-radius:10px;
        }

        .btn-submit{
            background:#198754;
            color:white;
            border:none;
            padding:12px;
            border-radius:12px;
            font-weight:600;
        }

        .btn-submit:hover{
            background:#157347;
        }

        .table thead{
            background:#198754;
            color:white;
        }

        .table-responsive{

            overflow-x:auto;

        }

        .table{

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

            .card-box{

                padding:20px;

            }

            .saldo-box{

                padding:15px;

            }

            .saldo-box h2{

                font-size:24px;

            }

            .form-control,
            .form-select{

                font-size:14px;

            }

            .btn-submit{

                width:100%;

            }

        }

    </style>

</head>
<body>

<!-- sidebar -->

<?php include 'sidebaruser.php'; ?>

<div class="mobile-user">
    <i class="bi bi-person-circle"></i>
</div>

<!-- content -->

<div class="content">

    <div class="topbar">

        <h4>
            Penarikan Saldo
        </h4>

        <p class="mb-0">
            Kelola penarikan saldo hasil tabungan sampah
        </p>

    </div>

    <div class="row g-4">

        <!-- FORM PENARIKAN -->
        <div class="col-12 col-lg-5">

            <div class="card-box">

                <!-- Saldo -->
                <div class="saldo-box">

                    <h5>
                        Saldo Tersedia
                    </h5>

                    <h2>
                        Rp <?= number_format($dataUser['saldo']); ?>
                    </h2>

                </div>

                <h4 class="mb-4">
                    Penarikan Saldo
                </h4>

                <form method="POST">

                    <!-- Nominal -->
                    <div class="mb-3">

                        <label class="form-label">
                            Nominal Penarikan (Rp)
                        </label>

                        <input
                            type="number"
                            name="nominal"
                            class="form-control"
                            placeholder="Masukkan nominal"
                            required>

                    </div>

                    <!-- Metode -->
                    <div class="mb-4">

                        <label class="form-label">
                            Metode Penarikan
                        </label>

                        <select
                            name="metode"
                            class="form-select"
                            required>

                            <option value="">
                                -- Pilih Metode --
                            </option>

                            <option value="Transfer Bank">
                                Transfer Bank
                            </option>

                            <option value="E-Wallet">
                                E-Wallet
                            </option>

                        </select>

                    </div>

                    <!-- Button -->
                    <button
                        type="submit"
                        name="tarik"
                        class="btn btn-submit">

                        Tarik Saldo

                    </button>

                </form>

            </div>

        </div>

        <!-- RIWAYAT PENARIKAN -->
        <div class="col-12 col-lg-7">

            <div class="card-box">

                <h4 class="mb-4">
                    Riwayat Penarikan
                </h4>

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead>

                            <tr>
                                <th>Tanggal</th>
                                <th>Nominal</th>
                                <th>Metode</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php while($row = mysqli_fetch_assoc($riwayat)) { ?>

                            <tr>

                                <td>
                                    <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
                                </td>

                                <td>
                                    Rp <?= number_format($row['nominal']); ?>
                                </td>

                                <td>
                                    <?= $row['metode']; ?>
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

</div>

</body>
</html>