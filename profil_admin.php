<?php
session_start();

// Cek login admin
if (!isset($_SESSION['username']) || $_SESSION['rule'] !== 'admin') {
    echo "Akses ditolak!";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .profile-box {
            background: #ffffffff;
            width: 420px;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 15px #0077b6;
        }
        h2 {
            text-align: center;
            color: #000000ff;
            margin-bottom: 20px;
        }
        .item {
            margin-bottom: 12px;
        }
        .label {
            font-weight: bold;
            color: #000000ff;
        }
        .value {
            margin-left: 5px;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background:  #0077b6;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
        .btn:hover {
            background:  #caf0f8;
        }
    </style>
</head>
<body>

<div class="profile-box">
    <h2>Profil Admin</h2>

    <div class="item">
        <span class="label">Nama:</span>
        <span class="value">Risya Sabrina a</span>
    </div>

    <div class="item">
        <span class="label">Username:</span>
        <span class="value"><?= $_SESSION['username']; ?></span>
    </div>

    <div class="item">
        <span class="label">Pekerjaan:</span>
        <span class="value">Pengelola Budidaya Ikan</span>
    </div>

    <div class="item">
        <span class="label">Hak Akses:</span>
        <span class="value">Admin</span>
    </div>

    <a href="dashboard_admin.php" class="btn">← Kembali ke Dashboard</a>
</div>

</body>
</html>
