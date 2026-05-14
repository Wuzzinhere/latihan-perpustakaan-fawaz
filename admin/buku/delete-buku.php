<?php 
session_start();
include '../../config/koneksi.php';

if(isset($_GET['id_buku'])) {
    $id_buku = $_GET['id_buku'];

    $hapus = mysqli_query($koneksi, "DELETE FROM tbl_buku WHERE id_buku='$id_buku'");
    if($hapus) {
        echo "<script>
         alert('Berhasil Hapus!');
         window.location.href = '../admindashboard.php?page=buku';
         </script>";
    } else {
        echo "<script>
        alert('Gagal Hapus!');
        window.location.href = '../admindashboard.php?page=buku';
        </script>";
    }
}
?>