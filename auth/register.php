<?php
session_start();
include '../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] == "POST") {
    if(isset($_POST['nama_user'])) {
        $namauser = $_POST['nama_user'];
        $username = $_POST['username'];
        $password = $_POST['password'];

        $cek = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_user 
        WHERE username='$username'"));  
        if ($cek > 0) {
            echo "<script>
            alert('Username Sudah Digunakan!');
            history.back();
            </script>";
        } else {
        $cek = mysqli_query($koneksi, "INSERT INTO tbl_user (nama_user, username, password) 
        VALUES ('$namauser', '$username', '$password')");
            echo "<script>
            alert('Berhasil Daftar Silahkan Login!');
            window.location.href = 'login.php';
            </script>";
        }
    }
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/font.css">
    <link rel="stylesheet" href="../css/auth.css">
    <title>Document</title>
</head>
<body>
    <div class="form-container">
        <div class="atas-form">
            <img class="logoimg" src="../imgsrc/logotb.png">
            <h2>Daftar User</h2>
        </div>
        <div class="form-isi">
            <p>Masukkan Data Dengan Benar!</p>
            <form action="" method="POST">
                <label for="nama_user">Nama Lengkap</label> 
                <input type="text" name="nama_user" placeholder="Masukkan Nama Lengkap" required>
                <label for="username">Username</label> 
                <input type="text" name="username" placeholder="Masukkan Username" required>
                <label for="password">Password</label> 
                <input type="text" name="password" placeholder="Masukkan Password Yang Kuat" required>
                <input type="submit" value="Daftar">
            </form>
        </div>
        <div class="form-bawah">
            <p>Sudah Punya Akun?</p>
            <a href="login.php">LOGIN</a>
        </div>
    </div>
</body>
</html>