<?php

session_start();
include "config/koneksi.php";

if(!isset($_SESSION['pelanggan'])){

    echo "<script>
    alert('Silakan Login');
    window.location='login.php';
    </script>";

    exit;
}

$id_pelanggan = $_SESSION['pelanggan'];

$total = 0;

foreach($_SESSION['keranjang'] as $id_produk => $jumlah){

    $ambil = $koneksi->query(
        "SELECT * FROM produk
        WHERE id_produk='$id_produk'"
    );

    $data = $ambil->fetch_assoc();

    $subtotal =
    $data['harga'] * $jumlah;

    $total += $subtotal;
}

/* SIMPAN PESANAN */

$koneksi->query(

"INSERT INTO pesanan
(
id_pelanggan,
tanggal,
total,
status
)

VALUES

(
'$id_pelanggan',
NOW(),
'$total',
'Menunggu Pembayaran'
)"

);

$id_pesanan =
$koneksi->insert_id;

/* SIMPAN DETAIL */

foreach($_SESSION['keranjang'] as $id_produk => $jumlah){

    $ambil = $koneksi->query(
        "SELECT * FROM produk
        WHERE id_produk='$id_produk'"
    );

    $data = $ambil->fetch_assoc();

    $subtotal =
    $data['harga'] * $jumlah;

    $koneksi->query(

    "INSERT INTO detail_pesanan
    (
    id_pesanan,
    id_produk,
    jumlah,
    subtotal
    )

    VALUES

    (
    '$id_pesanan',
    '$id_produk',
    '$jumlah',
    '$subtotal'
    )"

    );
}

/* HAPUS KERANJANG */

unset($_SESSION['keranjang']);

?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout Berhasil</title>

<style>

body{
font-family:Arial;
background:#f5f6fa;
text-align:center;
padding-top:100px;
}

.card{
width:500px;
margin:auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 3px 10px rgba(0,0,0,.2);
}

.btn{
background:#4facfe;
color:white;
padding:10px 20px;
text-decoration:none;
border-radius:5px;
}

</style>

</head>

<body>

<div class="card">

<h2>Checkout Berhasil</h2>

<p>

Nomor Pesanan :

<b>

<?= $id_pesanan; ?>

</b>

</p>

<p>

Silakan lakukan pembayaran.

</p>

<br>

<a
class="btn"
href="pembayaran.php?id=<?= $id_pesanan; ?>">

Bayar Sekarang

</a>

</div>

</body>
</html>