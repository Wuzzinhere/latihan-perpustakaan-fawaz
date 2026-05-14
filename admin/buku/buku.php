<?php
include '../config/koneksi.php';

if($_SERVER['REQUEST_METHOD'] == "POST") {
    if(isset($_POST['judul_buku'])) {
        $judul_buku = $_POST['judul_buku'];
        $pengarang_buku = $_POST['pengarang_buku'];
        $penerbit_buku = $_POST['penerbit_buku'];
        $tahun = $_POST['tahun'];

        $cek = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_buku 
        WHERE judul_buku='$judul_buku'"));  
        if ($cek > 0) {
            echo "<script>
            alert('Data Buku Sudah tersedia!');
            history.back();
            </script>";
        } else {
        $nama_file = time() . '_' . $_FILES['gambar']['name'];
        $tmp_name = $_FILES['gambar']['tmp_name'];
        $path = __DIR__ .'/upload/';
        move_uploaded_file($tmp_name, $path . $nama_file);

        $cek = mysqli_query($koneksi, "INSERT INTO tbl_buku 
        (judul_buku, pengarang_buku, penerbit_buku, tahun, gambar) 
        VALUES ('$judul_buku', '$pengarang_buku', '$penerbit_buku', '$tahun', '$nama_file')");
            echo "<script>
            alert('Berhasil Tambah!');
            window.location.href = '../admin/admindashboard.php?page=buku';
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
    <div class="form-input">
        <h2>Tambah Buku</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label for="judul_buku">Judul Buku</label>
            <br><br> 
            <input type="text" name="judul_buku" placeholder="Masukkan Judul Buku" required>
            <br><br>
            <label for="pengarang_buku">Pengarang</label>
            <br><br> 
            <input type="text" name="pengarang_buku" placeholder="Masukkan Pengarang Buku" required>
            <br><br>
            <label for="penerbit_buku">Penerbit</label>
            <br><br> 
            <input type="text" name="penerbit_buku" placeholder="Masukkan Penerbit Buku" required>
            <br><br>
            <label for="tahun">Tahun</label>
            <br><br> 
            <input type="text" name="tahun" placeholder="Masukkan Tahun" required>
            <br><br>
            <label for="gambar">Cover Buku</label>
            <br><br> 
            <input type="file" name="gambar">
            <br><br>
            <input type="submit" value="Tambah">
        </form>
    </div>
    <div class="table-Buku">
        <h2>Data Buku</h2>
        <form action="" method="GET" enctype="multipart/form-data">
            <input type="hidden" name="page" value="buku">
            <input type="text" name="search" placeholder="Cari Buku...">
            <input type="submit" value="Cari">
        </form>
        <table border="1">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Cover Buku</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <?php
            $no = 1;
            $search = $_GET['search'] ?? "";
            if(!empty($search)) {
                $sql = "SELECT * FROM tbl_buku
                WHERE judul_buku LIKE '%$search%'
                OR pengarang_buku LIKE '%$search%'
                OR penerbit_buku LIKE '%$search%'
                OR tahun LIKE '%$search%'";
            } else {
                $sql = "SELECT * FROM tbl_buku";
            }
            $hasil = mysqli_query($koneksi, $sql);
            while ($row = mysqli_fetch_object($hasil)) {
            ?>
            <tbody>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row->judul_buku ?></td>
                    <td><?= $row->pengarang_buku ?></td>
                    <td><?= $row->penerbit_buku ?></td>
                    <td><?= $row->tahun ?></td>
                    <td>
                        <img src="buku/upload/<?= $row->gambar ?>" width="80">
                    </td>
                    <td>
                        <a href="../admin/admindashboard.php?page=edit-buku&id_buku=<?= $row->id_buku ?>">Edit</a>
                        <a href="buku/delete-buku.php?id_buku=<?= $row->id_buku ?>">Delete</a>
                    </td>
                    </td>
                </tr>
            </tbody>
            <?php } ?>
        </table>
    </div>
</body>
</html>