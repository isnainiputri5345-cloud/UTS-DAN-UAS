<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Erlisna Cell</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    background:#f5f6fa;
}

/* Navbar */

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

.menu a{
    color:white;
    text-decoration:none;
    margin-left:20px;
    font-weight:bold;
}

.menu a:hover{
    color:yellow;
}

/* Hero */

.hero{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:60px;
    background:white;
}

.hero-text{
    width:50%;
}

.hero-text h1{
    font-size:42px;
    margin-bottom:20px;
}

.hero-text p{
    font-size:18px;
    color:#555;
    margin-bottom:20px;
}

.btn{
    display:inline-block;
    padding:12px 25px;
    background:#4facfe;
    color:white;
    text-decoration:none;
    border-radius:8px;
}

.btn:hover{
    background:#00c6fb;
}

.hero-image{
    width:40%;
}

.hero-image img{
    width:100%;
}

/* Produk */

.section{
    padding:50px;
}

.section h2{
    text-align:center;
    margin-bottom:30px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:20px;
}

.card{
    background:white;
    border-radius:10px;
    box-shadow:0 3px 10px rgba(0,0,0,0.2);
    padding:20px;
    text-align:center;
}

.card img{
    width:80px;
    margin-bottom:15px;
}

.card h3{
    margin-bottom:10px;
}

.card p{
    color:#666;
}

/* Footer */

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

<div class="Logo">
ERLISNA CELL
</div>

<div class="menu">

<a href="index.php">Beranda</a>
<a href="produk.php">Produk</a>
<a href="tentang.php">Tentang Kami</a>

<?php
if(isset($_SESSION['pelanggan'])){
?>

<a href="#">
Halo, <?php echo $_SESSION['nama_pelanggan']; ?>
</a>

<a href="produk.php">
Produk
</a>

<a href="keranjang.php">
Keranjang
</a>

<a href="riwayat.php">
Riwayat
</a>

<a href="logout.php" class="btn btn-danger">
    Logout
</a>

<?php
}else{
?>

<a href="login.php">
Login
</a>

<a href="register.php">
Register
</a>

<a href="admin/login.php">Admin</a>

<?php
}
?>

</div>

</div>

<!-- HERO -->

<div class="hero">

<div class="hero-text">

<h1>
Konter Pulsa & Kuota Online
</h1>

<p>
Melayani pembelian Pulsa,
Kuota Internet,
Voucher Data,
dan Paket Operator
dengan harga terjangkau.
</p>

<a href="produk.php" class="btn">
Lihat Produk
</a>

</div>

<div class="hero-image">

<img src="assets/erlisna cell.png">

</div>

</div>

<!-- PRODUK POPULER -->

<div class="section">

<h2>Produk Populer</h2>

<div class="grid">

<div class="card">

<img src="assets/telkom.jpg">

<h3>Telkomsel</h3>

<p>Pulsa & Kuota</p>

</div>

<div class="card">

<img src="assets/xl.jpg">

<h3>XL</h3>

<p>Pulsa & Kuota</p>

</div>

<div class="card">

<img src="assets/im3.jpg">

<h3>Im3</h3>

<p>Pulsa & Kuota</p>

</div>

<div class="card">

<img src="assets/axis.jpg">

<h3>Axis</h3>

<p>Pulsa & Kuota</p>

</div>

</div>

</div>

<!-- FOOTER -->

<div class="footer">

<h3>ERLISNA CELL</h3>

<p>
Website Penjualan Pulsa dan Kuota Online
</p>

<p>
Copyright © 2026
</p>

</div>

</body>
</html>