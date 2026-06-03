
<?php
session_start();
include "koneksi.php";

/* proses register */

if(isset($_POST['register'])){

    $email     = $_POST['email'];
    $username  = $_POST['username'];
    $password  = $_POST['password'];
    $no_hp     = $_POST['no_hp'];
    $alamat    = $_POST['alamat'];
    $role      = $_POST['role'];

    /* /cek username atau email */

    $cek = mysqli_query($conn, "
        SELECT * FROM users
        WHERE username='$username'
        OR email='$email'
    ");

    if(mysqli_num_rows($cek) > 0){

        $error = "Username atau Email sudah digunakan!";

    }else{

       /* insert user */

        $query = mysqli_query($conn, "
            INSERT INTO users
            (
                email,
                username,
                password,
                no_hp,
                alamat,
                role,
                saldo
            )
            VALUES
            (
                '$email',
                '$username',
                '$password',
                '$no_hp',
                '$alamat',
                '$role',
                0
            )
        ");

        /* register berhasil */

        if($query){

            /* ambil id terakhir */
            $id_user = mysqli_insert_id($conn);

            /* buat session login */
            $_SESSION['id_user'] = $id_user;
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $role;

            /* redirect dashboard */
            if($role == 'admin'){

                header("Location: dashboard_admin.php");

            }else{

                header("Location: dashboard_user.php");

            }

            exit;

        }else{

            $error = "Registrasi gagal!";

        }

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
        Register Recyco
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

    <style>

        *{
            font-family:'Poppins', sans-serif;
        }

        body{
            background: linear-gradient(135deg, #F8F8F3, #EEF1E6);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .register-card{
            width:100%;
            max-width:450px;
            background:white;
            padding:40px 30px;
            border-radius:25px;
            box-shadow:0 10px 30px rgba(154,177,122,0.20);
        }

        .welcome-box{
            background:#5B7E3C;
            color:white;
            text-align:center;
            padding:25px;
            border-radius:18px;
            margin-bottom:30px;
        }

        .welcome-box h2{
            font-size:28px;
            font-weight:700;
            margin:0;
            line-height:1.4;
        }

        .input-group-text{
            background:#dddddd;
            border:none;
        }

        .form-control{
            background:#dddddd;
            border:none;
            padding:14px;
        }

        .form-control:focus{
            box-shadow:none;
            background:#dddddd;
        }

        textarea.form-control{
            resize:none;
        }

        .btn-register{
            background:#5B7E3C;
            color:white;
            padding:14px;
            border-radius:12px;
            font-weight:600;
            border:none;
            transition:0.3s;
        }

        .btn-register:hover{
            background:#222222;
            color:white;
        }

        .bottom-text{
            text-align:center;
            font-size:14px;
            margin-top:18px;
        }

        .bottom-text a{
            text-decoration:none;
            color:#198754;
            font-weight:500;
        }

        .alert{
            border-radius:12px;
        }

        @media (max-width:576px){

            .register-card{
                padding:30px 20px;
            }
            .welcome-box h2{
                font-size:22px;
            }

        }

    </style>

</head>
<body>

<div class="register-card">

    <!-- Welcome -->
    <div class="welcome-box">

        <h2>
            Daftar Akun <br>
            Bank Sampah
        </h2>

    </div>

    <!-- Alert -->
    <?php if(isset($error)) : ?>

        <div class="alert alert-danger">
            <?= $error; ?>
        </div>

    <?php endif; ?>

    <!-- FORM -->
    <form method="POST">

        <!-- Email -->
        <div class="input-group mb-3">

            <span class="input-group-text">
                <i class="bi bi-envelope"></i>
            </span>

            <input type="email"
                   class="form-control"
                   name="email"
                   placeholder="EMAIL"
                   required>

        </div>

        <!-- Username -->
        <div class="input-group mb-3">

            <span class="input-group-text">
                <i class="bi bi-person"></i>
            </span>

            <input type="text"
                   class="form-control"
                   name="username"
                   placeholder="USERNAME"
                   required>

        </div>

        <!-- Password -->
        <div class="input-group mb-3">

            <span class="input-group-text">
                <i class="bi bi-lock"></i>
            </span>

            <input type="password"
                   class="form-control"
                   name="password"
                   placeholder="PASSWORD"
                   required>

        </div>

        <!-- No HP -->
        <div class="input-group mb-3">

            <span class="input-group-text">
                <i class="bi bi-telephone"></i>
            </span>

            <input type="text"
                   class="form-control"
                   name="no_hp"
                   placeholder="NO HP"
                   required>

        </div>

        <!-- Alamat -->
        <div class="mb-3">

            <textarea
                class="form-control"
                name="alamat"
                rows="3"
                placeholder="ALAMAT"
                required></textarea>

        </div>

        <!-- Role -->
        <div class="input-group mb-3">

            <span class="input-group-text">
                <i class="bi bi-person-badge"></i>
            </span>

            <select
                class="form-control"
                name="role"
                required>

                <option value="">
                    PILIH ROLE
                </option>

                <option value="user">
                    User
                </option>

                <option value="admin">
                    Admin
                </option>

            </select>

        </div>

        <!-- Button -->
        <div class="d-grid mt-4">

            <button type="submit"
                    name="register"
                    class="btn btn-register">

                DAFTAR

            </button>

        </div>

    </form>

    <!-- Bottom -->
    <div class="bottom-text">

        Sudah punya akun?

        <a href="login.php">
            Login di sini
        </a>

    </div>

</div>

</body>
</html>

