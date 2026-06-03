<?php
session_start();
include "koneksi.php";

if(isset($_POST['login'])){

    $useremail = $_POST['useremail'];
    $password  = $_POST['password'];

    $query = mysqli_query($conn, "
        SELECT * FROM users
        WHERE username='$useremail'
        OR email='$useremail'
    ");

    $data = mysqli_fetch_assoc($query);

    if($data){

        if($password == $data['password']){

            $_SESSION['id_user'] = $data['id_user'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role'] = $data['role'];

            if($data['role'] == 'admin'){

                header("Location: dashboard_admin.php");

            }else{

                header("Location: dashboard_user.php");

            }
            exit;

        }else{
            $error = "Password salah!";
        }

    }else{
        $error = "Username / Email tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Recyco</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

    <style>

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background:#C2D099 ;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .logo{

            display:flex;
            justify-content:center;
            align-items:center;
            margin-bottom:-5px;

        }

        .logo img{

            width:220px;
            display:block;

        }

        .login-card{

            width: 100%;
            max-width: 420px;
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            padding: 40px 30px;
            border-radius: 28px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.12);

        }

        .welcome-box{

            background: #5B7E3C;
            color: white;
            text-align: center;
            padding: 25px;
            border-radius: 20px;
            margin-bottom: 35px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);

        }

        .welcome-box h2{

            font-size: 30px;
            font-weight: 700;
            margin: 0;
            line-height: 1.4;

        }

        .input-group{

            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
            border-radius: 14px;
            overflow: hidden;

        }

        .input-group-text{

            background: #C3CC9B;
            border: none;
            color: #4d5c39;

        }

        .form-control{

            background: #f8f9f4;
            border: none;
            padding: 14px;

        }

        .form-control:focus{

            box-shadow: none;
            background: #f8f9f4;

        }

        .btn-login{

            background: #5B7E3C;
            color: white;
            padding: 14px;
            border-radius: 14px;
            font-weight: 600;
            border: none;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);

        }

        .btn-login:hover{

            transform: translateY(-2px);
            background: linear-gradient(135deg, #89a066, #708557);

        }

        .bottom-text{

            text-align: center;
            font-size: 14px;
            margin-top: 18px;
            color: #555;

        }

        .bottom-text a{

            text-decoration: none;
            color: #6f8453;
            font-weight: 600;

        }

        .bottom-text a:hover{

            color: #4d5c39;

        }

        .alert{

            border-radius: 14px;

        }

        /* RESPONSIVE */

        .logo img{
            width:220px;
        }

        @media (max-width:576px){
            .logo img{
                width:140px;
            }
        }

    </style>

</head>
<body>

<div class="login-card">

    <!-- LOGO -->
    <div class="logo">

        <img src="assets/recyco.png">

    </div>

    <div class="welcome-box">
        <h2>Selamat Datang <br> di Bank Sampah</h2>
    </div>

    <?php if(isset($error)) : ?>
        <div class="alert alert-danger">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <!-- Username / Email -->
        <div class="input-group mb-4">

            <span class="input-group-text">
                <i class="bi bi-person"></i>
            </span>

            <input type="text"
                   class="form-control"
                   name="useremail"
                   placeholder="USERNAME"
                   required>

        </div>

        <!-- Password -->
        <div class="input-group mb-4">

            <span class="input-group-text">
                <i class="bi bi-lock"></i>
            </span>

            <input type="password"
                   class="form-control"
                   name="password"
                   placeholder="PASSWORD"
                   required>

        </div>

        <!-- Button -->
        <div class="d-grid mt-4">
            <button type="submit"
                    name="login"
                    class="btn btn-login">
                LOGIN
            </button>
        </div>

    </form>

    <div class="bottom-text">
        Belum punya akun?
        <a href="register.php">Daftar di sini</a>
    </div>

    <div class="bottom-text">
        <a href="#">Lupa password?</a>
    </div>

</div>

</body>
</html>