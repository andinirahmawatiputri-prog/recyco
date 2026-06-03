<?php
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

/* pencarian */

$cari = "";

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
}

/* pagination */

$batas = 5;

$halaman = isset($_GET['halaman'])
    ? (int)$_GET['halaman']
    : 1;

$halaman_awal = ($halaman > 1)
    ? ($halaman * $batas) - $batas
    : 0;

/* total data */

$queryTotal = mysqli_query($conn, "
    SELECT *
    FROM users
    WHERE role='user'
    AND username LIKE '%$cari%'
");

$totalData = mysqli_num_rows($queryTotal);

$totalHalaman = ceil($totalData / $batas);

/* query user */

$user = mysqli_query($conn, "
    SELECT *
    FROM users
    WHERE role='user'
    AND username LIKE '%$cari%'
    ORDER BY id_user DESC
    LIMIT $halaman_awal, $batas
");

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Data Nasabah</title>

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
            font-family:'Poppins', sans-serif;
        }

        /* sidebar */

        .sidebar{

            width:260px;
            min-height:100vh;

            background:linear-gradient(180deg,#9AB17A 0%,#8CA36C 100%);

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
            display:block;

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

        /* content */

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
        .card-content{

            background:white;

            padding:25px;

            border-radius:20px;

            box-shadow:0 5px 15px rgba(0,0,0,0.05);

        }

        /* action top */

        .action-top{

            display:flex;
            justify-content:flex-end;
            align-items:center;

            gap:15px;

            margin-bottom:25px;

        }

        .search-box{

            position:relative;
            width:280px;

        }

        .search-box i{

            position:absolute;

            top:50%;
            left:15px;

            transform:translateY(-50%);

            color:#999;

        }

        .search-box input{

            width:100%;

            padding:12px 15px 12px 45px;

            border:1px solid #ddd;
            border-radius:12px;

            outline:none;

        }

        .btn-tambah{

            background:#198754;
            color:white;

            border:none;
            border-radius:12px;

            padding:12px 20px;

            text-decoration:none;

            white-space:nowrap;

        }

        .btn-tambah:hover{

            background:#157347;
            color:white;

        }

        /* table */

        .table{

            vertical-align:middle;

        }

        .aksi-btn{

            display:flex;
            gap:10px;

        }

        .btn-edit{

            background:#ffc107;
            color:white;

            padding:8px 12px;

            border-radius:10px;

            text-decoration:none;

        }

        .btn-hapus{

            background:#dc3545;
            color:white;

            padding:8px 12px;

            border-radius:10px;

            text-decoration:none;

        }

        .btn-edit:hover,
        .btn-hapus:hover{

            color:white;

        }

        /* footer */

        .footer-pagination{

            display:flex;
            justify-content:space-between;
            align-items:center;

            margin-top:25px;

        }

        .footer-table{

            color:#666;
            font-size:14px;

        }

        /* pagination */

        .pagination{

            gap:10px;

        }

        .pagination .page-item{

            list-style:none;

        }

        .pagination .page-link{

            width:45px;
            height:45px;

            display:flex;
            align-items:center;
            justify-content:center;

            border:none !important;

            border-radius:14px !important;

            font-weight:600;

            color:#198754;

            background:#e9f7ef;

            box-shadow:0 2px 8px rgba(0,0,0,0.08);

            transition:0.3s;

        }

        .pagination .page-link:hover{

            background:#198754;
            color:white;

        }

        .pagination .active .page-link{

            background:#198754;
            color:white;

        }

        .nama-nasabah{

            text-decoration:none !important;

            color:#212529 !important;

            font-weight:600;

            padding:8px 14px;

            border-radius:12px;

            display:inline-block;

            transition:all 0.3s ease;

        }

        .nama-nasabah:hover{

            color:#198754 !important;

            background:rgba(25,135,84,0.12);

            box-shadow:
                0 0 10px rgba(25,135,84,0.35),
                0 0 20px rgba(25,135,84,0.15);

            transform:translateY(-1px);

        }
        .menu-toggle{
            display:none;
        }
        /* responsive */

        @media (max-width:768px){

            .menu-toggle{
                display:flex;
                justify-content:center;
                align-items:center;

                position:absolute;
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
            .top-header{
            position:relative;
            }

            .top-header .admin-profile{
                position:absolute;
                top:-60px;
                left:0;
            }

            .menu-toggle{
                top:10px;
                right:15px;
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
            .action-top{
                flex-direction:column;
                align-items:stretch;
                gap:10px;
            }

            .search-box{
                width:100%;
            }

            .search-box input{
                width:100%;
            }

            .btn-tambah{
                width:100%;
                text-align:center;
            }

        }

    </style>

</head>
<body>

<!-- sidebar -->

<?php include 'sidebaradmin.php'; ?>

<!-- content -->
<div class="content">

    <!-- TOP HEADER -->
    <div class="top-header">

        <div>

            <h4>
                Data Nasabah
            </h4>

           <p class="mb-0 text-white">
                Kelola seluruh data nasabah Recyco
            </p>

        </div>

        <div class="admin-profile">
            <i class="bi bi-person-circle"></i>
            <div class="admin-text">
                admin
        </div>
</div>

    </div>

    <!-- CARD -->
    <div class="card-content">

        <!-- ACTION TOP -->
        <div class="action-top">

            <!-- SEARCH/PENCARIAN -->
            <form method="GET">

                <div class="search-box">

                    <i class="bi bi-search"></i>

                    <input type="text"
                           name="cari"
                           placeholder="Cari nasabah..."
                           value="<?= $cari; ?>">

                </div>

            </form>

            <!-- BTN TAMBAH -->
            <a href="tambah_nasabah.php"
               class="btn-tambah">

                <i class="bi bi-plus-circle"></i>
                Tambah Nasabah

            </a>

        </div>

        <!-- TABLE -->
        <div class="table-responsive">

            <table class="table table-bordered align-middle">

                <thead class="table-light">

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>No HP</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = $halaman_awal + 1;

                    while($row = mysqli_fetch_assoc($user)){
                    ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td>

                            <a href="detail_nasabah.php?id=<?= $row['id_user']; ?>"
                            class="nama-nasabah">

                                <?= $row['username']; ?>

                            </a>

                        </td>

                        <td><?= $row['alamat']; ?></td>

                        <td><?= $row['no_hp']; ?></td>

                        <td>

                            <div class="aksi-btn">

                                <!-- EDIT -->
                                <a href="edit_nasabah.php?id=<?= $row['id_user']; ?>"
                                   class="btn-edit">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <!-- HAPUS -->
                                <a href="hapus_nasabah.php?id=<?= $row['id_user']; ?>"
                                   class="btn-hapus"
                                   onclick="return confirm('Yakin hapus user ini?')">

                                    <i class="bi bi-trash"></i>

                                </a>

                            </div>

                        </td>

                    </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <!-- FOOTER -->
        <div class="footer-pagination">

            <div class="footer-table">

                Menampilkan
                <?= $halaman_awal + 1; ?>
                -
                <?= min($halaman_awal + $batas, $totalData); ?>

                dari <?= $totalData; ?> data nasabah

            </div>

            <!-- PAGINATION -->
            <nav>

                <ul class="pagination mb-0">

                    <?php for($x = 1; $x <= $totalHalaman; $x++) { ?>

                        <li class="page-item <?= ($x == $halaman) ? 'active' : ''; ?>">

                            <a class="page-link"
                               href="?halaman=<?= $x; ?>&cari=<?= $cari; ?>">

                                <?= $x; ?>

                            </a>

                        </li>

                    <?php } ?>

                </ul>

            </nav>

        </div>

    </div>

</div>

</body>
</html>