<?php
$halaman = basename($_SERVER['PHP_SELF']);
?>

<!-- Hamburger Menu -->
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

        <a href="dashboard_admin.php" class="<?= ($halaman=='dashboard_admin.php') ? 'active' : ''; ?>">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <a href="data_nasabah.php" class="<?= ($halaman=='data_nasabah.php') ? 'active' : ''; ?>">
            <i class="bi bi-people"></i>
            Data Nasabah
        </a>

        <a href="data_sampah.php" class="<?= ($halaman=='data_sampah.php') ? 'active' : ''; ?>">
            <i class="bi bi-recycle"></i>
            Data Sampah
        </a>

        <a href="laporan.php" class="<?= ($halaman=='laporan.php') ? 'active' : ''; ?>">
            <i class="bi bi-file-earmark-text"></i>
            Laporan
        </a>

        <a href="pengaturan.php" class="<?= ($halaman=='pengaturan.php') ? 'active' : ''; ?>">
            <i class="bi bi-gear"></i>
            Pengaturan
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