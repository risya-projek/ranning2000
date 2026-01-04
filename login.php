<?php
session_start();

// Hardcode akun
$akun = [
    "admin" => [
        "password" => "admin123",
        "rule" => "admin"
    ],
    "user" => [
        "password" => "user123",
        "rule" => "user"
    ]
];

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Cek username
    if (isset($akun[$username])) {

        // Cek password
        if ($password === $akun[$username]["password"]) {

            // Simpan session
            $_SESSION['username'] = $username;
            $_SESSION['rule']     = $akun[$username]["rule"];

            // Redirect sesuai role
            if ($akun[$username]["rule"] === "admin") {
                header("Location: dashboard_admin.php");
            } else {
                header("Location: dashboard_user.php");
            }
            exit();

        } else {
            $error = "Password salah!";
        }

    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        background: #ffffffff; /* warna sama dengan dashboard */
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .login-box {
        background: white;
        padding: 30px 40px;
        border-radius: 12px;
        width: 320px;
        box-shadow: 0 4px 15px #0077b6;
        text-align: center;
    }

    h2 {
        margin-bottom: 25px;
        color: #2c3e50;
    }

    input[type="text"],
    input[type="password"] {
        width: 100%;
        padding: 12px;
        margin-bottom: 18px;
        border-radius: 8px;
        border: 1px solid #b0bec5;
        font-size: 15px;
        background: #e3f2fd;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #0077b6;
        border: none;
        color: black;
        font-weight: bold;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
    }

    button:hover {
        background:#caf0f8;
    }

    .error {
        color: red;
        margin-bottom: 15px;
        font-size: 14px;
    }
</style>

</head>

<body>

    <form method="POST" class="login-box">
        <h2>Login</h2>

        <?php if (!empty($error)) : ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Masuk</button>
    </form>

</body>
</html>
