<?php

session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* ==========================
   STATISTIK DASHBOARD
========================== */

$total_produk =
$koneksi->query(
"SELECT * FROM produk"
)->num_rows;

$total_pelanggan =
$koneksi->query(
"SELECT * FROM pelanggan"
)->num_rows;

$total_pesanan =
$koneksi->query(
"SELECT * FROM pesanan"
)->num_rows;

$pesanan_proses =
$koneksi->query(
"SELECT * FROM pesanan
WHERE status='Diproses'"
)->num_rows;

$pesanan_selesai =
$koneksi->query(
"SELECT * FROM pesanan
WHERE status='Selesai'"
)->num_rows;

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f6fa;
}

/* Sidebar */

.sidebar{
    width:250px;
    height:100vh;
    background:#4facfe;
    position:fixed;
    top:0;
    left:0;
}

.sidebar h3{
    color:white;
    text-align:center;
    padding:25px 0;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px 25px;
    font-weight:bold;
}

.sidebar a:hover{
    background:white;
    color:#4facfe;
}

/* Content */

.content{
    margin-left:250px;
    padding:30px;
}

.card-info{
    background:white;
    border-radius:15px;
    padding:20px;
    text-align:center;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
    margin-bottom:20px;
}

.card-info h5{
    color:#666;
}

.card-info h2{
    color:#4facfe;
    font-weight:bold;
    margin-top:10px;
}

.card-table{
    background:white;
    border-radius:15px;
    padding:20px;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
}

.table th{
    background:#4facfe;
    color:white;
}

.badge-menunggu{
    background:red;
    color:white;
    padding:6px 10px;
    border-radius:5px;
}

.badge-proses{
    background:orange;
    color:white;
    padding:6px 10px;
    border-radius:5px;
}

.badge-selesai{
    background:green;
    color:white;
    padding:6px 10px;
    border-radius:5px;
}

</style>

</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

<h3>ERLISNA CELL</h3>

<a href="dashboard.php">
🏠 Dashboard
</a>

<a href="produk.php">
📦 Produk
</a>

<a href="pelanggan.php">
👥 Pelanggan
</a>

<a href="pesanan.php">
🛒 Pesanan
</a>

<a href="pembayaran.php">
💳 Pembayaran
</a>

<a href="laporan.php">
📈 Laporan
</a>

<a href="../logout.php" class="btn btn-danger">
🚪 Logout
</a>

</div>

<!-- CONTENT -->

<div class="content">

<h2 class="mb-4">
Selamat Datang,
<?= $_SESSION['nama_admin']; ?>
</h2>

<!-- KARTU STATISTIK -->

<div class="row">

<div class="col-md-2">

<div class="card-info">

<h5>Produk</h5>

<h2>
<?= $total_produk; ?>
</h2>

</div>

</div>

<div class="col-md-2">

<div class="card-info">

<h5>Pesanan</h5>

<h2>
<?= $total_pesanan; ?>
</h2>

</div>

</div>

<div class="col-md-2">

<div class="card-info">

<h5>Diproses</h5>

<h2>
<?= $pesanan_proses; ?>
</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-info">

<h5>Selesai</h5>

<h2>
<?= $pesanan_selesai; ?>
</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-info">

<h5>Pelanggan</h5>

<h2>
<?= $total_pelanggan; ?>
</h2>

</div>

</div>

</div>

<!-- PESANAN TERBARU -->

<div class="card-table mt-4">

<h3 class="mb-4">
Pesanan Terbaru
</h3>

<table class="table table-bordered table-hover">

<tr>

<th>No</th>

<th>ID Pesanan</th>

<th>Nama Pelanggan</th>

<th>Tanggal</th>

<th>Total</th>

<th>Status</th>

</tr>

<?php

$no = 1;

$ambil = $koneksi->query("
SELECT pesanan.*,
       pelanggan.nama
FROM pesanan
JOIN pelanggan
ON pesanan.id_pelanggan = pelanggan.id_pelanggan
ORDER BY pesanan.id_pesanan DESC
LIMIT 10
");

while($data = $ambil->fetch_assoc()){

?>

<tr>

<td>
<?= $no++; ?>
</td>

<td>
#<?= $data['id_pesanan']; ?>
</td>

<td>
<?= $data['nama']; ?>
</td>

<td>
<?= $data['tanggal']; ?>
</td>

<td>
Rp <?= number_format($data['total']); ?>
</td>

<td>

<?php

if($data['status']=="Menunggu Pembayaran"){

echo "<span class='badge-menunggu'>
Menunggu
</span>";

}elseif($data['status']=="Diproses"){

echo "<span class='badge-proses'>
Diproses
</span>";

}else{

echo "<span class='badge-selesai'>
Selesai
</span>";

}

?>

</td>

</tr>

<?php
}
?>

</table>

</div>

</div>

</body>
</html>