<?php
include '../config/koneksi.php';

$id_buku = $_GET['id_buku'];
$getid = mysqli_query($koneksi, "SELECT * FROM tbl_buku WHERE id_buku='$id_buku'");
$row = mysqli_fetch_object($getid);
if(!$row) {
    header("location : '../admin/admindashboard.php?page=buku'");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == "POST") {
    if(isset($_POST['judul_buku'])) {
        $judul_buku = $_POST['judul_buku'];
        $pengarang_buku = $_POST['pengarang_buku'];
        $penerbit_buku = $_POST['penerbit_buku'];
        $tahun = $_POST['tahun'];
        $gambar_lama = $_POST['gambar_lama'];

        $cek = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_buku 
        WHERE judul_buku='$judul_buku' AND id_buku != '$id_buku'"));  
        if ($cek > 0) {
            echo "<script>
            alert('Judul Buku Sama!');
            history.back();
            </script>";
        } else {
            if(!empty($_FILES['gambar']['name'])) {
                $gambar_baru = time() . '_' . $_FILES['gambar']['name'];
                $tmp_name = $_FILES['gambar']['tmp_name'];
                $path = __DIR__ .'/upload/';
                move_uploaded_file($tmp_name, $path . $gambar_baru);
                $gambar_fix = $gambar_baru;
            } else {
                $gambar_fix = $gambar_lama;
            }

        $cek = mysqli_query($koneksi, "UPDATE tbl_buku 
        SET judul_buku='$judul_buku', pengarang_buku='$pengarang_buku', penerbit_buku='$penerbit_buku',
        tahun='$tahun', gambar='$gambar_fix' WHERE id_buku='$id_buku' ");

            echo "<script>
            alert('Berhasil Update!');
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
    <div class="atas-form">
        <h2>Update Buku</h2>
    </div>
    <div class="form-isi">
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id_buku" value="<?= $row->id_buku ?>">
            <label for="judul_buku">Judul Buku</label>
            <br><br> 
            <input type="text" name="judul_buku" value="<?= $row->judul_buku ?>">
            <br><br>
            <label for="pengarang_buku">Pengarang</label>
            <br><br> 
            <input type="text" name="pengarang_buku" value="<?= $row->pengarang_buku ?>">
            <br><br>
            <label for="penerbit_buku">Penerbit</label>
            <br><br> 
            <input type="text" name="penerbit_buku" value="<?= $row->penerbit_buku ?>">
            <br><br>
            <label for="tahun">Tahun</label>
            <br><br> 
            <input type="text" name="tahun" value="<?= $row->tahun ?>">
            <br><br>
            <label for="gambar">Cover Buku</label>
            <br><br>
            <input type="hidden" name="gambar_lama" value="<?= $row->gambar ?>">
            <img src="buku/upload/<?= $row->gambar ?>" width="60">
            <br>
            <input type="file" name="gambar">
            <br><br>
            <input type="submit" value="update">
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
                        <a href="user/delete-buku.php?id_=<?= $row->id_buku ?>">Delete</a>
                    </td>
                    </td>
                </tr>
            </tbody>
            <?php } ?>
        </table>
    </div>
</body>
</html>