
<?php

session_start();
include "koneksi.php";

/* cek login */
if(!isset($_SESSION['id_user'])){
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

/* proses ganti password */
if(isset($_POST['ganti'])){

    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi    = $_POST['konfirmasi'];

    /* Ambil password user */
    $user = mysqli_query($conn, "
        SELECT * FROM users
        WHERE id_user='$id_user'
    ");

    $data = mysqli_fetch_assoc($user);

    /* cek password lama */
    if($password_lama != $data['password']){

        echo "
        <script>
            alert('Password lama salah!');
        </script>
        ";

    }elseif($password_baru != $konfirmasi){

        echo "
        <script>
            alert('Konfirmasi password tidak cocok!');
        </script>
        ";

    }else{

        /* Update password baru */
        $update = mysqli_query($conn, "
            UPDATE users
            SET password='$password_baru'
            WHERE id_user='$id_user'
        ");

        if($update){

            echo "
            <script>

                alert('Password berhasil diganti');

                window.location='profil_user.php';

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

    <title>Ganti Password</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f5f5f5;
        }

        .card-box{
            max-width:500px;
            margin:50px auto;
            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);
        }

        .btn-save{
            background:#198754;
            color:white;
            border:none;
        }

    </style>

</head>
<body>

<div class="card-box">

    <h3 class="mb-4">
        Ganti Password
    </h3>

    <form method="POST">

        <div class="mb-3">

            <label>Password Lama</label>

            <input type="password"
                   name="password_lama"
                   class="form-control"
                   required>

        </div>

        <div class="mb-3">

            <label>Password Baru</label>

            <input type="password"
                   name="password_baru"
                   class="form-control"
                   required>

        </div>

        <div class="mb-4">

            <label>Konfirmasi Password</label>

            <input type="password"
                   name="konfirmasi"
                   class="form-control"
                   required>

        </div>

        <button type="submit"
                name="ganti"
                class="btn btn-save">

            Simpan Password

        </button>

    </form>

</div>

</body>
</html>
