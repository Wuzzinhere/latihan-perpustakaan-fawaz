<?php 
session_start();
include '../../config/koneksi.php';

if(isset($_GET['id_user'])) {
    $id_user = $_GET['id_user'];

    $hapus = mysqli_query($koneksi, "DELETE FROM tbl_user WHERE id_user='$id_user'");
    if($hapus) {
        echo "<script>
         alert('Berhasil Hapus!');
         window.location.href = '../admindashboard.php?page=user';
         </script>";
    } else {
        echo "<script>
        alert('Gagal hapus!');
        window.location.href = '../admindashboard.php?page=user';
        </script>";
    }
}
?>