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

/* filter bulan dan tahun */

$bulan = isset($_GET['bulan'])
    ? $_GET['bulan']
    : date('m');

$tahun = isset($_GET['tahun'])
    ? $_GET['tahun']
    : date('Y');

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
    FROM setor_sampah
    WHERE MONTH(tanggal) = '$bulan'
    AND YEAR(tanggal) = '$tahun'
");

$totalData = mysqli_num_rows($queryTotal);

$totalHalaman = ceil($totalData / $batas);

/* query laporan */

$laporan = mysqli_query($conn, "
    SELECT 
        setor_sampah.*,
        users.username
    FROM setor_sampah
    JOIN users
        ON setor_sampah.id_user = users.id_user
    WHERE MONTH(tanggal) = '$bulan'
    AND YEAR(tanggal) = '$tahun'
    ORDER BY setor_sampah.id_setor DESC
    LIMIT $halaman_awal, $batas
");

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Laporan
    </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">
    
    <style>

        *{
            font-family:'Poppins', sans-serif;
        }

        body{
            background:#f5f5f5;
        }

        /* sidebar */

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

       /*  top header */

        .top-header{

            background:linear-gradient(
                135deg,
                #9AB17A,
                #7F9565
            );

            color:white;

            padding:25px 30px;

            border-radius:20px;

            margin-bottom:30px;

            display:flex;
            justify-content:space-between;
            align-items:center;

            box-shadow:0 5px 15px rgba(0,0,0,0.08);

        }

        .top-header h4{
            color:white;
            font-weight:600;
            margin-bottom:5px;
        }

        .top-header p{

            color:rgba(255,255,255,0.85) !important;
            margin-bottom:0;

        }

        .admin-box{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .admin-box i{
            font-size:35px;
            color:white;
        }

        .admin-box h6{
            margin:0;
            color:white;
            font-size:18px;
            font-weight:600;
        }
        /* content */

        .content{

            margin-left:280px;
            padding:30px;

        }

        .card-content{

            background:white;

            padding:25px;

            border-radius:20px;

            box-shadow:0 5px 15px rgba(0,0,0,0.05);

        }

        /* filter */

        .filter-box{

            display:flex;
            align-items:end;

            gap:18px;

            flex-wrap:wrap;

            margin-bottom:30px;

        }

        .filter-item{

            display:flex;
            flex-direction:column;

        }

        .filter-item label{

            margin-bottom:8px;

            font-size:14px;
            color:#666;

        }

        .filter-item select{

            min-width:140px;

            padding:14px 16px;

            border:1px solid #ddd;

            border-radius:12px;

            outline:none;

            font-weight:500;

        }

        .btn-tampilkan{

            background:#198754;
            color:white;

            border:none;

            padding:14px 28px;

            border-radius:12px;

            font-weight:600;

        }

        .btn-tampilkan:hover{

            background:#157347;

        }

        .btn-export{

            border:1px solid #ddd;

            background:white;

            padding:14px 24px;

            border-radius:12px;

            text-decoration:none;

            color:#333;

            font-weight:600;

        }

        .btn-export:hover{

            background:#198754;
            color:white;

        }

        /* table */

        .table{

            overflow:hidden;

            border-radius:18px;

        }

        .table thead{

            background:#6c757d;
            color:white;

        }

        .table thead th{

            padding:18px;

            border:none;

        }

        .table tbody td{

            padding:18px;

            background:#f8f8f8;

            border-bottom:10px solid white;

        }

        /* footer pagination */

        .footer-pagination{

            display:flex;
            justify-content:space-between;
            align-items:center;

            margin-top:25px;

            flex-wrap:wrap;

            gap:15px;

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
        .menu-toggle{
            display:none !important;
        }
        .mobile-admin{
            display:none;
        }

        @media (max-width:768px){

            .top-header{
                margin-top:-5px;
                padding:20px;
                border-radius:20px;
            }
            .mobile-admin{
                display:block;
                position:fixed;
                top:15px;
                left:15px;

                z-index:99999;
            }
        

            .mobile-admin i{
                font-size:32px;
                color:#1B4332;
            }

            .mobile-admin{
                display:block;
                position:absolute;
                top:15px;
                left:15px;

                z-index:9999;
            }

            .mobile-admin i{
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

                z-index:9998;
            }

            .sidebar{
                left:-280px;
                top:0;
                transition:.3s;
                z-index:9999;
            }

            .sidebar.active{
                left:0;
            }
            .sidebar.active ~ .mobile-admin{
                display:none;
            }
            .global-toggle{
                display:none !important;
            }
                .content{
                margin-left:0;
                padding:15px;
                padding-top:80px;
            }

            .top-header .admin-box{
                display:none;
            }

            .filter-box{
                flex-direction:column;
                align-items:stretch;
            }

            .filter-item{
                width:100%;
            }

            .filter-item select{
                width:100%;
            }

            .btn-tampilkan,
            .btn-export{
                width:100%;
                text-align:center;
            }

            .footer-pagination{
                flex-direction:column;
                align-items:flex-start;
            }

            .top-header .admin-box{
                display:none;
            }
            .mobile-top{
                display:flex;
                justify-content:space-between;
                align-items:center;

                position:fixed;
                top:15px;
                left:15px;
                right:15px;

                z-index:10000;
            }
            .mobile-admin i{
                font-size:32px;
                color:#1B4332;
            }
            .menu-toggle{
                display:flex !important;

                position:absolute;
                top:15px;
                right:15px;

                width:50px;
                height:50px;

                border:none;
                border-radius:50%;

                background:#A9C37C; /* hijau muda */

                justify-content:center;
                align-items:center;

                z-index:99999;

                box-shadow:0 4px 12px rgba(0,0,0,0.12);
            }

            .menu-toggle i{
                font-size:24px;
                color:white !important;
            }    
        }

    </style>

</head>
<body>

<!-- SIDEBAR -->

<?php include 'sidebaradmin.php'; ?>
<div class="mobile-admin">
    <i class="bi bi-person-circle"></i>
</div>

<div class="overlay" onclick="toggleSidebar()"></div>
<!-- CONTENT -->

<div class="content">

    <!-- TOP HEADER -->

    <div class="top-header">

        <div>

            <h4>
                Laporan Sampah
            </h4>

            <p class="text-muted mb-0">
                Data laporan transaksi setor sampah nasabah
            </p>

        </div>

        <div class="admin-box">
             <i class="bi bi-person-circle"></i>

            <h6 class="mb-0">
                admin
            </h6>

        </div>

    </div>

    <div class="card-content">

        <!-- FILTER -->

        <form method="GET">

            <div class="filter-box">

                <!-- BULAN -->

                <div class="filter-item">

                    <label>
                        Bulan
                    </label>

                    <select name="bulan">

                        <?php
                        $namaBulan = [
                            "01"=>"Januari",
                            "02"=>"Februari",
                            "03"=>"Maret",
                            "04"=>"April",
                            "05"=>"Mei",
                            "06"=>"Juni",
                            "07"=>"Juli",
                            "08"=>"Agustus",
                            "09"=>"September",
                            "10"=>"Oktober",
                            "11"=>"November",
                            "12"=>"Desember"
                        ];

                        foreach($namaBulan as $key => $value){
                        ?>

                        <option value="<?= $key; ?>"
                            <?= ($bulan == $key) ? 'selected' : ''; ?>>

                            <?= $value; ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- TAHUN -->

                <div class="filter-item">

                    <label>
                        Tahun
                    </label>

                    <select name="tahun">

                        <?php
                        for($t=2024; $t<=2030; $t++){
                        ?>

                        <option value="<?= $t; ?>"
                            <?= ($tahun == $t) ? 'selected' : ''; ?>>

                            <?= $t; ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- BUTTON -->

                <button type="submit"
                        class="btn-tampilkan">

                    Tampilkan

                </button>

                <!-- EXPORT -->

                <a href="export_excel.php?bulan=<?= $bulan; ?>&tahun=<?= $tahun; ?>"
                   class="btn-export">

                    <i class="bi bi-download"></i>
                    Export Excel

                </a>

            </div>

        </form>

        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nasabah</th>
                        <th>Berat(Kg)</th>
                        <th>Total(Rp)</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = $halaman_awal + 1;

                    while($row = mysqli_fetch_assoc($laporan)){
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

        <!-- FOOTER -->

        <div class="footer-pagination">

            <div class="footer-table">

                Menampilkan
                <?= $halaman_awal + 1; ?>
                -
                <?= min($halaman_awal + $batas, $totalData); ?>

                dari <?= $totalData; ?> data laporan

            </div>

            <!-- PAGINATION -->

            <nav>

                <ul class="pagination mb-0">

                    <!-- PREV -->

                    <?php if($halaman > 1){ ?>

                        <li class="page-item">

                            <a class="page-link"
                               href="?halaman=<?= $halaman-1; ?>&bulan=<?= $bulan; ?>&tahun=<?= $tahun; ?>">

                                <i class="bi bi-chevron-left"></i>

                            </a>

                        </li>

                    <?php } ?>

                    <!-- NOMOR -->

                    <?php for($x = 1; $x <= $totalHalaman; $x++) { ?>

                        <li class="page-item <?= ($x == $halaman) ? 'active' : ''; ?>">

                            <a class="page-link"
                               href="?halaman=<?= $x; ?>&bulan=<?= $bulan; ?>&tahun=<?= $tahun; ?>">

                                <?= $x; ?>

                            </a>

                        </li>

                    <?php } ?>

                    <!-- NEXT -->

                    <?php if($halaman < $totalHalaman){ ?>

                        <li class="page-item">

                            <a class="page-link"
                               href="?halaman=<?= $halaman+1; ?>&bulan=<?= $bulan; ?>&tahun=<?= $tahun; ?>">

                                <i class="bi bi-chevron-right"></i>

                            </a>

                        </li>

                    <?php } ?>

                </ul>

            </nav>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>