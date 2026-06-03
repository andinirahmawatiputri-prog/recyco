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

/* cek id */

if(!isset($_GET['id'])){
    header("Location: data_nasabah.php");
    exit;
}

$id = $_GET['id'];

/* query data */

$query = mysqli_query($conn, "
    SELECT *
    FROM users
    WHERE id_user='$id'
");

$data = mysqli_fetch_assoc($query);

/* update data */

if(isset($_POST['update'])){

    $username = htmlspecialchars($_POST['username']);
    $email    = htmlspecialchars($_POST['email']);
    $no_hp    = htmlspecialchars($_POST['no_hp']);
    $alamat   = htmlspecialchars($_POST['alamat']);

    mysqli_query($conn, "
        UPDATE users
        SET
            username='$username',
            email='$email',
            no_hp='$no_hp',
            alamat='$alamat'
        WHERE id_user='$id'
    ");

    echo "

    <script>

        alert('Data nasabah berhasil diperbarui');

        window.location='data_nasabah.php';

    </script>

    ";

}

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Nasabah</title>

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

        }

        .container-form{

            max-width:700px;

            margin:50px auto;

            background:white;

            padding:35px;

            border-radius:25px;

            box-shadow:0 5px 15px rgba(0,0,0,0.05);

        }

        .title{

            margin-bottom:30px;

        }

        .title h3{

            font-weight:700;

            margin-bottom:8px;

        }

        .title p{

            color:#777;

        }

        .form-label{

            font-weight:500;

            margin-bottom:8px;

        }

        .form-control{

            border-radius:14px;

            padding:12px 15px;

            border:1px solid #ddd;

        }

        .form-control:focus{

            border-color:#198754;

            box-shadow:0 0 0 0.15rem rgba(25,135,84,0.15);

        }

        textarea{

            resize:none;

        }

        .btn-action{

            display:flex;

            justify-content:flex-end;

            gap:15px;

            margin-top:30px;

        }

        .btn-kembali{

            background:#e9ecef;

            color:#333;

            border:none;

            padding:12px 22px;

            border-radius:14px;

            text-decoration:none;

            transition:0.3s;

        }

        .btn-kembali:hover{

            background:#dfe3e6;

            color:#333;

        }

        .btn-update{

            background:#198754;

            color:white;

            border:none;

            padding:12px 22px;

            border-radius:14px;

            transition:0.3s;

        }

        .btn-update:hover{

            background:#157347;

        }

    </style>

</head>
<body>

<div class="container-form">

    <!-- TITLE -->
    <div class="title">

        <h3>
            Edit Nasabah
        </h3>

        <p>
            Perbarui data nasabah Recyco
        </p>

    </div>

    <!-- FORM -->
    <form method="POST">

        <!-- USERNAME -->
        <div class="mb-3">

            <label class="form-label">
                Nama Nasabah
            </label>

            <input type="text"
                   name="username"
                   class="form-control"
                   value="<?= $data['username']; ?>"
                   required>

        </div>

        <!-- EMAIL -->
        <div class="mb-3">

            <label class="form-label">
                Email
            </label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="<?= $data['email']; ?>"
                   required>

        </div>

        <!-- NO HP -->
        <div class="mb-3">

            <label class="form-label">
                No HP
            </label>

            <input type="text"
                   name="no_hp"
                   class="form-control"
                   value="<?= $data['no_hp']; ?>"
                   required>

        </div>

        <!-- ALAMAT -->
        <div class="mb-3">

            <label class="form-label">
                Alamat
            </label>

            <textarea name="alamat"
                      class="form-control"
                      rows="4"
                      required><?= $data['alamat']; ?></textarea>

        </div>

        <!-- BUTTON -->
        <div class="btn-action">

            <a href="data_nasabah.php"
               class="btn-kembali">

                Kembali

            </a>

            <button type="submit"
                    name="update"
                    class="btn-update">

                Simpan Perubahan

            </button>

        </div>

    </form>

</div>

</body>
</html>