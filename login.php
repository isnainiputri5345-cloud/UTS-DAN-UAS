<?php

session_start();

include "config/koneksi.php";

$pesan = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string(
        $koneksi,
        $_POST['email']
    );

    $password = $_POST['password'];

    $sql = "SELECT * FROM pelanggan
            WHERE email='$email'";

    $result = $koneksi->query($sql);

    if($result->num_rows > 0){

        $data = $result->fetch_assoc();

        if(
            password_verify(
                $password,
                $data['password']
            )
        ){

            $_SESSION['pelanggan'] =
            $data['id_pelanggan'];

            $_SESSION['nama_pelanggan'] =
            $data['nama'];

            header("Location: index.php");
            exit;

        }else{

            $pesan =
            "<div class='error'>
                Password Salah
            </div>";
        }

    }else{

        $pesan =
        "<div class='error'>
            Email Tidak Ditemukan
        </div>";
    }

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Login Pelanggan</title>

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

    min-height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;
}

.container{

    width:420px;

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

    color:#333;
}

label{

    display:block;

    margin-top:10px;

    margin-bottom:5px;
}

input{

    width:100%;

    padding:12px;

    border:1px solid #ccc;

    border-radius:8px;
}

button{

    width:100%;

    margin-top:20px;

    padding:12px;

    background:#4facfe;

    color:white;

    border:none;

    border-radius:8px;

    cursor:pointer;

    font-size:16px;
}

button:hover{

    background:#00c6fb;
}

.error{

    background:#f8d7da;

    color:#721c24;

    padding:10px;

    border-radius:8px;

    margin-bottom:15px;
}

.register{

    text-align:center;

    margin-top:15px;
}

.register a{

    text-decoration:none;

    color:#4facfe;

    font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<h2>Login Pelanggan</h2>

<?php echo $pesan; ?>

<form method="POST">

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

<button
type="submit"
name="login">

Login

</button>

</form>

<div class="register">

Belum punya akun?

<a href="register.php">

Daftar Sekarang

</a>

</div>

</div>

</body>
</html>