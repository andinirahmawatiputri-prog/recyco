<?php
session_start();
include "koneksi.php";

/* tambah data */

if(isset($_POST['tambah'])){

    $nama_sampah = $_POST['nama_sampah'];
    $harga = $_POST['harga_perkg'];

    mysqli_query($conn, "
        INSERT INTO jenis_sampah(
            nama_sampah,
            harga_perkg
        )
        VALUES(
            '$nama_sampah',
            '$harga'
        )
    ");

    echo "
    <script>
        alert('Data sampah berhasil ditambahkan');
        window.location='data_sampah.php';
    </script>
    ";

}

/* edit data */

if(isset($_POST['edit'])){

    $id = $_POST['id_sampah'];
    $nama_sampah = $_POST['nama_sampah'];
    $harga = $_POST['harga_perkg'];

    mysqli_query($conn, "
        UPDATE jenis_sampah
        SET
            nama_sampah='$nama_sampah',
            harga_perkg='$harga'
        WHERE id_sampah='$id'
    ");

    echo "
    <script>
        alert('Data sampah berhasil diupdate');
        window.location='data_sampah.php';
    </script>
    ";

}

/* hapus data */

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    mysqli_query($conn, "
        DELETE FROM jenis_sampah
        WHERE id_sampah='$id'
    ");

    echo "
    <script>
        alert('Data sampah berhasil dihapus');
        window.location='data_sampah.php';
    </script>
    ";

}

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

/* search/pencarian */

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
    FROM jenis_sampah
    WHERE nama_sampah LIKE '%$cari%'
");

$totalData = mysqli_num_rows($queryTotal);

$totalHalaman = ceil($totalData / $batas);

/* QUERY DATA */

$sampah = mysqli_query($conn, "
    SELECT *
    FROM jenis_sampah
    WHERE nama_sampah LIKE '%$cari%'
    ORDER BY id_sampah DESC
    LIMIT $halaman_awal, $batas
");

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Data Sampah</title>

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

        /* SIDEBAR */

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

        /* CONTENT */

        .content{

            margin-left:280px;
            padding:30px;

        }

        .top-header{

            background:linear-gradient(
                135deg,
                #9AB17A,
                #7F9565
            );

            color:white;
            position:relative;
            padding:20px;

            border-radius:15px;

            margin-bottom:30px;

            display:flex;
            justify-content:space-between;
            align-items:center;

            box-shadow:0 5px 15px rgba(0,0,0,0.08);
        }

        .top-header h3{

            color:white;

            font-size:24px;

            font-weight:600;

            margin-bottom:5px;

        }

        .top-header p{

            color:rgba(255,255,255,0.85);

            font-size:16px;

            margin-bottom:0;

        }
        .admin-box{

            display:flex;
            align-items:center;
            gap:10px;

            background:transparent;

            padding:0;

            box-shadow:none;
        }

        .admin-box i{

            font-size:28px;
            color:white;
        }

        .admin-box h6{

            margin:0;
            color:white;
            font-size:18px;
            font-weight:600;
        }

        .card-content{

            background:white;

            padding:25px;

            border-radius:20px;

            box-shadow:0 5px 15px rgba(0,0,0,0.05);

        }

        /* ACTION TOP */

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

            padding:12px 20px;

            border-radius:12px;

            text-decoration:none;

        }

        .btn-tambah:hover{

            background:#157347;
            color:white;

        }

        /* TABLE */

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

            border:none;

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

        /* FOOTER */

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

        /* PAGINATION */

        .pagination{

            gap:10px;

        }

        .pagination .page-link{

            width:45px;
            height:45px;

            display:flex;
            align-items:center;
            justify-content:center;

            border:none;

            border-radius:14px;

            color:#198754;

            background:#e9f7ef;

            font-weight:600;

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
            display:none;
        }

        @media (max-width:768px){

            .top-header{
                position:relative;
                padding-top:60px;
            }

            .admin-box{
                position:absolute;
                top:-65px;
                left:0;

                display:flex;
                align-items:center;
                gap:8px;
            }
            .admin-box i{
                font-size:32px;
                color:#1B4332;
            }

            .admin-box h6{
                display:none;
            }

            .menu-toggle{
                display:flex;
                justify-content:center;
                align-items:center;

                position:absolute;
                top:10px;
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
                font-size:28px;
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

            .footer-pagination{
                flex-direction:column;
                gap:15px;
                align-items:flex-start;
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

<!-- MODAL TAMBAH -->

<div class="modal fade"
     id="modalTambah"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form method="POST">

                <div class="modal-header">

                    <h5 class="modal-title">
                        Tambah Sampah
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label>
                            Nama Sampah
                        </label>

                        <input type="text"
                               name="nama_sampah"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>
                            Harga / Kg
                        </label>

                        <input type="number"
                               name="harga_perkg"
                               class="form-control"
                               required>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="submit"
                            name="tambah"
                            class="btn btn-success">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<!-- SIDEBAR -->

<?php include 'sidebaradmin.php'; ?>
<!-- CONTENT -->

<div class="content">
    <button class="menu-toggle" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>

    <div class="top-header">
        

        <div>

            <h3>
                Data Sampah
            </h3>

           <p class="mb-0 text-white">
                Kelola jenis sampah Recyco
            </p>

        </div>

        <div class="admin-box">
            <i class="bi bi-person-circle"></i>

            <h6 class="mb-0">
                admin
            </h6>

        </div>

    </div>

    <!-- CARD -->

    <div class="card-content">

        <div class="action-top">

            <!-- SEARCH -->

            <form method="GET">

                <div class="search-box">

                    <i class="bi bi-search"></i>

                    <input type="text"
                           name="cari"
                           placeholder="Cari sampah..."
                           value="<?= $cari; ?>">

                </div>

            </form>

            <!-- BUTTON TAMBAH -->

            <button
                class="btn-tambah border-0"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah">

                <i class="bi bi-plus-circle"></i>
                Tambah Jenis Sampah

            </button>

        </div>

        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead class="table-light">

                    <tr>

                        <th>No</th>
                        <th>Nama Sampah</th>
                        <th>Harga / Kg</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    <?php
                    $no = $halaman_awal + 1;

                    while($row = mysqli_fetch_assoc($sampah)){
                    ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td>
                            <?= $row['nama_sampah']; ?>
                        </td>

                        <td>
                            Rp <?= number_format($row['harga_perkg']); ?>
                        </td>

                        <td>

                            <div class="aksi-btn">

                                <!-- EDIT -->

                                <button
                                    class="btn-edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#edit<?= $row['id_sampah']; ?>">

                                    <i class="bi bi-pencil-square"></i>

                                </button>

                                <!-- HAPUS -->

                                <a href="data_sampah.php?hapus=<?= $row['id_sampah']; ?>"
                                   class="btn-hapus"
                                   onclick="return confirm('Yakin hapus data sampah ini?')">

                                    <i class="bi bi-trash"></i>

                                </a>

                            </div>

                        </td>

                    </tr>

                    <!-- MODAL EDIT -->

                    <div class="modal fade"
                         id="edit<?= $row['id_sampah']; ?>"
                         tabindex="-1">

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <form method="POST">

                                    <div class="modal-header">

                                        <h5 class="modal-title">
                                            Edit Sampah
                                        </h5>

                                        <button type="button"
                                                class="btn-close"
                                                data-bs-dismiss="modal">
                                        </button>

                                    </div>

                                    <div class="modal-body">

                                        <input type="hidden"
                                               name="id_sampah"
                                               value="<?= $row['id_sampah']; ?>">

                                        <div class="mb-3">

                                            <label>
                                                Nama Sampah
                                            </label>

                                            <input type="text"
                                                   name="nama_sampah"
                                                   class="form-control"
                                                   value="<?= $row['nama_sampah']; ?>"
                                                   required>

                                        </div>

                                        <div class="mb-3">

                                            <label>
                                                Harga / Kg
                                            </label>

                                            <input type="number"
                                                   name="harga_perkg"
                                                   class="form-control"
                                                   value="<?= $row['harga_perkg']; ?>"
                                                   required>

                                        </div>

                                    </div>

                                    <div class="modal-footer">

                                        <button type="submit"
                                                name="edit"
                                                class="btn btn-success">
                                                Update

                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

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

                dari <?= $totalData; ?> data sampah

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>