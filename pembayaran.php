<?php

session_start();
include "config/koneksi.php";

$id_pesanan = $_GET['id'];

if(isset($_POST['kirim'])){

    $nama_pengirim =
    $_POST['nama_pengirim'];

    $bank =
    $_POST['bank'];

    $jumlah =
    $_POST['jumlah'];

    $tanggal =
    date("Y-m-d");

    $nama_file =
    $_FILES['bukti']['name'];

    $tmp =
    $_FILES['bukti']['tmp_name'];

    move_uploaded_file(
    $tmp,
    "uploads/".$nama_file
    );

    $koneksi->query(

    "INSERT INTO pembayaran
    (
    id_pesanan,
    tanggal_bayar,
    nama_pengirim,
    bank,
    jumlah,
    bukti
    )

    VALUES

    (
    '$id_pesanan',
    '$tanggal',
    '$nama_pengirim',
    '$bank',
    '$jumlah',
    '$nama_file'
    )"

    );

    echo "<script>

    alert('Pembayaran berhasil dikirim');

    window.location='riwayat.php';

    </script>";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Pembayaran</title>

<style>

body{
font-family:Arial;
background:#f5f6fa;
}

.form{
width:500px;
margin:30px auto;
background:white;
padding:20px;
border-radius:10px;
}

input{
width:100%;
padding:10px;
margin-bottom:10px;
}

button{
background:green;
color:white;
padding:10px;
border:none;
width:100%;
}

</style>

</head>

<body>

<div class="form">

<h2>Pembayaran Pesanan</h2>

<form method="POST" enctype="multipart/form-data">

<input
type="text"
name="nama_pengirim"
placeholder="Nama Pengirim"
required>

<input
type="text"
name="bank"
placeholder="Bank"
required>

<input
type="number"
name="jumlah"
placeholder="Nominal Transfer"
required>

<input
type="file"
name="bukti"
required>

<button
type="submit"
name="kirim">

Kirim Pembayaran

</button>

</form>

</div>

</body>
</html>