<?php
session_start();
include "config/koneksi.php";

/* FILTER KATEGORI */

$where = "";

if(isset($_GET['kategori'])){

    $kategori = $_GET['kategori'];

    $where = "WHERE kategori.nama_kategori='$kategori'";
}

$query = mysqli_query($koneksi,"
SELECT *
FROM produk
JOIN kategori
ON produk.id_kategori = kategori.id_kategori
$where
ORDER BY produk.id_produk DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Produk - Erlisna Cell</title>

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

/* NAVBAR */

.navbar{
    background:#4facfe;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:15px 40px;
}

.logo{
    color:white;
    font-size:24px;
    font-weight:bold;
}

.menu{
    display:flex;
    align-items:center;
}

.menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-weight:bold;
}

.menu a:hover{
    color:yellow;
}

/* DROPDOWN */

.dropdown{
    position:relative;
    display:inline-block;
    margin-left:20px;
}

.dropbtn{
    background:#4facfe;
    color:white;
    border:none;
    font-weight:bold;
    cursor:pointer;
    font-size:16px;
}

.dropdown-content{
    display:none;
    position:absolute;
    background:white;
    min-width:200px;
    box-shadow:0 5px 15px rgba(0,0,0,.2);
    border-radius:8px;
    z-index:100;
}

.dropdown-content a{
    color:black;
    display:block;
    padding:12px;
    text-decoration:none;
    margin:0;
}

.dropdown-content a:hover{
    background:#f1f1f1;
    color:#4facfe;
}

.dropdown:hover .dropdown-content{
    display:block;
}

/* JUDUL */

.judul{
    text-align:center;
    margin:40px 0;
}

.judul h1{
    color:#333;
}

/* PRODUK */

.container{
    width:90%;
    margin:auto;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    margin-bottom:50px;
}

.card{
    background:white;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
    overflow:hidden;
    text-align:center;
}

.card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

.card-body{
    padding:20px;
}

.card h3{
    margin-bottom:10px;
}

.kategori{
    color:#666;
    margin-bottom:10px;
}

.harga{
    color:#4facfe;
    font-size:22px;
    font-weight:bold;
    margin-bottom:10px;
}

.stok{
    color:#555;
    margin-bottom:15px;
}

.btn{
    display:inline-block;
    background:#4facfe;
    color:white;
    text-decoration:none;
    padding:10px 20px;
    border-radius:8px;
}

.btn:hover{
    background:#00c6fb;
}

/* FOOTER */

.footer{
    background:#333;
    color:white;
    text-align:center;
    padding:20px;
    margin-top:50px;
}

</style>

</head>
<body>

<!-- NAVBAR -->

<div class="navbar">

<div class="logo">
ERLISNA CELL
</div>

<div class="menu">

<a href="index.php">
Beranda
</a>

<div class="dropdown">

<button class="dropbtn">
Produk ▼
</button>

<div class="dropdown-content">

<a href="produk.php">
Semua Produk
</a>

<a href="produk.php?kategori=Pulsa">
Pulsa
</a>

<a href="produk.php?kategori=Paket Internet">
Paket Internet
</a>

<a href="produk.php?kategori=Token Listrik">
Token Listrik
</a>

</div>

</div>

<a href="keranjang.php">
Keranjang
</a>

<a href="riwayat.php">
Riwayat
</a>

<?php
if(isset($_SESSION['pelanggan'])){
?>

<a href="logout.php">
Logout
</a>

<?php
}else{
?>

<a href="login.php">
Login
</a>

<?php
}
?>

</div>

</div>

<!-- JUDUL -->

<div class="judul">

<h1>Daftar Produk</h1>

<p>
Pilih Produk Pulsa, Paket Internet, dan Token Listrik
</p>

</div>

<!-- PRODUK -->

<div class="container">

<div class="grid">

<?php
while($row = mysqli_fetch_assoc($query)){
?>

<div class="card">

<?php
if(!empty($row['gambar'])){
?>

<img src="uploads/<?php echo $row['gambar']; ?>">

<?php
}else{
?>

<img src="https://via.placeholder.com/300x180">

<?php
}
?>

<div class="card-body">

<h3>
<?php echo $row['nama_produk']; ?>
</h3>

<p class="kategori">
<?php echo $row['nama_kategori']; ?>
</p>

<p class="harga">
Rp <?php echo number_format($row['harga'],0,',','.'); ?>
</p>

<p class="stok">
Stok : <?php echo $row['stok']; ?>
</p>

<a href="beli.php?id=<?php echo $row['id_produk']; ?>" class="btn">
Tambah ke Keranjang
</a>

</div>

</div>

<?php
}
?>

</div>

</div>

<!-- FOOTER -->

<div class="footer">

<h3>ERLISNA CELL</h3>

<p>
Website Penjualan Pulsa, Paket Internet dan Token Listrik
</p>

<p>
Copyright © 2026
</p>

</div>

</body>
</html>