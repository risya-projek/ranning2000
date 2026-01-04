<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: #ffffffff;
    }

    /* Sidebar */
    .sidebar {
        width: 240px;
        background: #0096c7;
        color: #000000ff;
        height: 100vh;
        position: fixed;
        padding-top: 20px;
    }
    .sidebar h2 {
        text-align: center;
        font-size: 20px;
        margin-bottom: 30px;
    }
    .menu a {
        display: flex;
        align-items: center;
        padding: 12px 20px;
        color: #000000ff;
        text-decoration: none;
        gap: 10px;
        border-radius: 8px;
        margin: 5px 10px;
    }
    .menu a:hover {
        background: #caf0f8;
    }
    .menu a.active {
        background:  #caf0f8;
        color: #000000ff;
        font-weight: bold;
    }

    /* Header */
    .header {
        margin-left: 240px;
        background:  #0096c7;
        padding: 15px 25px;
        color: #000000ff;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    /* Content */
    .content {
        margin-left: 240px;
        padding: 25px;
    }
    .content h1 {
        margin-bottom: 5px;
        color: #000000ff;
    }

    /* Cards */
    .cards {
        display: flex;
        gap: 20px;
        margin-top: 20px;
    }
    .card {
        background: #ffffffff;
        padding: 20px;
        border-radius: 15px;
        width: 220px;
       box-shadow: 0 4px 15px #0077b6;

    }
    .card h2 {
        margin: 0;
        font-size: 32px;
        color: #000000ff;
    }
    .card p {
        margin-top: 5px;
        color: #000000ff;
    }
</style>
</head>

<body>
    <!-- SIDEBAR -->
    <!-- SIDEBAR -->
<div class="sidebar">
    <h2>RANNING 2000</h2>

    <div class="menu">
        <a class="active" href="#"><i class="bi bi-house-door"></i> Dashboard</a>
        <a href="kolam.php"><i class="bi bi-grid"></i> Data Kolam</a>
        <a href="ikan.php"><i class="bi bi-bag"></i> Data Ikan</a>
        <a href="pakan.php"><i class="bi bi-bag"></i> Data pakan</a>
        <a href="panen_penjualan.php">Panen & Penjualan</a>
        <a href="laporan.php"> laporan</a>
        <a href="profil_admin.php">Profil Admin</a>

    </div>

    <!-- MENU LOGOUT -->
    <div class="menu" style="position:absolute; bottom:20px; width:100%;">
        <a href="logout.php">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>

    <!-- HEADER -->
    <div class="header">
    <div class="header-left"></div>

    <div class="header-right">
        <i class="bi bi-person"></i> Admin
    </div>
</div>

    <!-- CONTENT -->
    <div class="content">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang Admin! Anda berada di dashboard sistem informasi manajemen budidaya ikan pada keluarga ranning 2000.</p>

        <div class="cards">
            <div class="card">
                <h2>6637</h2>
                <p>Jumlah Ikan</p>
            </div>

            <div class="card">
                <h2>50 kg</h2>
                <p>Stok Pakan</p>
            </div>

            <div class="card">
                <h2>Rp 4800000</h2>
                <p>Pendapatan</p>
            </div>
        </div>
    </div>

</body>
</html>
