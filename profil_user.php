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

$data = mysqli_fetch_assoc($user);
/* hapus foto profil */

if(isset($_POST['hapus_foto'])){

    if(!empty($data['foto_profil'])){

        $path = "uploads/" . $data['foto_profil'];

        if(file_exists($path)){
            unlink($path);
        }

        mysqli_query($conn,"
            UPDATE users
            SET foto_profil=''
            WHERE id_user='$id_user'
        ");
    }

    echo "
    <script>
        alert('Foto profil berhasil dihapus');
        window.location='profil_user.php';
    </script>
    ";
    exit;
}

/* update profil */

if(isset($_POST['simpan'])){

    $username = $_POST['username'];
    $email    = $_POST['email'];
    $no_hp    = $_POST['no_hp'];
    $alamat   = $_POST['alamat'];

    /* upload foto */

    $foto = isset($data['foto_profil']) ? $data['foto_profil'] : '';

    if($_FILES['foto_profil']['name'] != ''){

    $namaFile = $_FILES['foto_profil']['name'];
    $tmp      = $_FILES['foto_profil']['tmp_name'];

    $foto = time().'_'.$namaFile;

    move_uploaded_file($tmp, "uploads/".$foto);

}

    /* update database */

    $update = mysqli_query($conn, "
        UPDATE users
        SET
            username='$username',
            email='$email',
            no_hp='$no_hp',
            alamat='$alamat',
            foto_profil='$foto'
        WHERE id_user='$id_user'
    ");

    if($update){

        echo "
        <script>

            alert('Profil berhasil diperbarui');

            window.location='profil_user.php';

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
        Profil User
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

        /* sidebar */
        .content{

            margin-left:280px;
            padding:30px;

        }

        .card-profile{

            background:white;
            padding:30px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.05);

        }

        .profile-img{

            width:180px;
            height:180px;
            border-radius:50%;
            object-fit:cover;
            border:5px solid #198754;
            background:#fff;

        }

        .form-control{

            padding:12px;
            border-radius:10px;

        }

        .btn-save{

            background:#198754;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:10px;
            font-weight:600;

        }

        .btn-save:hover{

            background:#157347;

        }

        .btn-password{

            background:#ffc107;
            color:black;
            border:none;
            padding:12px 20px;
            border-radius:10px;
            font-weight:600;

        }

        .btn-password:hover{

            background:#e0a800;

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

        /* repsponsive */

        @media(max-width:768px){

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

            .card-profile{
                padding:20px;
            }

            .profile-img{
                width:120px;
                height:120px;
            }

            .btn-save,
            .btn-password
            .btn-danger{
                width:100%;
                margin-bottom:10px;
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
        Profil Saya
    </h4>

    <p class="mb-0">
        Kelola informasi akun dan data pribadi Anda
    </p>

</div>

    <div class="card-profile">

        <form method="POST"
              enctype="multipart/form-data">

            <div class="row align-items-center">

                <!-- FOTO PROFIL -->
                <div class="col-12 col-lg-4 text-center mb-4 mb-lg-0">

                    <?php if(!empty($data['foto_profil'])) { ?>

                        <img 
                            src="uploads/<?= $data['foto_profil']; ?>"
                            class="profile-img"
                            onerror="this.src='https://cdn-icons-png.flaticon.com/512/149/149071.png'">

                    <?php } else { ?>

                        <img 
                            src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
                            class="profile-img">

                    <?php } ?>

                    <input type="file"
                           name="foto_profil"
                           class="form-control mt-3">

                           <?php if(!empty($data['foto_profil'])) { ?>

                            <button
                                type="submit"
                                name="hapus_foto"
                                class="btn btn-danger mt-2 w-100"
                                onclick="return confirm('Yakin ingin menghapus foto profil?')">

                                Hapus Foto Profil

                            </button>

                        <?php } ?>

                </div>

                <!-- DATA USER -->
                <div class="col-12 col-lg-8">

                    <!-- Username -->
                    <div class="mb-3">

                        <label class="form-label">
                            Username
                        </label>

                        <input type="text"
                               name="username"
                               class="form-control"
                               value="<?= $data['username']; ?>"
                               required>

                    </div>

                    <!-- Email -->
                    <div class="mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= $data['email']; ?>">

                    </div>

                    <!-- No HP -->
                    <div class="mb-3">

                        <label class="form-label">
                            No HP
                        </label>

                        <input type="text"
                               name="no_hp"
                               class="form-control"
                               value="<?= $data['no_hp']; ?>">

                    </div>

                    <!-- Alamat -->
                    <div class="mb-4">

                        <label class="form-label">
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            class="form-control"
                            rows="3"><?= $data['alamat']; ?></textarea>

                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                            name="simpan"
                            class="btn btn-save">

                            Simpan Perubahan

                    </button>

                    <a href="ganti_password.php"
                       class="btn btn-password">

                        Ganti Password

                    </a>

                </div>

            </div>

        </form>

    </div>

</div>

</body>
</html>