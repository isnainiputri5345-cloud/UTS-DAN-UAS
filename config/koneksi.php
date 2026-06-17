<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "erlisna_cell";

$koneksi =
new mysqli(
$host,
$user,
$pass,
$db
);

if($koneksi->connect_error){

die("Koneksi Gagal");

}

?>