<?php

session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* UPDATE STATUS */

if(isset($_POST['update_status'])){

    $id_pesanan = $_POST['id_pesanan'];
    $status     = $_POST['status'];

    $koneksi->query("
    UPDATE pesanan
    SET status='$status'
    WHERE id_pesanan='$id_pesanan'
    ");

    echo "<script>
    alert('Status berhasil diubah');
    location='pesanan.php';
    </script>";
}

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Data Pesanan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f6fa;
}

.container-custom{
    padding:30px;
}

.card-custom{
    background:white;
    padding:20px;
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

<div class="container-custom">

<h2 class="mb-4">Data Pesanan Pelanggan</h2>

<div class="card-custom">

<table class="table table-bordered table-hover">

<tr>

<th>ID</th>
<th>Pelanggan</th>
<th>Tanggal</th>
<th>Detail Pesanan</th>
<th>Total</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php

$pesanan = $koneksi->query("

SELECT pesanan.*,
pelanggan.nama

FROM pesanan

JOIN pelanggan
ON pesanan.id_pelanggan=
pelanggan.id_pelanggan

ORDER BY pesanan.id_pesanan DESC

");

while($row = $pesanan->fetch_assoc()){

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

<?php

$detail = $koneksi->query("

SELECT detail_pesanan.*,
produk.nama_produk

FROM detail_pesanan

JOIN produk
ON detail_pesanan.id_produk=
produk.id_produk

WHERE detail_pesanan.id_pesanan=
'".$row['id_pesanan']."'

");

while($d = $detail->fetch_assoc()){

echo "
<b>".$d['nama_produk']."</b>
<br>
Jumlah : ".$d['jumlah']."
<br>
Subtotal : Rp ".number_format($d['subtotal'])."
<hr>
";

}

?>

</td>

<td>

Rp <?= number_format($row['total']); ?>

</td>

<td>

<?php

if($row['status']=="Menunggu Pembayaran"){

echo "
<span class='badge badge-menunggu'>
Menunggu Pembayaran
</span>";
}

elseif($row['status']=="Diproses"){

echo "
<span class='badge badge-proses'>
Diproses
</span>";
}

elseif($row['status']=="Selesai"){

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

<td>

<form method="POST">

<input
type="hidden"
name="id_pesanan"
value="<?= $row['id_pesanan']; ?>">

<select
name="status"
class="form-select mb-2">

<option
<?= $row['status']=="Menunggu Pembayaran" ? "selected" : ""; ?>>
Menunggu Pembayaran
</option>

<option
<?= $row['status']=="Diproses" ? "selected" : ""; ?>>
Diproses
</option>

<option
<?= $row['status']=="Selesai" ? "selected" : ""; ?>>
Selesai
</option>

<option
<?= $row['status']=="Batal" ? "selected" : ""; ?>>
Batal
</option>

</select>

<button
type="submit"
name="update_status"
class="btn btn-primary btn-sm w-100">

Update

</button>

</form>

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