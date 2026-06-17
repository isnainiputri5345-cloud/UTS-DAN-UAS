<?php
session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* =========================
   RINGKASAN DATA
========================= */

$total_transaksi = mysqli_num_rows(
    mysqli_query($koneksi,"
    SELECT * FROM pesanan
    WHERE status='Selesai'
")
);

$data_total = mysqli_query($koneksi,"
SELECT SUM(total) as total_penjualan
FROM pesanan
WHERE status='Selesai'
");

$total_penjualan = mysqli_fetch_assoc($data_total);

$total_pelanggan = mysqli_num_rows(
    mysqli_query($koneksi,"
    SELECT * FROM pelanggan
")
);

/* =========================
   GRAFIK PENJUALAN
========================= */

$grafik = mysqli_query($koneksi,"
SELECT
MONTH(tanggal) as bulan,
SUM(total) as total
FROM pesanan
WHERE status='Selesai'
GROUP BY MONTH(tanggal)
ORDER BY MONTH(tanggal)
");

$bulan = [];
$total = [];

while($g = mysqli_fetch_assoc($grafik)){

    $nama_bulan = [
        1=>"Jan",2=>"Feb",3=>"Mar",
        4=>"Apr",5=>"Mei",6=>"Jun",
        7=>"Jul",8=>"Ags",9=>"Sep",
        10=>"Okt",11=>"Nov",12=>"Des"
    ];

    $bulan[] = $nama_bulan[$g['bulan']];
    $total[] = $g['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Laporan Penjualan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

body{
    background:#f5f6fa;
    font-family:Arial, sans-serif;
}

.container{
    width:95%;
    margin:auto;
    margin-top:30px;
}

h1{
    font-weight:bold;
    margin-bottom:30px;
}

.card-box{
    background:white;
    border-radius:15px;
    padding:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.statistik{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
    margin-bottom:30px;
}

.box{
    background:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.box h2{
    color:#4facfe;
    font-size:35px;
    margin-top:10px;
}

.chart-box{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:30px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

.table-box{
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

table{
    width:100%;
}

thead{
    background:#4facfe;
    color:white;
}

</style>

</head>
<body>

<div class="container">

<h1>Laporan Penjualan</h1>

<!-- Statistik -->

<div class="statistik">

<div class="box">
<h5>Total Transaksi</h5>
<h2><?= $total_transaksi ?></h2>
</div>

<div class="box">
<h5>Total Penjualan</h5>
<h2>
Rp <?= number_format($total_penjualan['total_penjualan'] ?? 0,0,',','.') ?>
</h2>
</div>

<div class="box">
<h5>Total Pelanggan</h5>
<h2><?= $total_pelanggan ?></h2>
</div>

</div>

<!-- Grafik -->

<div class="chart-box">

<h4 class="mb-4">
Grafik Penjualan
</h4>

<canvas id="grafikPenjualan"></canvas>

</div>

<!-- Tabel Laporan -->

<div class="table-box">

<h4 class="mb-3">
Data Penjualan Selesai
</h4>

<table class="table table-bordered table-hover">

<thead>
<tr>
<th>ID Pesanan</th>
<th>Pelanggan</th>
<th>Tanggal</th>
<th>Total</th>
<th>Status</th>
</tr>
</thead>

<tbody>

<?php

$query = mysqli_query($koneksi,"
SELECT *
FROM pesanan
JOIN pelanggan
ON pesanan.id_pelanggan = pelanggan.id_pelanggan
WHERE pesanan.status='Selesai'
ORDER BY pesanan.id_pesanan DESC
");

while($row = mysqli_fetch_assoc($query)){
?>

<tr>

<td>
#<?= $row['id_pesanan']; ?>
</td>

<td>
<?= $row['nama']; ?>
</td>

<td>
<?= $row['tanggal']; ?>
</td>

<td>
Rp <?= number_format($row['total'],0,',','.'); ?>
</td>

<td>
<span class="badge bg-success">
<?= $row['status']; ?>
</span>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<script>

const ctx =
document.getElementById('grafikPenjualan');

new Chart(ctx, {

type: 'bar',

data: {

labels: <?= json_encode($bulan); ?>,

datasets: [{

label: 'Penjualan',

data: <?= json_encode($total); ?>,

borderWidth: 1

}]
},

options: {

responsive: true,

scales: {
y: {
beginAtZero: true
}
}

}

});

</script>

</body>
</html>