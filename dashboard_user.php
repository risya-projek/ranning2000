<?php
session_start();

// Cek login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Cek rule user
if ($_SESSION['rule'] !== 'user') {
    echo "Akses ditolak! Halaman khusus Pengguna.";
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard User</title>
    <style>
        body {
            font-family: Arial;
            background: #ffffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: white;
            padding: 30px;
            width: 380px;
            text-align: center;
            border-radius: 15px;
            box-shadow: 0 4px 15px #0077b6;
        }    
        h2 {
            margin-bottom: 20px;
        }
        .menu {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        a.btn {
            background: #0077b6;
            color: black;
            padding: 12px;
            border-radius: 8px;
            text-decoration: none;
            display: block;
            font-weight: bold;
        }
        a.btn:hover {
            background: #caf0f8;
        }
        .logout {
            margin-top: 20px;
            color: white;
            background: #0077b6;
            padding: 10px;
            display: block;
            border-radius: 8px;
            text-decoration: none;
        }
        .logout:hover {
            background: #caf0f8;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>RANNING 2000</h2>
    <p>Halo, <b><?php echo $_SESSION['username']; ?></b> 👋</p>

    <div class="menu">
        <a class="btn" href="view_kolam.php">Lihat Data Kolam</a>
        <a class="btn" href="view_ikan.php">Lihat Data Ikan</a>
        <a class="btn" href="view_pakan.php">Lihat Data Pakan</a>
        <a class="btn" href="view_panen.php">Lihat Data Panen</a>
        <a class="btn" href="view_penjualan.php">Lihat Data Penjualan</a>
        <a class="btn" href="view_laporan.php">Lihat laporan</a>
    </div>

    <!-- MENU LOGOUT -->
    <div class="menu" style="position:absolute; bottom:20px; width:100%;">
        <a href="logout.php">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

</body>
</html>
