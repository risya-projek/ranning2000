<!DOCTYPE html>
<html>
<head>
    <title>Menu Panen & Penjualan</title>

    <style>
        body {
            font-family: Arial;
            background: white;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            text-align: center;
        }

        h2 {
            margin-bottom: 30px;
            font-size: 28px;
        }

        .menu-wrapper {
            display: flex;
            gap: 30px;
            justify-content: center;
            margin-bottom: 40px;
        }

        .card {
            background: #ffffffff;
            padding: 25px;
            width: 230px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0077b6;
        }

        .card h3 {
            margin-bottom: 20px;
        }

        .btn-menu {
            display: block;
            width: 100%;
            padding: 12px;
            background:   #0077b6;
            color: black;
            text-decoration: none;
            border-radius: 8px;
            font-size: 16px;
        }

        .btn-menu:hover {
            background:  #caf0f8;
        }

        .btn-back {
            display: inline-block;
            padding: 10px 20px;
            background:  #0077b6;
            color: black;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn-back:hover {
            background:  #caf0f8;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>Menu Panen & Penjualan</h2>

    <div class="menu-wrapper">
        <div class="card">
            <h3>Data Panen</h3>
            <a class="btn-menu" href="panen.php">Kelola Panen</a>
        </div>

        <div class="card">
            <h3>Data Penjualan</h3>
            <a class="btn-menu" href="penjualan.php">Kelola Penjualan</a>
        </div>
    </div>

    <a class="btn-back" href="dashboard_admin.php">← Kembali</a>

</div>

</body>
</html>
