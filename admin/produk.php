<?php

session_start();
include "../config/koneksi.php";

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

/* ======================
   TAMBAH PRODUK
====================== */

if(isset($_POST['tambah'])){

    $nama       = $_POST['nama_produk'];
    $kategori   = $_POST['id_kategori'];
    $harga      = $_POST['harga'];
    $stok       = $_POST['stok'];
    $deskripsi  = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp    = $_FILES['gambar']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../uploads/".$gambar
    );

    $koneksi->query("
    INSERT INTO produk
    (
    id_kategori,
    nama_produk,
    harga,
    stok,
    gambar,
    deskripsi
    )
    VALUES
    (
    '$kategori',
    '$nama',
    '$harga',
    '$stok',
    '$gambar',
    '$deskripsi'
    )
    ");

    echo "<script>
    alert('Produk berhasil ditambahkan');
    location='produk.php';
    </script>";
}

/* ======================
   HAPUS PRODUK
====================== */

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    $koneksi->query("
    DELETE FROM produk
    WHERE id_produk='$id'
    ");

    echo "<script>
    alert('Produk berhasil dihapus');
    location='produk.php';
    </script>";
}

/* ======================
   UPDATE PRODUK
====================== */

if(isset($_POST['update'])){

    $id         = $_POST['id_produk'];
    $nama       = $_POST['nama_produk'];
    $kategori   = $_POST['id_kategori'];
    $harga      = $_POST['harga'];
    $stok       = $_POST['stok'];
    $deskripsi  = $_POST['deskripsi'];

    if($_FILES['gambar']['name']!=""){

        $gambar =
        $_FILES['gambar']['name'];

        $tmp =
        $_FILES['gambar']['tmp_name'];

        move_uploaded_file(
            $tmp,
            "../uploads/".$gambar
        );

        $koneksi->query("
        UPDATE produk SET

        id_kategori='$kategori',
        nama_produk='$nama',
        harga='$harga',
        stok='$stok',
        gambar='$gambar',
        deskripsi='$deskripsi'

        WHERE id_produk='$id'
        ");

    }else{

        $koneksi->query("
        UPDATE produk SET

        id_kategori='$kategori',
        nama_produk='$nama',
        harga='$harga',
        stok='$stok',
        deskripsi='$deskripsi'

        WHERE id_produk='$id'
        ");

    }

    echo "<script>
    alert('Produk berhasil diupdate');
    location='produk.php';
    </script>";
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Kelola Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f5f6fa;">

<div class="container mt-5">

<h2 class="mb-4">
Kelola Produk
</h2>

<!-- FORM TAMBAH -->

<div class="card p-4 mb-4">

<h4>Tambah Produk</h4>

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6">

<label>Kategori</label>

<select
name="id_kategori"
class="form-control"
required>

<?php

$kategori =
$koneksi->query("
SELECT * FROM kategori
");

while($k = $kategori->fetch_assoc()){

?>

<option value="<?= $k['id_kategori']; ?>">

<?= $k['nama_kategori']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-6">

<label>Nama Produk</label>

<input
type="text"
name="nama_produk"
class="form-control"
required>

</div>

</div>

<br>

<div class="row">

<div class="col-md-4">

<label>Harga</label>

<input
type="number"
name="harga"
class="form-control"
required>

</div>

<div class="col-md-4">

<label>Stok</label>

<input
type="number"
name="stok"
class="form-control"
required>

</div>

<div class="col-md-4">

<label>Gambar</label>

<input
type="file"
name="gambar"
class="form-control"
required>

</div>

</div>

<br>

<label>Deskripsi</label>

<textarea
name="deskripsi"
class="form-control">
</textarea>

<br>

<button
type="submit"
name="tambah"
class="btn btn-primary">

Tambah Produk

</button>

</form>

</div>

<!-- TABEL PRODUK -->

<div class="card p-4">

<h4>Data Produk</h4>

<table class="table table-bordered">

<tr>

<th>ID</th>

<th>Gambar</th>

<th>Nama</th>

<th>Harga</th>

<th>Stok</th>

<th>Aksi</th>

</tr>

<?php

$ambil =
$koneksi->query("
SELECT *
FROM produk
");

while($data =
$ambil->fetch_assoc()){

?>

<tr>

<td>
<?= $data['id_produk']; ?>
</td>

<td>

<img
src="../uploads/<?= $data['gambar']; ?>"
width="70">

</td>

<td>
<?= $data['nama_produk']; ?>
</td>

<td>

Rp
<?= number_format(
$data['harga']
); ?>

</td>

<td>
<?= $data['stok']; ?>
</td>

<td>

<a
href="produk.php?edit=<?= $data['id_produk']; ?>"
class="btn btn-warning btn-sm">

Edit

</a>

<a
href="produk.php?hapus=<?= $data['id_produk']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Hapus produk?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<?php

if(isset($_GET['edit'])){

$id = $_GET['edit'];

$edit =
$koneksi->query("
SELECT * FROM produk
WHERE id_produk='$id'
");

$row =
$edit->fetch_assoc();

?>

<div class="card p-4 mt-4">

<h4>Edit Produk</h4>

<form
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="id_produk"
value="<?= $row['id_produk']; ?>">

<input
type="text"
name="nama_produk"
value="<?= $row['nama_produk']; ?>"
class="form-control mb-2">

<input
type="number"
name="harga"
value="<?= $row['harga']; ?>"
class="form-control mb-2">

<input
type="number"
name="stok"
value="<?= $row['stok']; ?>"
class="form-control mb-2">

<input
type="file"
name="gambar"
class="form-control mb-2">

<textarea
name="deskripsi"
class="form-control mb-2"><?= $row['deskripsi']; ?></textarea>

<input
type="hidden"
name="id_kategori"
value="<?= $row['id_kategori']; ?>">

<button
type="submit"
name="update"
class="btn btn-success">

Update Produk

</button>

</form>

</div>

<?php } ?>

</div>

</body>
</html>