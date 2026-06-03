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

/* ambil id */

$id = $_GET['id'];

/* hapus data */

mysqli_query($conn, "
    DELETE FROM users
    WHERE id_user='$id'
");

/* redirect */

echo "

<script>

    alert('Data nasabah berhasil dihapus');

    window.location='data_nasabah.php';

</script>

";

?>