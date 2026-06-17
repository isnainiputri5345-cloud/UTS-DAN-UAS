<?php

session_start();
include "../config/koneksi.php";



if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* HAPUS PELANGGAN */

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    $koneksi->query("
    DELETE FROM pelanggan
    WHERE id_pelanggan='$id'
    ");

    echo "<script>
    alert('Pelanggan berhasil dihapus');
    location='pelanggan.php';
    </script>";
}

/* PENCARIAN */

$cari = "";

if(isset($_GET['cari'])){
    $cari = $_GET['cari'];
}

$query = "
SELECT *
FROM pelanggan
WHERE nama LIKE '%$cari%'
OR email LIKE '%$cari%'
ORDER BY id_pelanggan DESC
";

$data_pelanggan =
$koneksi->query($query);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Data Pelanggan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f5f6fa;
}

.content{
    margin-left:250px;
    padding:30px;
}

.card-table{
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
    text-align:center;
}

.search-box{
    width:300px;
}

.badge-active{
    background:#198754;
    color:white;
    padding:8px 12px;
    border-radius:20px;
}

.badge-nonactive{
    background:#dc3545;
    color:white;
    padding:8px 12px;
    border-radius:20px;
}

</style>

</head>

<body>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Data Pelanggan</h2>

<form method="GET">

<div class="input-group search-box">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari pelanggan..."
value="<?= $cari; ?>">

<button
class="btn btn-primary"
type="submit">

Cari

</button>

</div>

</form>

</div>

<div class="card-table">

<table class="table table-bordered table-hover">

<tr>

<th>No</th>
<th>Nama</th>
<th>Email</th>
<th>Telepon</th>
<th>Status</th>
<th>Aksi</th>

</tr>

<?php

$no = 1;

while($row =
$data_pelanggan->fetch_assoc()){

?>

<tr>

<td>
<?= $no++; ?>
</td>

<td>
<?= $row['nama']; ?>
</td>

<td>
<?= $row['email']; ?>
</td>

<td>
<?= $row['telepon']; ?>
</td>

<td>

<?php

if(!empty($row['email'])){

echo "
<span class='badge-active'>
Aktif
</span>
";

}else{

echo "
<span class='badge-nonactive'>
Non Aktif
</span>
";

}

?>

</td>

<td>

<a
href="detail_pelanggan.php?id=<?= $row['id_pelanggan']; ?>"
class="btn btn-info btn-sm">

👁️ Detail

</a>

<a
href="pelanggan.php?hapus=<?= $row['id_pelanggan']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus pelanggan ini?')">

🗑️ Hapus

</a>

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