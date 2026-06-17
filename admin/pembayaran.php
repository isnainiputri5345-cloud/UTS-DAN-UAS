<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* ======================
   TERIMA PEMBAYARAN
====================== */

if(isset($_GET['terima'])){

    $id_pembayaran = $_GET['terima'];

    $ambil = $koneksi->query("
    SELECT * FROM pembayaran
    WHERE id_pembayaran='$id_pembayaran'
    ");

    $data = $ambil->fetch_assoc();

    $koneksi->query("
    UPDATE pembayaran
    SET status_pembayaran='Diterima'
    WHERE id_pembayaran='$id_pembayaran'
    ");

    $koneksi->query("
    UPDATE pesanan
    SET status='Diproses'
    WHERE id_pesanan='".$data['id_pesanan']."'
    ");

    echo "
    <script>
    alert('Pembayaran diterima');
    location='pembayaran.php';
    </script>";
}

/* ======================
   TOLAK PEMBAYARAN
====================== */

if(isset($_GET['tolak'])){

    $id_pembayaran = $_GET['tolak'];

    $ambil = $koneksi->query("
    SELECT * FROM pembayaran
    WHERE id_pembayaran='$id_pembayaran'
    ");

    $data = $ambil->fetch_assoc();

    $koneksi->query("
    UPDATE pembayaran
    SET status_pembayaran='Ditolak'
    WHERE id_pembayaran='$id_pembayaran'
    ");

    $koneksi->query("
    UPDATE pesanan
    SET status='Batal'
    WHERE id_pesanan='".$data['id_pesanan']."'
    ");

    echo "
    <script>
    alert('Pembayaran ditolak');
    location='pembayaran.php';
    </script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Konfirmasi Pembayaran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f6fa;
}

.container-box{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 10px rgba(0,0,0,.15);
}

.table th{
    background:#4facfe;
    color:white;
    text-align:center;
}

.table td{
    vertical-align:middle;
}

.img-bukti{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:10px;
    border:1px solid #ddd;
}

</style>
</head>

<body>

<div class="container mt-5">

<h2 class="mb-4">
Data Pembayaran Pelanggan
</h2>

<div class="container-box">

<table class="table table-bordered table-hover">

<tr>
    <th>ID Bayar</th>
    <th>Pelanggan</th>
    <th>Detail Pesanan</th>
    <th>Total</th>
    <th>Pengirim</th>
    <th>Bank</th>
    <th>Bukti Transfer</th>
    <th>Status Pesanan</th>
    <th>Status Pembayaran</th>
    <th>Aksi</th>
</tr>

<?php

$query = $koneksi->query("

SELECT
pembayaran.*,
pesanan.total,
pesanan.status,
pelanggan.nama

FROM pembayaran

JOIN pesanan
ON pembayaran.id_pesanan = pesanan.id_pesanan

JOIN pelanggan
ON pesanan.id_pelanggan = pelanggan.id_pelanggan

ORDER BY pembayaran.id_pembayaran DESC

");

while($row = $query->fetch_assoc()){

?>

<tr>

<td>
#<?= $row['id_pembayaran']; ?>
</td>

<td>
<?= $row['nama']; ?>
</td>

<td>

<b>Pesanan #<?= $row['id_pesanan']; ?></b>
<hr>

<?php

$detail = $koneksi->query("

SELECT
detail_pesanan.*,
produk.nama_produk

FROM detail_pesanan

JOIN produk
ON detail_pesanan.id_produk = produk.id_produk

WHERE detail_pesanan.id_pesanan='".$row['id_pesanan']."'

");

while($d = $detail->fetch_assoc()){

?>

<b><?= $d['nama_produk']; ?></b>
<br>

Jumlah : <?= $d['jumlah']; ?>
<br>

Subtotal :
Rp <?= number_format($d['subtotal']); ?>

<hr>

<?php } ?>

</td>

<td>
Rp <?= number_format($row['total']); ?>
</td>

<td>
<?= $row['nama_pengirim']; ?>
</td>

<td>
<?= $row['bank']; ?>
</td>

<td>

<a href="../uploads/<?= $row['bukti']; ?>" target="_blank">

<img
src="../uploads/<?= $row['bukti']; ?>"
class="img-bukti">

</a>

</td>

<!-- STATUS PESANAN -->

<td>

<?php

if($row['status']=="Menunggu Pembayaran"){

echo "
<span class='badge bg-warning'>
Menunggu Pembayaran
</span>";

}elseif($row['status']=="Diproses"){

echo "
<span class='badge bg-primary'>
Diproses
</span>";

}elseif($row['status']=="Selesai"){

echo "
<span class='badge bg-success'>
Selesai
</span>";

}else{

echo "
<span class='badge bg-danger'>
Batal
</span>";

}

?>

</td>

<!-- STATUS PEMBAYARAN -->

<td>

<?php

if($row['status_pembayaran']=="Menunggu Verifikasi"){

echo "
<span class='badge bg-warning'>
Menunggu Verifikasi
</span>";

}elseif($row['status_pembayaran']=="Diterima"){

echo "
<span class='badge bg-success'>
Pembayaran Diterima
</span>";

}else{

echo "
<span class='badge bg-danger'>
Pembayaran Ditolak
</span>";

}

?>

</td>

<!-- AKSI -->

<td>

<a
href="pembayaran.php?terima=<?= $row['id_pembayaran']; ?>"
class="btn btn-success btn-sm mb-2"
onclick="return confirm('Terima pembayaran ini?')">

✔ Terima

</a>

<br>

<a
href="pembayaran.php?tolak=<?= $row['id_pembayaran']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Tolak pembayaran ini?')">

✖ Tolak

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>