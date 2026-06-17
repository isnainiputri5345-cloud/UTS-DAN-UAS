<?php

session_start();

/* Hapus semua session */

$_SESSION = array();

/* Hancurkan session */

session_destroy();

/* Kembali ke halaman utama website */

header("Location: index.php");

exit;

?>