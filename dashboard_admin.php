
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

/* cek role admin */

if($_SESSION['role'] != 'admin'){
    header("Location: login.php");
    exit;
}

/* total user */

$totalUser = mysqli_query($conn, "
    SELECT COUNT(*) as total_user
    FROM users
    WHERE role='user'
");

$dataTotalUser = mysqli_fetch_assoc($totalUser);

/* total sampah masuk */

$totalSampah = mysqli_query($conn, "
    SELECT SUM(total_berat) as total_sampah
    FROM setor_sampah
");

$dataTotalSampah = mysqli_fetch_assoc($totalSampah);

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Dashboard Admin
    </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        *{
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f5f5f5;
        }

        /* ======================
           SIDEBAR
        ====================== */

        .sidebar{

            width:260px;
            min-height:100vh;

            background:linear-gradient(
                180deg,
                #9AB17A 0%,
                #8CA36C 100%
            );

            position:fixed;
            padding:10px 20px;

            box-shadow:4px 0 20px rgba(0,0,0,0.08);

        }

        .logo{

            display:flex;
            justify-content:center;
            align-items:center;
            margin-bottom:-20px;

        }

        .logo img{
            width:220px;
        }

        .menu{

            margin-top:-10px;

        }   

       .menu a{
            display: flex;
            align-items: center;
            gap: 14px;

            text-decoration: none;
            color: #fff;

            font-size: 16px;
            font-weight: 500;

            padding: 14px 18px;
            border-radius: 14px;

            margin-bottom: 10px;
            transition: all 0.3s ease;
        }

        .menu a i{
            width: 24px;
            min-width: 24px;
            text-align: center;
            font-size: 18px;
        }

        .menu a:hover{
            background: rgba(255,255,255,0.18);
            color: #fff;
        }

        .menu a.active{
            background: rgba(255,255,255,0.25);
            color: #fff;
            font-weight: 600;
        }

        .content{

            margin-left:280px;
            padding:30px;

        }

        .top-header{

            display:flex;
            justify-content:space-between;
            align-items:center;

            background:linear-gradient(135deg,#9AB17A,#8CA36C);

            padding:25px 30px;
            border-radius:25px;

            margin-bottom:30px;

            box-shadow:0 5px 15px rgba(0,0,0,0.08);

        }

        .top-header h4{
            color:white;
            font-weight:600;
            margin-bottom:5px;
        }

        .top-header p{
            color:rgba(255,255,255,0.85);
            margin:0;
        }

        .topbar h4{

            color:white;
            font-weight:600;
            margin-bottom:5px;

        }

        .topbar p{

            color:rgba(255,255,255,0.85) !important;

        }

        .admin-profile{

            display:flex;
            align-items:center;
            gap:10px;

            color:white;

        }

        .admin-profile i{
            font-size:28px;
            color:white;
        }

        .admin-text{

            font-weight:600;
            color:white;

        }

        .card-admin{

            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);

        }

        .card-admin h5{

            font-size:18px;
            margin-bottom:15px;
            color:#666;

        }

        .card-admin h2{

            font-size:38px;
            font-weight:700;
            color:#198754;

        }
        .menu-toggle{
            display:none;
        }

        .overlay{
            display:none;
        }
        .mobile-top{
            display:none;
        }

        .mobile-admin{
            display:none;
        }
        .menu-toggle{
            display:none;
        }

        @media (max-width:768px){

        .top-header{
            position:relative;
        }

        .top-header .admin-profile{
            position:absolute;
            top:-60px;
            left:0;
        }

        .menu-toggle{
            display:flex;
            justify-content:center;
            align-items:center;

            position:fixed;
            top:15px;
            right:15px;

            width:50px;
            height:50px;

            border:none;
            border-radius:50%;

            background:#9AB17A;
            color:white;

            font-size:28px;
            z-index:9999;
        }
        .mobile-top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:15px;
        }

        .sidebar{
            left:-280px;
            top:0;
            transition:0.3s ease;
            z-index:9998;
        }

        .sidebar.active{
            left:0;
        }

        .admin-text{
            display:none;
        }

        .admin-profile i{
            font-size:32px;
            color:#1B4332;
        }

        .overlay.active{
            display:block;
            position:fixed;
            top:0;
            left:0;

            width:100%;
            height:100%;

            background:rgba(0,0,0,.4);

            z-index:9997;
        }

        .content{
            margin-left:0;
            padding:15px;
            padding-top:80px;
        }
    }

    </style>

</head>
<body>

<!-- Sidebar -->

<?php include 'sidebaradmin.php'; ?>


<!-- content -->

<div class="content">

<!-- TOPBAR -->
<div class="top-header">

    <div>

        <h4>
            Selamat Datang,
            <?= $_SESSION['username']; ?>
        </h4>

        <p class="mb-0 text-white">
            Kelola sistem bank sampah digital Recyco
        </p>

    </div>

    <div class="admin-profile">

        <i class="bi bi-person-circle"></i>

        <div class="admin-text">
            admin
        </div>

    </div>

</div>

    <!-- card dashboard -->

    <div class="row g-4">

        <!-- TOTAL USER -->
        <div class="col-md-6">

            <div class="card-admin">

                <h5>
                    Total Nasabah
                </h5>

                <h2>

                    <?= $dataTotalUser['total_user']; ?> Orang

                </h2>

            </div>

        </div>

        <!-- TOTAL SAMPAH -->
        <div class="col-md-6">

            <div class="card-admin">

                <h5>
                    Total Sampah Masuk
                </h5>

                <h2>

                    <?= $dataTotalSampah['total_sampah'] ?? 0; ?> Kg

                </h2>

            </div>

        </div>

    </div>

</div>

</body>
</html>

