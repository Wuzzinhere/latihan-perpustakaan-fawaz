<?php
session_start();
include '../config/koneksi.php';

session_destroy();
echo "<script>
alert('Anda telah Logout');
window.location.href = '../index-utama/index-utama.php';
</script>";
?>