<?php
session_start();
include 'koneksi.php';

if (isset($_SESSION['id'])) {
    header('Location: admin/index.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = trim($_POST['username']);
    $p = $_POST['password'];

    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $u);
    mysqli_stmt_execute($stmt);
    $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($user && password_verify($p, $user['password'])) {
        $_SESSION['id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        header('Location: admin/index.php');
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Login Admin - Perpustakaan UNPAM</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
    /* CSS KHUSUS UNTUK MEMPERBESAR FORM LOGIN */

    /* Membuat body menjadi flexbox agar form otomatis ketengah */
    body {
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        margin: 0;
        background-image: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)), url('assets/img/bg-login.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
    }

    /* Kotak Putih Form Login */
    .login-box {
        background: white;
        width: 100%;
        max-width: 450px;
        /* Diperbesar dari sebelumnya 400px */
        padding: 45px 40px;
        /* Padding dibuat lebih lega */
        border-radius: 12px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        /* Bayangan lebih tegas */
    }

    .login-box h3 {
        font-size: 26px;
        /* Judul diperbesar */
        margin-bottom: 30px;
        text-align: center;
        color: #0f172a;
    }

    .login-box .form-group {
        margin-bottom: 20px;
    }

    .login-box label {
        display: block;
        font-size: 15px;
        font-weight: bold;
        color: #334155;
        margin-bottom: 8px;
    }

    /* Input dibuat lebih tebal dan besar */
    .login-box input {
        width: 100%;
        padding: 14px 16px;
        font-size: 15px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        outline: none;
        transition: all 0.2s;
        box-sizing: border-box;
    }

    .login-box input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
    }

    /* Tombol Masuk */
    .btn-masuk {
        width: 100%;
        padding: 15px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 8px;
        background-color: #2563eb;
        color: white;
        border: none;
        cursor: pointer;
        margin-top: 10px;
        transition: background 0.2s;
    }

    .btn-masuk:hover {
        background-color: #1d4ed8;
    }

    /* Kotak Error */
    .alert-error {
        background-color: #fee2e2;
        color: #991b1b;
        padding: 12px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 14px;
        text-align: center;
        border: 1px solid #fecaca;
    }
    </style>
</head>

<body>

    <div class="login-box">
        <h3>Login Admin</h3>

        <?php if ($error): ?>
        <div class="alert-error"><?= $error ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username Anda" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password Anda" required>
            </div>
            <button type="submit" class="btn-masuk">Masuk</button>
        </form>
    </div>

</body>

</html>