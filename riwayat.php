<?php

session_start();
include "config/koneksi.php";

if(!isset($_SESSION['pelanggan'])){

    header("Location: login.php");
    exit;
}

$id_pelanggan =
$_SESSION['pelanggan'];

?>

<!DOCTYPE html>
<html>
<head>

<title>Riwayat Pesanan</title>

<style>

body{
font-family:Arial;
background:#f5f6fa;
}

.container{
width:90%;
margin:auto;
padding:30px;
}

.card{
background:white;
padding:20px;
border-radius:10px;
}

table{
width:100%;
border-collapse:collapse;
}

th{
background:#4facfe;
color:white;
padding:10px;
}

td{
padding:10px;
border-bottom:1px solid #ddd;
text-align:center;
}

</style>

</head>

<body>

<div class="container">

<div class="card">

<h2>Riwayat Pesanan</h2>

<table>

<tr>

<th>No Pesanan</th>
<th>Tanggal</th>
<th>Total</th>
<th>Status</th>
<th>Pembayaran</th>

</tr>

<?php

$ambil =
$koneksi->query(

"SELECT *
FROM pesanan
WHERE id_pelanggan='$id_pelanggan'
ORDER BY id_pesanan DESC"

);

while(
$data =
$ambil->fetch_assoc()
){

?>

<tr>

<td>

<?= $data['id_pesanan']; ?>

</td>

<td>

<?= $data['tanggal']; ?>

</td>

<td>

Rp
<?= number_format(
$data['total']
); ?>

</td>

<td>

<?= $data['status']; ?>

</td>

<td>

<?php

if(
$data['status']
==
'Menunggu Pembayaran'
){
?>

<a href="pembayaran.php?id=<?= $data['id_pesanan']; ?>">

Bayar

</a>

<?php
}else{
echo "Sudah Dibayar";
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