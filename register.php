<?php

session_start();
include "config/koneksi.php";

$pesan = "";

if(isset($_POST['register'])){

    $nama      = mysqli_real_escape_string($koneksi,$_POST['nama']);
    $email     = mysqli_real_escape_string($koneksi,$_POST['email']);
    $password  = $_POST['password'];
    $telepon   = mysqli_real_escape_string($koneksi,$_POST['telepon']);
    $alamat    = mysqli_real_escape_string($koneksi,$_POST['alamat']);

    // Cek email sudah terdaftar atau belum
    $cek = $koneksi->query(
        "SELECT * FROM pelanggan
         WHERE email='$email'"
    );

    if($cek->num_rows > 0){

        $pesan = "<div class='error'>
                    Email sudah terdaftar!
                  </div>";

    }else{

        $password_hash =
        password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO pelanggan
        (
            nama,
            email,
            password,
            telepon,
            alamat
        )

        VALUES

        (
            '$nama',
            '$email',
            '$password_hash',
            '$telepon',
            '$alamat'
        )";

        if($koneksi->query($sql)){

            $pesan = "<div class='success'>
                        Registrasi Berhasil!
                        Silakan Login.
                      </div>";

        }else{

            $pesan = "<div class='error'>
                        Registrasi Gagal!
                      </div>";
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Registrasi Pelanggan</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:linear-gradient(
    to right,
    #4facfe,
    #00f2fe
    );
}

.container{

    width:450px;
    margin:40px auto;

    background:white;

    padding:30px;

    border-radius:15px;

    box-shadow:0 5px 15px rgba(
    0,0,0,0.2
    );
}

h2{
    text-align:center;
    margin-bottom:20px;
}

label{
    display:block;
    margin-top:10px;
    margin-bottom:5px;
}

input,
textarea{

    width:100%;

    padding:12px;

    border:1px solid #ccc;

    border-radius:8px;
}

button{

    width:100%;

    padding:12px;

    margin-top:20px;

    border:none;

    border-radius:8px;

    background:#4facfe;

    color:white;

    cursor:pointer;

    font-size:16px;
}

button:hover{

    background:#00c6fb;
}

.success{

    background:#d4edda;

    color:#155724;

    padding:12px;

    border-radius:8px;

    margin-bottom:15px;
}

.error{

    background:#f8d7da;

    color:#721c24;

    padding:12px;

    border-radius:8px;

    margin-bottom:15px;
}

.login-link{

    text-align:center;

    margin-top:15px;
}

.login-link a{

    text-decoration:none;

    color:#4facfe;

    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2>Registrasi Pelanggan</h2>

<?php echo $pesan; ?>

<form method="POST">

<label>Nama Lengkap</label>

<input
type="text"
name="nama"
required>

<label>Email</label>

<input
type="email"
name="email"
required>

<label>Password</label>

<input
type="password"
name="password"
required>

<label>No HP</label>

<input
type="text"
name="telepon"
required>

<label>Alamat</label>

<textarea
name="alamat"
rows="4"
required></textarea>

<button
type="submit"
name="register">

Daftar

</button>

</form>

<div class="login-link">

Sudah punya akun?

<a href="login.php">

Login di sini

</a>

</div>

</div>

</body>
</html>