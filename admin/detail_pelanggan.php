<?php

session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

/* DATA PELANGGAN */

$pelanggan = $koneksi->query("
SELECT *
FROM pelanggan
WHERE id_pelanggan='$id'
");

$data = $pelanggan->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Detail Pelanggan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f6fa;
}

.card-custom{
    border-radius:15px;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
}

.badge-menunggu{
    background:orange;
    color:white;
}

.badge-proses{
    background:#0d6efd;
    color:white;
}

.badge-selesai{
    background:#198754;
    color:white;
}

.badge-batal{
    background:#dc3545;
    color:white;
}

</style>

</head>

<body>

<div class="container mt-5">

<a href="pelanggan.php"
class="btn btn-secondary mb-3">

← Kembali

</a>

<!-- DATA PELANGGAN -->

<div class="card card-custom mb-4">

<div class="card-header bg-primary text-white">

<h4>Data Pelanggan</h4>

</div>

<div class="card-body">

<table class="table">

<tr>
<td width="200"><b>Nama</b></td>
<td><?= $data['nama']; ?></td>
</tr>

<tr>
<td><b>Email</b></td>
<td><?= $data['email']; ?></td>
</tr>

<tr>
<td><b>Telepon</b></td>
<td><?= $data['telepon']; ?></td>
</tr>

<tr>
<td><b>Alamat</b></td>
<td><?= $data['alamat']; ?></td>
</tr>

<tr>
<td><b>Status Akun</b></td>
<td>

<span class="badge bg-success">
Aktif
</span>

</td>
</tr>

</table>

</div>

</div>

<!-- RIWAYAT PESANAN -->

<div class="card card-custom">

<div class="card-header bg-success text-white">

<h4>Riwayat Pesanan</h4>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th>ID Pesanan</th>
<th>Tanggal</th>
<th>Produk</th>
<th>Total</th>
<th>Status</th>

</tr>

<?php

$pesanan = $koneksi->query("

SELECT *

FROM pesanan

WHERE id_pelanggan='$id'

ORDER BY id_pesanan DESC

");

while($p = $pesanan->fetch_assoc()){

?>

<tr>

<td>
#<?= $p['id_pesanan']; ?>
</td>

<td>
<?= $p['tanggal']; ?>
</td>

<td>

<?php

$detail = $koneksi->query("

SELECT produk.nama_produk

FROM detail_pesanan

JOIN produk

ON detail_pesanan.id_produk=
produk.id_produk

WHERE detail_pesanan.id_pesanan=
'".$p['id_pesanan']."'

");

while($d = $detail->fetch_assoc()){

echo "• ".$d['nama_produk']."<br>";

}

?>

</td>

<td>

Rp <?= number_format($p['total']); ?>

</td>

<td>

<?php

if($p['status']=="Menunggu Pembayaran"){

echo "
<span class='badge badge-menunggu'>
Menunggu Pembayaran
</span>";
}

elseif($p['status']=="Diproses"){

echo "
<span class='badge badge-proses'>
Diproses
</span>";
}

elseif($p['status']=="Selesai"){

echo "
<span class='badge badge-selesai'>
Selesai
</span>";
}

else{

echo "
<span class='badge badge-batal'>
Batal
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

</div>

</body>
</html>