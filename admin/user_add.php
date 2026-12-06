<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id'])) {
    http_response_code(403);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($nama == '' || $username == '' || $password == '') {
        echo "Semua field wajib diisi";
        exit;
    }
    if (strlen($password) < 6) {
        echo "Password minimal 6 karakter";
        exit;
    }

    $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        echo "Username sudah digunakan, silakan cari yang lain";
        exit;
    }

    $hash_pass = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($koneksi, "INSERT INTO users (nama, username, password) VALUES (?,?,?)");
    mysqli_stmt_bind_param($stmt, "sss", $nama, $username, $hash_pass);

    if (mysqli_stmt_execute($stmt)) {
        echo "Data berhasil disimpan";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}