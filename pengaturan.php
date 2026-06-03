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

/* update pengaturan */

if(isset($_POST['simpan'])){

    $id_user = $_SESSION['id_user'];

    $username = $_POST['username'];
    $email = $_POST['email'];

    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];

    /* ambil data admin */
    $cek = mysqli_query($conn, "
        SELECT *
        FROM users
        WHERE id_user='$id_user'
    ");

    $data = mysqli_fetch_assoc($cek);

   /* cek password lama */
    if($password_lama == $data['password']){

        /* jika password baru diisi */
        if(!empty($password_baru)){

            mysqli_query($conn, "
                UPDATE users
                SET
                    username='$username',
                    email='$email',
                    password='$password_baru'
                WHERE id_user='$id_user'
            ");

        }else{

            /* JIKA PASSWORD BARU KOSONG */
            mysqli_query($conn, "
                UPDATE users
                SET
                    username='$username',
                    email='$email'
                WHERE id_user='$id_user'
            ");

        }

        echo "
        <script>

            alert('Pengaturan berhasil diupdate');

            window.location='pengaturan.php';

        </script>
        ";

    }else{

        echo "
        <script>

            alert('Password lama salah');

            window.location='pengaturan.php';

        </script>
        ";

    }

}

/* ambil data admin */
$id_user = $_SESSION['id_user'];

$query = mysqli_query($conn, "
    SELECT *
    FROM users
    WHERE id_user='$id_user'
");

$admin = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>
        Pengaturan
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

        /* SIDEBAR */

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

            padding:25px 30px;

            border-radius:20px;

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
            color:rgba(255,255,255,0.85) !important;
            font-size:16px;
            margin:0;
        }

        .admin-box{
            display:flex;
            align-items:center;
            gap:10px;
            color:white;
        }

        .admin-box i{
            font-size:28px;
            color:white;
        }

        .admin-box h6{
            margin:0;
            color:white;
            font-size:16px;
            font-weight:600;
        }

        .card-content{

            background:white;

            padding:30px;

            border-radius:20px;

            box-shadow:0 5px 15px rgba(0,0,0,0.05);

            max-width:700px;

        }

        .form-label{

            font-weight:500;

            margin-bottom:8px;

        }

        .form-control{

            padding:12px;

            border-radius:12px;

        }

        .btn-simpan{

            background:#198754;
            color:white;

            border:none;

            padding:12px 30px;

            border-radius:12px;

            font-weight:600;

        }

        .btn-simpan:hover{

            background:#157347;

        }
        .menu-toggle{
            display:none;
        }
        .mobile-top{
            display:none;
        }

            @media (max-width:768px){

            .admin-profile{
                display:block;

                position:fixed;
                top:15px;
                left:15px;

                z-index:1000;
            }

            .admin-profile i{
                font-size:32px;
                color:#1B4332;
            }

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

                z-index:99999;
                cursor:pointer;
            }
            .mobile-top{
                display:flex;
                justify-content:space-between;
                align-items:center;

                position:absolute;
                top:15px;
                left:15px;
                right:15px;

                z-index:1000;
            }
            .mobile-admin i{
                font-size:32px;
                color:#1B4332;
            }
            .sidebar{
                left:-280px;
                top:0;
                transition:.3s ease;
                z-index:10000;
            }

            .sidebar.active{
                left:0;
            }
            .sidebar.active ~ .admin-profile{
                display:none;
            }

            .admin-text{
                display:none;
            }

            .admin-profile i{
                font-size:28px;
            }

            .overlay{
                display:none;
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

            .top-header .admin-box{
                display:none;
            }
        }


    </style>

</head>
<body>

<!-- SIDEBAR -->

<?php include 'sidebaradmin.php'; ?>

<div class="mobile-top">

    <div class="mobile-admin">
        <i class="bi bi-person-circle"></i>
    </div>

</div>
<!-- CONTENT -->

<div class="content">

    <!-- TOP HEADER -->

    <div class="top-header">

        <div>

            <h3>
                Pengaturan Admin
            </h3>

            <p class="text-muted mb-0">
                Kelola akun admin Recyco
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

        <form method="POST">

            <!-- USERNAME -->

            <div class="mb-4">

                <label class="form-label">
                    Username
                </label>

                <input type="text"
                       name="username"
                       class="form-control"
                       value="<?= $admin['username']; ?>"
                       required>

            </div>

            <!-- EMAIL -->

            <div class="mb-4">

                <label class="form-label">
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="<?= $admin['email']; ?>"
                       required>

            </div>

            <!-- PASSWORD LAMA -->

            <div class="mb-4">

                <label class="form-label">
                    Password Lama
                </label>

                <input type="password"
                       name="password_lama"
                       class="form-control"
                       required>

            </div>

            <!-- PASSWORD BARU -->

            <div class="mb-4">

                <label class="form-label">
                    Password Baru
                </label>

                <input type="password"
                       name="password_baru"
                       class="form-control">

            </div>

            <!-- BUTTON -->

            <button type="submit"
                    name="simpan"
                    class="btn-simpan">

                Simpan Perubahan

            </button>

        </form>

    </div>

</div>

</body>
</html>