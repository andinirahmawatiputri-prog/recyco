
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Recyco - Bank Sampah Digital</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

:root{
    --primary:#9AB17A;
    --secondary:#C3CC9B;
    --dark:#5E6D4D;
    --light:#F5F7EF;
}

*{
    font-family:'Poppins',sans-serif;
    scroll-behavior:smooth;
}

body{
    background:#f5f5f5;
    padding-top:90px;
}

/* NAVBAR */

.navbar{

    background:white;
    padding:5px 40px;
    position:absolute;
    top:0;
    left:0;
    width:100%;
    z-index:9999;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);

}

.logo-navbar{
    width:120px;
    height:auto;
    object-fit:contain;
    display:block;

}

.navbar .container{
    max-width:1200px;
}
.nav-link{
    font-weight:500;
    margin-left:15px;
}

.btn-login{
    background:var(--primary);
    color:white;
    text-decoration:none;
    padding:10px 22px;
    border-radius:12px;
    font-weight:600;
}

.btn-login:hover{
    background:var(--dark);
    color:white;
}

/* HERO */

.hero{

    min-height:90vh;
    display:flex;
    align-items:center;
    padding:40px 0;

}

.hero h1{
    font-size:60px;
    font-weight:700;
}

.hero h1 span{
    color:var(--primary);
}

.hero p{
    color:#666;
    margin:25px 0;
    font-size:18px;
}

.hero-img{
    width:100%;
    max-width:700px;
    display:block;
    margin:auto;
}

.btn-hero{
    background:var(--primary);
    color:white;
    text-decoration:none;
    padding:14px 28px;
    border-radius:12px;
    margin-right:10px;
    font-weight:600;
}

.btn-hero:hover{
    background:var(--dark);
    color:white;
}

.btn-outline-custom{
    border:2px solid var(--primary);
    color:var(--primary);
    text-decoration:none;
    padding:14px 28px;
    border-radius:12px;
    font-weight:600;
}

.btn-outline-custom:hover{
    background:var(--primary);
    color:white;
}

/* STATISTIK */

.stats-box i{
    font-size:40px;
    color:#9AB17A;
    margin-bottom:10px;
}

.stats-box{
    text-align:center;
}

.stats-box h2{
    color:var(--primary);
    font-size:45px;
    font-weight:700;
}

/* SECTION */

.section-title{
    text-align:center;
    margin-bottom:60px;
}

.section-title h2{
    color:var(--primary);
    font-weight:700;
}

/* FITUR */

.fitur{
    padding:100px 0;
}

.fitur-card{
    background:white;
    padding:30px;
    border-radius:25px;
    text-align:center;
    height:100%;
    transition:.3s;
    box-shadow:0 5px 20px rgba(0,0,0,.05);
}

.fitur-card:hover{
    transform:translateY(-10px);
}

.fitur-icon{
    width:90px;
    height:90px;
    background:var(--secondary);
    border-radius:50%;
    margin:auto;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:40px;
    color:var(--dark);
    margin-bottom:20px;
}

/* CARA KERJA */

.cara{
    padding:100px 0;
}

.step-box{
    background:white;
    border-radius:20px;
    padding:30px;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,.05);
}

.step-number{
    width:70px;
    height:70px;
    background:var(--primary);
    color:white;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    margin-bottom:20px;
    font-size:30px;
    font-weight:bold;
}

/* ABOUT */

.about{
    padding:100px 0;
}

.about img{
    width:65%;
}

/* CTA */

.cta{
    padding:100px 0;
}

.cta-box{
    background:
    linear-gradient(
    135deg,
    var(--primary),
    var(--dark));

    color:white;
    text-align:center;
    padding:70px;
    border-radius:30px;
}

.cta-box h2{
    font-weight:700;
}

/* FOOTER */

footer{
    background:var(--dark);
    color:white;
    text-align:center;
    padding:25px;
}

/* MOBILE */

@media(max-width:768px){

    .hero{
        text-align:center;
        padding-top:100px;
    }

    .hero h1{
        font-size:40px;
    }

    .logo-navbar{
        width:180px;
    }

    .about h2{
        text-align:center;
        font-size:28px;
    }

    .about p{
        text-align:center;
        font-size:15px;
        line-height:1.8;
        padding:0 20px;
    }

    .btn-hero,
    .btn-outline-custom{

        display:inline-block;
        padding:12px 18px;
        font-size:15px;
        margin-top:10px;
    }
}

</style>
</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="assets/recyco.png" class="logo-navbar">
        </a>

        <button class="navbar-toggler"type="button"data-bs-toggle="collapse"data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto align-items-center">

            <li class="nav-item">
                <a href="#home" class="nav-link">Home</a>
            </li>

            <li class="nav-item">
                <a href="#fitur" class="nav-link">Fitur</a>
            </li>

            <li class="nav-item">
                <a href="#about" class="nav-link">Tentang</a>
            </li>

            <li class="nav-item ms-3">
                <a href="login.php" class="btn-login">
                    Login
                </a>
            </li>

            </ul>

                </div>

            <div>

    </nav>

