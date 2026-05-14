<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <div class="menu">
            <h2>MENU</h2>
            <a href="admindashboard.php?page=dashboard">Dashboard</a>
            <a href="admindashboard.php?page=user">User</a>
            <a href="admindashboard.php?page=buku">Buku</a>
        </div>
        <div class="sb-bawah">
            <hr>
            <p>Halo, <?= $_SESSION['nama_user'] ?>!</p>
            <a href="../auth/logout.php">LOGOUT</a>
        </div>
</body>
</html>