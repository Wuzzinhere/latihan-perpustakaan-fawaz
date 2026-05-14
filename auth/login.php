<?php
session_start();
include '../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] == "POST") {
    if(isset($_POST['username'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $cek = mysqli_query($koneksi, "SELECT * FROM tbl_user 
        WHERE username='$username'");  
        $result = mysqli_fetch_assoc($cek);
            if ($result) {
                if ($password === $result['password']) {
                    $_SESSION['id_user'] = $result['id_user'];
                    $_SESSION['nama_user'] = $result['nama_user'];
                    $_SESSION['username'] = $result['username'];

                    echo "<script>
                    alert('Berhasil Login!');
                    window.location.href = '../admin/admindashboard.php';
                    </script>";
                } else {
                    echo "<script>
                    alert('Password Salah!');
                    history.back();
                    </script>";
                }

            } else {
                echo "<script>
                alert('Username Salah!');
                history.back();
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
            <h2>Masuk User</h2>
        </div>
        <div class="form-isi">
            <p>Masukkan Data Dengan Benar!</p>
            <form action="" method="POST">
                <label for="username">Username</label> 
                <input type="text" name="username" placeholder="Masukkan Username" required>
                <label for="password">Password</label> 
                <input type="text" name="password" placeholder="Masukkan Password" required>
                <input type="submit" value="Masuk">
            </form>
        </div>
        <div class="form-bawah">
            <p>Belum Punya Akun?</p>
            <a href="register.php">DAFTAR</a>
        </div>
    </div>
</body>
</html>