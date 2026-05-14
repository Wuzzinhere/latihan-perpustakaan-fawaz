<?php
$localhost = "localhost";
$username = "root";
$password = "";
$dbname = "perpustakaan_latihan";

$koneksi = mysqli_connect($localhost, $username, $password, $dbname);
    if(!$koneksi) {
        die('Koneksi error :' . mysqli_connect_error());
    }
?>