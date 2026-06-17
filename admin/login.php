<?php
session_start();
include "../config/koneksi.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $ambil = $koneksi->query("
    SELECT * FROM admin
    WHERE username='$username'
    AND password='$password'
    ");


echo "Username: ".$username."<br>";
echo "Password: ".$password."<br>";
echo "Jumlah Data: ".$ambil->num_rows."<br>";

    if($ambil->num_rows > 0){

        $data = $ambil->fetch_assoc();

        $_SESSION['admin'] = $data['id_admin'];
        $_SESSION['nama_admin'] = $data['nama_lengkap'];

        header("Location: dashboard.php");
        exit;

    }else{

        echo "<script>
        alert('Login Gagal');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>

<style>

body{
    background:#4facfe;
    font-family:Arial;
}

.login-box{
    width:400px;
    margin:100px auto;
    background:white;
    padding:25px;
    border-radius:10px;
}

input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
}

button{
    width:100%;
    padding:10px;
    background:#4facfe;
    color:white;
    border:none;
}

</style>

</head>
<body>

<div class="login-box">

<h2 align="center">Login Admin</h2>

<form method="POST">

<input type="text"
name="username"
placeholder="Username"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button type="submit"
name="login">

Login

</button>

</form>

</div>

</body>
</html>