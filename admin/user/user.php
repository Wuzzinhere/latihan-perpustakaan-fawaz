<?php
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
            alert('Berhasil Tambah!');
            window.location.href = '../admin/admindashboard.php?page=user';
            </script>";
        }
    }
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="form-isi">
        <h2>Tambah User</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="nama_user">Nama Lengkap</label> 
            <input type="text" name="nama_user" placeholder="Masukkan Nama Lengkap" required>
            <label for="username">Username</label> 
            <input type="text" name="username" placeholder="Masukkan Username" required>
            <label for="password">Password</label> 
            <input type="text" name="password" placeholder="Masukkan Password Yang Kuat" required>
            <input type="submit" value="Tambah">
        </form>
    </div>
    <div class="table-user">
        <h2>Data User</h2>
        <form action="" method="GET" enctype="multipart/form-data">
            <input type="hidden" name="page" value="user">
            <input type="text" name="search" placeholder="Cari user...">
            <input type="submit" value="Cari">
        </form>
        <table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Username</th>
                    <th>Password</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <?php
            $no = 1;
            $search = $_GET['search'] ?? "";
            if(!empty($search)) {
                $sql = "SELECT * FROM tbl_user
                WHERE nama_user LIKE '%$search%'
                OR username LIKE '%$search%'";
            } else {
                $sql = "SELECT * FROM tbl_user";
            }
            $hasil = mysqli_query($koneksi, $sql);
            while ($row = mysqli_fetch_object($hasil)) {
            ?>
            <tbody>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row->nama_user ?></td>
                    <td><?= $row->username ?></td>
                    <td><?= $row->password ?></td>
                    <td><?= $row->create_at ?></td>
                    <td>
                        <a href="../admin/admindashboard.php?page=edit-user&id_user=<?= $row->id_user ?>">Edit</a>
                        <a href="user/delete-user.php?id_user=<?= $row->id_user ?>">Delete</a>
                    </td>
                    </td>
                </tr>
            </tbody>
            <?php } ?>
        </table>
    </div>
</body>
</html>