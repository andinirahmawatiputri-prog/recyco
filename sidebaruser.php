<style>

    .sidebar{
        width:260px;
        min-height:100vh;
        background:linear-gradient(180deg,#9AB17A,#8CA36C);
        position:fixed;
        padding:10px 20px;
    }

    .logo{
        display:flex;
        justify-content:center;
        align-items:center;
        margin-bottom:-20px;
    }

    .logo img{
        width:220px;
    }

    .menu{
        margin-top:-10px;
    }

    .menu a{
        display:flex;
        align-items:center;
        gap:12px;
        text-decoration:none;
        color:white;
        padding:14px 16px;
        border-radius:12px;
        margin-bottom:10px;
    }
    .menu a{
        display:flex;
        align-items:center;
        gap:12px;
        text-decoration:none;
        color:#fff;
        padding:14px 16px;
        border-radius:14px;
        margin-bottom:10px;
        transition:all .3s ease;
    }

    .menu a:hover{
        background:rgba(255,255,255,0.18);
        color:#fff;
    }

    .menu a.active{
        background:rgba(255,255,255,0.25);
        color:#fff;
    }

    .menu-toggle{
        display:none;
    }

    .overlay{
        display:none;
    }

    @media (max-width:768px){

    .menu-toggle{
        display:flex !important;
        align-items:center;
        justify-content:center;

        position:absolute;
        top:15px;
        right:15px;

        width:50px;
        height:50px;

        border:none;
        border-radius:50%;

        background:#A9C37C;
        color:white;

        font-size:24px;
        z-index:99999;
    }

    .sidebar{
        left:-280px;
        top:0;

        width:260px;
        height:100vh;

        transition:.3s;
        z-index:9998;
    }

    .sidebar.active{
        left:0;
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

}

@media (max-width:768px){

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
}


</style>

<?php
$halaman = basename($_SERVER['PHP_SELF']);
?>

<button class="menu-toggle" onclick="toggleSidebar()">
    <i class="bi bi-list"></i>
</button>

<!-- Overlay -->
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">


    <div class="logo">
        <img src="assets/recyco.png">
    </div>

    <div class="menu">

        <a href="dashboard_user.php" class="<?= ($halaman=='dashboard_user.php') ? 'active' : ''; ?>">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <a href="setor_sampah.php" class="<?= ($halaman=='setor_sampah.php') ? 'active' : ''; ?>">
            <i class="bi bi-people"></i>
            Setor Sampah
        </a>

        <a href="riwayat_transaksi.php" class="<?= ($halaman=='riwayat_transaksi.php') ? 'active' : ''; ?>">
            <i class="bi bi-recycle"></i>
            Riwayat Transaksi
        </a>

        <a href="penarikan_saldo.php" class="<?= ($halaman=='penarikan_saldo.php') ? 'active' : ''; ?>">
            <i class="bi bi-file-earmark-text"></i>
            Penarikan Saldo
        </a>

        <a href="profil_user.php" class="<?= ($halaman=='profil_user.php') ? 'active' : ''; ?>">
            <i class="bi bi-gear"></i>
            Profil
        </a>

        <a href="logout.php">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>

    </div>

</div>
<script>
function toggleSidebar(){

    document.getElementById('sidebar')
        .classList.toggle('active');

    document.getElementById('overlay')
        .classList.toggle('active');
}
</script>