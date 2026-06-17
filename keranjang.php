<?php

session_start();
include "config/koneksi.php";

/* ==========================
   TAMBAH JUMLAH PRODUK
========================== */

if(isset($_GET['tambah'])){

    $id = $_GET['tambah'];

    $_SESSION['keranjang'][$id]++;

    header("Location: keranjang.php");
    exit;
}

/* ==========================
   KURANG JUMLAH PRODUK
========================== */

if(isset($_GET['kurang'])){

    $id = $_GET['kurang'];

    $_SESSION['keranjang'][$id]--;

    if($_SESSION['keranjang'][$id] <= 0){

        unset($_SESSION['keranjang'][$id]);

    }

    header("Location: keranjang.php");
    exit;
}

/* ==========================
   HAPUS PRODUK
========================== */

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    unset($_SESSION['keranjang'][$id]);

    header("Location: keranjang.php");
    exit;
}

/* ==========================
   CEK KERANJANG KOSONG
========================== */

if(empty($_SESSION['keranjang'])){

    echo "
    <script>
        alert('Keranjang masih kosong');
        window.location='produk.php';
    </script>
    ";

    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Keranjang Belanja</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:#f5f6fa;
}

.navbar{
    background:#4facfe;
    padding:15px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{
    color:white;
    font-size:24px;
    font-weight:bold;
}

.menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-weight:bold;
}

.container{
    width:90%;
    margin:30px auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,.2);
}

h2{
    margin-bottom:20px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#4facfe;
    color:white;
    padding:12px;
}

table td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}

.btn-plus{
    background:green;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
}

.btn-minus{
    background:orange;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
}

.btn-hapus{
    background:red;
    color:white;
    padding:8px 12px;
    text-decoration:none;
    border-radius:5px;
}

.btn-belanja{
    display:inline-block;
    margin-top:20px;
    padding:12px 20px;
    background:#4facfe;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

.btn-checkout{
    display:inline-block;
    margin-top:20px;
    padding:12px 20px;
    background:green;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

.total{
    margin-top:20px;
    font-size:22px;
    font-weight:bold;
    color:green;
}

</style>

</head>

<body>

<div class="navbar">

<div class="logo">
ERLISNA CELL
</div>

<div class="menu">

<a href="index.php">Beranda</a>
<a href="produk.php">Produk</a>
<a href="logout.php">Logout</a>

</div>

</div>

<div class="container">

<div class="card">

<h2>Keranjang Belanja</h2>

<table>

<tr>
<th>No</th>
<th>Produk</th>
<th>Harga</th>
<th>Jumlah</th>
<th>Kontrol</th>
<th>Subtotal</th>
<th>Aksi</th>
</tr>

<?php

$no = 1;
$total = 0;

foreach($_SESSION['keranjang'] as $id_produk => $jumlah){

    $sql = "SELECT * FROM produk
            WHERE id_produk='$id_produk'";

    $result = $koneksi->query($sql);

    $data = $result->fetch_assoc();

    $subtotal = $data['harga'] * $jumlah;

    $total += $subtotal;

?>

<tr>

<td><?= $no++; ?></td>

<td>
<?= $data['nama_produk']; ?>
</td>

<td>
Rp <?= number_format($data['harga']); ?>
</td>

<td>
<?= $jumlah; ?>
</td>

<td>

<a
class="btn-plus"
href="keranjang.php?tambah=<?= $id_produk; ?>">
+
</a>

<a
class="btn-minus"
href="keranjang.php?kurang=<?= $id_produk; ?>">
-
</a>

</td>

<td>
Rp <?= number_format($subtotal); ?>
</td>

<td>

<a
class="btn-hapus"
href="keranjang.php?hapus=<?= $id_produk; ?>"
onclick="return confirm('Hapus produk ini?')">

Hapus

</a>

</td>

</tr>

<?php
}
?>

</table>

<div class="total">

Total Belanja :
Rp <?= number_format($total); ?>

</div>

<a
href="produk.php"
class="btn-belanja">

Tambah Belanja

</a>

<a
href="checkout.php"
class="btn-checkout">

Checkout

</a>

</div>

</div>

</body>
</html>