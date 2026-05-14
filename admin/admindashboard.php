<?php
session_start();
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/adb.css">
    <link rel="stylesheet" href="../css/font.css">
    <title>Document</title>
</head>
<body>
    <div class="sidebar">
        <?php
        include 'sidebar.php';
        ?>
    </div>
    <div class="form-content">
        <?php
        $page = $_GET['page'] ?? "dashboard";
        
        if ($page == 'dashboard') include 'dashboard/dashboard.php';
        elseif ($page == 'user') include 'user/user.php';
        elseif ($page == 'edit-user') include 'user/edit-user.php';
        elseif ($page == 'buku') include 'buku/buku.php';
        elseif ($page == 'edit-buku') include 'buku/edit-buku.php';
        else echo "<h2>HALAMAN TIDAK DITEMUKAN</h2>";
        ?>
    </div>
</body>
</html>