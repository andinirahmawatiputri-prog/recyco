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

/* ambil data jeni sampah */

$jenis = mysqli_query($conn, "
    SELECT * FROM jenis_sampah
");

/* proses setor sampah */

if(isset($_POST['setor'])){

    $id_sampah   = $_POST['id_sampah'];
    $total_berat = $_POST['total_berat'];
    $tanggal     = date('Y-m-d');

   /* ambil harga per kg */

    $ambilHarga = mysqli_query($conn, "
        SELECT harga_perkg
        FROM jenis_sampah
        WHERE id_sampah='$id_sampah'
    ");

    $dataHarga = mysqli_fetch_assoc($ambilHarga);

    $harga_perkg = $dataHarga['harga_perkg'];

    /* hitung total harga */

    $total_harga = $harga_perkg * $total_berat;

    /* insert ke database */

    $insert = mysqli_query($conn, "
        INSERT INTO setor_sampah
        (
            id_user,
            id_sampah,
            tanggal,
            total_berat,
            total_harga
        )
        VALUES
        (
            '$id_user',
            '$id_sampah',
            '$tanggal',
            '$total_berat',
            '$total_harga'
        )
    ");

    /* jika berhasil */

    if($insert){

        /* tambah saldo user */
        mysqli_query($conn, "
            UPDATE users
            SET saldo = saldo + '$total_harga'
            WHERE id_user='$id_user'
        ");

        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function(){

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Setor sampah berhasil!',
                    confirmButtonColor: '#198754'
                }).then(() => {
                    window.location='riwayat_transaksi.php';
                });

            });
        </script>
        ";

    }else{

        echo "
        <script>
            document.addEventListener('DOMContentLoaded', function(){

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Setor sampah gagal!',
                    confirmButtonColor: '#dc3545'
                });

            });
        </script>
        ";

    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Setor Sampah
    </title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <!-- Bootstrap Icon -->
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
        }

        .topbar p{
            color:rgba(255,255,255,0.85);
            margin:0;
        }

        .card-form{
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);
        }

        .btn-submit{
            background:#198754;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:12px;
            font-weight:600;
        }

        .btn-submit:hover{
            background:#157347;
        }

        .form-control,
        .form-select{
            padding:12px;
            border-radius:10px;
        }

        /* responsive */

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

        .card-form{

            padding:20px;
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
        Setor Sampah
    </h4>

    <p class="mb-0">
        Masukkan data sampah yang akan disetorkan
    </p>

</div>

    <div class="card-form">

        <h3 class="mb-4">
            Setor Sampah
        </h3>

        <form method="POST">

            <!-- JENIS SAMPAH -->
            <div class="mb-3">

                <label class="form-label">
                    Jenis Sampah
                </label>

                <select name="id_sampah"
                        id="id_sampah"
                        class="form-select"
                        required>

                    <option value="">
                        -- Pilih Jenis Sampah --
                    </option>

                    <?php while($row = mysqli_fetch_assoc($jenis)) { ?>

                        <option
                            value="<?= $row['id_sampah']; ?>"
                            data-harga="<?= $row['harga_perkg']; ?>">

                            <?= $row['nama_sampah']; ?>
                            - Rp <?= number_format($row['harga_perkg']); ?>/Kg

                        </option>

                    <?php } ?>

                </select>

            </div>

            <!-- BERAT -->
            <div class="mb-3">

                <label class="form-label">
                    Berat Sampah (Kg)
                </label>

                <input type="number"
                       step="0.1"
                       id="total_berat"
                       name="total_berat"
                       class="form-control"
                       placeholder="Masukkan berat sampah"
                       required>

            </div>

            <!-- TANGGAL -->
            <div class="mb-3">

                <label class="form-label">
                    Tanggal Setor
                </label>

                <input type="text"
                       class="form-control"
                       value="<?= date('d-m-Y'); ?>"
                       readonly>

            </div>

            <!-- TOTAL -->
            <div class="mb-4">

                <label class="form-label">
                    Total Harga
                </label>

                <input type="text"
                       id="total_harga_view"
                       class="form-control"
                       readonly>

            </div>

            <!-- BUTTON -->
            <button type="submit"
                    name="setor"
                    class="btn btn-submit">

                Setor Sampah

            </button>

        </form>

    </div>

</div>

<script>

    const jenisSampah = document.getElementById('id_sampah');
    const berat       = document.getElementById('total_berat');
    const totalView   = document.getElementById('total_harga_view');

    function hitungTotal(){

        let selectedOption = jenisSampah.options[jenisSampah.selectedIndex];

        let harga = selectedOption.getAttribute('data-harga');

        let totalBerat = berat.value;

        if(harga && totalBerat){

            let total = harga * totalBerat;

            totalView.value = "Rp " + total.toLocaleString('id-ID');

        }else{

            totalView.value = "";

        }

    }

    jenisSampah.addEventListener('change', hitungTotal);

    berat.addEventListener('input', hitungTotal);

</script>

</body>
</html>