<!-- HERO -->

<section class="hero" id="home">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<h1>
Kelola Sampah Menjadi
<span>Saldo Digital</span>
</h1>

<p>
    Recyco membantu masyarakat mengelola sampah
    secara modern, mudah, dan menghasilkan
    keuntungan melalui sistem bank sampah digital.
</p>

<a href="register.php" class="btn-hero">
    Mulai Sekarang
</a>

<a href="#fitur" class="btn-outline-custom">
    Lihat Fitur
</a>

</div>

<div class="col-lg-6 text-center">

<img src="assets/landing-page.png" class="hero-img">

</div>

</div>

</div>

</section>

<!-- STATISTIK -->

<section class="stats">

<div class="container">

<div class="row">

<div class="col-md-3">
<div class="stats-box">
    <i class="bi bi-people-fill"></i>
    <h2> 500+</h2>
    <p>Nasabah Aktif</p>
</div>
</div>

<div class="col-md-3">
<div class="stats-box">
    <i class="bi bi-recycle"></i>
    <h2>10 Ton</h2>
    <p>Sampah Terkelola</p>
</div>
</div>

<div class="col-md-3">
<div class="stats-box">
    <i class="bi bi-currency-dollar"></i>
    <h2>25 Juta</h2>
    <p>Saldo Tersalurkan</p>
</div>
</div>

<div class="col-md-3">
<div class="stats-box">
    <i class="bi bi-phone"></i>
    <h2>100%</h2>
    <p>Digital</p>
</div>
</div>

</div>

</div>

</section>

<!-- FITUR -->

<section class="fitur" id="fitur">

<div class="container">

<div class="section-title">

<h2>Fitur Recyco</h2>

<p>
Fitur unggulan aplikasi bank sampah digital
</p>

</div>

<div class="row g-4">

<div class="col-lg-4">

<div class="fitur-card">

<div class="fitur-icon">
<i class="bi bi-recycle"></i>
</div>

<h4>Setor Sampah</h4>

<p>
Setor sampah dengan mudah sesuai jenis dan berat.
</p>

</div>

</div>

<div class="col-lg-4">

<div class="fitur-card">

<div class="fitur-icon">
<i class="bi bi-wallet2"></i>
</div>

<h4>Saldo Digital</h4>

<p>
Saldo hasil penjualan sampah langsung masuk akun.
</p>

</div>

</div>

<div class="col-lg-4">

<div class="fitur-card">

<div class="fitur-icon">
<i class="bi bi-clock-history"></i>
</div>

<h4>Riwayat Transaksi</h4>

<p>
Pantau seluruh transaksi setor dan penarikan.
</p>

</div>

</div>

</div>

</div>

</section>

<!-- CARA KERJA -->

<section class="cara">

<div class="container">

<div class="section-title">
<h2>Cara Kerja</h2>
</div>

<div class="row g-4">

<div class="col-md-4">

<div class="step-box">

<div class="step-number">1</div>

<h4>Daftar</h4>

<p>Buat akun Recyco terlebih dahulu.</p>

</div>

</div>

<div class="col-md-4">

<div class="step-box">

<div class="step-number">2</div>

<h4>Setor Sampah</h4>

<p>Pilih jenis sampah dan masukkan beratnya.</p>

</div>

</div>

<div class="col-md-4">

<div class="step-box">

<div class="step-number">3</div>

<h4>Dapatkan Saldo</h4>

<p>Saldo otomatis masuk ke akun pengguna.</p>

</div>

</div>

</div>

</div>

</section>

<!-- ABOUT -->

<section class="about" id="about">

<div class="container">

<div class="row align-items-center">

<div class="col-lg-6">

<img src="assets/recycle.png" class="hero-img">

</div>

<div class="col-lg-6">

<h2 class="fw-bold mb-4">
Tentang Recyco
</h2>

<p>
Recyco adalah platform bank sampah digital
yang membantu masyarakat mengelola sampah
menjadi lebih bernilai.
</p>

<p>
Melalui sistem digital, pengguna dapat
melakukan setor sampah, melihat saldo,
riwayat transaksi, hingga melakukan
penarikan saldo dengan mudah.
</p>

</div>

</div>

</div>

</section>

<!-- CTA -->

<section class="cta">

<div class="container">

<div class="cta-box">

<h2>
Mari Bergabung Bersama Recyco
</h2>

<p class="mb-4">
Jadikan lingkungan lebih bersih dan
dapatkan manfaat ekonominya.
</p>

<a href="register.php"
class="btn btn-light">

Daftar Sekarang

</a>

</div>

</div>

</section>

<!-- FOOTER -->

<footer>

<p class="mb-0">
© 2026 Recyco - Bank Sampah Digital
</p>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

